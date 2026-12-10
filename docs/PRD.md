# PRD — Website Portofolio Impresia

Versi: 1.0 · 2026-12-10
Sumber utama (living doc): https://claude.ai/artifact/WTNP9FzCiFJnuvnhMNTe4Y — file ini adalah salinan untuk agent/developer.

## 1. Ringkasan

Website portofolio untuk **CV Impresia Adiyatama Mandiri** (produksi video, film, dan konten media sosial; Mangir Lor, Sendangsari, Pajangan, Bantul, DI Yogyakarta; berdiri Juli 2023). Lima halaman publik (Home, About, Services, Portfolio, Contact) plus **panel admin** sehingga seluruh konten bisa diubah tanpa kode. Di-hosting di **cPanel** (shared hosting).

### Tujuan
1. Menampilkan karya video secara sinematik untuk meyakinkan calon klien instansi dan swasta.
2. Kanal masuk prospek: formulir kontak + tombol WhatsApp.
3. Tim punya kendali penuh atas konten: teks, foto, video latar, portofolio, proyek berjalan + progresnya.
4. Membangun kredibilitas lewat daftar klien dan proyek berjalan yang terlihat aktif.

### Ukuran keberhasilan
- Admin non-teknis bisa menambah satu proyek portofolio lengkap dalam < 10 menit.
- Home termuat < 3 detik di 4G (LCP < 2,5 dtk, Lighthouse mobile ≥ 85).
- Setiap pesan formulir kontak tersimpan di dashboard dan terkirim ke email perusahaan.

## 2. Pengguna

| Pengguna | Kebutuhan utama | Halaman kunci |
| --- | --- | --- |
| Instansi pemerintah | Bukti pengalaman proyek sejenis, daftar klien, kontak resmi | Portfolio, About, Contact |
| Perusahaan swasta / UMKM | Contoh video promosi, iklan, konten medsos; respons cepat | Home, Services, Portfolio, WhatsApp |
| Brand dan kreator | Gaya visual, kualitas sinematik | Home, Portfolio |
| Editor (admin) | Ubah konten, unggah media, perbarui progres | /admin |
| Super Admin | Semua akses + kelola akun & pengaturan | /admin |

## 3. Halaman publik

Setiap section bisa diubah isinya dan **disembunyikan/ditampilkan** dari admin; urutan section Home bisa diatur ulang.

### Global
- Navbar pil: logo, Home, About, Services, Portfolio, Contact, tombol "Get in Touch".
- Footer: logo, alamat, email, telepon, media sosial, hak cipta.
- Tombol WhatsApp mengambang (bisa dimatikan).
- Bahasa Indonesia (bahasa Inggris = fase 2). Siapkan string UI lewat `lang/` agar mudah ditambah.

### Home (urut default)
1. **Hero** — judul besar, tagline, 2 tombol (Lihat Karya, Tonton Showreel). Latar **foto ATAU video** (autoplay, muted, loop, playsinline) + poster; di ponsel tampilkan poster saja.
2. **Kartu statistik** (glass) — angka, label, ikon dari admin.
3. **Kartu showreel** — thumbnail + play → lightbox (video unggahan atau YouTube/Vimeo).
4. **About singkat** — 3 media bertumpuk, judul (sebagian kata berwarna aksen), deskripsi, tombol, avatar klien + angka, 4 kartu keunggulan.
5. **Proyek berjalan** — kartu proyek `ongoing` dengan `show_on_home = true`: bar progres %, tahap, target selesai.
6. **Portofolio unggulan** — slider (latar biru brand) kartu video: judul, keterangan, durasi.
7. **Layanan** — ringkasan + tautan ke Services.
8. **Why Choose Us** — kolase foto, judul, deskripsi, poin kepercayaan.
9. **Logo klien** — marquee.
10. **CTA penutup** — ke Contact/WhatsApp.

### About
- Hero (foto/video), Tentang Kami (3 paragraf), Visi & Misi, Nilai perusahaan, Struktur organisasi (opsional foto & nama tim), Pengalaman/klien (tabel atau linimasa).
- **NIB, NPWP, dan dokumen legalitas TIDAK ditampilkan di situs publik** (dokumen pajak internal). Jangan buat field-nya.

### Services
- Daftar layanan: ikon, media, deskripsi, deliverable.
- Alur kerja (Konsultasi → Pra-produksi → Produksi → Pasca-produksi → Serah terima), bisa diubah.
- Tiap layanan menampilkan portofolio terkait berdasarkan kategori.
- CTA minta penawaran.

