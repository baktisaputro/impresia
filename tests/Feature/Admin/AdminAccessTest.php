<?php

namespace Tests\Feature\Admin;

use App\Models\Media;
use App\Models\Message;
use App\Models\Page;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        config(['impresia.page_cache' => false]);
    }

    public static function contentUrls(): array
    {
        return [['/admin'], ['/admin/pages'], ['/admin/projects'], ['/admin/projects/create'], ['/admin/services'], ['/admin/clients'],
            ['/admin/testimonials'], ['/admin/categories'], ['/admin/media'], ['/admin/media/create'], ['/admin/messages'], ['/admin/profile']];
    }

    public static function superAdminUrls(): array
    {
        return [['/admin/users'], ['/admin/settings'], ['/admin/activity-log']];
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/login')->assertOk();
    }

    #[DataProvider('contentUrls')]
    public function test_editor_can_open_content_pages(string $url): void
    {
        $this->actingAs(User::factory()->create())->get($url)->assertOk();
    }

    #[DataProvider('superAdminUrls')]
    public function test_editor_cannot_open_super_admin_pages(string $url): void
    {
        $this->actingAs(User::factory()->create())->get($url)->assertForbidden();
    }

    #[DataProvider('superAdminUrls')]
    public function test_super_admin_can_open_super_admin_pages(string $url): void
    {
        $this->actingAs(User::factory()->superAdmin()->create())->get($url)->assertOk();
    }

    public function test_record_edit_pages_render(): void
    {
        $admin = User::factory()->superAdmin()->create();
        $project = Project::factory()->ongoing()->create();
        $page = Page::bySlug('home');
        $message = Message::factory()->create();
        $media = Media::factory()->embed()->create();

        $this->actingAs($admin);
        $this->get("/admin/projects/{$project->id}/edit")->assertOk();
        $this->get("/admin/pages/{$page->id}/edit")->assertOk();
        foreach ($page->sections as $section) {
            $this->get("/admin/sections/{$section->id}/edit")->assertOk();
        }
        $this->get("/admin/media/{$media->id}/edit")->assertOk();
        $this->get("/admin/messages/{$message->id}")->assertOk()->assertSee($message->email);
        $this->assertSame('read', $message->fresh()->status->value);
    }

    public function test_every_page_section_edit_form_renders(): void
    {
        $this->actingAs(User::factory()->create());
        foreach (Page::query()->with('sections')->get() as $page) {
            foreach ($page->sections as $section) {
                $this->get("/admin/sections/{$section->id}/edit")->assertOk();
            }
        }
    }

    public function test_user_without_role_cannot_enter_panel(): void
    {
        $user = User::factory()->create();
        $user->forceFill(['role' => null]);

        $this->assertFalse($user->canAccessPanel(filament()->getPanel('admin')));
    }
}
