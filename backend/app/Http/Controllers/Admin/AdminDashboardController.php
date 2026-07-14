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

            'users' => User::count(),

            'admins' => User::where('role', 'admin')->count(),

            'clients' => User::where('role', 'client')->count(),

            'portfolios' => Portfolio::count(),

            'watchlists' => Watchlist::count(),

            'todayUsers' => User::whereDate(
                'created_at',
                today()
            )->count(),

        ]);
    }
}