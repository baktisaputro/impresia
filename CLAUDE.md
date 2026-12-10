# CLAUDE.md — Instruksi untuk agent

Repo ini adalah website portofolio **CV Impresia Adiyatama Mandiri** (produksi video, film, konten medsos). Kerangka Laravel sudah ada; fitur belum dibangun. Tugas agent: bangun aplikasinya sesuai spesifikasi.

## Baca dulu (urutan)

1. `docs/PRD.md` — kebutuhan produk lengkap (sumber kebenaran).
2. `docs/TASKS.md` — urutan pengerjaan per fase dengan checklist. Kerjakan berurutan, centang `[x]` saat selesai, commit per tugas.
3. `docs/DESIGN.md` + `docs/reference/design-reference.jpg` — sistem desain dan referensi visual. Keputusan yang menyesuaikannya ada di `docs/DECISIONS.md`.
4. `docs/CONTENT.md` — konten awal untuk seeder.
5. `docs/DEPLOYMENT.md` — batasan dan cara deploy ke cPanel.

## Stack (versi terkunci di composer.json / package.json)

- PHP ^8.3, **Laravel 13**, **Filament 5** (panel admin di `/admin`)
- Blade + **Tailwind CSS 4** (via `@tailwindcss/vite`) + Alpine.js. Slider = CSS scroll-snap, lightbox = `<dialog>` bawaan (tanpa Swiper/GLightbox, lihat `docs/DECISIONS.md`)
- `intervention/image-laravel` (resize/WebP), `spatie/laravel-activitylog` (log aktivitas), `mews/purifier` (sanitasi rich text)
- DB: SQLite untuk dev, MySQL/MariaDB di produksi. Kode harus jalan di keduanya (hindari fitur khusus satu DB).

Ikuti dokumentasi versi yang terpasang (Laravel 13, Filament 5) — jangan pakai API Filament 3/4 yang sudah berubah. Cek `vendor/` bila ragu.

## Setup lokal

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan filament:install --panels   # sekali saja, panel id: admin
php artisan migrate --seed
php artisan storage:link
npm run dev   # atau npm run build
php artisan serve
```

Login admin awal dibuat oleh seeder dari `.env` (`ADMIN_EMAIL`, `ADMIN_PASSWORD`). Jangan hardcode kredensial.

## Aturan wajib

- **Bahasa:** UI publik dan admin dalam Bahasa Indonesia. String UI lewat `lang/id/*.php` / `__()` agar bahasa Inggris bisa ditambah nanti.
- **Semua konten dari database**, bukan hardcode di Blade. Blade hanya layout + fallback aman bila data kosong.
- **Tampil/Sembunyi & urutan:** setiap model konten punya `is_visible` dan `sort_order`; query publik selalu lewat scope `visible()` dan `ordered()`.
- **Slot media:** gambar, video unggahan, atau embed YouTube/Vimeo, lewat satu model `Media` dan satu komponen Blade `<x-media :media="..."/>`.
- **NIB, NPWP, dan legalitas TIDAK boleh ditampilkan** di situs publik, dan jangan dibuat field-nya.
- **Logo:** hasil trace dari company profile ada di `public/images/brand/` (lihat bagian Logo di `docs/DESIGN.md`). Logo dan favicon bisa diganti dari Pengaturan Situs.
- **Warna brand:** oranye, biru, putih (lihat `docs/DESIGN.md`). Jangan pakai hijau lime dari referensi.
- **Kompatibel cPanel:** tidak ada Node di server, tidak ada daemon/supervisor, tidak ada ffmpeg. Queue = driver `database` + scheduler cron. Lihat `docs/DEPLOYMENT.md`.
- **Keamanan:** validasi MIME dari isi file, sanitasi rich text & SVG, rate limit login dan form kontak, policy per peran (`super_admin`, `editor`).
- **Tes:** tulis Feature test untuk halaman publik (200, konten tersembunyi tidak tampil), form kontak, dan otorisasi admin. `php artisan test` harus hijau sebelum commit.
- **Gaya kode:** `vendor/bin/pint` sebelum commit.
- Jangan commit `.env`, `vendor/`, `node_modules/`, file upload di `storage/app/public`.
