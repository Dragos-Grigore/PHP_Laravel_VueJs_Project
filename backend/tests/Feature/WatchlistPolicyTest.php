<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Watchlist;
use App\Models\WatchlistItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WatchlistPolicyTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_cannot_delete_another_users_watchlist_item(): void
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();

        $watchlist = Watchlist::create([
            'user_id' => $user1->id,
        ]);

        $item = WatchlistItem::create([
            'watchlist_id' => $watchlist->id,
            'symbol' => 'AAPL',
            'company_name' => 'Apple Inc',
        ]);

        $response = $this
            ->actingAs($user2)
            ->delete(route('watchlist.destroy', $item));

        $response->assertForbidden();
    }

    public function test_user_can_delete_own_watchlist_item(): void
    {
        $user = User::factory()->create();

        $watchlist = Watchlist::create([
            'user_id' => $user->id,
        ]);

        $item = WatchlistItem::create([
            'watchlist_id' => $watchlist->id,
            'symbol' => 'AAPL',
            'company_name' => 'Apple Inc',
        ]);

        $response = $this
            ->actingAs($user)
            ->delete(route('watchlist.destroy', $item));

        $response->assertRedirect();

        $this->assertDatabaseMissing('watchlist_items', [
            'id' => $item->id,
        ]);
    }
}