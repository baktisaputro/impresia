<?php

namespace App\Support;

use Illuminate\Contracts\Cache\Repository;
use Illuminate\Support\Facades\Cache;

/** Cache HTML halaman publik (store "pages"). Dikosongkan otomatis setiap kali konten atau pengaturan berubah. */
class ContentCache
{
    public static function store(): Repository
    {
        return Cache::store('pages');
    }

    public static function flush(): void
    {
        try {
            self::store()->flush();
        } catch (\Throwable) {
            // Cache gagal dikosongkan tidak boleh menggagalkan penyimpanan konten.
        }
    }
}
