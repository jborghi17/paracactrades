<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'ParacTrades') }}</title>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>
    <div class="d-flex flex-column align-items-center justify-content-center vh-100 text-center">
        <h1 class="mb-3">{{ config('app.name', 'ParacTrades') }}</h1>
        <p class="text-muted mb-4">Registro diario de operaciones de futuros y cálculo de P&amp;L.</p>

        <div>
            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-primary">Ir al dashboard</a>
            @else
                <a href="{{ route('login') }}" class="btn btn-primary me-2">Ingresar</a>
                <a href="{{ route('register') }}" class="btn btn-outline-secondary">Registrarse</a>
            @endauth
        </div>
    </div>
</body>
</html>
