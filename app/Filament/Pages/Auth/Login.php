<?php

namespace App\Filament\Pages\Auth;

use Filament\Auth\Pages\Login as BaseLogin;

/** Login admin dengan batas 5 percobaan per 15 menit per IP (PRD §5 Keamanan). Bawaan Filament: 5 per menit. */
class Login extends BaseLogin
{
    protected function rateLimit($maxAttempts, $decaySeconds = 60, $method = null, $component = null)
    {
        return parent::rateLimit($maxAttempts, 15 * 60, $method ?? 'authenticate', $component ?? static::class);
    }
}
