<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePortfolioRequest;
use App\Http\Requests\UpdatePortfolioRequest;
use App\Models\PortfolioItem;
use App\Services\PortfolioService;
use App\Services\StockService;
use Illuminate\Http\Request;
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

            // Load the user's portfolio together with current market prices
            'portfolio' => $this->portfolioService
                ->getPortfolioWithPrices(
                    auth()->user(),
                    $this->stockService
                ),

        ]);
    }

    public function store(StorePortfolioRequest $request)
    {
        // Create a new portfolio position using validated data
        $this->portfolioService->createPosition(
            auth()->user(),
            $request->validated()
        );

        return redirect()->route('portfolio.index');
    }

    public function update(UpdatePortfolioRequest $request, PortfolioItem $item)
    {
        // Ensure the authenticated user owns this portfolio item
        $this->authorize('update', $item);

        // Update the position with validated data
        $item->update(
            $request->validated()
        );

        return redirect()->route('portfolio.index');
    }

    public function destroy(PortfolioItem $item)
    {
        // Ensure the authenticated user can delete this position
        $this->authorize('delete', $item);

        $item->delete();

        return redirect()->route('portfolio.index');
    }
}