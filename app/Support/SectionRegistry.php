<?php

namespace App\Support;

/**
 * Daftar section tetap per halaman. Satu sumber untuk seeder, form admin, dan view publik.
 * fields = kolom section yang bisa diubah; items = label repeater (null bila tanpa item); item_fields = kolom item.
 */
class SectionRegistry
{
    /** @return array<string, array{title: string, sections: array<string, array<string, mixed>>}> */
    public static function pages(): array
    {
        return [
            'home' => ['title' => 'Beranda', 'sections' => [
                'hero' => ['label' => 'Hero', 'fields' => ['title', 'subtitle', 'body', 'buttons', 'media'],
                    'help' => 'Judul besar, tagline 2 baris (baris per enter), latar foto atau video. Di ponsel hanya poster yang tampil.'],
                'stats' => ['label' => 'Kartu statistik', 'fields' => [], 'items' => 'Statistik', 'item_fields' => ['value', 'title', 'icon'],
                    'help' => 'Hanya angka yang punya sumber nyata.'],
                'showreel' => ['label' => 'Kartu showreel', 'fields' => ['title', 'media'],
                    'help' => 'Video unggahan (wajib poster) atau embed YouTube/Vimeo. Tidak tampil bila media kosong.'],
                'about' => ['label' => 'Tentang singkat', 'fields' => ['title', 'body', 'buttons', 'media'], 'items' => 'Keunggulan',
                    'item_fields' => ['title', 'description', 'icon', 'media'],
                    'help' => 'Bungkus kata yang diberi warna aksen dengan *bintang*. Item dengan media = foto bertumpuk; tanpa media = kartu keunggulan.'],
                'ongoing' => ['label' => 'Proyek berjalan', 'fields' => ['title', 'subtitle'],
                    'help' => 'Menampilkan proyek berstatus "Sedang Berjalan" yang dicentang "Tampil di Beranda".'],
                'featured' => ['label' => 'Portofolio unggulan', 'fields' => ['title', 'subtitle', 'buttons'],
                    'help' => 'Menampilkan proyek yang ditandai "Unggulan".'],
                'services' => ['label' => 'Layanan', 'fields' => ['title', 'subtitle', 'buttons']],
                'why' => ['label' => 'Mengapa memilih kami', 'fields' => ['title', 'body'], 'items' => 'Poin kepercayaan / foto kolase',
                    'item_fields' => ['title', 'description', 'icon', 'media'],
                    'help' => 'Item dengan media masuk kolase foto; item tanpa media menjadi poin kepercayaan.'],
                'clients' => ['label' => 'Logo klien', 'fields' => ['title'],
                    'help' => 'Menampilkan klien yang terlihat. Klien tanpa logo tampil sebagai nama.'],
                'testimonials' => ['label' => 'Testimoni', 'fields' => ['title'],
                    'help' => 'Tidak tampil sampai ada testimoni nyata yang diizinkan klien.'],
                'cta' => ['label' => 'Ajakan penutup', 'fields' => ['title', 'subtitle', 'buttons', 'media']],
            ]],
            'about' => ['title' => 'Tentang', 'sections' => [
                'hero' => ['label' => 'Hero', 'fields' => ['title', 'subtitle', 'media']],
                'story' => ['label' => 'Tentang Kami', 'fields' => ['title', 'body', 'media']],
                'vision' => ['label' => 'Visi', 'fields' => ['title', 'body']],
                'mission' => ['label' => 'Misi', 'fields' => ['title'], 'items' => 'Misi', 'item_fields' => ['title', 'description']],
                'values' => ['label' => 'Nilai perusahaan', 'fields' => ['title', 'body'], 'items' => 'Nilai', 'item_fields' => ['title', 'icon']],
                'team' => ['label' => 'Struktur organisasi', 'fields' => ['title', 'subtitle'], 'items' => 'Jabatan',
                    'item_fields' => ['title', 'description', 'media'],
                    'help' => 'Judul = jabatan, deskripsi = nama (opsional), media = foto (opsional).'],
                'experience' => ['label' => 'Pengalaman', 'fields' => ['title', 'subtitle'], 'items' => 'Pengalaman',
                    'item_fields' => ['title', 'description', 'value'],
                    'help' => 'Judul = pekerjaan, deskripsi = klien, nilai = tahun.'],
                'cta' => ['label' => 'Ajakan penutup', 'fields' => ['title', 'subtitle', 'buttons']],
            ]],
            'services' => ['title' => 'Layanan', 'sections' => [
                'hero' => ['label' => 'Hero', 'fields' => ['title', 'subtitle', 'media']],
                'list' => ['label' => 'Daftar layanan', 'fields' => ['title'], 'help' => 'Isi layanan diubah di menu Layanan.'],
                'workflow' => ['label' => 'Alur kerja', 'fields' => ['title', 'subtitle'], 'items' => 'Tahap', 'item_fields' => ['title', 'description']],
                'cta' => ['label' => 'Minta penawaran', 'fields' => ['title', 'subtitle', 'buttons']],
            ]],
            'portfolio' => ['title' => 'Portofolio', 'sections' => [
                'hero' => ['label' => 'Hero', 'fields' => ['title', 'subtitle']],
            ]],
            'contact' => ['title' => 'Kontak', 'sections' => [
                'hero' => ['label' => 'Hero', 'fields' => ['title', 'subtitle']],
                'form' => ['label' => 'Formulir', 'fields' => ['title', 'subtitle'], 'help' => 'Pesan masuk tersimpan di menu Pesan Masuk.'],
                'info' => ['label' => 'Info kontak', 'fields' => ['title'], 'help' => 'Alamat, email, telepon, jam, dan peta diubah di Pengaturan Situs.'],
            ]],
            'privacy' => ['title' => 'Kebijakan Privasi', 'sections' => [
                'content' => ['label' => 'Isi kebijakan', 'fields' => ['title', 'body']],
            ]],
        ];
    }

    /** @return array<string, mixed>|null */
    public static function definition(string $page, string $key): ?array
    {
        return self::pages()[$page]['sections'][$key] ?? null;
    }

    /** Ikon yang tersedia untuk item (digambar khusus di resources/views/components/glyph.blade.php). */
    public static function icons(): array
    {
        return [
            'camera' => 'Kamera',
            'clapper' => 'Papan klap',
            'film' => 'Rol film',
            'drone' => 'Drone',
            'mic' => 'Mikrofon',
            'timeline' => 'Timeline editing',
            'calendar' => 'Kalender / tepat waktu',
            'handshake' => 'Kemitraan',
            'idea' => 'Ide',
            'chat' => 'Konsultasi',
            'quality' => 'Kualitas (lensa)',
            'people' => 'Tim',
            'play' => 'Putar',
            'trophy' => 'Pengalaman',
            'phone-social' => 'Konten media sosial',
            'book' => 'Edukasi',
        ];
    }
}
