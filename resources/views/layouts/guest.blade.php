<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="color-scheme" content="dark">

        <title>{{ config('app.name', 'Backend Manager') }}</title>

        <link rel="icon" type="image/svg+xml" href="/favicon.svg">
        <link rel="icon" href="/favicon.ico" sizes="48x48">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Doto:wght@400..900&display=swap" rel="stylesheet" />

        <!-- Styles & Scripts -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <script>
                tailwind = { config: {
                    darkMode: 'class',
                    theme: {
                        extend: {
                            fontFamily: {
                                sans: ['Figtree', 'ui-sans-serif', 'system-ui'],
                                display: ['Doto', 'ui-sans-serif', 'system-ui'],
                            },
                        },
                    },
                } };
            </script>
            <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
            <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
            <style>
                html{color-scheme:dark}
                body{background-color:#050507;color:#e4e4e7}
                ::selection{background-color:rgba(239,68,68,.3);color:#fef2f2}
                [x-cloak]{display:none!important}
                input:-webkit-autofill,input:-webkit-autofill:hover,input:-webkit-autofill:focus{-webkit-text-fill-color:#f4f4f5;-webkit-box-shadow:0 0 0 1000px #09090b inset;transition:background-color 5000s ease-in-out 0s}
            </style>
        @endif
    </head>
    <body class="font-sans text-zinc-200 antialiased bg-[#050507] selection:bg-red-500/30 selection:text-red-100">
        <div class="relative flex min-h-screen flex-col items-center justify-center px-4 py-10 bg-[radial-gradient(ellipse_at_top,rgba(239,68,68,0.08),transparent_55%)]">
            <a href="/" class="flex items-center gap-2.5 rounded-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-500/70">
                <span class="h-2.5 w-2.5 rounded-full bg-red-500 shadow-[0_0_10px_rgba(239,68,68,0.65)]" aria-hidden="true"></span>
                <span class="font-display text-2xl tracking-wide text-zinc-100">BACKEND<span class="text-red-500">·</span>MANAGER</span>
            </a>

            <div class="mt-7 w-full max-w-md overflow-hidden rounded-xl border border-zinc-800/90 bg-zinc-900/80 px-6 py-6 shadow-[inset_0_1px_0_0_rgba(255,255,255,0.04),0_20px_50px_-12px_rgba(0,0,0,0.75)] sm:px-7 sm:py-7">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
