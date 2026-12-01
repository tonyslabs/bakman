@props(['dim' => false])

<tr {{ $attributes->merge(['class' => 'border-t border-zinc-800/70 transition-colors duration-150 hover:bg-zinc-800/40'.($dim ? ' opacity-60' : '')]) }}>{{ $slot }}</tr>
