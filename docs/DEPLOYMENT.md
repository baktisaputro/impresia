# DEPLOYMENT — cPanel (cvimpresia.com)

Situs berjalan di akun cPanel bersama (shared hosting, server LiteSpeed). Akun ini juga melayani situs lain
(pesantrenriyadhulquran.com sebagai domain utama, royalharamain.com). **Deploy hanya menyentuh** `~/impresia`,
`~/impresia-deploy`, database `pesm4254_impresia`, dan docroot `~/public_html/cvimpresia`.

## Tata letak di server

| Lokasi | Isi |
| --- | --- |
| `~/impresia` | Aplikasi Laravel (kode, `vendor/`, `.env`, `storage/`). Di luar web root. |
| `~/public_html/cvimpresia` | Docroot addon domain. Berisi salinan `public/`, `index.php` yang menunjuk ke `~/impresia`, dan tautan `storage` ke `~/impresia/storage/app/public`. Berkas milik cPanel (`.well-known`, `.user.ini`, `php.ini`, blok cPanel di `.htaccess`) dipertahankan. |
| `~/impresia-deploy` | Rilis yang diunggah dan log tiap deploy (`run-<rev>.log`). |

- PHP **ea-php84** khusus vhost cvimpresia.com (situs lain tetap memakai versinya sendiri).
- Batas PHP (`upload_max_filesize=128M`, `post_max_size=128M`, `memory_limit=256M`, `max_execution_time=120`) lewat `php_value` di `.htaccess` (blok `lsapi_module`), karena akun ini tidak punya fitur MultiPHP INI Editor.
- PHP hosting menonaktifkan `symlink()` dan `exec()`. Tautan `public/storage` dibuat oleh `deploy/remote-run.sh` dengan `ln -s`.
- Database MariaDB 11.4: `pesm4254_impresia` (user bernama sama).

## Batasan hosting dan dampaknya ke kode

| Batasan | Konsekuensi |
| --- | --- |
| Tidak ada SSH dan Node | Rilis dibangun di mesin pengembang (`deploy/build.sh`: aset Vite + vendor produksi), diunggah lewat API cPanel, dipasang oleh cron sekali-jalan. |
| Tidak ada daemon/supervisor | Queue driver `database`. Cron tiap menit menjalankan `schedule:run`, yang menjalankan `queue:work --stop-when-empty --max-time=50`. |
| Tidak ada ffmpeg | Tidak ada transcoding video; poster video diunggah manual. |
| CPU/RAM terbatas | Resize gambar ke WebP 400/800/1600 di antrean, satu gambar per job. |

## Kredensial (di mesin pengembang, di luar repo)

`~/.config/impresia/` (izin 700, berkas 600):

- `cpanel.env`: login cPanel, `SITE_DOMAIN`, `SITE_DOCROOT`
- `cp.sh`: helper API cPanel (login sesi; Basic Auth ditolak host ini)
- `deploy.env`: dibuat oleh `setup`. Berisi `DB_*`, `APP_KEY`, dan email + kata sandi super admin awal.

## Perintah

```bash
deploy/cpanel-deploy.sh setup        # sekali: database, PHP 8.4 + INI untuk cvimpresia.com
deploy/cpanel-deploy.sh              # deploy: hanya dari main yang bersih & sama dengan origin/main
deploy/cpanel-deploy.sh cron-queue   # sekali: cron tiap menit untuk antrean & scheduler
deploy/cpanel-deploy.sh mail-setup   # sekali: akun noreply@ + SMTP lokal + email uji
```

Urutan deploy (`deploy/remote-run.sh` di server):

1. Cek PHP CLI 8.3+ dan ekstensi wajib.
2. Ekstrak rilis.
3. `artisan down --render=errors::503`, sehingga pengunjung melihat halaman perawatan bermerek.
4. Salin kode ke `~/impresia`. `.env` dan `storage/` dipertahankan.
5. `php artisan impresia:install`: migrate, konten awal (hanya yang belum ada, tidak menimpa suntingan admin), super admin pertama, `storage:link`, cache.
6. Salin `public/` ke docroot. `index.php` diarahkan ke `~/impresia`, dan blok cPanel di `.htaccess` dipertahankan.
7. `artisan up`.

Instalasi pertama juga memasang `.env` produksi dan membuat super admin dari `deploy.env`. Kata sandi dikirim lewat
berkas sementara yang dihapus setelah dibaca.

## Email

PHP hosting menonaktifkan `mail()` dan `proc_open`, jadi `sendmail` tidak bisa dipakai. Email dikirim lewat SMTP exim di
server yang sama: akun `noreply@cvimpresia.com`, `MAIL_HOST=localhost`, `MAIL_PORT=587`. Verifikasi nama sertifikat
dimatikan (`MAIL_VERIFY_PEER=false`) karena sertifikat exim atas nama hostname server dan koneksinya tidak keluar dari server.
`deploy/cpanel-deploy.sh mail-setup` membuat akun itu, mengisi `.env` produksi, lalu mengirim email uji ke akun itu sendiri.

Notifikasi pesan masuk dikirim ke email di Pengaturan Situs (atau `CONTACT_NOTIFY_EMAIL`).

## Scheduler tanpa proses anak

`proc_open`/`exec` juga dinonaktifkan, sehingga `routes/console.php` memakai `Schedule::call` + `Artisan::call`
(di proses yang sama) untuk antrean dan perawatan berkala. Jangan memakai `Schedule::command` atau `runInBackground`.

## Keamanan

- `.env` dan kode di luar web root. Docroot hanya berisi aset publik dan `index.php`.
- `storage/app/public/.htaccess` menolak eksekusi skrip, dan berkas unggahan diperiksa MIME dari isinya. PHP yang menyamar sebagai `.jpg` ditolak (ada tesnya).
- `public/.htaccess` memaksa HTTPS dan menolak berkas tersembunyi (`.env`, `.git`).
- Middleware `SecurityHeaders` memasang `nosniff`, `SAMEORIGIN`, `Referrer-Policy`, `Permissions-Policy`, dan HSTS di produksi.
- `APP_DEBUG=false`, log harian dengan level `warning`.

## Backup

Gunakan Backup / JetBackup di cPanel: database `pesm4254_impresia` dan folder `~/impresia/storage/app/public`
(berkas media). Kode bisa dibangun ulang dari repo.

## Alternatif: Git Version Control cPanel

`.cpanel.yml` di repo hanya berguna bila hosting kelak punya Composer di server. Hosting saat ini memakai skrip di atas.
