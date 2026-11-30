<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'ScanKopi') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .animate-float {
            animation: float 3s ease-in-out infinite;
        }

        .animation-delay-1000 { animation-delay: 1000ms; }
        .animation-delay-2000 { animation-delay: 2000ms; }
    </style>
</head>

<body class="font-sans antialiased">

    <div class="relative flex min-h-screen items-center justify-center overflow-x-hidden bg-gradient-to-br from-green-50 via-white to-yellow-50 px-4 py-10">

        <!-- Background Elements -->
        <div class="pointer-events-none absolute inset-0 overflow-hidden">
            <div class="absolute -left-20 -top-20 h-72 w-72 rounded-full bg-green-200 opacity-70 blur-xl animate-float"></div>

            <div class="absolute -right-20 top-40 h-72 w-72 rounded-full bg-yellow-200 opacity-70 blur-xl animate-float animation-delay-1000"></div>

            <div class="absolute bottom-0 left-1/2 h-72 w-72 -translate-x-1/2 rounded-full bg-green-300 opacity-70 blur-xl animate-float animation-delay-2000"></div>
        </div>

        <!-- Login Card -->
        <div class="relative z-10 w-full max-w-md rounded-2xl border border-white/70 bg-white/85 px-6 py-8 shadow-xl backdrop-blur-md sm:px-10">

            <!-- Logo -->
            <div class="mb-5 text-center">
                <img
                    src="{{ asset('images/logo-scankopi.png') }}"
                    alt="Logo ScanKopi"
                    class="mx-auto h-20 w-auto object-contain"
                >
            </div>

            <!-- Login Form -->
            {{ $slot }}

        </div>
    </div>

</body>
</html>
