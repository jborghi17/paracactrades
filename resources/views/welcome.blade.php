<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'ParacTrades') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/cuadro.png') }}">
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        .cinzel-decorative-regular {
            font-family: "Cinzel Decorative", serif;
            font-weight: 400;
            font-style: normal;
        }

        .cinzel-decorative-bold {
            font-family: "Cinzel Decorative", serif;
            font-weight: 700;
            font-style: normal;
        }

        .cinzel-decorative-black {
            font-family: "Cinzel Decorative", serif;
            font-weight: 900;
            font-style: normal;
        }

        .btn-inicio {
            padding: 0.6rem 2rem;
            border-radius: 50px;
            border: 2px solid #d4af37;
            color: #d4af37;
            background-color: transparent;
            font-weight: 600;
            letter-spacing: 0.03em;
            transition: all 0.2s ease-in-out;
        }

        .btn-inicio:hover {
            background-color: #d4af37;
            color: #1a1a1a;
        }
    </style>
</head>

<body>
    <div
        class="d-flex flex-column align-items-center justify-content-center vh-100 text-center text-white position-relative"
        style="background-image: url('{{ asset('images/imagen-inicio.jpg') }}'); background-size: cover; background-position: center;">
        <div class="position-absolute top-0 start-0 w-100 h-100" style="background-color: rgba(0, 0, 0, 0.55);"></div>

        <div class="position-relative">
            <h1 class="mb-3 display-3 cinzel-decorative-black" style="letter-spacing: 0.05em; text-transform: uppercase;">
                {{ config('app.name', 'ParacTrades') }}
            </h1>
            <p class="mb-4">Registro diario de operaciones de futuros y cálculo de P&amp;L.</p>

            <div>
                @auth
                <a href="{{ route('dashboard') }}" class="btn btn-inicio">Ir al dashboard</a>
                @else
                <a href="{{ route('login') }}" class="btn btn-inicio me-2">Ingresar</a>
                <!-- <a href="{{ route('register') }}" class="btn btn-inicio">Registrarse</a> -->
                @endauth
            </div>
        </div>
    </div>
</body>

</html>