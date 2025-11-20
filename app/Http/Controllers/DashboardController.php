<?php

namespace App\Http\Controllers;

use App\Models\Thread;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Show the dashboard with threads list.
     */
    public function index(): View
    {
        $threads = Thread::with('author')
            ->withCount('comments')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('threads.index', compact('threads'));
    }
}
