<x-guest-layout>
    <div class="space-y-5 text-center">
        <div>
            <h1 class="font-display text-xl font-semibold text-zinc-100">Panel de backend</h1>
            <p class="mt-2 text-sm text-zinc-400">Backups, bases de datos, scripts y servicios en un solo lugar.</p>
        </div>

        @if (Route::has('login'))
            <div class="flex flex-wrap items-center justify-center gap-3 pt-1">
                @auth
                    <x-button-link :href="url('/dashboard')" class="px-4 py-2 text-sm">Dashboard</x-button-link>
                @else
                    <x-button-link :href="route('login')" class="px-4 py-2 text-sm">Iniciar sesión</x-button-link>
                    @if (Route::has('register'))
                        <x-button-link :href="route('register')" variant="secondary" class="px-4 py-2 text-sm">Registrarse</x-button-link>
                    @endif
                @endauth
            </div>
        @endif
    </div>
</x-guest-layout>
