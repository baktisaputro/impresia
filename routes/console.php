<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Facades\Storage;

/*
| Cron cPanel menjalankan `php artisan schedule:run` tiap menit (docs/DEPLOYMENT.md). Tidak ada daemon di hosting,
| jadi antrean (email notifikasi, konversi gambar) diproses di sini lalu berhenti saat kosong.
|
| Semua tugas memakai Schedule::call + Artisan::call (jalan di proses yang sama), bukan Schedule::command:
| PHP hosting menonaktifkan proc_open/exec sehingga scheduler tidak bisa membuka proses anak.
*/
Schedule::call(fn () => Artisan::call('queue:work', ['--stop-when-empty' => true, '--max-time' => 50, '--tries' => 3, '--backoff' => 30]))
    ->everyMinute()->name('antrean')->withoutOverlapping(5);

Schedule::call(fn () => Artisan::call('queue:prune-failed', ['--hours' => 720]))->daily()->name('hapus-job-gagal-lama');
Schedule::call(fn () => Artisan::call('activitylog:clean', ['--days' => 365, '--force' => true]))->weekly()->name('hapus-log-aktivitas-lama');

// Sisa unggahan sementara pustaka media yang tidak jadi disimpan.
Schedule::call(function () {
    $disk = Storage::disk('local');
    foreach ($disk->files('media-uploads') as $file) {
        if ($disk->lastModified($file) < now()->subDay()->getTimestamp()) {
            $disk->delete($file);
        }
    }
})->daily()->name('bersihkan-unggahan-sementara');
