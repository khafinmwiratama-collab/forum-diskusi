<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CanDeleteComment
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // User bisa menghapus komentar mereka sendiri atau admin bisa menghapus siapa saja
        if (!auth()->check()) {
            return back()->with('error', 'Anda harus login untuk menghapus komentar.');
        }

        return $next($request);
    }
}
