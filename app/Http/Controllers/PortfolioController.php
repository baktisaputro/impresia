<?php

namespace App\Http\Controllers;

use App\Enums\ProjectStatus;
use App\Models\Category;
use App\Models\Page;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::query()->ordered()
            ->whereHas('projects', fn ($q) => $q->published())->get();
        $category = $categories->firstWhere('slug', $request->query('kategori'));
        $status = in_array($request->query('status'), ['selesai', 'berjalan'], true) ? $request->query('status') : null;

        $projects = Project::query()->published()
            ->when($category, fn ($q) => $q->where('category_id', $category->id))
            ->when($status, fn ($q) => $q->where('status', $status === 'berjalan' ? ProjectStatus::Ongoing->value : ProjectStatus::Completed->value))
            ->with(['cover.poster', 'mainMedia.poster', 'category', 'client', 'progress'])
            ->ordered()->paginate(12)->withQueryString();

        $page = Page::bySlug('portfolio');

        return view('pages.portfolio', [
            'page' => $page,
            'sections' => $page?->visibleSections() ?? collect(),
            'projects' => $projects,
            'categories' => $categories,
            'category' => $category,
            'status' => $status,
            'hasOngoing' => Project::query()->published()->ongoing()->exists(),
        ]);
    }

    public function show(string $slug): View
    {
        $project = Project::query()->published()->where('slug', $slug)
            ->with(['cover.poster', 'mainMedia.poster', 'category', 'client', 'progress', 'gallery.poster', 'ogImage',
                'updates' => fn ($q) => $q->visible()->with('media.poster')])
            ->firstOrFail();

        $related = Project::query()->published()->whereKeyNot($project->id)
            ->when($project->category_id, fn ($q) => $q->where('category_id', $project->category_id))
            ->with(['cover.poster', 'mainMedia.poster', 'category', 'progress'])->ordered()->take(3)->get();

        return view('pages.project', ['project' => $project, 'related' => $related]);
    }
}
