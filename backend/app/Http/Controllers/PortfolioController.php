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
            'portfolio' => $this->portfolioService
                ->getPortfolioWithPrices(
                    auth()->user(),
                    $this->stockService
                ),
        ]);
    }

public function store(StorePortfolioRequest $request)
{
    $this->portfolioService->createPosition(
        auth()->user(),
        $request->validated()
    );

    return redirect()->route('portfolio.index');
}

public function update(UpdatePortfolioRequest $request, PortfolioItem $item)
{
    $this->authorize('update', $item);

    $item->update(
        $request->validated()
    );

    return redirect()->route('portfolio.index');
}

    public function destroy(PortfolioItem $item)
    {
        $this->authorize('delete', $item);

        $item->delete();

        return redirect()->route('portfolio.index');
    }
}