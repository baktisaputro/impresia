<?php

namespace App\Filament\Concerns;

/** Menu khusus super_admin (Pengguna, Pengaturan Situs, Log Aktivitas). Editor tidak melihat dan tidak bisa membuka. */
trait SuperAdminOnly
{
    public static function canAccess(array $parameters = []): bool
    {
        return (bool) auth()->user()?->isSuperAdmin();
    }
}
