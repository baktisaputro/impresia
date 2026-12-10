<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $urls = collect(['home', 'about', 'services', 'portfolio.index', 'contact', 'privacy'])
            ->map(fn ($r) => ['loc' => route($r), 'lastmod' => null]);

        Project::query()->published()->ordered()->get(['slug', 'updated_at'])->each(function ($p) use ($urls) {
            $urls->push(['loc' => route('portfolio.show', $p->slug), 'lastmod' => $p->updated_at?->toAtomString()]);
        });

        return response('<?xml version="1.0" encoding="UTF-8"?>'."\n".view('sitemap', ['urls' => $urls])->render())
            ->header('Content-Type', 'application/xml');
    }
}