### Portfolio
- Grid + filter kategori dan filter status (Selesai / Sedang Berjalan).
- Detail `/portfolio/{slug}`: video utama, judul, klien, tahun, kategori, deskripsi, scope, galeri foto+video, kredit, proyek terkait.
- Proyek berjalan: badge "On Progress", bar progres, linimasa pembaruan.

### Contact
- Form: nama, instansi, email, WhatsApp, jenis layanan, anggaran (opsional), pesan.
- Anti-spam: honeypot + rate limit; Cloudflare Turnstile opsional (key di `.env`).
- Info kontak, jam operasional, media sosial, embed Google Maps.

## 4. Panel admin (`/admin`)

Semua item konten punya: saklar **Tampil/Sembunyi** (`is_visible`), urutan drag-and-drop (`sort_order`), dan pratinjau.

### Autentikasi & akun
- Login email + kata sandi, reset kata sandi via email, 2FA opsional untuk Super Admin.
- Rate limit 5 percobaan / 15 menit; sesi idle 2 jam.
- Peran: `super_admin`, `editor`. Hanya super_admin: kelola user, pengaturan situs, log aktivitas.
- Log aktivitas (siapa, apa, kapan).

### Dashboard
- Statistik: jumlah portofolio, proyek berjalan, pesan baru, total media.
- Tabel proyek berjalan (progres, tenggat terdekat), pesan terbaru, pintasan cepat.

### Konten halaman
- Halaman = kumpulan section tetap. Ubah judul, subjudul, deskripsi (rich text), tombol (label+URL), media.
- **Slot media bisa: Gambar, Video unggahan, atau Embed YouTube/Vimeo**; video wajib poster.
- Item berulang (statistik, keunggulan, misi, alur kerja, tim) sebagai repeater: tambah/ubah/hapus/urut/sembunyi.

### Pustaka media
- Multi-upload drag-and-drop dengan progres.
- Format: JPG, PNG, WebP, SVG (logo saja, disanitasi), MP4 (H.264), WebM. Batas default 10 MB gambar / 100 MB video (configurable).
- Otomatis: kompresi, WebP, thumbnail 400/800/1600 px (via queue).
- Metadata: judul, alt (wajib untuk gambar), caption. Cari/filter, lihat pemakaian, cegah hapus media yang dipakai.

### Portofolio
- CRUD: judul, slug, klien, kategori, tahun, ringkasan, isi, scope, kredit, cover (foto/video), video utama, galeri (urut).
- Status: `draft`, `ongoing`, `completed`; `is_visible`; `is_featured` (slider Home).
- CRUD kategori. SEO per proyek (meta title/description, OG image).

### Proyek berjalan & progres
- Untuk `ongoing`: persen 0–100, tahap (Pra-produksi, Produksi, Pasca-produksi, Review klien, Selesai), mulai, target selesai.
- Log pembaruan: tanggal, persen, catatan, media BTS opsional → linimasa di detail proyek.
- Saklar: `is_visible` (di Portfolio) dan `show_on_home`; opsi `hide_client`, `hide_percent`.
- Aksi "Tandai Selesai" → status `completed`, persen 100.

### Layanan, klien, testimoni
- CRUD masing-masing dengan media, urutan, tampil/sembunyi.

### Pesan masuk
- Inbox: baca, status (`new`, `read`, `followed_up`), catatan internal, hapus, ekspor CSV.
- Notifikasi email untuk pesan baru.

### Pengaturan situs (super_admin)
- Identitas: nama, logo terang & gelap, favicon.
- Kontak: alamat, email, WhatsApp, jam operasional, embed Maps, media sosial.
- SEO global, kode Google Analytics.
- Mode maintenance.

## 5. Model data

Semua tabel konten punya `is_visible` (bool) dan `sort_order` (int) bila relevan.

