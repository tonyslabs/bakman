@props(['variant' => 'neutral'])

@php
    $tone = match ($variant) {
        'success' => 'bg-emerald-500/15 text-emerald-300 ring-emerald-500/30',
        'warning' => 'bg-amber-500/15 text-amber-300 ring-amber-500/30',
        'danger' => 'bg-red-500/15 text-red-300 ring-red-500/30',
        'orange' => 'bg-orange-500/15 text-orange-300 ring-orange-500/30',
        'accent' => 'bg-red-600/15 text-red-300 ring-red-500/35',
        default => 'bg-zinc-800/80 text-zinc-300 ring-zinc-700/80',
    };
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1 rounded-md px-2 py-0.5 text-xs font-medium ring-1 ring-inset '.$tone]) }}>{{ $slot }}</span>
