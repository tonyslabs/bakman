@if (session('status'))
    <div x-data="{ open: true }"
         x-show="open"
         x-transition.opacity.duration.150ms
         role="status"
         aria-live="polite"
         {{ $attributes->merge(['class' => 'mb-4 flex items-center justify-between gap-3 rounded-lg border border-emerald-500/25 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-300']) }}>
        <div class="flex items-center gap-2.5">
            <span aria-hidden="true" class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-emerald-500/20 text-xs font-semibold text-emerald-300">✓</span>
            <span>{{ session('status') }}</span>
        </div>
        <button type="button"
                @click="open = false"
                aria-label="Cerrar aviso"
                class="rounded p-1 text-emerald-300/70 transition-colors hover:bg-emerald-500/15 hover:text-emerald-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400">
            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>
@endif
