<?php

namespace App\Http\Controllers;

use App\Services\PortfolioService;
use App\Services\StockService;
use Illuminate\Http\Request;
use App\Models\PortfolioItem;
use Inertia\Inertia;
use Inertia\Response;

class PortfolioController extends Controller
{
    public function __construct(
        protected PortfolioService $portfolioService,
        protected StockService $stockService,
    ) {}

    public function index(): Response
    {
        return Inertia::render('Portfolio/Index', [
            'portfolio' => $this->portfolioService
                ->getPortfolioWithPrices(
                    auth()->user(),
                    $this->stockService
                ),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'symbol' => ['required', 'string'],
            'company_name' => ['required', 'string'],
            'quantity' => ['required', 'integer', 'min:1'],
            'buy_price' => ['required', 'numeric', 'min:0'],
        ]);

        $this->portfolioService->createPosition(
            auth()->user(),
            $validated
        );

        return redirect()->route('portfolio.index');
    }
    public function update(Request $request, PortfolioItem $item)
    {
        if ($item->portfolio->user_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
            'buy_price' => ['required', 'numeric', 'min:0'],
        ]);

        $item->update($validated);

        return redirect()->route('portfolio.index');
    }

    public function destroy(PortfolioItem $item)
    {
        if ($item->portfolio->user_id !== auth()->id()) {
            abort(403);
        }

        $item->delete();

        return redirect()->route('portfolio.index');
    }
}