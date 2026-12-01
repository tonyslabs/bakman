{{-- Botón principal o secundario como enlace (p. ej. "Nuevo target"). --}}
@props(['variant' => 'primary'])

@php
    $classes = 'inline-flex items-center justify-center gap-1.5 rounded-md px-3.5 py-2 text-xs font-semibold transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-500 focus-visible:ring-offset-2 focus-visible:ring-offset-zinc-950 '.match ($variant) {
        'secondary' => 'bg-zinc-900 text-zinc-200 shadow-sm ring-1 ring-inset ring-zinc-700/80 hover:bg-zinc-800 hover:text-zinc-100 hover:ring-zinc-600',
        default => 'bg-red-600 text-white shadow-sm shadow-red-950/30 ring-1 ring-inset ring-red-500/40 hover:bg-red-500 active:bg-red-700',
    };
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
