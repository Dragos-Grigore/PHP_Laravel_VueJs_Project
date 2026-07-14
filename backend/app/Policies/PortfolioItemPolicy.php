<?php

namespace App\Policies;

use App\Models\PortfolioItem;
use App\Models\User;

class PortfolioItemPolicy
{
    public function update(User $user, PortfolioItem $portfolioItem): bool
    {
        return $portfolioItem->portfolio->user_id === $user->id;
    }

    public function delete(User $user, PortfolioItem $portfolioItem): bool
    {
        return $portfolioItem->portfolio->user_id === $user->id;
    }
}