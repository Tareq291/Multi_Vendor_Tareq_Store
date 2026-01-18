<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class CurrencyConverter
{
    private string $apikey;

    public function __construct(string $apikey)
    {
        $this->apikey = $apikey;
    }

    /**
     * Convert currency using ExchangeRate-API
     */
    public function convert(string $from, string $to, float $amount = 1): float
    {
        // API URL structure for ExchangeRate-API
        $url = "https://v6.exchangerate-api.com/v6/{$this->apikey}/latest/{$from}";

        // Send request
        $response = Http::get($url);

        // If API fails
        if ($response->failed()) {
            throw new \Exception("API request failed: " . $response->body());
        }

        $data = $response->json();

        // API returns conversion rates under 'conversion_rates'
        if (!isset($data['conversion_rates'][$to])) {
            throw new \Exception("Currency {$to} not found in API response.");
        }

        $rate = $data['conversion_rates'][$to];

        return $rate * $amount;
    }
}