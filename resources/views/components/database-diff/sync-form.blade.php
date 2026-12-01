@props(['section', 'connectionA', 'dbA', 'connectionB', 'dbB'])

<form method="POST" action="{{ route('database-diff-syncs.store') }}"
    class="mt-5 flex flex-wrap items-center gap-x-4 gap-y-2.5 border-t border-zinc-800/90 pt-4"
    x-data="{ source: 'a' }"
    data-label-a="{{ $connectionA->name }}/{{ $dbA }}"
    data-label-b="{{ $connectionB->name }}/{{ $dbB }}"
    @submit.prevent="confirmAndSync($el, source)"
>
    @csrf
    <input type="hidden" name="connection_a_id" value="{{ $connectionA->id }}">
    <input type="hidden" name="db_a" value="{{ $dbA }}">
    <input type="hidden" name="connection_b_id" value="{{ $connectionB->id }}">
    <input type="hidden" name="db_b" value="{{ $dbB }}">
    <input type="hidden" name="section" value="{{ $section }}">

    <span class="text-xs font-medium text-zinc-400">Origen:</span>

    <label class="inline-flex cursor-pointer items-center gap-2 rounded-md bg-zinc-950/70 px-2.5 py-1.5 text-xs font-medium text-zinc-200 ring-1 ring-inset ring-zinc-800 transition-colors hover:ring-zinc-700">
        <input type="radio" name="source_side" value="a" x-model="source" class="border-zinc-700 bg-zinc-950 text-red-600 focus:ring-red-500 focus:ring-offset-zinc-950">
        <span class="font-mono">{{ $connectionA->name }}/{{ $dbA }}</span>
    </label>
    <label class="inline-flex cursor-pointer items-center gap-2 rounded-md bg-zinc-950/70 px-2.5 py-1.5 text-xs font-medium text-zinc-200 ring-1 ring-inset ring-zinc-800 transition-colors hover:ring-zinc-700">
        <input type="radio" name="source_side" value="b" x-model="source" class="border-zinc-700 bg-zinc-950 text-red-600 focus:ring-red-500 focus:ring-offset-zinc-950">
        <span class="font-mono">{{ $connectionB->name }}/{{ $dbB }}</span>
    </label>

    <x-primary-button class="ml-auto px-3.5 py-1.5 text-xs">
        Continuar
    </x-primary-button>
</form>
