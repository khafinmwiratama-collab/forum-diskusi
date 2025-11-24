<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckBlockedUserMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check apakah user sudah login
        if (auth()->check()) {
            // Check apakah user diblokir
            if (auth()->user()->is_blocked) {
                // Logout user
                auth()->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                
                // Redirect ke halaman blocked dengan pesan
                return redirect()->route('user.blocked')->with('error', 'Akun Anda telah diblokir oleh administrator. Hubungi support untuk informasi lebih lanjut.');
            }
        }

        return $next($request);
    }
}
