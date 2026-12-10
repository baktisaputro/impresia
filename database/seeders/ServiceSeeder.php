<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/** Enam layanan dari docs/CONTENT.md, terhubung ke kategori portofolio. Deliverable diisi admin (belum ada data). */
class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            ['Video Profile', 'camera', 'Video Profile', 'Layanan video profil profesional untuk perusahaan, instansi, dan organisasi. Dengan konsep kreatif, visual berkualitas, dan storytelling yang kuat, kami membantu membangun citra yang menarik dan informatif.'],
            ['Video Promosi/Iklan', 'clapper', 'Promosi & Iklan', 'Video promosi/iklan yang kreatif dan efektif untuk meningkatkan branding serta daya tarik bisnis Anda. Visual berkualitas tinggi, konsep strategis, dan storytelling yang kuat memastikan pesan tersampaikan maksimal.'],
            ['Konten Media Sosial', 'phone-social', 'Media Sosial', 'Konten media sosial kreatif dan engaging untuk meningkatkan visibilitas brand, dengan konsep menarik dan editing profesional.'],
            ['Video Dokumenter', 'film', 'Dokumenter', 'Dokumentasi kegiatan dan cerita dengan pendekatan sinematik.'],
            ['Video Edukasi & Tutorial', 'book', 'Edukasi & Tutorial', 'Video edukasi, tutorial aplikasi, dan simulasi yang mudah dipahami.'],
            ['Film', 'film', 'Film', 'Produksi film pendek dan film fasilitasi kebudayaan.'],
        ];

        foreach ($services as $i => [$name, $icon, $category, $summary]) {
            Service::query()->firstOrCreate(['slug' => Str::slug($name)], [
                'name' => $name,
                'icon' => $icon,
                'summary' => $summary,
                'category_id' => Category::query()->where('name', $category)->value('id'),
                'is_visible' => true,
                'sort_order' => $i + 1,
            ]);
        }
    }
}
