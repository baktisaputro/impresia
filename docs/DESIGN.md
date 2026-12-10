# DESIGN — Sistem desain Impresia

Tata letak mengikuti `docs/reference/design-reference.jpg`. **Warna memakai brand logo Impresia: oranye, biru, putih** (seperti header company profile). Hijau lime pada referensi **tidak dipakai**; aksen lime diganti oranye, section hitam diganti biru.

## Warna

Kode warna masih perkiraan dari company profile; ganti dengan nilai dari file logo asli setelah tersedia (cukup ubah token di `resources/css/app.css`).

| Token | Hex | Pemakaian |
| --- | --- | --- |
| `--color-brand-blue` | `#0047AB` | Warna utama: tombol utama, menu aktif, label section, latar section portofolio/CTA |
| `--color-brand-blue-dark` | `#00337A` | Hover tombol biru, latar footer |
| `--color-brand-orange` | `#F26B1D` | Aksen: kata sorot di judul, ikon, bar progres, titik label, hover |
| `--color-white` | `#FFFFFF` | Latar utama, teks di atas biru/foto |
| `--color-surface` | `#F4F5F7` | Kartu fitur |
| `--color-ink` | `#0B0B0F` | Teks utama, overlay hero (opacity 40–60%) |
| `--color-muted` | `#6B7280` | Teks sekunder |

Contoh Tailwind 4 di `resources/css/app.css`:

```css
@import "tailwindcss";

@theme {
  --color-brand-blue: #0047AB;
  --color-brand-blue-dark: #00337A;
  --color-brand-orange: #F26B1D;
  --color-surface: #F4F5F7;
  --color-ink: #0B0B0F;
  --font-display: "Poppins", ui-sans-serif, system-ui, sans-serif;
  --font-sans: "Inter", ui-sans-serif, system-ui, sans-serif;
  --radius-card: 1.5rem;
}
```

## Tipografi

- Judul: Poppins 600–700. Hero sangat besar: `clamp(3.5rem, 10vw, 9rem)`, line-height 0.9, tracking rapat.
- Teks: Inter 400/500, 16–18 px.
- Judul dua warna: sebagian kata diberi `text-brand-orange` (contoh: "Kami mengubah ide menjadi **cerita visual**.").

## Pola komponen (dari referensi)

| Komponen | Spesifikasi |
| --- | --- |
| Hero | Kartu membulat (radius 24 px) penuh lebar dengan foto/video + overlay gelap; judul kiri bawah; tagline 2 baris (baris 2 opacity 70%); tombol putih pil + tombol outline play |
| Navbar | Di dalam hero; logo kiri, menu tengah dalam pil; item aktif = pil oranye/ biru dengan teks putih; tombol "Get in Touch" putih + ikon panah bulat |
| Kartu statistik | Glass: `bg-white/10 backdrop-blur border border-white/20`, angka besar, ikon kecil oranye |
| Kartu showreel | Thumbnail kecil di kanan bawah hero, tombol play putih bulat |
| Label section | Pil kecil abu/putih dengan titik oranye: `• Tentang Impresia` |
| Kartu fitur | `bg-surface rounded-2xl p-6`, ikon garis (Lucide/Heroicons outline), judul 600, deskripsi muted |
| Tombol | Pil; utama biru teks putih, sekunder putih/outline; ikon panah dalam lingkaran di kanan |
| Section portofolio | Kartu besar latar **biru brand**; teks kiri; kartu video kanan dengan judul, keterangan, durasi; navigasi slider vertikal (titik) + tombol panah oranye |
| Bar progres | Track `bg-white/20` (di biru) atau `bg-gray-200`; isi oranye; label persen + tahap |
| Why Choose Us | Kolase asimetris 3 foto, teks kanan, badge kepercayaan dengan ikon bintang dalam lingkaran gelap |

## Layout & responsif

- Container maks 1280 px, padding 16 px (mobile) / 24 px (desktop). Jarak antar section 96–128 px desktop, 64 px mobile.
- Breakpoint Tailwind default (sm 640, md 768, lg 1024, xl 1280).
- Mobile: hero video → poster; kartu statistik pindah di bawah judul; menu → drawer (Alpine).

## Gerak

- Fade/slide-up saat masuk viewport (IntersectionObserver + Alpine), hitung naik angka statistik, zoom halus pada hover kartu.
- Semua animasi dimatikan bila `prefers-reduced-motion: reduce`.

## Aksesibilitas

- Kontras teks putih di atas biru `#0047AB` lolos AA. Teks oranye di atas putih **hanya untuk judul besar** (≥ 24 px); jangan untuk teks kecil.
- Fokus terlihat (ring oranye), semua ikon tombol punya `aria-label`.
