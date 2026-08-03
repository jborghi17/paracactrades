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

        .auth-bg {
            background-image: url('{{ asset('images/imagen-inicio.jpg') }}');
            background-size: cover;
            background-position: center;
            min-height: 100vh;
        }

        .auth-overlay {
            background-color: rgba(0, 0, 0, 0.6);
            min-height: 100vh;
        }

        .auth-card {
            background-color: rgba(20, 20, 20, 0.85);
            border: 1px solid rgba(212, 175, 55, 0.4);
            color: #fff;
        }

        .auth-card a {
            color: #d4af37;
        }

        .auth-card a:hover {
            color: #e8c766;
        }
    </style>
</head>

<body>
    <div class="auth-bg">
        <div class="auth-overlay d-flex align-items-center justify-content-center py-5">
            <div class="w-100 px-3" style="max-width: 480px;">
                <div class="text-center mb-4">
                    <a href="{{ url('/') }}" class="text-decoration-none text-white cinzel-decorative-black d-inline-block" style="font-size: 1.75rem; letter-spacing: 0.05em; text-transform: uppercase;">
                        {{ config('app.name', 'ParacTrades') }}
                    </a>
                </div>

                <div class="card auth-card shadow">
                    <div class="card-body p-4">
                        @yield('content')
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
