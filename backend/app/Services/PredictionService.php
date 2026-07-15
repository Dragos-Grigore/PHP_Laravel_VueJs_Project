<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class PredictionService
{
    public function predict(string $symbol): array
    {
        return Cache::remember(
            "prediction_{$symbol}",
            now()->addMinutes(30),
            function () use ($symbol) {

                return Http::get(
                    "http://host.docker.internal:8000/predict/{$symbol}"
                )->json();

            }
        );
    }
}