<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAllowedHost
{
    public function handle(Request $request, Closure $next): Response
    {
        $hosts = (array) config('impresia.allowed_hosts', []);
        if ($hosts === [] || in_array($request->getHost(), $hosts, true)) {
            return $next($request);
        }

        return redirect()->away('https://cvimpresia.com'.$request->getRequestUri(), 301);
    }
}
