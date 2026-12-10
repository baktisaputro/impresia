<?php

namespace Tests\Feature\Admin;

use App\Enums\MessageStatus;
use App\Enums\ProjectStatus;
use App\Filament\Pages\SiteSettings;
use App\Filament\Resources\Media\Pages\CreateMedia;
use App\Filament\Resources\Media\Pages\ListMedia;
use App\Filament\Resources\Messages\Pages\ListMessages;
use App\Filament\Resources\Projects\Pages\CreateProject;
use App\Filament\Resources\Projects\Pages\EditProject;
use App\Filament\Resources\Projects\Pages\ListProjects;
use App\Filament\Resources\Users\Pages\ManageUsers;
use App\Models\Client;
use App\Models\Media;
use App\Models\Message;
use App\Models\Project;
use App\Models\Section;
use App\Models\User;
use Filament\Actions\DeleteAction;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class AdminContentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        config(['impresia.page_cache' => false]);
        $this->actingAs(User::factory()->create());
    }

    public function test_editor_can_create_project_that_appears_publicly(): void
    {
        Livewire::test(CreateProject::class)
            ->fillForm(['title' => 'Video Profil Dinas Uji', 'slug' => 'video-profil-dinas-uji', 'status' => 'completed', 'year' => 2025,
                'summary' => 'Ringkasan uji.', 'is_visible' => true])
            ->call('create')
            ->assertHasNoFormErrors();

        $project = Project::query()->where('slug', 'video-profil-dinas-uji')->firstOrFail();
        $this->assertSame(ProjectStatus::Completed, $project->status);
        $this->get('/portfolio')->assertSee('Video Profil Dinas Uji');
    }

    public function test_project_requires_unique_slug(): void
    {
        Project::factory()->create(['slug' => 'sudah-ada']);

        Livewire::test(CreateProject::class)
            ->fillForm(['title' => 'Apa saja', 'slug' => 'sudah-ada', 'status' => 'draft'])
            ->call('create')
            ->assertHasFormErrors(['slug' => 'unique']);
    }

    public function test_ongoing_project_progress_is_saved(): void
    {
        $project = Project::factory()->ongoing(10)->create();

        Livewire::test(EditProject::class, ['record' => $project->getRouteKey()])
            ->fillForm(['progress.percent' => 65, 'progress.stage' => 'post_production'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame(65, $project->progress->fresh()->percent);
    }

    public function test_toggle_visible_in_table_hides_project_from_public(): void
    {
        $project = Project::factory()->create(['title' => 'Proyek Toggle Uji']);
        $this->get('/portfolio')->assertSee('Proyek Toggle Uji');

        Livewire::test(ListProjects::class)->call('updateTableColumnState', 'is_visible', (string) $project->getKey(), false);

        $this->assertFalse($project->fresh()->is_visible);
        $this->get('/portfolio')->assertDontSee('Proyek Toggle Uji');
        $this->get('/portfolio/'.$project->slug)->assertNotFound();
    }

    public function test_mark_completed_action(): void
    {
        $project = Project::factory()->ongoing(70)->create();

        Livewire::test(ListProjects::class)->callAction(TestAction::make('markCompleted')->table($project));

        $project->refresh();
        $this->assertSame(ProjectStatus::Completed, $project->status);
        $this->assertSame(100, $project->progress->percent);
    }

    public function test_hidden_section_toggle_reflects_on_public_page(): void
    {
        $section = Section::query()->where('key', 'why')->firstOrFail();
        $section->update(['is_visible' => false]);

        $this->get('/')->assertDontSee('id="why-title"', false);
    }

    public function test_media_in_use_cannot_be_deleted(): void
    {
        $media = Media::factory()->embed()->create();
        Project::factory()->create(['main_media_id' => $media->id]);
        $free = Media::factory()->embed()->create();

        Livewire::test(ListMedia::class)
            ->assertActionHidden(TestAction::make(DeleteAction::class)->table($media))
            ->callAction(TestAction::make(DeleteAction::class)->table($free));

        $this->assertModelExists($media);
        $this->assertModelMissing($free);
    }

    public function test_upload_images_and_embed_from_media_library(): void
    {
        Storage::fake('public');
        Storage::fake('local');

        Livewire::test(CreateMedia::class)
            ->fillForm(['source' => 'upload', 'file' => [UploadedFile::fake()->image('a.jpg', 1200, 800), UploadedFile::fake()->image('b.png', 600, 600)],
                'alt' => 'Kru merekam wawancara'])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertSame(2, Media::query()->where('alt', 'Kru merekam wawancara')->count());
        $first = Media::query()->where('width', 1200)->firstOrFail();
        Storage::disk('public')->assertExists($first->path);

        Livewire::test(CreateMedia::class)
            ->fillForm(['source' => 'embed', 'url' => 'https://youtu.be/dQw4w9WgXcQ', 'title' => 'Showreel'])
            ->call('create')
            ->assertHasNoFormErrors();
        $this->assertDatabaseHas('media', ['embed_provider' => 'youtube', 'embed_id' => 'dQw4w9WgXcQ']);

        Livewire::test(CreateMedia::class)
            ->fillForm(['source' => 'embed', 'url' => 'https://example.com/video'])
            ->call('create')
            ->assertHasFormErrors(['url']);
    }

    public function test_messages_csv_export_escapes_formulas(): void
    {
        Message::factory()->create(['name' => '=HYPERLINK("x")', 'status' => MessageStatus::New]);

        $response = Livewire::test(ListMessages::class)->instance()->exportCsv();
        ob_start();
        $response->sendContent();
        $csv = ob_get_clean();

        $this->assertStringContainsString("'=HYPERLINK", $csv);
        $this->assertStringStartsWith("\xEF\xBB\xBF", $csv);
    }

    public function test_super_admin_saves_settings_and_site_uses_them(): void
    {
        $this->actingAs(User::factory()->superAdmin()->create());

        Livewire::test(SiteSettings::class)
            ->fillForm(['contact.hours' => 'Senin–Jumat 08.00–16.00', 'contact.whatsapp' => '6281234567890'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('6281234567890', setting('contact.whatsapp'));
        $this->get('/contact')->assertSee('Senin–Jumat 08.00–16.00')->assertSee('wa.me/6281234567890', false);
    }

    public function test_settings_rejects_invalid_whatsapp_and_map(): void
    {
        $this->actingAs(User::factory()->superAdmin()->create());

        Livewire::test(SiteSettings::class)
            ->fillForm(['contact.whatsapp' => '0812-xx', 'contact.map_embed' => 'https://evil.example/maps'])
            ->call('save')
            ->assertHasFormErrors(['contact.whatsapp', 'contact.map_embed']);
    }

    public function test_super_admin_cannot_delete_self(): void
    {
        $admin = User::factory()->superAdmin()->create();
        $this->actingAs($admin);

        Livewire::test(ManageUsers::class)->assertActionHidden(TestAction::make(DeleteAction::class)->table($admin));
    }

    public function test_project_status_tabs_filter_the_list(): void
    {
        $ongoing = Project::factory()->ongoing(40)->create(['title' => 'Proyek Berjalan Uji']);
        $done = Project::factory()->create(['title' => 'Proyek Selesai Uji', 'status' => ProjectStatus::Completed]);

        Livewire::test(ListProjects::class)->set('activeTab', ProjectStatus::Ongoing->value)
            ->assertOk()->assertCanSeeTableRecords([$ongoing])->assertCanNotSeeTableRecords([$done])
            ->assertCountTableRecords(Project::query()->where('status', ProjectStatus::Ongoing)->count());

        Livewire::test(ListProjects::class)->set('activeTab', ProjectStatus::Completed->value)
            ->assertOk()->assertCanNotSeeTableRecords([$ongoing])
            ->assertCountTableRecords(Project::query()->where('status', ProjectStatus::Completed)->count());

        $this->get('/admin/projects?tab='.ProjectStatus::Ongoing->value)->assertOk()->assertSee('Proyek Berjalan Uji');
    }

    public function test_media_missing_alt_filter_works(): void
    {
        $tanpaAlt = Media::factory()->create(['alt' => null]);
        $lengkap = Media::factory()->create(['alt' => 'Kru sedang syuting']);

        Livewire::test(ListMedia::class)->filterTable('missing_alt', true)
            ->assertOk()->assertCanSeeTableRecords([$tanpaAlt])->assertCanNotSeeTableRecords([$lengkap]);

        Livewire::test(ListMedia::class)->filterTable('missing_alt', false)
            ->assertOk()->assertCanSeeTableRecords([$lengkap])->assertCanNotSeeTableRecords([$tanpaAlt]);
    }

    public function test_project_list_loads_relations_without_query_per_row(): void
    {
        foreach (range(1, 8) as $i) {
            Project::factory()->ongoing(10 * $i)->create([
                'client_id' => Client::factory()->create()->id,
                'main_media_id' => Media::factory()->create()->id,
            ]);
        }

        DB::flushQueryLog();
        DB::enableQueryLog();
        Livewire::test(ListProjects::class)->assertOk();
        $queries = collect(DB::getQueryLog())->pluck('query');
        DB::disableQueryLog();

        foreach (['clients', 'media', 'project_progress'] as $table) {
            $this->assertLessThanOrEqual(2, $queries->filter(fn (string $q) => str_contains($q, 'from "'.$table.'"'))->count(), "Query ke tabel {$table} dijalankan per baris.");
        }
    }
}
