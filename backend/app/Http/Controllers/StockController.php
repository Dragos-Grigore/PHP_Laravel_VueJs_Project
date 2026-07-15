<?php

namespace App\Http\Controllers;

use App\Services\PredictionService;
use App\Services\StockService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class StockController extends Controller
{
    public function __construct(
        protected StockService $stockService,
        protected PredictionService $predictionService,
    ) {}

    public function index(): Response
    {
        return Inertia::render('Stocks/Index');
    }

    public function search(Request $request)
    {
        return response()->json(
            $this->stockService->search($request->q)
        );
    }

    public function show(string $symbol): Response
    {
        $quote = $this->stockService->quote($symbol);
        $profile = $this->stockService->profile($symbol);

        $prediction = $this->predictionService->predict($symbol);

        $isInWatchlist = false;
        $watchlistItemId = null;

        $watchlist = auth()->user()->watchlist;

        if ($watchlist) {
            $item = $watchlist->items()
                ->where('symbol', $symbol)
                ->first();

            if ($item) {
                $isInWatchlist = true;
                $watchlistItemId = $item->id;
            }
        }

        return Inertia::render('Stocks/Show', [
            'quote' => $quote,
            'profile' => $profile,
            'prediction' => $prediction,
            'isInWatchlist' => $isInWatchlist,
            'watchlistItemId' => $watchlistItemId,
        ]);
    }
}