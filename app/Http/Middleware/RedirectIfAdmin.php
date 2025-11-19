<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // If user is logged in and is admin, redirect to admin dashboard
        if (auth()->check() && auth()->user()->is_admin) {
            // Allow admin to access certain pages like profile/settings if needed
            // But redirect from home/shop pages to admin dashboard
            if ($request->is('/') || $request->is('home') || $request->is('men') || $request->is('women') || $request->is('kids')) {
                return redirect()->route('admin.dashboard');
            }
        }

        return $next($request);
    }
}
