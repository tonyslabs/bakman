@php
    use App\Support\Bytes;
    $tz = config('backups.timezone');
    $hasCritical = collect($attention)->contains(fn ($a) => $a['kind'] !== 'overdue');
    $used = $storage['total'] ? $storage['total'] - $storage['free'] : null;
    $usedPct = $used !== null ? (int) round($used / $storage['total'] * 100) : null;
    $attentionCount = count($attention);
    $total24h = $ok24h + $failed24h;
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h2 class="text-xl font-semibold leading-tight text-zinc-100">{{ __('Dashboard') }}</h2>
            <span class="inline-flex items-center gap-1.5 rounded-md bg-zinc-900/90 px-2.5 py-1 font-mono text-xs tabular-nums text-zinc-400 ring-1 ring-zinc-800/90">
                <svg class="h-3.5 w-3.5 text-zinc-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
                {{ now($tz)->format('Y-m-d H:i') }}
            </span>
        </div>
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <x-flash class="mb-0" />

            {{-- Indicadores --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                {{-- Estado --}}
                <div class="rounded-xl bg-zinc-900/80 p-5 ring-1 ring-zinc-800/90 shadow-[inset_0_1px_0_0_rgba(255,255,255,0.03),0_1px_2px_0_rgba(0,0,0,0.4)] transition-colors duration-150 hover:ring-zinc-700/90">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-medium uppercase tracking-wider text-zinc-400">Estado</span>
                        @if (empty($attention))
                            <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-emerald-500/10 text-emerald-400 ring-1 ring-inset ring-emerald-500/20" aria-hidden="true">
                                <svg class="h-4 w-4" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.5 8.5 6.5 11.5 12.5 4.5" />
                                </svg>
                            </span>
                        @else
                            <span class="flex h-7 w-7 items-center justify-center rounded-lg ring-1 ring-inset {{ $hasCritical ? 'bg-red-500/10 text-red-400 ring-red-500/25' : 'bg-amber-500/10 text-amber-300 ring-amber-500/25' }}" aria-hidden="true">
                                <svg class="h-4 w-4" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 4v4.5M8 11.5h.01" />
                                </svg>
                            </span>
                        @endif
                    </div>
                    @if (empty($attention))
                        <div class="mt-3 text-2xl font-semibold tracking-tight text-zinc-100">Todo en orden</div>
                    @else
                        <div class="mt-3 text-2xl font-semibold tracking-tight text-zinc-100 tabular-nums">
                            {{ $attentionCount }} {{ $attentionCount === 1 ? 'requiere' : 'requieren' }} atención
                        </div>
                    @endif
                    <div class="mt-1.5 text-xs tabular-nums text-zinc-400">{{ $jobsEnabled }} de {{ $jobsTotal }} jobs activos</div>
                </div>

                {{-- Últimas 24 h --}}
                <div class="rounded-xl bg-zinc-900/80 p-5 ring-1 ring-zinc-800/90 shadow-[inset_0_1px_0_0_rgba(255,255,255,0.03),0_1px_2px_0_rgba(0,0,0,0.4)] transition-colors duration-150 hover:ring-zinc-700/90">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-medium uppercase tracking-wider text-zinc-400">Últimas 24 h</span>
                        <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-zinc-800/80 text-zinc-400 ring-1 ring-inset ring-zinc-700/60" aria-hidden="true">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75Z" />
                            </svg>
                        </span>
                    </div>
                    <div class="mt-3 text-2xl font-semibold tracking-tight text-zinc-100 tabular-nums">{{ $total24h }}</div>
                    <div class="mt-1.5 flex flex-wrap items-center gap-2 text-xs tabular-nums">
                        <span class="inline-flex items-center gap-1 text-emerald-300">
                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-400" aria-hidden="true"></span>
                            {{ $ok24h }} {{ $ok24h === 1 ? 'éxito' : 'éxitos' }}
                        </span>
                        <span class="text-zinc-600" aria-hidden="true">·</span>
                        <span class="inline-flex items-center gap-1 {{ $failed24h ? 'text-red-300 font-medium' : 'text-zinc-400' }}">
                            <span class="h-1.5 w-1.5 rounded-full {{ $failed24h ? 'bg-red-400' : 'bg-zinc-600' }}" aria-hidden="true"></span>
                            {{ $failed24h }} {{ $failed24h === 1 ? 'fallo' : 'fallos' }}
                        </span>
                    </div>
                </div>

                {{-- Último backup BD --}}
                <div class="rounded-xl bg-zinc-900/80 p-5 ring-1 ring-zinc-800/90 shadow-[inset_0_1px_0_0_rgba(255,255,255,0.03),0_1px_2px_0_rgba(0,0,0,0.4)] transition-colors duration-150 hover:ring-zinc-700/90">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-medium uppercase tracking-wider text-zinc-400">Último backup BD</span>
                        <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-zinc-800/80 text-zinc-400 ring-1 ring-inset ring-zinc-700/60" aria-hidden="true">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 6.375c0 2.278-3.694 4.125-8.25 4.125S3.75 8.653 3.75 6.375m16.5 0c0-2.278-3.694-4.125-8.25-4.125S3.75 4.097 3.75 6.375m16.5 0v11.25c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125V6.375" />
                            </svg>
                        </span>
                    </div>
                    @if ($lastDbBackup)
                        <div class="mt-3 truncate text-2xl font-semibold tracking-tight text-zinc-100" title="{{ $lastDbBackup->started_at->timezone($tz)->format('Y-m-d H:i:s') }}">{{ $lastDbBackup->started_at->diffForHumans() }}</div>
                        <div class="mt-1.5 truncate text-xs text-zinc-400 tabular-nums">{{ $lastDbBackup->backupJob->name }} <span class="text-zinc-600">·</span> {{ Bytes::human($lastDbBackup->size_bytes) }}</div>
                    @else
                        <div class="mt-3 text-2xl font-semibold tracking-tight text-zinc-400">Ninguno</div>
                        <div class="mt-1.5 text-xs text-zinc-400">Sin backups exitosos</div>
                    @endif
                </div>

                {{-- Disco --}}
                <div class="rounded-xl bg-zinc-900/80 p-5 ring-1 ring-zinc-800/90 shadow-[inset_0_1px_0_0_rgba(255,255,255,0.03),0_1px_2px_0_rgba(0,0,0,0.4)] transition-colors duration-150 hover:ring-zinc-700/90">
                    <div class="flex items-center justify-between gap-2">
                        <span class="truncate text-xs font-medium uppercase tracking-wider text-zinc-400">{{ $storage['label'] ?? 'Disco' }}</span>
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-zinc-800/80 text-zinc-400 ring-1 ring-inset ring-zinc-700/60" aria-hidden="true">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 0 1 4.5 9.75h15A2.25 2.25 0 0 1 21.75 12v.75m-8.69-6.44-2.12-2.12a1.5 1.5 0 0 0-1.061-.44H4.5A2.25 2.25 0 0 0 2.25 6v12a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9a2.25 2.25 0 0 0-2.25-2.25h-5.379a1.5 1.5 0 0 1-1.06-.44Z" />
                            </svg>
                        </span>
                    </div>
                    @if ($usedPct !== null)
                        <div class="mt-3 text-2xl font-semibold tracking-tight text-zinc-100 tabular-nums">
                            {{ $usedPct }}% <span class="text-sm font-normal text-zinc-400">usado</span>
                        </div>
                        <div class="mt-2.5 h-2 w-full overflow-hidden rounded-full bg-zinc-800/90" role="meter" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $usedPct }}" aria-label="Uso del disco">
                            <div class="h-full rounded-full transition-all duration-300 {{ $usedPct >= 90 ? 'bg-red-500' : ($usedPct >= 75 ? 'bg-amber-400' : 'bg-zinc-200') }}" style="width: {{ max($usedPct, 2) }}%"></div>
                        </div>
                        <div class="mt-2 text-xs tabular-nums text-zinc-400">{{ Bytes::human($storage['free']) }} libres de {{ Bytes::human($storage['total']) }}</div>
                    @else
                        <div class="mt-3 text-2xl font-semibold tracking-tight text-zinc-400">{{ ($storage['label'] ?? null) ? 'Sin montar' : 'Sin disco' }}</div>
                        @unless ($storage['label'] ?? null)
                            <a href="{{ route('storage-disks.create') }}" class="mt-1.5 inline-flex items-center gap-1 text-xs font-medium text-red-400 transition-colors hover:text-red-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-500/70 rounded">
                                Nuevo disco
                                <span aria-hidden="true">→</span>
                            </a>
                        @endunless
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                {{-- Requiere atención --}}
                <section class="flex flex-col overflow-hidden rounded-xl bg-zinc-900/80 ring-1 ring-zinc-800/90 shadow-[inset_0_1px_0_0_rgba(255,255,255,0.03),0_1px_2px_0_rgba(0,0,0,0.4)]">
                    <div class="flex items-center justify-between gap-2 border-b border-zinc-800/80 bg-zinc-900/50 px-5 py-3.5 sm:px-6">
                        <div class="flex items-center gap-2.5">
                            <h3 class="text-sm font-semibold text-zinc-100">Requiere atención</h3>
                            @if ($attentionCount)
                                <x-badge :variant="$hasCritical ? 'danger' : 'warning'" class="tabular-nums">{{ $attentionCount }}</x-badge>
                            @endif
                        </div>
                    </div>
                    <div class="flex-1 divide-y divide-zinc-800/70">
                        @forelse ($attention as $item)
                            <a href="{{ route('backup-jobs.runs', $item['job']) }}" class="block px-5 py-3.5 transition-colors duration-150 hover:bg-zinc-800/40 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-red-500/70 sm:px-6">
                                <div class="flex items-center justify-between gap-3">
                                    <span class="truncate font-medium text-zinc-100">{{ $item['job']->name }}</span>
                                    @if ($item['kind'] === 'overdue')
                                        <x-badge variant="warning">
                                            <svg class="h-3 w-3 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 4v4.5M8 11.5h.01" />
                                            </svg>
                                            atrasado
                                        </x-badge>
                                    @else
                                        <x-run-status :status="$item['run']?->status" :stuck="$item['kind'] === 'stuck'" />
                                    @endif
                                </div>
                                <div class="mt-1.5 truncate font-mono text-xs text-zinc-400" title="{{ $item['text'] }}">{{ $item['text'] }}</div>
                            </a>
                        @empty
                            <div class="flex h-full min-h-[10rem] flex-col items-center justify-center gap-2.5 px-6 py-10 text-center">
                                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-500/10 text-emerald-400 ring-1 ring-inset ring-emerald-500/20" aria-hidden="true">
                                    <svg class="h-4 w-4" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.5 8.5 6.5 11.5 12.5 4.5" />
                                    </svg>
                                </span>
                                <p class="text-sm text-zinc-400">Sin jobs fallidos, atrasados ni colgados.</p>
                            </div>
                        @endforelse
                    </div>
                </section>

                {{-- Próximas ejecuciones --}}
                <section class="flex flex-col overflow-hidden rounded-xl bg-zinc-900/80 ring-1 ring-zinc-800/90 shadow-[inset_0_1px_0_0_rgba(255,255,255,0.03),0_1px_2px_0_rgba(0,0,0,0.4)]">
                    <div class="flex items-center justify-between gap-2 border-b border-zinc-800/80 bg-zinc-900/50 px-5 py-3.5 sm:px-6">
                        <div class="flex items-center gap-2.5">
                            <h3 class="text-sm font-semibold text-zinc-100">Próximas ejecuciones</h3>
                            @if (count($upcoming))
                                <span class="inline-flex items-center rounded-full bg-zinc-800/90 px-2 py-0.5 text-[11px] font-medium tabular-nums text-zinc-300 ring-1 ring-inset ring-zinc-700/70">{{ count($upcoming) }}</span>
                            @endif
                        </div>
                    </div>
                    <div class="flex-1 divide-y divide-zinc-800/70">
                        @forelse ($upcoming as $item)
                            <div class="flex items-center justify-between gap-3 px-5 py-3 text-sm transition-colors duration-150 hover:bg-zinc-800/30 sm:px-6">
                                <span class="truncate font-medium text-zinc-200">{{ $item['job']->name }}</span>
                                <div class="flex shrink-0 items-center gap-2 text-xs tabular-nums" title="{{ $item['at']->timezone($tz)->format('Y-m-d H:i') }}">
                                    <span class="rounded-md bg-zinc-950/80 px-2 py-0.5 font-mono text-zinc-200 ring-1 ring-zinc-800">{{ $item['at']->timezone($tz)->format('H:i') }}</span>
                                    <span class="text-zinc-400">{{ $item['at']->diffForHumans() }}</span>
                                </div>
                            </div>
                        @empty
                            <div class="flex h-full min-h-[10rem] flex-col items-center justify-center gap-2.5 px-6 py-10 text-center">
                                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-zinc-800/70 text-zinc-400 ring-1 ring-inset ring-zinc-700/60" aria-hidden="true">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                    </svg>
                                </span>
                                <p class="text-sm text-zinc-400">Sin jobs programados.</p>
                            </div>
                        @endforelse
                    </div>
                </section>
            </div>

            {{-- Actividad reciente --}}
            <x-table.card>
                <x-slot name="title">Actividad reciente</x-slot>
                <x-slot name="actions">
                    <x-table.action :href="route('monitor')">Ver monitor →</x-table.action>
                </x-slot>

                <thead>
                    <tr>
                        <x-table.th>Job</x-table.th>
                        <x-table.th>Estado</x-table.th>
                        <x-table.th>Inicio</x-table.th>
                        <x-table.th align="right">Duración</x-table.th>
                        <x-table.th align="right">Tamaño</x-table.th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recent as $run)
                        <x-table.row>
                            <x-table.td strong>
                                @if ($run->backupJob)
                                    <a href="{{ route('backup-jobs.runs', $run->backupJob) }}" class="rounded transition-colors hover:text-red-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-500/70">{{ $run->backupJob->name }}</a>
                                @else
                                    <span class="text-zinc-500">—</span>
                                @endif
                            </x-table.td>
                            <x-table.td><x-run-status :status="$run->status" /></x-table.td>
                            <x-table.td muted title="{{ $run->started_at?->timezone($tz)->format('Y-m-d H:i:s') }}">{{ $run->started_at?->diffForHumans() }}</x-table.td>
                            <x-table.td numeric muted>{{ Bytes::duration($run->duration_seconds) }}</x-table.td>
                            <x-table.td numeric muted>{{ $run->size_bytes ? Bytes::human($run->size_bytes) : '—' }}</x-table.td>
                        </x-table.row>
                    @empty
                        <x-table.empty colspan="5">Sin ejecuciones recientes.</x-table.empty>
                    @endforelse
                </tbody>
            </x-table.card>

            {{-- Resumen --}}
            <div class="flex flex-wrap items-center gap-x-6 gap-y-2 rounded-xl bg-zinc-900/50 px-5 py-3.5 text-xs text-zinc-400 ring-1 ring-zinc-800/80">
                <span>Backups: <span class="font-medium tabular-nums text-zinc-200">{{ Bytes::human($storage['backups']['bytes']) }}</span> <span class="text-zinc-500">({{ $storage['backups']['files'] }})</span></span>
                <span>Logs: <span class="font-medium tabular-nums text-zinc-200">{{ Bytes::human($storage['logs']['bytes']) }}</span> <span class="text-zinc-500">({{ $storage['logs']['files'] }})</span></span>
                @if (! empty($jobsByType))
                    <span>Jobs: @foreach ($jobsByType as $type => $n)<span class="font-medium tabular-nums text-zinc-200">{{ $n }}</span> {{ $type }}@if (! $loop->last), @endif @endforeach</span>
                @endif
                <a href="{{ route('database-connections.index') }}" class="rounded transition-colors hover:text-red-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-500/70">Conexiones BD: <span class="font-medium tabular-nums text-zinc-200">{{ $connections }}</span></a>
                <a href="{{ route('targets.index') }}" class="rounded transition-colors hover:text-red-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-500/70">Targets: <span class="font-medium tabular-nums text-zinc-200">{{ $targets }}</span></a>
            </div>
        </div>
    </div>
</x-app-layout>
