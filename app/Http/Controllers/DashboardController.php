<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Show the dashboard.
     */
    public function index(): View
    {
        $data = [
            'total_users' => 1250,
            'total_posts' => 3840,
            'total_comments' => 9200,
            'active_users' => 456,
        ];

        return view('dashboard', $data);
    }
}
