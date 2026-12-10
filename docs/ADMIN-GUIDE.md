# Panduan Admin Situs Impresia

Panduan singkat untuk mengelola isi situs **cvimpresia.com** tanpa bantuan teknis.

## Masuk

1. Buka **cvimpresia.com/admin**.
2. Masukkan email dan kata sandi. Salah 5 kali berarti harus menunggu 15 menit sebelum mencoba lagi.
3. Ganti kata sandi sementara lewat menu foto profil (pojok kanan atas) → **Profil**. Di halaman yang sama Anda bisa mengaktifkan **verifikasi dua langkah** dengan aplikasi Google Authenticator atau sejenisnya. Ini disarankan untuk super admin. Simpan kode pemulihan di tempat aman.

Sesi otomatis berakhir setelah 2 jam tidak aktif.

## Peran

| Peran | Bisa |
| --- | --- |
| **Super admin** | Semua menu, termasuk Pengguna, Pengaturan Situs, dan Log Aktivitas. |
| **Editor** | Halaman, Portofolio, Layanan, Klien, Testimoni, Kategori, Pustaka Media, Pesan Masuk. |

## Mengunggah foto dan video (Pustaka Media)

- Menu **Pustaka Media** → **Unggah media**. Anda bisa memilih beberapa berkas sekaligus.
- Format yang diterima: gambar JPG, PNG, WebP (maks. 10 MB) dan video MP4, WebM (maks. 100 MB).
- **Teks alternatif wajib** untuk gambar. Tulis isi gambarnya, misalnya "Kru merekam wawancara Kepala Dinas", bukan nama berkas.
- Video panjang sebaiknya diunggah ke YouTube atau Vimeo, lalu pilih **Tautan YouTube/Vimeo** dan tempel alamatnya. Cara ini lebih hemat ruang hosting dan lebih cepat bagi pengunjung.
- Video unggahan perlu **poster** (gambar pratinjau). Buka medianya lalu pilih poster.
- Media yang masih dipakai di halaman atau portofolio tidak bisa dihapus. Lepas dulu dari tempatnya.

Di setiap kolom media di form lain, Anda bisa memilih dari pustaka atau menekan tombol **+** untuk mengunggah langsung.

## Mengubah isi halaman

1. Menu **Halaman** → pilih halaman (mis. Beranda) → **Kelola**.
2. Di tabel **Section**:
   - **seret** baris untuk mengubah urutan tampil
   - gunakan sakelar **Tampil** untuk menyembunyikan atau menampilkan
   - tekan **Ubah isi** untuk mengedit teks, tombol, foto, dan item
3. Pada judul, bungkus kata dengan bintang untuk warna oranye, misalnya `Kami mengubah ide menjadi *cerita visual*`.
4. Tombol: tulis `{whatsapp}` di kolom tujuan untuk membuka chat WhatsApp kantor.
5. Tekan **Simpan**, lalu **Pratinjau** untuk melihat hasilnya di situs. Perubahan langsung tampil.

## Portofolio

- **Tambah portofolio**: isi judul, klien, kategori, tahun, dan status.
  - **Draf**: belum tampil di situs.
  - **Sedang Berjalan**: tampil dengan bar progres. Tab **Progres** muncul untuk mengisi persen, tahap, dan target selesai.
  - **Selesai**: tampil sebagai karya selesai.
- Tab **Media**: cover (gambar kartu), video utama, dan galeri (bisa diurutkan dengan seret).
- **Unggulan di Beranda**: menampilkan proyek di bagian Portofolio Unggulan Beranda.
- **Proyek berjalan di Beranda**: untuk proyek berjalan yang ingin ditampilkan di Beranda.
- **Pembaruan progres** (di bawah form): catatan per tanggal yang tampil sebagai linimasa di halaman proyek. Persen yang diisi juga memperbarui progres utama.
- Saat proyek rampung, tekan **Tandai Selesai**.
- Nama klien bisa disembunyikan selama proyek berjalan (tab Progres).

## Layanan, Klien, Testimoni, Kategori

Tambah atau ubah lewat tombol di kanan atas. Seret baris untuk mengurutkan, gunakan sakelar **Tampil** untuk menyembunyikan.

**Testimoni** hanya diisi dengan testimoni asli yang sudah diizinkan klien. Bagian testimoni di Beranda baru muncul
setelah ada minimal satu testimoni yang tampil.

## Pesan Masuk

- Pesan dari formulir Kontak masuk ke menu **Pesan Masuk**. Angka oranye di menu menunjukkan pesan yang belum dibaca. Notifikasi juga dikirim ke email kantor.
- Buka pesan untuk membacanya. Dari sana Anda bisa **Balas email**, membuka **WhatsApp**, atau mengubah **Status & catatan** (Baru, Dibaca, Sudah ditindaklanjuti).
- **Ekspor CSV** mengunduh semua pesan untuk dibuka di Excel.

## Pengaturan Situs (super admin)

- **Identitas**: nama, logo (versi latar terang dan latar biru), favicon. Selama logo kosong, situs memakai logo sementara.
- **Kontak**: alamat, email, telepon, nomor WhatsApp (format `62…`), jam operasional, dan peta Google. Kolom yang kosong tidak ditampilkan.
- **Media sosial**: hanya akun yang diisi yang tampil.
- **SEO & analitik**: judul dan deskripsi default untuk Google, gambar saat dibagikan, ID Google Analytics 4.
- **Mode perawatan**: pengunjung melihat halaman "Sedang dalam perawatan". Anda yang sedang login tetap melihat situs.

## Pengguna dan Log Aktivitas (super admin)

- **Pengguna**: tambah editor baru, ganti peran, atau atur ulang kata sandi. Akun Anda sendiri tidak bisa dihapus.
- **Log Aktivitas**: riwayat siapa mengubah apa dan kapan, beserta nilai lama dan barunya.

## Yang sengaja tidak ada

NIB, NPWP, dan data legalitas lain tidak ditampilkan di situs dan tidak ada kolomnya.
