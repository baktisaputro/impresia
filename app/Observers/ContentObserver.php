<?php

namespace App\Observers;

use App\Support\ContentCache;

/** Dipasang ke semua model konten: setiap simpan/hapus mengosongkan cache halaman publik. */
class ContentObserver
{
    public function saved(): void
    {
        ContentCache::flush();
    }

    public function deleted(): void
    {
        ContentCache::flush();
    }
}
