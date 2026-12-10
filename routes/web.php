<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\SitemapController;
use App\Http\Middleware\CachePublicPage;
use App\Http\Middleware\SiteMaintenance;
use Illuminate\Support\Facades\Route;

Route::middleware(SiteMaintenance::class)->group(function () {
    Route::middleware(CachePublicPage::class)->group(function () {
        Route::get('/', HomeController::class)->name('home');
        Route::get('/about', [PageController::class, 'about'])->name('about');
        Route::get('/services', [PageController::class, 'services'])->name('services');
        Route::get('/portfolio', [PortfolioController::class, 'index'])->name('portfolio.index');
        Route::get('/portfolio/{slug}', [PortfolioController::class, 'show'])->name('portfolio.show');
        Route::get('/privacy', [PageController::class, 'privacy'])->name('privacy');
        Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');
    });

    // Tidak di-cache: berisi token CSRF dan pesan validasi.
    Route::get('/contact', [ContactController::class, 'show'])->name('contact');
    Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:contact')->name('contact.store');
});

Route::get('/robots.txt', function () {
    return response("User-agent: *\nDisallow: /admin\n\nSitemap: ".route('sitemap')."\n")->header('Content-Type', 'text/plain');
})->name('robots');
