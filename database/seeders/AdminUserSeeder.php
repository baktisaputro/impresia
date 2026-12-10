<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/** Super Admin awal dari .env (ADMIN_NAME, ADMIN_EMAIL, ADMIN_PASSWORD). Tidak menimpa akun yang sudah ada. */
class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL');
        if (! $email || User::query()->where('email', $email)->exists()) {
            return;
        }

        $password = env('ADMIN_PASSWORD');
        if (! $password) {
            $password = Str::password(20);
            $this->command?->warn("ADMIN_PASSWORD kosong. Kata sandi sementara untuk {$email}: {$password}");
        }

        User::query()->create([
            'name' => env('ADMIN_NAME', 'Super Admin'),
            'email' => $email,
            'password' => $password,
            'role' => UserRole::SuperAdmin,
            'email_verified_at' => now(),
        ]);
    }
}
