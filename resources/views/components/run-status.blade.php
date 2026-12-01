{{-- Estado de un run, migración o sincronización: siempre ícono + texto, nunca solo color. --}}
@props(['status' => null, 'stuck' => false, 'overdue' => false, 'label' => null])

@php
    [$icon, $text, $tone, $pulse] = match (true) {
        $stuck => ['!', 'colgado', 'bg-orange-500/15 text-orange-300 ring-orange-500/30', false],
        $overdue || $status === 'overdue' => ['!', 'atrasado', 'bg-amber-500/15 text-amber-300 ring-amber-500/30', false],
        $status === 'success' => ['✓', 'éxito', 'bg-emerald-500/15 text-emerald-300 ring-emerald-500/30', false],
        $status === 'failed' => ['✕', 'fallo', 'bg-red-500/15 text-red-300 ring-red-500/30', false],
        $status === 'running' => ['●', 'corriendo', 'bg-amber-500/15 text-amber-300 ring-amber-500/30', true],
        $status === 'pending' || $status === 'queued' => ['○', 'pendiente', 'bg-zinc-800/80 text-zinc-300 ring-zinc-700/80', false],
        default => ['–', 'nunca corrido', 'bg-zinc-800/50 text-zinc-400 ring-zinc-700/60', false],
    };
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset '.$tone]) }}>
    @if ($pulse)
        <span aria-hidden="true" class="h-1.5 w-1.5 rounded-full bg-amber-300 motion-safe:animate-pulse"></span>
    @else
        <span aria-hidden="true" class="font-semibold leading-none">{{ $icon }}</span>
    @endif
    <span>{{ $label ?? $text }}</span>
</span>
