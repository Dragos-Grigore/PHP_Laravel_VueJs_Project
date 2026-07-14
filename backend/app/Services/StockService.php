<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class StockService
{
    protected string $baseUrl = 'https://finnhub.io/api/v1';

    public function search(string $query): array
    {
        $response = Http::get($this->baseUrl . '/search', [
            'q' => $query,
            'token' => env('FINNHUB_API_KEY'),
        ]);

        return $response->json();
    }

    public function quote(string $symbol): array
    {
        $response = Http::get($this->baseUrl . '/quote', [
            'symbol' => $symbol,
            'token' => env('FINNHUB_API_KEY'),
        ]);

        return $response->json();
    }

    public function profile(string $symbol): array
    {
        $response = Http::get($this->baseUrl . '/stock/profile2', [
            'symbol' => $symbol,
            'token' => env('FINNHUB_API_KEY'),
        ]);

        return $response->json();
    }
    public function marketNews(): array
    {
        return Http::get(
            'https://finnhub.io/api/v1/news',
            [
                'category' => 'general',
                'token' => config('services.finnhub.key'),
            ]
        )->json();
    }
}