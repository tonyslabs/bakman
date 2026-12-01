@props(['label', 'open' => false, 'addHref' => null, 'addTitle' => 'Agregar'])

<div x-data="{ open: {{ $open ? 'true' : 'false' }} }">
    <div class="flex items-center gap-1">
        <button type="button"
                @click="open = !open"
                :aria-expanded="open"
                class="group flex flex-1 items-center justify-between rounded-md px-2.5 py-2 text-xs font-semibold uppercase tracking-wider text-zinc-400 transition-colors duration-150 hover:bg-zinc-900/70 hover:text-zinc-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-500/80">
            <span class="flex items-center gap-2.5 truncate">
                @isset($icon)
                    <span class="shrink-0 text-zinc-500 transition-colors group-hover:text-zinc-300" aria-hidden="true">{{ $icon }}</span>
                @endisset
                <span class="truncate">{{ $label }}</span>
            </span>
            <svg :class="open ? 'rotate-90 text-zinc-300' : 'text-zinc-500'" class="h-3.5 w-3.5 shrink-0 transition-transform duration-150" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
        </button>
        @if ($addHref)
            <a href="{{ $addHref }}"
               title="{{ $addTitle }}"
               aria-label="{{ $addTitle }}"
               class="flex h-7 w-7 shrink-0 items-center justify-center rounded-md text-zinc-400 transition-colors duration-150 hover:bg-zinc-900 hover:text-red-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-500/80">
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v14M5 12h14" /></svg>
            </a>
        @endif
    </div>
    <div x-show="open"
         x-transition:enter="transition ease-out duration-150"
         x-transition:enter-start="opacity-0 -translate-y-1"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-100"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-1"
         class="mt-1 ml-4 space-y-0.5 border-l border-zinc-800/80 pl-2.5">
        {{ $slot }}
    </div>
</div>
