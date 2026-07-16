<?php

namespace App\Http\Controllers;

use App\Models\Watchlist;
use App\Models\WatchlistItem;
use App\Http\Requests\StoreWatchlistRequest;
use Inertia\Inertia;
use Inertia\Response;

class WatchlistController extends Controller
{
    public function index(): Response
    {
        // Load the user's watchlist together with its saved stocks
        $watchlist = auth()->user()
            ->watchlist()
            ->with('items')
            ->first();

        return Inertia::render('Watchlist/Index', [
            'watchlist' => $watchlist,
        ]);
    }

    public function store(StoreWatchlistRequest $request)
    {
        // Create a watchlist if the user doesn't already have one
        $watchlist = Watchlist::firstOrCreate([
            'user_id' => auth()->id(),
        ]);

        $data = $request->validated();

        // Prevent duplicate stocks from being added
        WatchlistItem::firstOrCreate([
            'watchlist_id' => $watchlist->id,
            'symbol' => $data['symbol'],
        ], [
            'company_name' => $data['company_name'],
        ]);

        return back();
    }

    public function destroy(WatchlistItem $item)
    {
        // Ensure the authenticated user owns this watchlist item
        $this->authorize('delete', $item);

        $item->delete();

        return back();
    }
}