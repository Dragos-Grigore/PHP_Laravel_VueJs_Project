<?php

namespace App\Http\Controllers;

use App\Models\Watchlist;
use App\Models\WatchlistItem;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class WatchlistController extends Controller
{
    public function index(): Response
    {
        $watchlist = auth()->user()
            ->watchlist()
            ->with('items')
            ->first();

        return Inertia::render('Watchlist/Index', [
            'watchlist' => $watchlist,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'symbol' => ['required', 'string'],
            'company_name' => ['required', 'string'],
        ]);

        $watchlist = Watchlist::firstOrCreate([
            'user_id' => auth()->id(),
        ]);

        WatchlistItem::firstOrCreate([
            'watchlist_id' => $watchlist->id,
            'symbol' => $request->symbol,
        ], [
            'company_name' => $request->company_name,
        ]);

        return back();
    }
}