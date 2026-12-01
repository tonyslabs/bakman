@props(['title', 'sectionKey', 'data', 'connectionA', 'dbA', 'connectionB', 'dbB'])

<section class="overflow-hidden rounded-xl bg-zinc-900/90 shadow-sm shadow-black/20 ring-1 ring-zinc-800/90">
    <div class="border-b border-zinc-800/90 bg-zinc-900/60 px-5 py-3.5 sm:px-6">
        <h3 class="text-sm font-semibold text-zinc-100">{{ $title }}</h3>
    </div>

    <div class="p-5 sm:p-6">
        @if (count($data['only_in_a']) || count($data['only_in_b']))
            <div class="mb-5 grid grid-cols-1 gap-4 text-sm sm:grid-cols-2">
                <div class="rounded-lg bg-zinc-950/60 p-3.5 ring-1 ring-inset ring-zinc-800/80">
                    <p class="mb-2 text-xs font-semibold uppercase tracking-wider text-zinc-400">Solo en A ({{ $connectionA->name }}/{{ $dbA }})</p>
                    @forelse ($data['only_in_a'] as $name)
                        <div class="py-0.5 font-mono text-xs text-zinc-300">{{ $name }}</div>
                    @empty
                        <div class="text-xs text-zinc-500">—</div>
                    @endforelse
                </div>
                <div class="rounded-lg bg-zinc-950/60 p-3.5 ring-1 ring-inset ring-zinc-800/80">
                    <p class="mb-2 text-xs font-semibold uppercase tracking-wider text-zinc-400">Solo en B ({{ $connectionB->name }}/{{ $dbB }})</p>
                    @forelse ($data['only_in_b'] as $name)
                        <div class="py-0.5 font-mono text-xs text-zinc-300">{{ $name }}</div>
                    @empty
                        <div class="text-xs text-zinc-500">—</div>
                    @endforelse
                </div>
            </div>
        @endif

        @if (empty($data['items']))
            <p class="py-4 text-center text-sm text-zinc-400">No hay elementos en común.</p>
        @else
            <div class="divide-y divide-zinc-800/70 text-sm">
                @foreach ($data['items'] as $item)
                    <div class="flex items-center justify-between gap-3 py-2">
                        <span class="font-mono text-xs text-zinc-200">{{ $item['name'] }}</span>
                        @if ($item['identical'])
                            <x-badge variant="success">idéntica</x-badge>
                        @else
                            <x-badge variant="warning">difiere</x-badge>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif

        <x-database-diff.sync-form :section="$sectionKey" :connection-a="$connectionA" :db-a="$dbA" :connection-b="$connectionB" :db-b="$dbB" />
    </div>
</section>
