<?php

namespace App\Filament\Support;

/** URL publik untuk tombol "Pratinjau" di admin. */
class PublicUrl
{
    public const PAGE_ROUTES = ['home' => 'home', 'about' => 'about', 'services' => 'services', 'portfolio' => 'portfolio.index',
        'contact' => 'contact', 'privacy' => 'privacy'];

    public static function page(string $slug, ?string $anchor = null): string
    {
        return route(self::PAGE_ROUTES[$slug] ?? 'home').($anchor ? '#'.$anchor : '');
    }
}
