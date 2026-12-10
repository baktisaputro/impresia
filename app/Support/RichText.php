<?php

namespace App\Support;

use Mews\Purifier\Facades\Purifier;

/** Sanitasi rich text dari admin sebelum disimpan (profil purifier "impresia" di config/purifier.php). */
class RichText
{
    public static function clean(?string $html): ?string
    {
        if ($html === null || trim($html) === '') {
            return $html;
        }

        return trim((string) Purifier::clean($html, 'impresia'));
    }
}
