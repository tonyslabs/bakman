@props(['status'])

@if ($status)
    <div role="status" {{ $attributes->merge(['class' => 'flex items-center gap-2 rounded-lg border border-emerald-500/25 bg-emerald-500/10 px-3.5 py-2.5 text-sm font-medium text-emerald-300']) }}>
        <span aria-hidden="true" class="font-semibold">✓</span>
        <span>{{ $status }}</span>
    </div>
@endif
