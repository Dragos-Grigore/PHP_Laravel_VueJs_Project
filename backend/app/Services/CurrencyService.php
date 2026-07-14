<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class CurrencyService
{
    public function latest(): array
    {
        return Cache::remember(
            'currencies',
            now()->addHour(),
            function () {

                return Http::get(
                    'https://api.frankfurter.app/latest',
                    [
                        'from' => 'USD',
                        'to' => 'RON,EUR',
                    ]
                )->json();

            }
        );
    }
}