<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class CurrencyService
{
    public function latest(): array
    {
        return Http::get(
            'https://api.frankfurter.app/latest',
            [
                'from' => 'USD',
                'to' => 'RON,EUR'
            ]
        )->json();
    }
}