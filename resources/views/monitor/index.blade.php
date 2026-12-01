@php use App\Support\Bytes; $tz = config('backups.timezone'); @endphp

<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-zinc-100">Monitor</h2>
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-flash />

            <x-table.card :count="$rows->count()">
                <x-slot name="title">Estado de jobs</x-slot>
                <x-slot name="actions">
                    <x-button-link :href="route('backup-jobs.index')" variant="secondary">Administrar jobs</x-button-link>
                </x-slot>

                <thead>
                    <tr>
                        <x-table.th>Job</x-table.th>
                        <x-table.th>Estado</x-table.th>
                        <x-table.th>Última ejecución</x-table.th>
                        <x-table.th>Último éxito</x-table.th>
                        <x-table.th>Próxima</x-table.th>
                        <x-table.th><span class="sr-only">Acciones</span></x-table.th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rows as $row)
                        @php $job = $row['job']; $last = $row['last']; @endphp
                        <x-table.row :dim="! $job->enabled">
                            <x-table.td>
                                <div class="font-medium text-zinc-100">{{ $job->name }}</div>
                                <div class="mt-1 flex flex-wrap items-center gap-1.5 text-xs text-zinc-400">
                                    <x-badge>{{ $job->type }}</x-badge>
                                    <span class="font-mono text-[11px] text-zinc-400">{{ $job->type === 'database' ? ($job->databaseConnection?->name.' / '.$job->db_name) : ($job->target?->name ?? '—') }}</span>
                                    @unless ($job->enabled)
                                        <x-badge variant="default">desactivado</x-badge>
                                    @endunless
                                </div>
                            </x-table.td>
                            <x-table.td>
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <x-run-status :status="$last?->status" :stuck="$row['stuck']" />
                                    @if ($row['overdue'])
                                        <x-badge variant="warning">
                                            <svg class="h-3 w-3 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 4v4.5M8 11.5h.01" />
                                            </svg>
                                            atrasado
                                        </x-badge>
                                    @endif
                                </div>
                            </x-table.td>
                            <x-table.td>
                                @if ($last)
                                    <div class="text-zinc-200" title="{{ $last->started_at?->timezone($tz)->format('Y-m-d H:i:s') }}">{{ $last->started_at?->diffForHumans() }}</div>
                                    <div class="mt-0.5 text-xs tabular-nums text-zinc-400">{{ Bytes::duration($last->duration_seconds) }}@if ($last->size_bytes) <span class="text-zinc-600">·</span> {{ Bytes::human($last->size_bytes) }}@endif</div>
                                @else
                                    <span class="text-zinc-500">—</span>
                                @endif
                            </x-table.td>
                            <x-table.td :muted="! $row['lastSuccess']">{{ $row['lastSuccess']?->started_at?->diffForHumans() ?? '—' }}</x-table.td>
                            <x-table.td :muted="! $row['next']">
                                @if ($row['next'])
                                    <div class="font-mono text-xs tabular-nums text-zinc-200">{{ $row['next']->timezone($tz)->format('H:i') }}</div>
                                    <div class="mt-0.5 text-xs text-zinc-400">{{ $row['next']->diffForHumans() }}</div>
                                @else
                                    <span class="text-zinc-500">—</span>
                                @endif
                            </x-table.td>
                            <x-table.td>
                                <x-table.actions>
                                    <x-table.action :action="route('backup-jobs.run', $job)" variant="primary">Ejecutar</x-table.action>
                                    <x-table.action :href="route('backup-jobs.runs', $job)">Historial</x-table.action>
                                </x-table.actions>
                            </x-table.td>
                        </x-table.row>
                        @if ($last?->status === 'failed' && $last->error_message)
                            <x-table.detail colspan="6" variant="error">{{ \Illuminate\Support\Str::limit($last->error_message, 400) }}</x-table.detail>
                        @endif
                    @empty
                        <x-table.empty colspan="6">
                            Sin jobs configurados.
                            <a href="{{ route('backup-jobs.create') }}" class="font-medium text-red-400 transition-colors hover:text-red-300 hover:underline">Nuevo job</a>
                        </x-table.empty>
                    @endforelse
                </tbody>
            </x-table.card>
        </div>
    </div>
</x-app-layout>
