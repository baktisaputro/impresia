<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Support\SectionRegistry;
use Illuminate\Database\Seeder;

/**
 * Halaman + section default dengan konten dari docs/CONTENT.md. Idempoten: section yang sudah ada tidak ditimpa,
 * sehingga suntingan admin aman saat seeder dijalankan ulang.
 */
class PageSeeder extends Seeder
{
    public function run(): void
    {
        $content = $this->content();

        foreach (SectionRegistry::pages() as $slug => $def) {
            $page = Page::query()->firstOrCreate(['slug' => $slug], [
                'title' => $def['title'],
                'meta_title' => $content[$slug]['_meta']['title'] ?? null,
                'meta_description' => $content[$slug]['_meta']['description'] ?? null,
            ]);

            $order = 0;
            foreach (array_keys($def['sections']) as $key) {
                $order++;
                $data = $content[$slug][$key] ?? [];
                $items = $data['items'] ?? [];
                unset($data['items']);

                $section = $page->sections()->firstOrCreate(['key' => $key], [...$data, 'sort_order' => $order, 'is_visible' => true]);

                if ($section->wasRecentlyCreated) {
                    foreach ($items as $i => $item) {
                        $section->items()->create([...$item, 'sort_order' => $i + 1, 'is_visible' => true]);
                    }
                }
            }
        }
    }

