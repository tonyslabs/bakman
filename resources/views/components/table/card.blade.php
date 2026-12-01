{{--
    Contenedor estándar de tabla. Slots opcionales:
      title   → texto de la barra superior (con `count` al lado)
      actions → botones a la derecha de la barra
    `flush` quita el fondo propio, para tablas anidadas dentro de otra tarjeta.
--}}
@props(['count' => null, 'flush' => false])

<div {{ $attributes->merge(['class' => ($flush ? 'rounded-lg ring-1 ring-zinc-800/90' : 'rounded-xl bg-zinc-900/90 ring-1 ring-zinc-800/90 shadow-sm shadow-black/20').' overflow-hidden']) }}>
    @if (isset($title) || isset($actions))
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-zinc-800/90 bg-zinc-900/60 px-5 py-3.5 sm:px-6">
            <div class="flex items-center gap-2.5">
                @isset($title)
                    <h3 class="text-sm font-semibold text-zinc-100">{{ $title }}</h3>
                @endisset
                @if ($count !== null)
                    <span class="inline-flex items-center rounded-full bg-zinc-800/90 px-2 py-0.5 text-xs font-medium tabular-nums text-zinc-300 ring-1 ring-inset ring-zinc-700/70">{{ $count }}</span>
                @endif
            </div>
            @isset($actions)
                <div class="flex flex-wrap items-center gap-2">{{ $actions }}</div>
            @endisset
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            {{ $slot }}
        </table>
    </div>
</div>
