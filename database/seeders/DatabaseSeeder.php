<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /** Semua seeder idempoten: aman dijalankan ulang tanpa menimpa suntingan admin. */
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            SettingsSeeder::class,
            ProjectSeeder::class,
            ServiceSeeder::class,
            PageSeeder::class,
        ]);
    }
}
