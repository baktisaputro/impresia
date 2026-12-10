# DECISIONS — Keputusan desain & teknis

Catatan alasan satu baris untuk setiap keputusan besar (aturan antislop R-31). Tambahkan baris baru bila ada keputusan baru.

## Design Read

Situs portofolio rumah produksi video untuk calon klien instansi pemerintah dan swasta, gaya sinematik mengikuti `docs/reference/design-reference.jpg` dengan warna brand Impresia. Dial: **ENERGY 2 / RHYTHM 3 / MOTION 2**.

- ENERGY 2: karya video harus terasa hidup, tetapi pembeli utama adalah instansi yang butuh kesan rapi dan terpercaya.
- RHYTHM 3: referensi sengaja berganti komposisi tiap section (kartu hero, split media bertumpuk, pita biru, kolase asimetris).
- MOTION 2: muncul saat masuk layar, angka naik, zoom halus saat hover; semua mati bila `prefers-reduced-motion`.

## Keputusan owner (2026-12-10)

| Topik | Keputusan |
| --- | --- |
| Statistik Home | Hanya "10+ Tahun Pengalaman" dan "10+ Proyek" (didukung company profile dan 10 proyek di daftar pengalaman). "100% Komitmen Kualitas" tidak dipakai karena bukan data terukur. |
| Pola dari referensi | Panah hanya di CTA utama; bentuk pil hanya untuk tombol; label section tanpa pil/titik; ikon digambar khusus (bukan Lucide). |
| Bahasa | Judul hero "Creative Visuals" dan tagline "Capture. Create. Inspire." tetap Inggris sebagai ciri brand; semua tombol dan teks lain Bahasa Indonesia ("Hubungi Kami", bukan "Get in Touch"). |
| Tanda pisah panjang | Tidak dipakai di teks situs; diganti koma atau titik. |

## Visual

| Keputusan | Alasan |
| --- | --- |
| Biru `#003399` utama, oranye `#FF6600` aksen, putih latar | Warna persis dari piksel logo Impresia (DESIGN.md). Teks sorot di putih memakai `#FD6000` agar lolos 3:1. |
| Oranye teks kecil = `#C2510F`, oranye di atas biru = `#FFB37A` | Oranye brand hanya 3.05:1 di putih dan 2.77:1 di biru; varian ini lolos AA (4.69 dan 4.81). |
| Tema terang tetap, tanpa toggle gelap | Putih adalah salah satu dari tiga warna brand; momen gelap sudah ada di hero dan pita portofolio biru. |
| Poppins 600/700 untuk judul | Sans geometris tebal yang dekat dengan referensi; cocok untuk judul hero besar. |
| Inter 400/500/600 untuk isi | Tetap terbaca di ukuran 16 px di layar ponsel; satu keluarga juga dipakai panel admin. |
| Font self-hosted, subset latin | Tanpa permintaan ke CDN pihak ketiga, dan file lebih kecil untuk 4G. |
| Motif identitas: sudut jendela bidik kamera (oranye) hanya pada tanda label section | Bahasa visual operator kamera. Siku di dalam bingkai media/kartu membulat dihapus (10 Des 2026, masukan owner): siku tajam bertabrakan dengan sudut membulat. |
| Kartu radius 24 px, tombol pil | Radius besar untuk bingkai media seperti referensi; pil hanya penanda "ini tombol". |
| Glass hanya di kartu statistik hero | Satu-satunya tempat teks duduk di atas foto selain judul; dosis 1 elemen (R-10). |
| Fokus: garis biru 3 px di latar terang, putih di latar biru/gelap | Oranye tidak mencapai 3:1 di biru; biru 8.44:1 di putih. |

## Teknis

| Keputusan | Alasan |
| --- | --- |
| Slider portofolio = CSS scroll-snap + Alpine, bukan Swiper | Menghemat sekitar 40 KB JS; geser sentuh bawaan browser. |
| Lightbox video = `<dialog>` bawaan + Alpine, bukan GLightbox | Escape dan fokus ditangani browser; tanpa CSS/JS tambahan. |
| Halaman publik di-cache sebagai HTML, versi cache naik saat konten disimpan | Shared hosting: render Blade + query cukup sekali per perubahan konten. |
| Queue `database` dijalankan cron `schedule:run` (`queue:work --stop-when-empty`) | cPanel tidak punya supervisor/daemon. |
| Panel admin: font dan avatar lokal | Bawaan Filament memanggil fonts.bunny.net dan ui-avatars.com (pihak ketiga). |
