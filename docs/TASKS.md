# TASKS — Rencana pengerjaan

Kerjakan berurutan. Centang `[x]` saat selesai dan commit per tugas (pesan commit dalam bahasa Inggris, singkat). Spesifikasi detail ada di `docs/PRD.md`.

## Fase 0 — Setup

- [x] `composer install`, `npm install`, `.env`, `key:generate`, SQLite dev.
- [x] `php artisan filament:install --panels` (panel id `admin`, path `/admin`), warna primer panel = biru brand, logo dari Settings (fallback placeholder).
- [x] Locale `id`, timezone `Asia/Jakarta` di `config/app.php`.
- [x] Buat `public/images/logo-placeholder.svg` (teks "IMPRESIA" biru + aksen oranye) dan favicon sementara.
- [x] Pasang Tailwind 4 theme token sesuai `docs/DESIGN.md` di `resources/css/app.css`; Alpine (slider scroll-snap + `<dialog>` menggantikan Swiper/GLightbox), font Poppins/Inter self-hosted via @fontsource.

## Fase 1 — Data & domain

- [x] Migrasi + model + factory untuk semua tabel di PRD §5 (`media`, `pages`, `sections`, `section_items`, `categories`, `projects`, `project_media`, `project_progress`, `progress_updates`, `services`, `clients`, `testimonials`, `messages`, `settings`; tambah `role` di `users`).
- [x] Trait `HasVisibility` (scope `visible()`), `Sortable` (scope `ordered()`), enum `ProjectStatus` (draft, ongoing, completed), `ProgressStage`, `MediaType`, `UserRole`, `MessageStatus`.
- [x] Service `SettingsRepository` (cache, helper `setting('contact.whatsapp')`).
- [x] Service `MediaService`: simpan upload, validasi MIME, buat varian WebP 400/800/1600 via job antrian, parse URL YouTube/Vimeo → embed URL + thumbnail.
- [x] Sanitasi SVG (tolak `<script>`, event handler) dan rich text (purifier) saat simpan.
- [x] Seeder: admin dari `.env`, pages + sections default, konten dari `docs/CONTENT.md`, kategori, layanan, klien, 10 proyek pengalaman (status completed, tanpa media), 2 proyek ongoing contoh.
- [x] Tes unit untuk scope, MediaService (parse embed), sanitasi.

## Fase 2 — Situs publik

- [x] Layout: navbar pil, footer, tombol WhatsApp mengambang, meta SEO + Open Graph, schema.org `Organization`.
- [x] Komponen Blade: `x-media` (img srcset / video / embed), `x-section-label`, `x-button`, `x-progress-bar`, `x-project-card`, `x-stat-card`. (Tombol jadi `x-buttons`, kartu statistik menyatu di `home/hero`.)
- [x] Home: 10 section sesuai PRD §3, urutan & visibilitas dari DB.
- [x] About, Services, Portfolio (grid + filter kategori/status via query string, tanpa SPA), detail proyek `/portfolio/{slug}` (galeri, linimasa progres, proyek terkait, `VideoObject`).
- [x] Contact: form + validasi + honeypot + rate limit (5/jam/IP) + Turnstile opsional, simpan ke `messages`, kirim email notifikasi via queue.
- [x] Halaman Kebijakan Privasi, 404, 500 bermerek.
- [x] `sitemap.xml` (route sendiri, cache) dan `robots.txt`.
- [x] Cache halaman publik; invalidasi otomatis saat model konten disimpan (observer).
- [x] Animasi scroll ringan, `prefers-reduced-motion`, video hero hanya di layar ≥ 768 px.
- [x] Feature test: semua halaman 200, item `is_visible=false` tidak tampil, proyek draft 404, form kontak tersimpan.

## Fase 3 — Panel admin (Filament)

- [x] Peran & policy: `super_admin` semua; `editor` tanpa Users, Settings, Activity Log.
- [x] Rate limit login (5 / 15 menit), 2FA opsional untuk super_admin (fitur MFA Filament).
- [x] Dashboard widgets: statistik, tabel proyek berjalan, pesan terbaru, aksi cepat.
- [x] Resource **Media** (pustaka): multi-upload, grid thumbnail, filter tipe, alt wajib untuk gambar, cegah hapus bila dipakai.
- [x] Field kustom **MediaPicker** (pilih dari pustaka / unggah baru / tempel URL YouTube-Vimeo), dipakai di semua resource.
- [x] Resource **Pages** → kelola **Sections** (form per `key`, repeater `section_items`, toggle visible, reorder).
- [x] Resource **Projects**: tab Info, Media (cover, video utama, galeri urut), Progres (persen, tahap, tanggal, hide_client/hide_percent, show_on_home), Pembaruan Progres (relation manager), SEO. Aksi "Tandai Selesai". Kolom toggle visible/featured di tabel, reorder.
- [x] Resource **Categories**, **Services**, **Clients**, **Testimonials** (reorder + toggle).
- [x] Resource **Messages**: inbox, status, catatan, ekspor CSV, badge jumlah baru di navigasi.
- [x] Halaman **Pengaturan Situs** (identitas, kontak, sosial, SEO, analytics, maintenance).
- [x] Resource **Users** & **Activity Log** (super_admin).
- [x] Tombol "Pratinjau" yang membuka halaman publik terkait.
- [x] Feature test: editor tidak bisa akses Users/Settings; CRUD proyek; toggle visible tercermin di publik.

## Fase 4 — QA & siap deploy

- [x] Lighthouse mobile ≥ 85 di Home, Portfolio, detail proyek; perbaiki LCP/CLS.
  Diukur 10 Des 2026 (Lighthouse 12, mobile): produksi Beranda, Portofolio, Layanan, Kontak = Performa 100, Aksesibilitas 100, Praktik Terbaik 100, SEO 100 (Beranda LCP 1,1 dtk, CLS 0,019, TBT 40 md, setelah blur kartu statistik dihapus; sebelumnya 59). Detail proyek diukur di server lokal (belum ada proyek tayang di produksi): 94/100/100/100, tanpa gzip/cache lokal.
- [x] Uji responsif 360, 768, 1024, 1440 px.
  Produksi, 7 halaman × 4 lebar: tidak ada overflow horizontal, tidak ada target sentuh < 44 px, tanpa error console.
- [x] Cek keamanan: upload file `.php` disamarkan ditolak, `storage` tidak mengeksekusi PHP (`.htaccess`), header keamanan.
- [x] `public/.htaccess` + `storage/app/public/.htaccess` siap cPanel.
- [x] Command `php artisan impresia:install` (migrate, seed admin, storage:link, cache) untuk server.
- [x] Lengkapi `docs/DEPLOYMENT.md` dengan langkah aktual dan `.cpanel.yml`.
- [x] Panduan admin singkat `docs/ADMIN-GUIDE.md` (bahasa Indonesia, untuk pengguna non-teknis).
