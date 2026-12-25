<?php

return [
    // Hanya layani konten pada host resmi; host lain di-redirect 301 ke canonical.
    'allowed_hosts' => array_values(array_filter(array_map('trim', explode(',', (string) env(
        'ALLOWED_HOSTS',
        env('APP_ENV') === 'production'
            ? 'cvimpresia.com,www.cvimpresia.com'
            : 'cvimpresia.com,www.cvimpresia.com,localhost,127.0.0.1',
    ))))),
    // Cache HTML halaman publik (dikosongkan otomatis saat konten disimpan). Matikan saat mengembangkan tampilan.
    'page_cache' => (bool) env('PAGE_CACHE', true),
    'contact_notify_email' => env('CONTACT_NOTIFY_EMAIL'),
    'contact_rate_per_hour' => (int) env('CONTACT_RATE_PER_HOUR', 3),
    'contact_rate_per_minute' => (int) env('CONTACT_RATE_PER_MINUTE', 1),
    'turnstile' => [
        'site_key' => env('TURNSTILE_SITE_KEY', '0x4AAAAAAG3ujv2PJc28MDmp'),
        'secret_key' => env('TURNSTILE_SECRET_KEY'),
        'hostnames' => array_values(array_filter(array_map('trim', explode(',', (string) env('TURNSTILE_HOSTNAMES', 'cvimpresia.com,www.cvimpresia.com'))))),
    ],
];
