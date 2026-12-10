<?php

namespace App\Policies;

use App\Models\User;

/** Hanya super_admin yang mengelola pengguna. Akun sendiri tidak bisa dihapus agar panel tidak terkunci. */
class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isSuperAdmin();
    }

    public function view(User $user, User $model): bool
    {
        return $user->isSuperAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isSuperAdmin();
    }

    public function update(User $user, User $model): bool
    {
        return $user->isSuperAdmin();
    }

    public function delete(User $user, User $model): bool
    {
        return $user->isSuperAdmin() && $user->isNot($model);
    }

    public function deleteAny(User $user): bool
    {
        return $user->isSuperAdmin();
    }
}
