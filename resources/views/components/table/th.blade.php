@props(['align' => 'left'])

<th {{ $attributes->merge(['scope' => 'col', 'class' => 'whitespace-nowrap border-b border-zinc-800/80 bg-zinc-950/60 px-4 py-3 text-[11px] font-semibold uppercase tracking-wider text-zinc-400 first:pl-5 last:pr-5 sm:first:pl-6 sm:last:pr-6 '.($align === 'right' ? 'text-right' : 'text-left')]) }}>{{ $slot }}</th>
