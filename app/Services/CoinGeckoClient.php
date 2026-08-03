<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CoinGeckoClient
{
    /**
     * Símbolos comunes soportados, mapeados al id que usa CoinGecko.
     * CoinGecko no identifica monedas por ticker (hay tickers duplicados
     * entre distintos proyectos), así que hace falta este mapeo manual.
     */
    private const SYMBOL_MAP = [
        'BTC' => 'bitcoin',
        'ETH' => 'ethereum',
        'USDT' => 'tether',
        'BNB' => 'binancecoin',
        'SOL' => 'solana',
        'XRP' => 'ripple',
        'USDC' => 'usd-coin',
        'ADA' => 'cardano',
        'DOGE' => 'dogecoin',
        'AVAX' => 'avalanche-2',
        'TRX' => 'tron',
        'DOT' => 'polkadot',
        'MATIC' => 'matic-network',
        'LINK' => 'chainlink',
        'TON' => 'the-open-network',
        'SHIB' => 'shiba-inu',
        'LTC' => 'litecoin',
        'BCH' => 'bitcoin-cash',
        'UNI' => 'uniswap',
        'ATOM' => 'cosmos',
    ];

    private const BASE_URL = 'https://api.coingecko.com/api/v3';

    /**
     * Precio actual en USD para un símbolo soportado, o null si no se
     * reconoce el símbolo o falla la consulta a CoinGecko.
     */
    public function getPriceInUsd(string $symbol): ?float
    {
        $coinId = self::SYMBOL_MAP[strtoupper(trim($symbol))] ?? null;

        if ($coinId === null) {
            return null;
        }

        return Cache::remember(
            "coingecko:price:{$coinId}",
            now()->addSeconds(30),
            function () use ($coinId) {
                try {
                    $response = Http::timeout(5)
                        ->withHeaders(array_filter([
                            'x-cg-demo-api-key' => config('services.coingecko.api_key'),
                        ]))
                        ->get(self::BASE_URL.'/simple/price', [
                            'ids' => $coinId,
                            'vs_currencies' => 'usd',
                        ]);

                    if (! $response->successful()) {
                        Log::warning('CoinGecko request failed', ['status' => $response->status()]);

                        return null;
                    }

                    return $response->json("{$coinId}.usd");
                } catch (\Throwable $e) {
                    Log::warning('CoinGecko request errored', ['message' => $e->getMessage()]);

                    return null;
                }
            }
        );
    }

    /**
     * @return array<int, string>
     */
    public function supportedSymbols(): array
    {
        return array_keys(self::SYMBOL_MAP);
    }
}
