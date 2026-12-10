<?php

namespace App\Support;

/** Tautan yang dipakai berulang di tampilan publik. */
class Links
{
    public static function whatsapp(?string $message = null): ?string
    {
        $number = preg_replace('/\D+/', '', (string) setting('contact.whatsapp'));
        if (! $number) {
            return null;
        }
        $text = $message ?? setting('contact.whatsapp_message');

        return 'https://wa.me/'.$number.($text ? '?text='.rawurlencode($text) : '');
    }

    /**
     * URL tombol dari admin. Token {whatsapp} diganti tautan WhatsApp. Hanya jalur situs (/...), #anchor,
     * https, mailto, dan tel yang diterima; selain itu tombol tidak ditampilkan.
     */
    public static function resolve(?string $url): ?string
    {
        $url = trim((string) $url);
        if ($url === '{whatsapp}') {
            return self::whatsapp();
        }
        if (preg_match('~^(/(?!/)|#|https?://|mailto:|tel:)~i', $url)) {
            return $url;
        }

        return null;
    }

    public static function isExternal(string $url): bool
    {
        return (bool) preg_match('~^https?://~i', $url) && ! str_starts_with($url, url('/'));
    }

    public static function mapsSearch(?string $address): ?string
    {
        return $address ? 'https://www.google.com/maps/search/?api=1&query='.rawurlencode($address) : null;
    }

    /** @return array<string, string> label => url, hanya akun yang diisi. */
    public static function socials(): array
    {
        $names = ['instagram' => 'Instagram', 'youtube' => 'YouTube', 'tiktok' => 'TikTok', 'facebook' => 'Facebook', 'linkedin' => 'LinkedIn'];
        $out = [];
        foreach ($names as $key => $label) {
            $url = setting('social.'.$key);
            if ($url && preg_match('~^https://~i', $url)) {
                $out[$key] = ['label' => $label, 'url' => $url];
            }
        }

        return $out;
    }

    /** Ubah *kata* menjadi kata berwarna aksen pada judul (teks lain di-escape). */
    public static function accent(?string $title): string
    {
        $safe = e((string) $title);

        return preg_replace('/\*(.+?)\*/u', '<span class="accent">$1</span>', $safe) ?? $safe;
    }

    /** Navigasi utama: hanya halaman yang benar-benar ada (R-24). */
    public static function nav(): array
    {
        return [
            ['label' => __('Beranda'), 'route' => 'home'],
            ['label' => __('Tentang'), 'route' => 'about'],
            ['label' => __('Layanan'), 'route' => 'services'],
            ['label' => __('Portofolio'), 'route' => 'portfolio.index'],
            ['label' => __('Kontak'), 'route' => 'contact'],
        ];
    }
}
