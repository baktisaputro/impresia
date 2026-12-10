# Impresia — Website Portofolio

Website portofolio dan panel admin untuk **CV Impresia Adiyatama Mandiri**, perusahaan produksi video, film, dan konten media sosial di Bantul, DI Yogyakarta.

- **Publik:** Home, About, Services, Portfolio (termasuk proyek berjalan + progres), Contact.
- **Admin (`/admin`):** kelola teks, foto/video tiap section, pustaka media, portofolio, progres proyek, layanan, klien, testimoni, pesan masuk, pengaturan situs; tampil/sembunyi dan urutan untuk semua konten.

## Stack

Laravel 13 · Filament 5 · Tailwind CSS 4 · Alpine.js · MySQL/MariaDB · hosting cPanel.

## Status

Kerangka Laravel + dependensi sudah disiapkan. Fitur dibangun mengikuti [`docs/TASKS.md`](docs/TASKS.md).

## Dokumen

| File | Isi |
| --- | --- |
| [CLAUDE.md](CLAUDE.md) | Instruksi untuk agent coding |
| [docs/PRD.md](docs/PRD.md) | Kebutuhan produk |
| [docs/TASKS.md](docs/TASKS.md) | Rencana pengerjaan per fase |
| [docs/DESIGN.md](docs/DESIGN.md) | Sistem desain (warna brand oranye, biru, putih) |
| [docs/CONTENT.md](docs/CONTENT.md) | Konten awal untuk seeder |
| [docs/DEPLOYMENT.md](docs/DEPLOYMENT.md) | Deploy ke cPanel |

## Mulai cepat

```bash
composer install && npm install
cp .env.example .env && php artisan key:generate
touch database/database.sqlite
php artisan filament:install --panels
php artisan migrate --seed && php artisan storage:link
npm run dev & php artisan serve
```
