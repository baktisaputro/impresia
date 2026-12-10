<?php

namespace Tests\Unit;

use App\Models\Page;
use App\Models\Project;
use App\Models\Section;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ScopesTest extends TestCase
{
    use RefreshDatabase;

    public function test_visible_scope_excludes_hidden_rows(): void
    {
        Project::factory()->create(['title' => 'Tampil']);
        Project::factory()->hidden()->create(['title' => 'Sembunyi']);

        $this->assertSame(['Tampil'], Project::query()->visible()->pluck('title')->all());
    }

    public function test_published_scope_excludes_drafts(): void
    {
        Project::factory()->create(['title' => 'Selesai']);
        Project::factory()->draft()->create(['title' => 'Draf']);

        $this->assertSame(['Selesai'], Project::query()->published()->pluck('title')->all());
    }

    public function test_ordered_scope_follows_sort_order(): void
    {
        $page = Page::factory()->create();
        Section::factory()->for($page)->create(['key' => 'b', 'sort_order' => 2]);
        Section::factory()->for($page)->create(['key' => 'a', 'sort_order' => 1]);
        Section::factory()->for($page)->create(['key' => 'c', 'sort_order' => 3]);

        $this->assertSame(['a', 'b', 'c'], Section::query()->ordered()->pluck('key')->all());
    }

    public function test_new_rows_get_next_sort_order(): void
    {
        $first = Project::factory()->create(['sort_order' => 0]);
        $second = Project::factory()->create(['sort_order' => 0]);

        $this->assertGreaterThan($first->sort_order, $second->sort_order);
    }

    public function test_mark_completed_sets_status_and_progress(): void
    {
        $project = Project::factory()->ongoing(40)->create();

        $project->markCompleted();

        $this->assertSame('completed', $project->fresh()->status->value);
        $this->assertSame(100, $project->fresh()->progress->percent);
    }
}
