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
</head>

<body class="font-sans antialiased">
    <div class="min-h-screen bg-gray-50">

        <x-sidebar />

        <div class="min-h-screen ml-64">

            @if (isset($header))
                <header class="bg-white shadow-sm">
                    <div class="px-8 py-6">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <main class="px-8 pt-0 pb-8 sm:px-10 lg:px-12">
                {{ $slot }}
            </main>

        </div>
    </div>

    @stack('scripts')
</body>

</html>
