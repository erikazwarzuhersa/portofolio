<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetPortfolioLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        app()->setLocale($request->routeIs('en.*') ? 'en' : 'id');

        return $next($request);
    }
}
