<?php

namespace App\Services;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class StockService
{
    protected string $baseUrl = 'https://finnhub.io/api/v1';

public function search(string $query): array
{
    return Cache::remember(
        "search_" . md5($query),
        now()->addMinutes(30),
        function () use ($query) {

            return Http::get(
                $this->baseUrl . '/search',
                [
                    'q' => $query,
                    'token' => env('FINNHUB_API_KEY'),
                ]
            )->json();

        }
    );
}

public function quote(string $symbol): array
{
    return Cache::remember(
        "quote_{$symbol}",
        now()->addMinutes(1),
        function () use ($symbol) {

            return Http::get(
                $this->baseUrl . '/quote',
                [
                    'symbol' => $symbol,
                    'token' => env('FINNHUB_API_KEY'),
                ]
            )->json();

        }
    );
}

public function profile(string $symbol): array
{
    return Cache::remember(
        "profile_{$symbol}",
        now()->addDay(),
        function () use ($symbol) {

            return Http::get(
                $this->baseUrl . '/stock/profile2',
                [
                    'symbol' => $symbol,
                    'token' => env('FINNHUB_API_KEY'),
                ]
            )->json();

        }
    );
}
public function marketNews(): array
{
    return Cache::remember(
        "market_news",
        now()->addMinutes(15),
        function () {

            return Http::get(
                'https://finnhub.io/api/v1/news',
                [
                    'category' => 'general',
                    'token' => config('services.finnhub.key'),
                ]
            )->json();

        }
    );
}
}