<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\WatchlistController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\DashboardController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\TwoFactorController;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

// Protected routes accessible only to authenticated, verified and 2FA verified users
Route::middleware(['auth', 'verified', '2fa'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Stock module
    Route::get('/stocks', [StockController::class, 'index'])
        ->name('stocks.index');

    // Limit the number of search requests
    Route::get('/stocks/search', [StockController::class, 'search'])
        ->middleware('throttle:stock-search')
        ->name('stocks.search');

    Route::get('/stocks/{symbol}', [StockController::class, 'show'])
        ->name('stocks.show');

    // Watchlist
    Route::post('/watchlist', [WatchlistController::class, 'store'])
        ->middleware('throttle:watchlist')
        ->name('watchlist.store');

    Route::get('/watchlist', [WatchlistController::class, 'index'])
        ->name('watchlist.index');

    Route::delete('/watchlist/{item}', [WatchlistController::class, 'destroy'])
        ->name('watchlist.destroy');

    // Portfolio
    Route::get('/portfolio', [PortfolioController::class, 'index'])
        ->name('portfolio.index');

    Route::post('/portfolio', [PortfolioController::class, 'store'])
        ->middleware('throttle:portfolio')
        ->name('portfolio.store');

    Route::patch('/portfolio/{item}', [PortfolioController::class, 'update'])
        ->name('portfolio.update');

    Route::delete('/portfolio/{item}', [PortfolioController::class, 'destroy'])
        ->name('portfolio.destroy');

    // Admin dashboard
    Route::middleware('admin')->group(function () {

        Route::get('/admin', [AdminController::class, 'index'])
            ->name('admin.dashboard');

    });

});

// User profile management
Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});

// Administrator-only routes
Route::middleware(['auth', 'verified', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/users', [UserController::class, 'index'])
            ->name('users.index');

        Route::delete('/users/{user}', [UserController::class, 'destroy'])
            ->name('users.destroy');

    });

// Two-Factor Authentication
Route::get('/2fa', [TwoFactorController::class, 'index'])
    ->name('2fa');

Route::post('/2fa', [TwoFactorController::class, 'verify'])
    ->name('2fa.verify');

require __DIR__.'/auth.php';