    /** @return array<string, array<string, mixed>> */
    private function content(): array
    {
        return [
            'home' => [
                '_meta' => [
                    'title' => 'Impresia, Produksi Video, Film, dan Konten Media Sosial di Yogyakarta',
                    'description' => 'CV Impresia Adiyatama Mandiri: produksi video profil, promosi, dokumenter, edukasi, konten media sosial, dan film untuk instansi dan swasta di Bantul, Yogyakarta.',
                ],
                'hero' => [
                    'title' => 'Creative Visuals',
                    'subtitle' => "Capture. Create. Inspire.\nWujudkan Ide Menjadi Karya Visual.",
                    'buttons' => [['label' => 'Lihat Karya', 'url' => '/portfolio']],
                ],
                'stats' => ['items' => [
                    ['value' => '10+', 'title' => 'Tahun Pengalaman', 'icon' => 'trophy'],
                    ['value' => '10+', 'title' => 'Proyek Instansi & Swasta', 'icon' => 'clapper'],
                ]],
                'showreel' => ['title' => 'Showreel Impresia'],
                'about' => [
                    'title' => 'Kami mengubah ide menjadi *cerita visual* yang berkesan.',
                    'body' => '<p>Dari video profil, promosi, dokumenter, hingga konten media sosial, kami membantu instansi, brand, dan kreator menyampaikan cerita dengan cara terbaik.</p>',
                    'buttons' => [['label' => 'Kenali Impresia', 'url' => '/about']],
                    'items' => [
                        ['title' => 'Kualitas Profesional', 'description' => 'Visual berkualitas tinggi yang memberi dampak.', 'icon' => 'quality'],
                        ['title' => 'Kreativitas & Inovasi', 'description' => 'Ide segar dan teknologi terbaru di setiap produksi.', 'icon' => 'idea'],
                        ['title' => 'Tepat Waktu', 'description' => 'Proses terencana dari pra-produksi sampai serah terima.', 'icon' => 'calendar'],
                        ['title' => 'Kemitraan Terpercaya', 'description' => 'Dipercaya instansi pemerintah dan swasta.', 'icon' => 'handshake'],
                    ],
                ],
                'ongoing' => [
                    'title' => 'Sedang kami kerjakan',
                    'subtitle' => 'Progres proyek yang sedang berjalan, diperbarui langsung oleh tim produksi.',
                ],
                'featured' => [
                    'title' => 'Karya yang bercerita',
                    'subtitle' => 'Pilihan karya Impresia untuk instansi, perusahaan, dan brand.',
                    'buttons' => [['label' => 'Buka portofolio', 'url' => '/portfolio']],
                ],
                'services' => [
                    'title' => 'Layanan produksi',
                    'subtitle' => 'Dari video profil sampai film, dikerjakan satu tim dari konsep hingga serah terima.',
                    'buttons' => [['label' => 'Lihat semua layanan', 'url' => '/services']],
                ],
                'why' => [
                    'title' => 'Berkreasi, Berkolaborasi, dan *Tumbuh Bersama*.',
                    'body' => '<p>Kami lebih dari rumah produksi. Kami mitra kreatif Anda di setiap frame.</p>',
                    'items' => [
                        ['title' => 'Satu tim dari konsep sampai serah terima', 'description' => 'Konsultasi, pra-produksi, produksi, dan pasca-produksi dikerjakan tim yang sama.', 'icon' => 'people'],
                        ['title' => 'Terbiasa dengan kebutuhan instansi', 'description' => 'Pengalaman bersama dinas dan lembaga di Bantul, Gunungkidul, dan Kota Yogyakarta.', 'icon' => 'handshake'],
                        ['title' => 'Berpengalaman lebih dari 10 tahun', 'description' => 'Tim produksi dengan pengalaman video, foto, dan desain.', 'icon' => 'trophy'],
                    ],
                ],
                'clients' => ['title' => 'Klien yang pernah bekerja sama dengan kami'],
                'testimonials' => ['title' => 'Kata klien'],
                'cta' => [
                    'title' => 'Siap mewujudkan cerita Anda?',
                    'subtitle' => 'Konsultasikan proyek Anda dengan kami.',
                    'buttons' => [
                        ['label' => 'Konsultasi via WhatsApp', 'url' => '{whatsapp}'],
                        ['label' => 'Kirim pesan', 'url' => '/contact'],
                    ],
                ],
            ],
            'about' => [
                '_meta' => [
                    'title' => 'Tentang Impresia',
                    'description' => 'Profil CV Impresia Adiyatama Mandiri: visi, misi, nilai, struktur tim, dan pengalaman produksi video untuk instansi dan swasta.',
                ],
                'hero' => [
                    'title' => 'Tentang Impresia',
                    'subtitle' => 'Rumah produksi video, film, dan konten media sosial di Pajangan, Bantul, D.I. Yogyakarta, berdiri sejak Juli 2023.',
                ],
                'story' => [
                    'title' => 'Tentang Kami',
                    'body' => '<p>CV Impresia Adiyatama Mandiri adalah perusahaan yang bergerak di bidang media dan pembuatan konten video, berkomitmen menghadirkan karya-karya berkualitas dengan kreativitas tinggi. Kami melayani berbagai kebutuhan produksi, mulai dari video promosi, dokumenter, iklan, profil perusahaan, hingga konten digital yang menarik dan berdaya saing.</p>'
                        .'<p>Dengan tim profesional dan berpengalaman lebih dari 10 tahun, kami mengutamakan inovasi dan detail dalam setiap proyek, memastikan setiap karya tidak hanya memenuhi ekspektasi, tetapi juga memberikan dampak yang maksimal bagi klien.</p>'
                        .'<p>Kami percaya bahwa setiap cerita layak disampaikan dengan cara terbaik. Itulah mengapa kami selalu berusaha menciptakan konten yang inspiratif, informatif, dan berkesan.</p>',
                ],
                'vision' => [
                    'title' => 'Visi',
                    'body' => '<p>Menjadi perusahaan media dan produksi konten video terkemuka yang inovatif, berkualitas, serta memberikan dampak positif bagi industri kreatif dan masyarakat.</p>',
                ],
                'mission' => ['title' => 'Misi', 'items' => [
                    ['title' => 'Menciptakan Konten Berkualitas', 'description' => 'Menghasilkan video dan media digital yang kreatif, inspiratif, dan informatif sesuai dengan kebutuhan klien.'],
                    ['title' => 'Mengutamakan Inovasi & Kreativitas', 'description' => 'Selalu menghadirkan ide-ide segar dan teknologi terbaru dalam setiap produksi.'],
                    ['title' => 'Membangun Kemitraan yang Kuat', 'description' => 'Berkolaborasi dengan berbagai pihak untuk menciptakan karya yang memiliki nilai tambah.'],
                    ['title' => 'Meningkatkan Profesionalisme', 'description' => 'Mengembangkan kompetensi tim melalui pelatihan dan pengalaman untuk memberikan layanan terbaik.'],
                    ['title' => 'Mendukung Industri Kreatif Lokal', 'description' => 'Berkontribusi dalam perkembangan seni dan media dengan memberdayakan talenta lokal.'],
                ]],
                'values' => [
                    'title' => 'Nilai perusahaan',
                    'body' => '<p>Kami terus berinovasi, berkolaborasi, dan beradaptasi dengan perkembangan teknologi untuk menciptakan konten yang berdampak positif dan bernilai bagi masyarakat.</p>',
                    'items' => [
                        ['title' => 'Kreativitas', 'icon' => 'idea'],
                        ['title' => 'Kualitas', 'icon' => 'quality'],
                        ['title' => 'Profesionalisme', 'icon' => 'people'],
                        ['title' => 'Kepercayaan', 'icon' => 'handshake'],
                        ['title' => 'Integritas', 'icon' => 'trophy'],
                    ],
                ],
                'team' => [
                    'title' => 'Struktur organisasi',
                    'subtitle' => 'Tim produksi dipimpin direksi dan manajer operasional.',
                    'items' => [
                        ['title' => 'Direktur Utama'],
                        ['title' => 'Direktur Pemasaran'],
                        ['title' => 'Manajer Operasional'],
                        ['title' => 'Editor'],
                        ['title' => 'Videografer'],
                        ['title' => 'Fotografer / Desainer'],
                    ],
                ],
                'experience' => [
                    'title' => 'Pengalaman',
                    'subtitle' => 'Sebagian pekerjaan yang telah kami selesaikan untuk instansi dan swasta.',
                    'items' => array_map(fn ($p) => ['title' => $p[0], 'description' => $p[1], 'value' => '2024'], ProjectSeeder::EXPERIENCE),
                ],
                'cta' => [
                    'title' => 'Mari bicarakan proyek Anda',
                    'subtitle' => 'Ceritakan tujuan dan jadwal Anda, kami bantu susun rencana produksinya.',
                    'buttons' => [['label' => 'Hubungi kami', 'url' => '/contact']],
                ],
            ],
            'services' => [
                '_meta' => [
                    'title' => 'Layanan Produksi Video',
                    'description' => 'Video profil, promosi dan iklan, konten media sosial, dokumenter, edukasi dan tutorial, serta film oleh Impresia, Bantul, Yogyakarta.',
                ],
                'hero' => [
                    'title' => 'Layanan produksi',
                    'subtitle' => 'Enam jenis produksi untuk instansi, perusahaan, brand, dan kreator.',
                ],
                'list' => ['title' => 'Apa yang kami kerjakan'],
                'workflow' => [
                    'title' => 'Alur kerja',
                    'subtitle' => 'Setiap proyek melewati tahap yang sama, sehingga jadwal dan hasilnya jelas sejak awal.',
                    'items' => [
                        ['title' => 'Konsultasi', 'description' => 'Kami mendengarkan tujuan, sasaran penonton, jadwal, dan anggaran Anda.'],
                        ['title' => 'Pra-produksi', 'description' => 'Konsep, naskah, storyboard, jadwal syuting, dan perizinan lokasi.'],
                        ['title' => 'Produksi', 'description' => 'Pengambilan gambar dan suara sesuai rencana bersama tim di lokasi.'],
                        ['title' => 'Pasca-produksi', 'description' => 'Editing, color grading, musik, grafis, lalu revisi bersama Anda.'],
                        ['title' => 'Serah terima', 'description' => 'File akhir dalam format yang Anda butuhkan, siap tayang.'],
                    ],
                ],
                'cta' => [
                    'title' => 'Butuh penawaran untuk proyek Anda?',
                    'subtitle' => 'Ceritakan kebutuhan Anda, kami kirimkan rencana dan perkiraan biaya.',
                    'buttons' => [['label' => 'Minta penawaran', 'url' => '/contact']],
                ],
            ],
            'portfolio' => [
                '_meta' => [
                    'title' => 'Portofolio',
                    'description' => 'Karya produksi video Impresia: video profil, promosi, dokumenter, edukasi, konten media sosial, dan film.',
                ],
                'hero' => [
                    'title' => 'Portofolio',
                    'subtitle' => 'Karya produksi Impresia untuk instansi pemerintah, perusahaan, dan brand, termasuk proyek yang sedang berjalan.',
                ],
            ],
            'contact' => [
                '_meta' => [
                    'title' => 'Kontak',
                    'description' => 'Hubungi Impresia untuk konsultasi produksi video: formulir, email, telepon, dan WhatsApp.',
                ],
                'hero' => [
                    'title' => 'Hubungi kami',
                    'subtitle' => 'Ceritakan proyek Anda. Kami membalas melalui email atau WhatsApp yang Anda tuliskan.',
                ],
                'form' => ['title' => 'Kirim pesan', 'subtitle' => 'Kolom bertanda * wajib diisi.'],
                'info' => ['title' => 'Kontak & lokasi'],
            ],
            'privacy' => [
                '_meta' => ['title' => 'Kebijakan Privasi', 'description' => 'Bagaimana Impresia mengelola data yang Anda kirim melalui situs ini.'],
                'content' => [
                    'title' => 'Kebijakan Privasi',
                    'body' => '<p>Kebijakan ini menjelaskan data apa yang kami terima melalui situs ini dan bagaimana kami menggunakannya, sesuai Undang-Undang Nomor 27 Tahun 2022 tentang Pelindungan Data Pribadi.</p>'
                        .'<h2>Data yang kami terima</h2><p>Saat Anda mengirim formulir kontak, kami menyimpan nama, instansi atau perusahaan, email, nomor WhatsApp, jenis layanan, perkiraan anggaran, dan isi pesan yang Anda tulis. Untuk mencegah spam, kami juga mencatat alamat IP dan jenis browser pengirim.</p>'
                        .'<h2>Untuk apa data dipakai</h2><p>Data hanya dipakai untuk membalas dan menindaklanjuti pesan Anda. Kami tidak menjual atau membagikan data Anda kepada pihak lain untuk pemasaran.</p>'
                        .'<h2>Berapa lama disimpan</h2><p>Pesan disimpan selama diperlukan untuk tindak lanjut proyek. Anda dapat meminta data Anda dihapus kapan saja.</p>'
                        .'<h2>Cookie</h2><p>Situs publik tidak memakai cookie pelacak. Video YouTube diputar melalui mode privasi (youtube-nocookie.com) dan baru dimuat saat Anda menekan tombol putar.</p>'
                        .'<h2>Hak Anda</h2><p>Anda berhak meminta salinan, perbaikan, atau penghapusan data Anda. Kirim permintaan ke email yang tercantum di halaman Kontak.</p>',
                ],
            ],
        ];
    }
}
