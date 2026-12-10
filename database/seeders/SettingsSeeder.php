<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

/**
 * Pengaturan situs dari docs/CONTENT.md. Hanya mengisi kunci yang belum ada (tidak menimpa suntingan admin).
 * Jam operasional dan media sosial sengaja kosong: belum dikonfirmasi klien, jadi tidak ditampilkan.
 */
class SettingsSeeder extends Seeder
{
    public const DEFAULTS = [
        'site.name' => 'Impresia',
        'site.legal_name' => 'CV Impresia Adiyatama Mandiri',
        'site.tagline' => 'Produksi Video, Film, dan Konten Media Sosial',
        'site.logo' => null,
        'site.logo_dark' => null,
        'site.favicon' => null,
        'contact.address' => 'Mangir Lor RT 03, Sendangsari, Pajangan, Bantul, D.I. Yogyakarta 55751',
        'contact.email' => 'impresiaadiyatamamandiri@gmail.com',
        'contact.phone' => '+62 853-2600-4282',
        'contact.whatsapp' => '6285326004282',
        'contact.whatsapp_message' => 'Halo Impresia, saya ingin konsultasi produksi video.',
        'contact.hours' => null,
        'contact.map_embed' => null,
        'contact.whatsapp_floating' => true,
        'social.instagram' => null,
        'social.youtube' => null,
        'social.tiktok' => null,
        'social.facebook' => null,
        'social.linkedin' => null,
        'seo.default_title' => 'Impresia, Produksi Video, Film, dan Konten Media Sosial',
        'seo.default_description' => 'CV Impresia Adiyatama Mandiri, rumah produksi video, film, dan konten media sosial di Bantul, D.I. Yogyakarta.',
        'seo.og_image' => null,
        'analytics.ga_id' => null,
        'site.maintenance' => false,
    ];

    public function run(): void
    {
        foreach (self::DEFAULTS as $key => $value) {
            Setting::query()->firstOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
