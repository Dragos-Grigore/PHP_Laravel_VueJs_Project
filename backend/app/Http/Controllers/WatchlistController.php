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
    $watchlist = Watchlist::firstOrCreate([
        'user_id' => auth()->id(),
    ]);

    $data = $request->validated();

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
$this->authorize('delete', $item);

$item->delete();

return back();
    }
}