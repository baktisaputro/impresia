<?php

namespace App\Policies;

use App\Models\Media;
use App\Models\User;

/** Media yang masih dipakai konten tidak bisa dihapus (PRD §4 Pustaka media). */
class MediaPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Media $media): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Media $media): bool
    {
        return true;
    }

    public function delete(User $user, Media $media): bool
    {
        return ! $media->isUsed();
    }

    public function deleteAny(User $user): bool
    {
        return true;
    }
}
