<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\Project;
use App\Models\Section;
use App\Models\Service;
use App\Support\ContentCache;
use App\Support\SettingsRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        config(['impresia.page_cache' => false]);
    }

    public static function pages(): array
    {
        return [['/'], ['/about'], ['/services'], ['/portfolio'], ['/contact'], ['/privacy'], ['/sitemap.xml'], ['/robots.txt']];
    }

    #[DataProvider('pages')]
    public function test_public_page_returns_200(string $uri): void
    {
        $this->get($uri)->assertOk();
    }

    public function test_unknown_page_shows_branded_404(): void
    {
        $this->get('/tidak-ada')->assertNotFound()->assertSee('Halaman tidak ditemukan');
    }

    public function test_home_renders_seeded_sections(): void
    {
        $this->get('/')
            ->assertSee('Creative Visuals')
            ->assertSee('Layanan produksi')
            ->assertSee('Tahun Pengalaman')
            ->assertDontSee('Komitmen Kualitas');
    }

    public function test_hidden_section_and_item_are_not_rendered(): void
    {
        $about = Page::bySlug('home')->sections()->where('key', 'about')->first();
        $item = $about->items()->first();
        $item->update(['is_visible' => false]);
        $this->get('/')->assertDontSee($item->title);

        $about->update(['is_visible' => false]);
        $this->get('/')->assertDontSee('id="about-title"', false);
    }

    public function test_hidden_service_is_not_listed(): void
    {
        $service = Service::query()->first();
        $service->update(['is_visible' => false]);

        $this->get('/services')->assertDontSee('id="'.$service->slug.'"', false);
    }

    public function test_portfolio_lists_only_published_projects(): void
    {
        $shown = Project::factory()->create(['title' => 'Proyek Tayang Uji']);
        $hidden = Project::factory()->hidden()->create(['title' => 'Proyek Tersembunyi Uji']);
        $draft = Project::factory()->draft()->create(['title' => 'Proyek Draf Uji']);

        $this->get('/portfolio')
            ->assertSee($shown->title)
            ->assertDontSee($hidden->title)
            ->assertDontSee($draft->title);

        $this->get('/portfolio/'.$shown->slug)->assertOk()->assertSee($shown->title);
        $this->get('/portfolio/'.$hidden->slug)->assertNotFound();
        $this->get('/portfolio/'.$draft->slug)->assertNotFound();
    }

    public function test_portfolio_status_filter(): void
    {
        $done = Project::factory()->create(['title' => 'Proyek Selesai Uji']);
        $running = Project::factory()->ongoing(55)->create(['title' => 'Proyek Berjalan Uji']);

        $this->get('/portfolio?status=berjalan')->assertSee($running->title)->assertDontSee($done->title);
        $this->get('/portfolio?status=selesai')->assertSee($done->title)->assertDontSee($running->title);
        $this->get('/portfolio/'.$running->slug)->assertSee('55%');
    }

    public function test_empty_portfolio_shows_honest_empty_state(): void
    {
        Project::query()->update(['is_visible' => false]);

        $this->get('/portfolio')->assertOk()->assertSee('Portofolio sedang kami siapkan');
    }

    public function test_legal_identifiers_are_never_rendered(): void
    {
        foreach (['/', '/about', '/contact', '/privacy'] as $uri) {
            $this->get($uri)->assertDontSee('NPWP')->assertDontSee('NIB');
        }
    }

    public function test_page_cache_is_served_and_flushed_on_content_change(): void
    {
        config(['impresia.page_cache' => true]);
        ContentCache::flush();

        $this->get('/about')->assertHeader('X-Page-Cache', 'MISS');
        $this->get('/about')->assertHeader('X-Page-Cache', 'HIT');

        Section::query()->where('key', 'story')->first()->update(['title' => 'Judul Baru Uji']);

        $this->get('/about')->assertHeader('X-Page-Cache', 'MISS')->assertSee('Judul Baru Uji');
    }

    public function test_site_maintenance_setting_returns_503_for_guests(): void
    {
        app(SettingsRepository::class)->set('site.maintenance', true);

        $this->get('/')->assertStatus(503)->assertSee('Sedang dalam perawatan');
    }

    public function test_first_screen_does_not_wait_for_javascript(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        // Konten hanya disembunyikan untuk animasi bila JS aktif, dengan pengaman bila app.js gagal dimuat.
        $this->assertStringContainsString("classList.add('js')", $html);
        $this->assertStringContainsString('no-reveal', $html);
        // Judul hero (elemen LCP) tidak dibungkus animasi muncul.
        $hero = substr($html, 0, (int) strpos($html, '</h1>'));
        $this->assertStringNotContainsString('data-reveal', substr($hero, (int) strrpos($hero, 'id="konten"')));
    }
}
