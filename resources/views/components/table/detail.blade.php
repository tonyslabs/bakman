{{-- Fila secundaria bajo otra fila: el error de un fallo o un resumen. --}}
@props(['colspan', 'variant' => 'muted'])

<tr class="{{ $variant === 'error' ? 'bg-red-950/20' : 'bg-zinc-950/50' }}">
    <td colspan="{{ $colspan }}" class="px-5 pb-3.5 pt-1 font-mono text-xs sm:px-6 {{ $variant === 'error' ? 'text-red-200/90' : 'text-zinc-300' }}">
        <div class="rounded-r-md border-l-2 px-3 py-2 whitespace-pre-wrap break-words {{ $variant === 'error' ? 'border-red-500/70 bg-red-500/10' : 'border-zinc-700 bg-zinc-900/70' }}">{{ $slot }}</div>
    </td>
</tr>
