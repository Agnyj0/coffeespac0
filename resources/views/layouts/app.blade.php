<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'CoffeeSpace') }}</title>

    <link rel="shortcut icon" href="/favicon.png?v=999">
    <link rel="icon" href="/favicon.png?v=999">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-[#f6f3ef] text-gray-800">

    <div class="min-h-screen flex flex-col">

        <!-- PAGE CONTENT -->
        <main class="flex-1">
            {{ $slot }}
        </main>

        <!-- FOOTER -->
        <footer class="border-t border-[#e7dfd8] bg-white/80 backdrop-blur-md">
            <div class="max-w-7xl mx-auto px-6 py-6 flex flex-col md:flex-row items-center justify-between">

                <div>
                    <h2 class="text-lg font-semibold text-[#2b1d18]">
                        CoffeeSpace
                    </h2>

                    <p class="text-sm text-gray-500 mt-1">
                        Modern coffee shop management dashboard
                    </p>
                </div>

                <div class="mt-4 md:mt-0 text-sm text-gray-400">
                    © {{ date('Y') }} CoffeeSpace. All rights reserved.
                </div>

            </div>
        </footer>

    </div>

</body>

</html>