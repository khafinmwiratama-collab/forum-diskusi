<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CanDeleteThreads
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Hanya admin yang boleh menghapus thread dan comment
        if (!auth()->check() || !auth()->user()->isAdmin()) {
            return back()->with('error', 'Hanya admin yang dapat menghapus thread atau komentar.');
        }

        return $next($request);
    }
}
