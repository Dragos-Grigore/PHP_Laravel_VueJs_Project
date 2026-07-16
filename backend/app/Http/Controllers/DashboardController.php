<?php

namespace App\Http\Controllers;
use App\Services\CurrencyService;
use App\Services\PortfolioService;
use App\Services\StockService;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __construct(
        protected PortfolioService $portfolioService,
        protected StockService $stockService,
        protected CurrencyService $currencyService,

    ) {}

    public function index(): Response
    {
        // Load the user's portfolio together with current market prices
        $portfolio = $this->portfolioService
            ->getPortfolioWithPrices(
                auth()->user(),
                $this->stockService
            );

        $portfolioValue = 0;
        $totalProfit = 0;
        $holdings = 0;

        if ($portfolio) {

        // Calculate portfolio statistics
        foreach ($portfolio->items as $item) {

            $portfolioValue += $item->current_value;
            $totalProfit += $item->profit;
            $holdings++;
        }

        }

// Count the number of stocks saved in the user's watchlist
$watchlistCount = auth()->user()
    ->watchlist?->items()->count() ?? 0;


// Retrieve the latest market news
$news = collect($this->stockService->marketNews())
    ->take(5)
    ->values();
// Retrieve current exchange rates
$currencies = $this->currencyService->latest();
        return Inertia::render('Dashboard', [

            'portfolioValue' => round($portfolioValue,2),

            'totalProfit' => round($totalProfit,2),

            'holdings' => $holdings,

            'watchlistCount' => $watchlistCount,

// Select the five most recently added portfolio positions
'recentPositions' => $portfolio
    ? $portfolio->items
        ->sortByDesc('created_at')
        ->take(5)
        ->values()
    : [],

            'news' => $news,
            'currencies' => $currencies,
            'portfolio' => $portfolio,

        ]);
    }
}