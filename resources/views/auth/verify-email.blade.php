<x-guest-layout>
    <h1 class="mb-2 font-display text-lg font-semibold text-zinc-100">Verificar correo</h1>
    <p class="mb-5 text-sm text-zinc-400">
        Revisa tu correo y abre el enlace de verificación.
    </p>

    @if (session('status') == 'verification-link-sent')
        <div role="status" class="mb-4 rounded-lg border border-emerald-500/25 bg-emerald-500/10 px-3.5 py-2.5 text-sm font-medium text-emerald-300">
            Se envió un nuevo enlace de verificación a tu correo.
        </div>
    @endif

    <div class="flex items-center justify-between gap-3 pt-1">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <x-primary-button>
                Reenviar enlace
            </x-primary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="rounded text-xs font-medium text-zinc-400 transition-colors hover:text-zinc-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-500 focus-visible:ring-offset-2 focus-visible:ring-offset-zinc-900">
                Cerrar sesión
            </button>
        </form>
    </div>
</x-guest-layout>
