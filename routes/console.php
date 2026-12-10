<?php

use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Facades\Storage;

/*
| Cron cPanel menjalankan `php artisan schedule:run` tiap menit (docs/DEPLOYMENT.md). Tidak ada daemon di hosting,
| jadi antrean (email notifikasi, konversi gambar) diproses di sini lalu berhenti saat kosong.
*/
Schedule::command('queue:work --stop-when-empty --max-time=50 --tries=3 --backoff=30')
    ->everyMinute()->withoutOverlapping(5)->runInBackground();

Schedule::command('queue:prune-failed --hours=720')->daily();
Schedule::command('activitylog:clean --days=365')->weekly();

// Sisa unggahan sementara pustaka media yang tidak jadi disimpan.
Schedule::call(function () {
    $disk = Storage::disk('local');
    foreach ($disk->files('media-uploads') as $file) {
        if ($disk->lastModified($file) < now()->subDay()->getTimestamp()) {
            $disk->delete($file);
        }
    }
})->daily()->name('bersihkan-unggahan-sementara');
