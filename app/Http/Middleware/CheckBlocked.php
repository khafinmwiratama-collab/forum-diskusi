<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckBlocked
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is authenticated and blocked
        if ($request->user() && $request->user()->isBlocked()) {
            // Jangan logout, tapi tampilkan halaman blocked
            return response()->view('blocked', [], 403);
        }

        return $next($request);
    }
}
