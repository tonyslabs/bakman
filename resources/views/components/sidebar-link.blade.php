@props(['active' => false])

@php
$classes = ($active ?? false)
    ? 'group flex items-center gap-2.5 rounded-md border-l-2 border-red-500 bg-red-500/10 px-2.5 py-2 text-sm font-medium text-red-300 ring-1 ring-inset ring-red-500/15 transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-500/80'
    : 'group flex items-center gap-2.5 rounded-md border-l-2 border-transparent px-2.5 py-2 text-sm font-medium text-zinc-400 transition-colors duration-150 hover:bg-zinc-900/90 hover:text-zinc-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-500/80';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }} @if ($active) aria-current="page" @endif>
    @isset($icon)
        <span @class([
            'shrink-0 transition-colors duration-150',
            'text-red-400' => $active,
            'text-zinc-500 group-hover:text-zinc-300' => ! $active,
        ]) aria-hidden="true">{{ $icon }}</span>
    @endisset
    <span class="truncate">{{ $slot }}</span>
</a>
