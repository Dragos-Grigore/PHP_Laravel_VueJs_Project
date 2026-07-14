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
        $portfolio = $this->portfolioService
            ->getPortfolioWithPrices(
                auth()->user(),
                $this->stockService
            );

        $portfolioValue = 0;
        $totalProfit = 0;
        $holdings = 0;

        if ($portfolio) {

            foreach ($portfolio->items as $item) {

                $portfolioValue += $item->current_value;
                $totalProfit += $item->profit;
                $holdings++;
            }

        }

        $watchlistCount = optional(
            auth()->user()->watchlist
        )->items()->count() ?? 0;


        $news = collect($this->stockService->marketNews())->take(5)->values();
        $currencies = $this->currencyService->latest();
        return Inertia::render('Dashboard', [

            'portfolioValue' => round($portfolioValue,2),

            'totalProfit' => round($totalProfit,2),

            'holdings' => $holdings,

            'watchlistCount' => $watchlistCount,

            'recentPositions' => $portfolio?->items
                ->sortByDesc('created_at')
                ->take(5)
                ->values(),

            'news' => $news,
            'currencies' => $currencies,

        ]);
    }
}