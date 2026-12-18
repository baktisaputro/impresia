<?php

return [
    // Cache HTML halaman publik (dikosongkan otomatis saat konten disimpan). Matikan saat mengembangkan tampilan.
    'page_cache' => (bool) env('PAGE_CACHE', true),
    'contact_notify_email' => env('CONTACT_NOTIFY_EMAIL'),
    'contact_rate_per_hour' => (int) env('CONTACT_RATE_PER_HOUR', 3),
    'contact_rate_per_minute' => (int) env('CONTACT_RATE_PER_MINUTE', 1),
    'turnstile' => [
        'site_key' => env('TURNSTILE_SITE_KEY'),
        'secret_key' => env('TURNSTILE_SECRET_KEY'),
    ],
];
