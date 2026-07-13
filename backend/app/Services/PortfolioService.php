<?php

namespace App\Services;

use App\Models\Portfolio;
use App\Models\PortfolioItem;

class PortfolioService
{
    public function getPortfolioWithPrices($user, StockService $stockService)
    {
        $portfolio = $user->portfolio()
            ->with('items')
            ->first();

        if (!$portfolio) {
            return null;
        }

        foreach ($portfolio->items as $item) {

            $quote = $stockService->quote($item->symbol);

            $item->current_price = $quote['c'] ?? 0;

            $item->current_value =
                $item->current_price * $item->quantity;

            $item->profit =
                ($item->current_price - $item->buy_price)
                * $item->quantity;
        }

        return $portfolio;
    }

    public function createPosition($user, array $data)
    {
        $portfolio = Portfolio::firstOrCreate([
            'user_id' => $user->id,
        ]);

        PortfolioItem::create([
            'portfolio_id' => $portfolio->id,
            'symbol' => $data['symbol'],
            'company_name' => $data['company_name'],
            'quantity' => $data['quantity'],
            'buy_price' => $data['buy_price'],
            'purchase_date' => now()->toDateString(),
        ]);
    }
}