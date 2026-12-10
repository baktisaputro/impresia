<?php

namespace App\Console\Commands;

use App\Enums\UserRole;
use App\Models\User;
use App\Support\ContentCache;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

/**
 * Instalasi / pembaruan di server: migrasi, konten awal (idempoten, tidak menimpa suntingan admin),
 * super admin pertama, tautan storage, dan cache. Aman dijalankan ulang di setiap deploy.
 */
class InstallCommand extends Command
{
    protected $signature = 'impresia:install
        {--admin-email= : Email super admin pertama (default ADMIN_EMAIL)}
        {--admin-name= : Nama super admin (default ADMIN_NAME)}
        {--admin-password-file= : Berkas berisi kata sandi super admin; dihapus setelah dibaca}
        {--no-cache : Lewati config/route/view cache (untuk pengembangan)}';

    protected $description = 'Pasang atau perbarui Impresia di server (migrate, seed, admin, storage:link, cache)';

    public function handle(): int
    {
        $this->components->task('Migrasi database', fn () => $this->callSilently('migrate', ['--force' => true]) === 0);
        $this->components->task('Konten awal (hanya yang belum ada)', fn () => $this->callSilently('db:seed', ['--force' => true]) === 0);
        $this->createAdmin();

        // Hosting ini menonaktifkan symlink()/exec() di PHP; skrip deploy membuat tautan dengan `ln -s` sebelum perintah ini.
        if (! is_link(public_path('storage')) && ! file_exists(public_path('storage'))) {
            if (! function_exists('symlink') && ! function_exists('exec')) {
                $this->components->warn('Tautan storage belum ada dan PHP tidak boleh membuatnya. Jalankan: ln -s '.storage_path('app/public').' '.public_path('storage'));
            } else {
                $this->components->task('Tautan storage', fn () => $this->callSilently('storage:link') === 0);
            }
        }

        if (! $this->option('no-cache')) {
            $this->components->task('Cache konfigurasi, rute, tampilan', function () {
                $this->callSilently('optimize:clear');

                return $this->callSilently('optimize') === 0 && $this->callSilently('filament:optimize') === 0;
            });
        }

        // HTML halaman publik yang tersimpan merujuk aset dan markup rilis lama; kosongkan di setiap deploy.
        $this->components->task('Kosongkan cache halaman publik', function () {
            ContentCache::flush();

            return true;
        });

        $this->components->info('Selesai. Panel admin: '.url('/admin'));

        return self::SUCCESS;
    }

    private function createAdmin(): void
    {
        $email = $this->option('admin-email') ?: env('ADMIN_EMAIL');
        if (! $email) {
            if (! User::query()->where('role', UserRole::SuperAdmin)->exists()) {
                $this->components->warn('Belum ada super admin. Jalankan ulang dengan --admin-email.');
            }

            return;
        }

        if (User::query()->where('email', $email)->exists()) {
            $this->components->twoColumnDetail('Super admin', $email.' (sudah ada, tidak diubah)');

            return;
        }

        $password = null;
        $file = $this->option('admin-password-file');
        if ($file && is_file($file)) {
            $password = trim((string) file_get_contents($file));
            @unlink($file);
        }
        $password = $password ?: (env('ADMIN_PASSWORD') ?: Str::password(20));

        User::query()->create([
            'name' => $this->option('admin-name') ?: env('ADMIN_NAME', 'Super Admin'),
            'email' => $email,
            'password' => $password,
            'role' => UserRole::SuperAdmin,
            'email_verified_at' => now(),
        ]);

        $this->components->twoColumnDetail('Super admin dibuat', $email);
        if (! $file && ! env('ADMIN_PASSWORD')) {
            $this->components->warn("Kata sandi sementara: {$password} (segera ganti di Profil)");
        }
    }
}
