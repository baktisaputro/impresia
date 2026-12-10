<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Mode maintenance dari Pengaturan Situs: pengunjung melihat halaman 503, admin yang login tetap bisa melihat situs. */
class SiteMaintenance
{
    public function handle(Request $request, Closure $next): Response
    {
        if (setting('site.maintenance') && ! $request->user()) {
            return response()->view('errors.503', [], 503)->header('Retry-After', '3600');
        }

        return $next($request);
    }
}
