<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckIfUserBlocked
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Cek apakah user sudah login dan diblokir
        if (auth()->check() && auth()->user()->isBlocked()) {
            auth()->logout();
            return redirect('/login')->with('error', 'Akun Anda telah diblokir oleh administrator. Hubungi admin untuk informasi lebih lanjut.');
        }

        return $next($request);
    }
}
