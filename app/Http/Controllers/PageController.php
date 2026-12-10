<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\Project;
use App\Models\Service;
use Illuminate\View\View;

class PageController extends Controller
{
    public function about(): View
    {
        return $this->render('about');
    }

    public function services(): View
    {
        $services = Service::query()->visible()->ordered()->with(['media.poster', 'category'])->get();

        // Portofolio terkait per layanan berdasarkan kategori (maks. 3 per layanan).
        $related = Project::query()->published()->whereIn('category_id', $services->pluck('category_id')->filter())
            ->with(['cover.poster', 'mainMedia.poster', 'category'])->ordered()->get()->groupBy('category_id')
            ->map(fn ($group) => $group->take(3));

        return $this->render('services', ['services' => $services, 'related' => $related]);
    }

    public function privacy(): View
    {
        return $this->render('privacy');
    }

    private function render(string $slug, array $data = []): View
    {
        $page = Page::bySlug($slug);
        abort_unless($page, 404);

        return view('pages.'.$slug, ['page' => $page, 'sections' => $page->visibleSections(), ...$data]);
    }
}
