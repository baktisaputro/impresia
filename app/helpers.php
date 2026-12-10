<?php

use App\Support\SettingsRepository;

if (! function_exists('setting')) {
    /** Baca pengaturan situs, mis. setting('contact.whatsapp'). */
    function setting(string $key, mixed $default = null): mixed
    {
        return app(SettingsRepository::class)->get($key, $default);
    }
}