| Tabel | Kolom utama |
| --- | --- |
| `users` | name, email, password, role, two_factor_secret |
| `activity_logs` | user_id, action, subject_type, subject_id, changes (json) |
| `media` | type (image/video/embed), disk, path, embed_url, poster_id, mime, size, width, height, duration, alt, caption, conversions (json) |
| `pages` | slug, title, meta_title, meta_description, og_image_id |
| `sections` | page_id, key, title, subtitle, body, buttons (json), media_id, settings (json), is_visible, sort_order |
| `section_items` | section_id, title, description, icon, value, media_id, link, is_visible, sort_order |
| `categories` | name, slug, sort_order |
| `projects` | title, slug, client_id, category_id, year, summary, body, scope, credits, cover_media_id, main_media_id, status, is_featured, is_visible, show_on_home, sort_order, meta_title, meta_description, og_image_id, published_at |
| `project_media` | project_id, media_id, sort_order |
| `project_progress` | project_id, percent, stage, started_at, target_at, hide_client, hide_percent |
| `progress_updates` | project_id, date, percent, note, media_id, is_visible |
| `services` | name, slug, icon, summary, body, deliverables (json), media_id, category_id, is_visible, sort_order |
| `clients` | name, logo_media_id, url, is_visible, sort_order |
| `testimonials` | name, position, company, photo_media_id, quote, rating, is_visible, sort_order |
| `messages` | name, company, email, phone, service, budget, body, status, note, ip, user_agent |
| `settings` | key, value (json) |

## 6. Arsitektur & hosting

| Lapisan | Pilihan |
| --- | --- |
| Backend | Laravel (versi di `composer.json`), PHP 8.2+ |
| Admin | Filament (versi di `composer.json`) |
| Frontend publik | Blade + Tailwind CSS + Alpine.js; Swiper (slider), GLightbox (lightbox video) |
| DB | MySQL 8 / MariaDB 10.6 (dev boleh SQLite) |
| Media | Disk `public` (storage/app/public) + Intervention Image |
| Video besar | Embed YouTube/Vimeo (disarankan) |
| Email | SMTP email cPanel |
| Queue | driver `database`, dijalankan cron cPanel `* * * * * php artisan schedule:run` (schedule memanggil `queue:work --stop-when-empty`) |

**Batasan cPanel yang wajib dihormati**
- Tidak ada proses Node di server: aset di-build (`npm run build`) sebelum deploy, `public/build` ikut di-deploy.
- Tidak ada daemon/supervisor: queue lewat cron + `--stop-when-empty`.
- Tidak ada ffmpeg yang dijamin: jangan bergantung pada transcoding video di server. Poster video diunggah manual.
- `upload_max_filesize`/`post_max_size` diatur via MultiPHP INI (≥128M).
- Document root → `public/`; siapkan juga opsi tanpa akses document root (lihat `docs/DEPLOYMENT.md`).

Domain dan hosting disiapkan **setelah** repo awal selesai.

## 7. Desain

Lihat `docs/DESIGN.md` dan `docs/reference/design-reference.jpg`. Ringkas: tata letak mengikuti referensi; **warna = brand logo Impresia: oranye, biru, putih** (tanpa hijau lime).

## 8. Non-fungsional

| Area | Kebutuhan |
| --- | --- |
| Performa | WebP + `srcset`, lazy-load, video hero dimuat setelah load, cache halaman publik (invalidasi saat konten disimpan), video hero ≤ 8 MB |
| Keamanan | HTTPS, CSRF, validasi MIME dari isi file, blok eksekusi PHP di storage, sanitasi rich text & SVG, rate limit login/form, bcrypt, `.env` di luar web root |
| SEO | Meta per halaman/proyek, Open Graph, `sitemap.xml` otomatis, `robots.txt`, slug ramah, schema.org `Organization` & `VideoObject` |
| Aksesibilitas | Alt wajib, kontras, navigasi keyboard, `prefers-reduced-motion` (WCAG 2.1 AA) |
| Browser | Chrome, Safari, Firefox, Edge (2 versi terakhir), iOS Safari, Android Chrome |
| Keandalan | Backup harian (cPanel), halaman 404/500 bermerek, log error |
| Privasi | Halaman Kebijakan Privasi; data form hanya untuk tindak lanjut (UU PDP 27/2022) |

## 9. Ruang lingkup

**Termasuk:** 5 halaman publik + detail proyek + 404 + Kebijakan Privasi; panel admin lengkap; seed konten awal (lihat `docs/CONTENT.md`); panduan deploy cPanel.

**Tidak termasuk (fase 2):** bahasa Inggris, blog, portal klien, pembayaran online, feed Instagram/YouTube otomatis.

## 10. Status keputusan

- Warna: oranye, biru, putih dari logo — **diputuskan**.
- NIB/NPWP: **tidak ditampilkan publik**.
- Logo: **di-trace dari company profile** ke SVG/PNG/ICO (`public/images/brand/`). File vektor resmi masih diminta ke owner; bisa diganti dari admin.
- Domain & hosting: **setelah repo awal dibangun**.
- Terbuka: penyimpanan video (server vs YouTube/Vimeo — dukung keduanya), akun media sosial, jumlah admin, testimoni yang boleh dipublikasikan.
