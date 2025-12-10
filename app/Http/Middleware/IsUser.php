<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsUser
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        // Pastikan user login dan role = user
        if (auth()->check() && auth()->user()->role === 'user') {
            return $next($request);
        }

        // Kalau bukan user, tolak akses
        abort(403, 'Anda tidak punya akses ke halaman ini.');
    }
}
