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

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/stocks', [StockController::class, 'index'])
        ->name('stocks.index');

    Route::get('/stocks/search', [StockController::class, 'search'])
        ->middleware('throttle:stock-search')
        ->name('stocks.search');

    Route::get('/stocks/{symbol}', [StockController::class, 'show'])
        ->name('stocks.show');

    Route::post('/watchlist', [WatchlistController::class, 'store'])
        ->middleware('throttle:watchlist')
        ->name('watchlist.store');

    Route::get('/watchlist', [WatchlistController::class, 'index'])
        ->name('watchlist.index');

    Route::delete('/watchlist/{item}', [WatchlistController::class, 'destroy'])
        ->name('watchlist.destroy');

    Route::get('/portfolio', [PortfolioController::class, 'index'])
        ->name('portfolio.index');

    Route::post('/portfolio', [PortfolioController::class, 'store'])
        ->middleware('throttle:portfolio')
        ->name('portfolio.store');

    Route::patch('/portfolio/{item}', [PortfolioController::class, 'update'])
        ->name('portfolio.update');

    Route::delete('/portfolio/{item}', [PortfolioController::class, 'destroy'])
        ->name('portfolio.destroy');

    Route::middleware('admin')->group(function () {

        Route::get('/admin', [AdminController::class, 'index'])
            ->name('admin.dashboard');

    });

});

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});

require __DIR__.'/auth.php';