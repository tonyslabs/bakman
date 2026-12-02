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
                html{color-scheme:dark;scroll-behavior:smooth}
                body{background-color:#050507;color:#e4e4e7}
                ::selection{background-color:rgba(239,68,68,.3);color:#fef2f2}
                [x-cloak]{display:none!important}
                input:-webkit-autofill,input:-webkit-autofill:hover,input:-webkit-autofill:focus,textarea:-webkit-autofill,select:-webkit-autofill{-webkit-text-fill-color:#f4f4f5;-webkit-box-shadow:0 0 0 1000px #09090b inset;transition:background-color 5000s ease-in-out 0s}
                *{scrollbar-width:thin;scrollbar-color:#27272a transparent}
            </style>
        @endif
    </head>
    <body class="font-sans antialiased bg-[#050507] text-zinc-200 selection:bg-red-500/30 selection:text-red-100">
        <div x-data="{ mobileOpen: false }" @keydown.escape.window="mobileOpen = false" class="min-h-screen flex">

            <!-- Mobile overlay -->
            <div x-show="mobileOpen" x-cloak
                 x-transition:enter="transition-opacity ease-out duration-200"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition-opacity ease-in duration-150"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 @click="mobileOpen = false"
                 class="fixed inset-0 z-30 bg-black/75 backdrop-blur-sm lg:hidden"></div>

            <!-- Sidebar -->
            <aside
                :class="mobileOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
                aria-label="Navegación principal"
                class="fixed inset-y-0 left-0 z-40 flex w-64 shrink-0 flex-col border-r border-zinc-800/80 bg-zinc-950 transition-transform duration-200 ease-out lg:sticky lg:top-0 lg:h-screen lg:translate-x-0"
            >
                <!-- Brand -->
                <div class="flex h-16 shrink-0 items-center justify-between border-b border-zinc-800/80 px-5">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 rounded-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-500/70">
                        <span class="h-2 w-2 rounded-full bg-red-500 shadow-[0_0_8px_rgba(239,68,68,0.65)]" aria-hidden="true"></span>
                        <span class="font-display text-lg tracking-wide text-zinc-100">BACKEND<span class="text-red-500">·</span>MANAGER</span>
                    </a>
                    <button type="button" @click="mobileOpen = false" aria-label="Cerrar menú"
                            class="rounded-lg p-1.5 text-zinc-400 transition-colors hover:bg-zinc-900 hover:text-zinc-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-500/70 lg:hidden">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <nav class="flex-1 space-y-1.5 overflow-y-auto px-3 py-4">
                    <x-sidebar-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        <x-slot name="icon">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                            </svg>
                        </x-slot>
                        {{ __('Dashboard') }}
                    </x-sidebar-link>

                    <x-sidebar-group label="Bases de datos" :open="request()->routeIs('database-connections.*') || request()->routeIs('database-migrations.*') || request()->routeIs('database-diff.*') || request()->routeIs('database-diff-syncs.*')">
                        <x-slot name="icon">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 6.375c0 2.278-3.694 4.125-8.25 4.125S3.75 8.653 3.75 6.375m16.5 0c0-2.278-3.694-4.125-8.25-4.125S3.75 4.097 3.75 6.375m16.5 0v11.25c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125V6.375m16.5 0v3.75m-16.5-3.75v3.75m16.5 0v3.75C20.25 16.153 16.556 18 12 18s-8.25-1.847-8.25-4.125v-3.75" />
                            </svg>
                        </x-slot>
                        <x-sidebar-link :href="route('database-connections.index')" :active="request()->routeIs('database-connections.*')">
                            {{ __('Conexiones') }}
                        </x-sidebar-link>
                        <x-sidebar-link :href="route('database-migrations.index')" :active="request()->routeIs('database-migrations.*')">
                            {{ __('Migraciones') }}
                        </x-sidebar-link>
                        <x-sidebar-link :href="route('database-diff.create')" :active="request()->routeIs('database-diff.*')">
                            {{ __('Comparar') }}
                        </x-sidebar-link>
                        <x-sidebar-link :href="route('database-diff-syncs.index')" :active="request()->routeIs('database-diff-syncs.*')">
                            {{ __('Sincronizaciones') }}
                        </x-sidebar-link>
                    </x-sidebar-group>

                    @php($disks = \App\Models\StorageDisk::orderBy('id')->get(['id', 'name']))
                    <x-sidebar-group label="Almacenamiento" :open="request()->routeIs('files.*') || request()->routeIs('storage-disks.*')"
                        :add-href="route('storage-disks.create')" add-title="Nuevo disco">
                        <x-slot name="icon">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 0 1 4.5 9.75h15A2.25 2.25 0 0 1 21.75 12v.75m-8.69-6.44-2.12-2.12a1.5 1.5 0 0 0-1.061-.44H4.5A2.25 2.25 0 0 0 2.25 6v12a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9a2.25 2.25 0 0 0-2.25-2.25h-5.379a1.5 1.5 0 0 1-1.06-.44Z" />
                            </svg>
                        </x-slot>
                        @forelse ($disks as $disk)
                            <x-sidebar-link :href="route('files.show', $disk)" :active="request()->route('disk')?->id === $disk->id">
                                {{ $disk->name }}
                            </x-sidebar-link>
                        @empty
                            <x-sidebar-link :href="route('storage-disks.create')" :active="request()->routeIs('storage-disks.create')">
                                {{ __('Nuevo disco') }}
                            </x-sidebar-link>
                        @endforelse
                    </x-sidebar-group>

                    <x-sidebar-group label="Lab" :open="request()->routeIs('lab.*')">
                        <x-slot name="icon">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 14.25h13.5m-13.5 0a3 3 0 0 1-3-3m3 3a3 3 0 1 0 0 6h13.5a3 3 0 1 0 0-6m-16.5-3a3 3 0 0 1 3-3h13.5a3 3 0 0 1 3 3m-19.5 0a4.5 4.5 0 0 1 .9-2.7L5.737 5.1a3.375 3.375 0 0 1 2.7-1.35h7.126c1.062 0 2.062.5 2.7 1.35l2.587 3.45a4.5 4.5 0 0 1 .9 2.7m0 0a3 3 0 0 1-3 3m0 3h.008v.008h-.008v-.008Zm0-6h.008v.008h-.008v-.008Zm-3 6h.008v.008h-.008v-.008Zm0-6h.008v.008h-.008v-.008Z" />
                            </svg>
                        </x-slot>
                        <x-sidebar-link :href="route('lab.show', 'develop')" :active="request()->route('module') === 'develop'">
                            {{ __('Develop') }}
                        </x-sidebar-link>
                        <x-sidebar-link :href="route('lab.show', 'homelab')" :active="request()->route('module') === 'homelab'">
                            {{ __('Homelab') }}
                        </x-sidebar-link>
                    </x-sidebar-group>

                    <x-sidebar-group label="Jobs" :open="request()->routeIs('monitor') || request()->routeIs('backup-jobs.*')">
                        <x-slot name="icon">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                        </x-slot>
                        <x-sidebar-link :href="route('monitor')" :active="request()->routeIs('monitor')">
                            {{ __('Monitor') }}
                        </x-sidebar-link>
                        <x-sidebar-link :href="route('backup-jobs.index')" :active="request()->routeIs('backup-jobs.*')">
                            {{ __('Jobs') }}
                        </x-sidebar-link>
                    </x-sidebar-group>

                    <x-sidebar-group label="SSH" :open="request()->routeIs('targets.*') || request()->routeIs('settings.ssh-key')">
                        <x-slot name="icon">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m6.75 7.5 3 2.25-3 2.25m4.5 0h3m-9 8.25h13.5A2.25 2.25 0 0 0 21 18V6a2.25 2.25 0 0 0-2.25-2.25H5.25A2.25 2.25 0 0 0 3 6v12a2.25 2.25 0 0 0 2.25 2.25Z" />
                            </svg>
                        </x-slot>
                        <x-sidebar-link :href="route('targets.index')" :active="request()->routeIs('targets.*')">
                            {{ __('Targets') }}
                        </x-sidebar-link>
                        <x-sidebar-link :href="route('settings.ssh-key')" :active="request()->routeIs('settings.ssh-key')">
                            {{ __('Clave SSH') }}
                        </x-sidebar-link>
                    </x-sidebar-group>

                    <div class="pt-2 mt-2 border-t border-zinc-800/70">
                        <x-sidebar-link :href="route('settings.edit')" :active="request()->routeIs('settings.edit')">
                            <x-slot name="icon">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.325.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 0 1 1.37.49l1.296 2.247a1.125 1.125 0 0 1-.26 1.431l-1.003.827c-.293.241-.438.613-.43.992a7.723 7.723 0 0 1 0 .255c-.008.378.137.75.43.991l1.004.827c.424.35.534.955.26 1.43l-1.298 2.247a1.125 1.125 0 0 1-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.47 6.47 0 0 1-.22.128c-.331.183-.581.495-.644.869l-.213 1.281c-.09.543-.56.94-1.11.94h-2.594c-.55 0-1.019-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 0 1-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 0 1-1.369-.49l-1.297-2.247a1.125 1.125 0 0 1 .26-1.431l1.004-.827c.292-.24.437-.613.43-.991a6.932 6.932 0 0 1 0-.255c.007-.38-.138-.751-.43-.992l-1.004-.827a1.125 1.125 0 0 1-.26-1.43l1.297-2.247a1.125 1.125 0 0 1 1.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.086.22-.128.332-.183.582-.495.644-.869l.214-1.28Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                </svg>
                            </x-slot>
                            {{ __('Ajustes') }}
                        </x-sidebar-link>
                    </div>
                </nav>

                <!-- User area -->
                <div class="shrink-0 border-t border-zinc-800/80 p-3">
                    <x-dropdown align="top-left" width="full">
                        <x-slot name="trigger">
                            <button type="button" class="flex w-full items-center justify-between gap-2 rounded-lg px-2.5 py-2 text-sm text-zinc-200 transition-colors duration-150 hover:bg-zinc-900 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-500/70">
                                <span class="flex items-center gap-2.5 min-w-0">
                                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-zinc-900 text-xs font-semibold uppercase text-zinc-200 ring-1 ring-zinc-700/80" aria-hidden="true">
                                        {{ mb_substr(Auth::user()->name, 0, 1) }}
                                    </span>
                                    <span class="truncate font-medium">{{ Auth::user()->name }}</span>
                                </span>
                                <svg class="h-4 w-4 shrink-0 text-zinc-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M10 3a.75.75 0 0 1 .55.24l3.25 3.5a.75.75 0 1 1-1.1 1.02L10 4.852 7.3 7.76a.75.75 0 0 1-1.1-1.02l3.25-3.5A.75.75 0 0 1 10 3Zm-3.76 9.2a.75.75 0 0 1 1.06.04l2.7 2.908 2.7-2.908a.75.75 0 1 1 1.1 1.02l-3.25 3.5a.75.75 0 0 1-1.1 0l-3.25-3.5a.75.75 0 0 1 .04-1.06Z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">
                                <svg class="h-4 w-4 text-zinc-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                                </svg>
                                {{ __('Perfil') }}
                            </x-dropdown-link>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault(); this.closest('form').submit();">
                                    <svg class="h-4 w-4 text-zinc-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                                    </svg>
                                    {{ __('Cerrar sesión') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                </div>
            </aside>

            <!-- Main column -->
            <div class="flex min-w-0 flex-1 flex-col">
                <!-- Mobile top bar -->
                <div class="sticky top-0 z-20 flex h-14 items-center gap-3 border-b border-zinc-800/80 bg-zinc-950/90 px-4 backdrop-blur-md lg:hidden">
                    <button type="button" @click="mobileOpen = true" :aria-expanded="mobileOpen.toString()" aria-label="Abrir menú"
                            class="rounded-lg p-2 text-zinc-300 transition-colors hover:bg-zinc-900 hover:text-zinc-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-500/70">
                        <svg class="h-5 w-5" stroke="currentColor" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
                        <span class="h-2 w-2 rounded-full bg-red-500" aria-hidden="true"></span>
                        <span class="font-display text-base tracking-wide text-zinc-100">BACKEND<span class="text-red-500">·</span>MANAGER</span>
                    </a>
                </div>

                @isset($header)
                    <header class="sticky top-14 z-10 border-b border-zinc-800/80 bg-zinc-950/85 backdrop-blur-md lg:top-0">
                        <div class="mx-auto max-w-7xl px-4 py-4 font-display sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </header>
                @endisset

                <main class="flex-1">
                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>
