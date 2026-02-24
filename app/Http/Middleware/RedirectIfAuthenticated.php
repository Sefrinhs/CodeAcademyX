<?php

namespace App\Http\Middleware;

use App\Providers\RouteServiceProvider;   // ← IMPORT INI
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAuthenticated
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()) {
            return redirect()->intended(RouteServiceProvider::HOME);
        }
        return $next($request);
    }
}
