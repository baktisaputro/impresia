# DEPLOYMENT — cPanel

Domain dan hosting disiapkan **setelah** repo awal selesai dibangun. Dokumen ini adalah rencana; agent melengkapinya di Fase 4.

## Syarat hosting

- PHP **8.3+** (MultiPHP Manager) dengan ekstensi: bcmath, ctype, curl, dom, fileinfo, gd atau imagick, intl, mbstring, openssl, pdo_mysql, tokenizer, xml, zip.
- MySQL 8 / MariaDB 10.6+.
- Disk ≥ 10 GB bila video diunggah langsung; ≥ 3 GB bila video di YouTube/Vimeo.
- SSH + Composer (sangat disarankan), Cron Jobs, AutoSSL.
- MultiPHP INI: `upload_max_filesize = 128M`, `post_max_size = 128M`, `memory_limit = 256M`, `max_execution_time = 120`.

## Batasan yang membentuk kode

| Batasan | Konsekuensi |
| --- | --- |
| Tidak ada Node di server | `npm run build` di lokal/CI; `public/build` di-deploy |
| Tidak ada supervisor/daemon | Queue driver `database`; scheduler menjalankan `queue:work --stop-when-empty --max-time=50` tiap menit |
| Tidak ada ffmpeg | Tidak ada transcoding video; poster video diunggah manual |
| Shared CPU/RAM | Resize gambar di queue, satu per job |

## Langkah deploy (rencana)

1. Buat database + user MySQL di cPanel.
2. Clone repo via **Git Version Control** cPanel (atau upload) ke `~/impresia` — di luar `public_html`.
3. Arahkan document root domain ke `~/impresia/public`. Bila tidak bisa (domain utama), symlink: `public_html` → `~/impresia/public`.
4. Lewat SSH:

```bash
cd ~/impresia
composer install --no-dev --optimize-autoloader
cp .env.example .env   # isi APP_ENV=production, APP_DEBUG=false, APP_URL, DB_*, MAIL_*, ADMIN_*
php artisan key:generate
php artisan impresia:install   # migrate --force, seed admin, storage:link, config/route/view cache
```

5. Aset: build di lokal (`npm ci && npm run build`) lalu upload `public/build`, atau biarkan GitHub Actions membangun dan deploy.
6. Cron Jobs cPanel (tiap menit):

```bash
cd ~/impresia && php artisan schedule:run >> /dev/null 2>&1
```

7. Email: buat akun email di cPanel, isi `MAIL_MAILER=smtp`, `MAIL_HOST`, `MAIL_PORT=465`, `MAIL_ENCRYPTION=ssl`.
8. Backup harian lewat cPanel Backup/JetBackup (database + `storage/app/public`).

## Update berikutnya

```bash
cd ~/impresia && git pull && composer install --no-dev -o && php artisan migrate --force && php artisan optimize
```

## Keamanan

- `.env` di luar web root (otomatis bila document root = `public`).
- `storage/app/public/.htaccess` menolak eksekusi skrip.
- `APP_DEBUG=false` di produksi.
