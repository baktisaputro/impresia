<?php

namespace App\Http\Middleware;

use App\Support\ContentCache;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Menyimpan HTML halaman publik yang sudah dirender. Hanya GET tanpa data sesi (tanpa flash/error),
 * hanya respons 200, dan tidak dipakai di halaman yang berisi token CSRF (kontak).
 */
class CachePublicPage
{
    public function handle(Request $request, Closure $next): Response
    {
        $hasFlash = $request->hasSession() && filled($request->session()->get('_flash.old'));
        if (! $request->isMethod('GET') || ! config('impresia.page_cache') || $hasFlash) {
            return $next($request);
        }

        $key = 'page:'.sha1($request->getRequestUri());
        $cached = ContentCache::store()->get($key);
        if (is_string($cached)) {
            return response($cached)->header('Content-Type', 'text/html; charset=UTF-8')->header('X-Page-Cache', 'HIT');
        }

        $response = $next($request);

        if ($response->getStatusCode() === 200 && str_contains((string) $response->headers->get('Content-Type'), 'text/html')) {
            ContentCache::store()->put($key, $response->getContent(), now()->addDay());
            $response->headers->set('X-Page-Cache', 'MISS');
        }

        return $response;
    }
}
