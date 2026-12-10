<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Page;
use App\Models\Project;
use App\Models\Service;
use App\Models\Testimonial;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $page = Page::bySlug('home');

        return view('pages.home', [
            'page' => $page,
            'sections' => $page?->visibleSections() ?? collect(),
            'ongoing' => Project::query()->published()->ongoing()->where('show_on_home', true)
                ->with(['progress', 'category', 'client', 'cover.poster', 'mainMedia.poster'])->ordered()->take(3)->get(),
            'featured' => Project::query()->published()->where('is_featured', true)
                ->with(['cover.poster', 'mainMedia.poster', 'category'])->ordered()->take(8)->get(),
            'services' => Service::query()->visible()->ordered()->get(),
            'clients' => Client::query()->visible()->ordered()->with('logo')->get(),
            'testimonials' => Testimonial::query()->visible()->ordered()->with('photo')->get(),
        ]);
    }
}
