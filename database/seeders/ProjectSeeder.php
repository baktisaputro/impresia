<?php

namespace Database\Seeders;

use App\Enums\ProgressStage;
use App\Enums\ProjectStatus;
use App\Models\Category;
use App\Models\Client;
use App\Models\Project;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Kategori, klien, dan proyek pengalaman dari docs/CONTENT.md.
 * Proyek disembunyikan (is_visible = false) sampai admin melengkapi media, kecuali SEED_DEMO=true.
 */
class ProjectSeeder extends Seeder
{
    public const CATEGORIES = ['Video Profile', 'Promosi & Iklan', 'Media Sosial', 'Dokumenter', 'Edukasi & Tutorial', 'Film'];

    public const CLIENTS = [
        'Dinas Kominfo Bantul', 'Dinas Kominfo Gunungkidul', 'Bappeda Bantul', 'KPU Bantul', 'DPMPTSP Kota Yogyakarta',
        'Dinas Kebudayaan Bantul', 'Wuapic Visual', 'PT Ansera', 'PT MRG',
    ];

    /** [judul, klien (tampilan), kategori, klien (relasi)] */
    public const EXPERIENCE = [
        ['Video Konten Edukasi', 'Bantul TV / Dinas Kominfo Bantul', 'Edukasi & Tutorial', 'Dinas Kominfo Bantul'],
        ['Video Promosi', 'Dhaksinarga TV / Dinas Kominfo Gunungkidul', 'Promosi & Iklan', 'Dinas Kominfo Gunungkidul'],
        ['Video Tutorial Aplikasi dan Launching', 'Bappeda Bantul', 'Edukasi & Tutorial', 'Bappeda Bantul'],
        ['Video Simulasi Pencoblosan', 'KPU Bantul', 'Edukasi & Tutorial', 'KPU Bantul'],
        ['Video Dokumenter', 'DPMPTSP Kota Yogyakarta', 'Dokumenter', 'DPMPTSP Kota Yogyakarta'],
        ['Video Influencer', 'DPMPTSP Kota Yogyakarta', 'Media Sosial', 'DPMPTSP Kota Yogyakarta'],
        ['Video Iklan Meta', 'Wuapic Visual', 'Promosi & Iklan', 'Wuapic Visual'],
        ['Video Konten Medsos', 'PT Ansera', 'Media Sosial', 'PT Ansera'],
        ['Video Workflow Pabrik', 'PT MRG', 'Video Profile', 'PT MRG'],
        ['Film Fasilitasi Kebudayaan', 'Dinas Kebudayaan Bantul', 'Film', 'Dinas Kebudayaan Bantul'],
    ];

    public function run(): void
    {
        $demo = (bool) env('SEED_DEMO', false);

        foreach (self::CATEGORIES as $i => $name) {
            Category::query()->firstOrCreate(['slug' => Str::slug($name)], ['name' => $name, 'sort_order' => $i + 1]);
        }

        foreach (self::CLIENTS as $i => $name) {
            Client::query()->firstOrCreate(['name' => $name], ['is_visible' => true, 'sort_order' => $i + 1]);
        }

        foreach (self::EXPERIENCE as $i => [$title, , $category, $client]) {
            $slug = Str::slug($title.' '.$client);
            Project::query()->firstOrCreate(['slug' => $slug], [
                'title' => $title,
                'client_id' => Client::query()->where('name', $client)->value('id'),
                'category_id' => Category::query()->where('name', $category)->value('id'),
                'year' => 2024,
                'status' => ProjectStatus::Completed,
                'is_visible' => $demo,
                'sort_order' => $i + 1,
                'published_at' => now(),
            ]);
        }

        // Contoh proyek berjalan untuk demo; tetap tersembunyi di produksi.
        foreach ([['Contoh Proyek Video Profil', 45, ProgressStage::Production], ['Contoh Kampanye Media Sosial', 70, ProgressStage::PostProduction]] as $i => [$title, $percent, $stage]) {
            $project = Project::query()->firstOrCreate(['slug' => Str::slug($title)], [
                'title' => $title,
                'category_id' => Category::query()->where('name', $i === 0 ? 'Video Profile' : 'Media Sosial')->value('id'),
                'year' => (int) now()->format('Y'),
                'summary' => 'Proyek contoh untuk menguji tampilan progres. Ganti atau hapus dari admin.',
                'status' => ProjectStatus::Ongoing,
                'is_visible' => $demo,
                'show_on_home' => $demo,
                'sort_order' => 100 + $i,
            ]);
            $project->progress()->firstOrCreate([], [
                'percent' => $percent,
                'stage' => $stage,
                'started_at' => now()->subWeeks(3)->toDateString(),
                'target_at' => now()->addWeeks(4)->toDateString(),
            ]);
        }
    }
}
