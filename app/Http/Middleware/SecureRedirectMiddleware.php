<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SecureRedirectMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Ensure all traffic is HTTPS
        if (!$request->secure() && app()->environment('production')) {
            return redirect()->secure($request->getRequestUri());
        }

        return $next($request);
    }
}