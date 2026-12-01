<x-guest-layout>
    <h1 class="mb-5 font-display text-lg font-semibold text-zinc-100">Iniciar sesión</h1>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Usuario')" />
            <x-text-input id="email" class="mt-1.5 block w-full" type="text" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <div>
            <x-input-label for="password" :value="__('Contraseña')" />
            <x-text-input id="password" class="mt-1.5 block w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <div class="flex items-center justify-between gap-2 pt-1">
            <label for="remember_me" class="inline-flex cursor-pointer items-center gap-2">
                <input id="remember_me" type="checkbox" class="rounded border-zinc-700 bg-zinc-950 text-red-600 shadow-sm focus:ring-red-500 focus:ring-offset-zinc-900" name="remember">
                <span class="text-sm text-zinc-300">Recordar sesión</span>
            </label>

            @if (Route::has('password.request'))
                <a class="rounded text-xs font-medium text-zinc-400 transition-colors hover:text-zinc-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-500 focus-visible:ring-offset-2 focus-visible:ring-offset-zinc-900" href="{{ route('password.request') }}">
                    Recuperar contraseña
                </a>
            @endif
        </div>

        <div class="pt-2">
            <x-primary-button class="w-full">
                Entrar
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
