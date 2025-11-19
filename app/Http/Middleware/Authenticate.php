<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Authenticate
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            // Store intended URL in session
            session()->put('url.intended', $request->url());
            
            // Add a message to inform the user
            session()->flash('message', 'Silakan login terlebih dahulu untuk melanjutkan checkout.');
            session()->flash('message_type', 'info');
            
            return redirect()->route('login');
        }

        return $next($request);
    }
}
