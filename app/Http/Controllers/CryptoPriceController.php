<?php

namespace App\Http\Controllers;

use App\Services\CoinGeckoClient;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CryptoPriceController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function show(Request $request, CoinGeckoClient $coinGecko): JsonResponse
    {
        $request->validate([
            'symbol' => ['required', 'string', 'max:20'],
        ]);

        $price = $coinGecko->getPriceInUsd($request->string('symbol'));

        if ($price === null) {
            return response()->json([
                'error' => 'No se encontró el precio para ese símbolo. Símbolos soportados: '.implode(', ', $coinGecko->supportedSymbols()),
            ], 404);
        }

        return response()->json(['price' => $price]);
    }
}
