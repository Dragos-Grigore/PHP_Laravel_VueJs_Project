<?php

namespace Tests\Feature;

use App\Models\Portfolio;
use App\Models\PortfolioItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioPolicyTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_cannot_update_another_users_portfolio_item(): void
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();

        $portfolio = Portfolio::create([
            'user_id' => $user1->id,
        ]);

        $item = PortfolioItem::create([
            'portfolio_id' => $portfolio->id,
            'symbol' => 'AAPL',
            'company_name' => 'Apple',
            'quantity' => 5,
            'buy_price' => 200,
            'purchase_date' => now(),
        ]);

        $response = $this
            ->actingAs($user2)
            ->patch(route('portfolio.update', $item), [
                'quantity' => 10,
                'buy_price' => 250,
            ]);

        $response->assertForbidden();
    }

    public function test_user_cannot_delete_another_users_portfolio_item(): void
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();

        $portfolio = Portfolio::create([
            'user_id' => $user1->id,
        ]);

        $item = PortfolioItem::create([
            'portfolio_id' => $portfolio->id,
            'symbol' => 'AAPL',
            'company_name' => 'Apple',
            'quantity' => 5,
            'buy_price' => 200,
            'purchase_date' => now(),
        ]);

        $response = $this
            ->actingAs($user2)
            ->delete(route('portfolio.destroy', $item));

        $response->assertForbidden();
    }
}