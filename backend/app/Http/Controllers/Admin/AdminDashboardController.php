<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Portfolio;
use App\Models\Watchlist;
use Inertia\Inertia;
use Inertia\Response;

class AdminDashboardController extends Controller
{
        public function index(): Response
    {
        return Inertia::render('Admin/Dashboard', [

            // Total number of registered users
            'users' => User::count(),

            // Number of administrator accounts
            'admins' => User::where('role', 'admin')->count(),

            // Number of client accounts
            'clients' => User::where('role', 'client')->count(),

            // Total portfolios created by users
            'portfolios' => Portfolio::count(),

            // Total watchlists
            'watchlists' => Watchlist::count(),

            // Users registered today
            'todayUsers' => User::whereDate(
                'created_at',
                today()
            )->count(),

        ]);
    }
}