<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-xl font-semibold leading-tight text-zinc-100">Lab · {{ $moduleLabel }}</h2>
            <div class="flex flex-wrap items-center gap-2.5 font-sans">
                @if ($discovery)
                    @if ($discovery['configured'])
                        <span class="text-xs text-zinc-400">
                            {{ $discovery['last'] ? 'Sincronizado '.$discovery['last']['at']->diffForHumans() : 'Sin sincronizar' }}
                        </span>
                        <form method="POST" action="{{ route('lab.discover') }}">
                            @csrf
                            <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg border border-zinc-700/80 bg-zinc-900 px-3 py-1.5 text-xs font-medium text-zinc-200 transition-colors duration-150 hover:border-zinc-600 hover:bg-zinc-800 hover:text-zinc-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-500 focus-visible:ring-offset-2 focus-visible:ring-offset-zinc-950">
                                <svg class="h-3.5 w-3.5 text-zinc-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                                </svg>
                                Sincronizar
                            </button>
                        </form>
                    @else
                        <x-badge variant="warning" title="Descubrimiento automático desactivado: falta PORTAINER_TOKEN">
                            <svg class="h-3 w-3 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 4v4.5M8 11.5h.01" />
                            </svg>
                            Falta <code class="font-mono">PORTAINER_TOKEN</code>
                        </x-badge>
                    @endif
                @endif
                @if ($hiddenCount)
                    <a href="{{ route('lab.show', ['module' => $module] + ($showHidden ? [] : ['ocultos' => 1])) }}"
                       class="rounded-lg px-2.5 py-1.5 text-xs font-medium text-zinc-300 transition-colors hover:bg-zinc-900 hover:text-zinc-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-500/70">
                        {{ $showHidden ? 'Esconder ocultos' : "Ver {$hiddenCount} ocultos" }}
                    </a>
                @endif
                <x-button-link href="{{ route('lab.projects.create', $module) }}">
                    <svg class="h-3.5 w-3.5" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 3.5v9M3.5 8h9" />
                    </svg>
                    Nuevo proyecto
                </x-button-link>
            </div>
        </div>
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="mx-auto max-w-7xl space-y-8 px-4 sm:px-6 lg:px-8">
            <x-flash />

            @if ($projects->isEmpty())
                <div class="rounded-xl bg-zinc-900/80 px-6 py-14 text-center ring-1 ring-zinc-800/90 shadow-[inset_0_1px_0_0_rgba(255,255,255,0.03)]">
                    <div class="mx-auto flex max-w-sm flex-col items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-zinc-800/80 text-zinc-400 ring-1 ring-inset ring-zinc-700/60" aria-hidden="true">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 14.25h13.5m-13.5 0a3 3 0 0 1-3-3m3 3a3 3 0 1 0 0 6h13.5a3 3 0 1 0 0-6m-16.5-3a3 3 0 0 1 3-3h13.5a3 3 0 0 1 3 3m-19.5 0a4.5 4.5 0 0 1 .9-2.7L5.737 5.1a3.375 3.375 0 0 1 2.7-1.35h7.126c1.062 0 2.062.5 2.7 1.35l2.587 3.45a4.5 4.5 0 0 1 .9 2.7" />
                            </svg>
                        </span>
                        <p class="text-sm text-zinc-400">Sin proyectos en {{ $moduleLabel }}.</p>
                        <x-button-link href="{{ route('lab.projects.create', $module) }}" class="mt-1">Nuevo proyecto</x-button-link>
                    </div>
                </div>
            @else
                @foreach ($sections as $section => $items)
                    @php
                        $running = $items->where('container_state', 'running')->count();
                        $withContainer = $items->whereNotNull('container_state')->where('container_state', '!=', 'removed')->count();
                    @endphp
                    <section>
                        @if ($sections->count() > 1 || $section !== '')
                            <div class="mb-3.5 flex flex-wrap items-center gap-2.5">
                                <h3 class="text-xs font-semibold uppercase tracking-wider text-zinc-300">
                                    {{ $section !== '' ? $section : 'Sin sección' }}
                                </h3>
                                <span class="inline-flex items-center rounded-full bg-zinc-900 px-2 py-0.5 text-[11px] font-medium tabular-nums text-zinc-400 ring-1 ring-inset ring-zinc-800">
                                    {{ $items->count() }}
                                </span>
                                @if ($withContainer)
                                    <span class="text-xs tabular-nums text-zinc-400">
                                        {{ $running }}/{{ $withContainer }} en ejecución
                                    </span>
                                @endif
                            </div>
                        @endif

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                            @foreach ($items as $project)
                                @php
                                    $linkable = ! $project->monitor_only;
                                    $hasContainer = $project->container_state !== null;
                                    [$cKind, $cText, $cPalette] = match (true) {
                                        $project->container_state === 'running' && $project->container_health === 'unhealthy' => ['error', 'no sano', 'bg-red-500/10 text-red-300 ring-red-500/25'],
                                        $project->container_state === 'running' && $project->container_health === 'starting' => ['starting', 'arrancando', 'bg-amber-500/10 text-amber-300 ring-amber-500/25'],
                                        $project->container_state === 'running' => ['ok', $project->container_health === 'healthy' ? 'en ejecución · sano' : 'en ejecución', 'bg-emerald-500/10 text-emerald-300 ring-emerald-500/25'],
                                        $project->container_state === 'restarting' => ['warn', 'reiniciando en bucle', 'bg-orange-500/15 text-orange-300 ring-orange-500/30'],
                                        $project->container_state === 'paused' => ['paused', 'pausado', 'bg-amber-500/10 text-amber-300 ring-amber-500/25'],
                                        $project->container_state === 'removed' => ['muted', 'sin contenedor', 'bg-zinc-800/80 text-zinc-400 ring-zinc-700/80'],
                                        default => ['error', 'detenido', 'bg-red-500/10 text-red-300 ring-red-500/25'],
                                    };
                                @endphp
                                <div @class([
                                        'group relative flex flex-col justify-between overflow-hidden rounded-xl border-l-[3px] bg-zinc-900/80 p-5 ring-1 ring-zinc-800/90 shadow-[inset_0_1px_0_0_rgba(255,255,255,0.03),0_1px_2px_0_rgba(0,0,0,0.4)] transition-all duration-150',
                                        'border-l-red-500/90 hover:bg-zinc-900 hover:ring-zinc-700/90' => $linkable,
                                        'border-l-zinc-700 hover:ring-zinc-700/80' => ! $linkable,
                                        'opacity-55' => $project->hidden,
                                     ])
                                     x-data="{ state: null }"
                                     @if ($hasContainer)
                                     {{-- El estado lo da el contenedor (Portainer); no hace falta el ping HTTP. --}}
                                     @elseif ($project->isLoopback())
                                     {{-- Local: lo comprueba el navegador, que sí ve el localhost de esta máquina.
                                          no-cors: la respuesta es opaca, pero si el puerto no escucha la promesa falla. --}}
                                     x-init="const c = new AbortController(); setTimeout(() => c.abort(), 3000);
                                             const t0 = performance.now();
                                             fetch(@js($project->url), { mode: 'no-cors', cache: 'no-store', signal: c.signal })
                                                .then(() => state = { up: true, ms: Math.round(performance.now() - t0) })
                                                .catch(() => state = { up: false })"
                                     @else
                                     x-init="fetch('{{ route('lab.projects.ping', $project) }}', { headers: { Accept: 'application/json' } })
                                                .then(r => r.json()).then(d => state = d).catch(() => state = { up: false })"
                                     @endif>
                                    {{-- Acciones rápidas --}}
                                    <div class="absolute right-3 top-3 z-10 flex items-center gap-0.5 rounded-lg bg-zinc-950/90 p-0.5 ring-1 ring-zinc-800/90 backdrop-blur-sm opacity-100 transition-opacity duration-150 sm:opacity-0 sm:group-hover:opacity-100 sm:group-focus-within:opacity-100">
                                        <a href="{{ route('lab.projects.edit', $project) }}" class="rounded-md px-2 py-1 text-[11px] font-medium text-zinc-300 transition-colors hover:bg-zinc-800 hover:text-zinc-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-500/70">Editar</a>
                                        <form method="POST" action="{{ route('lab.projects.toggle-hidden', $project) }}">
                                            @csrf
                                            <button type="submit" class="rounded-md px-2 py-1 text-[11px] font-medium text-zinc-300 transition-colors hover:bg-zinc-800 hover:text-zinc-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-500/70">{{ $project->hidden ? 'Mostrar' : 'Ocultar' }}</button>
                                        </form>
                                        <form method="POST" action="{{ route('lab.projects.destroy', $project) }}" onsubmit="return confirm(@js('¿Borrar '.$project->name.'?'.($project->discovered && $project->container_state !== 'removed' ? ' La próxima sincronización la volverá a crear; usa Ocultar para que no aparezca.' : '')))">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="rounded-md px-2 py-1 text-[11px] font-medium text-zinc-400 transition-colors hover:bg-red-500/15 hover:text-red-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-500/70">Borrar</button>
                                        </form>
                                    </div>

                                    @if ($linkable)
                                        <a href="{{ $project->url }}" target="_blank" rel="noopener" class="flex flex-1 flex-col justify-between rounded-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-500/70">
                                    @else
                                        <div class="flex flex-1 flex-col justify-between">
                                    @endif
                                        <div>
                                            <div class="mb-1.5 flex items-center gap-1.5 pr-32 sm:pr-6">
                                                <h4 class="truncate font-display text-lg text-zinc-100 transition-colors {{ $linkable ? 'group-hover:text-white' : '' }}">{{ $project->name }}</h4>
                                                @if ($linkable)
                                                    <svg class="h-3.5 w-3.5 shrink-0 text-zinc-500 transition-all duration-150 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 group-hover:text-red-400" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5.5 3.5h7v7M12.5 3.5 3.5 12.5" />
                                                    </svg>
                                                @endif
                                            </div>
                                            <p class="mb-3 truncate font-mono text-xs text-zinc-400" title="{{ $project->url }}">
                                                @if ($linkable || $project->port)
                                                    {{ $project->host }}{{ $project->port ? ':'.$project->port : '' }}{{ $project->path ? '/'.ltrim($project->path, '/') : '' }}
                                                @else
                                                    {{ $project->container ?? $project->host }}
                                                @endif
                                            </p>
                                            @if ($project->description)
                                                <p class="line-clamp-2 text-sm leading-relaxed text-zinc-300/90">{{ $project->description }}</p>
                                            @endif
                                        </div>

                                        {{-- Estado: ícono + texto, nunca solo color --}}
                                        <div class="mt-4 flex flex-wrap items-center gap-x-2 gap-y-1.5 border-t border-zinc-800/70 pt-3 text-xs">
                                            @if ($hasContainer)
                                                <span class="inline-flex items-center gap-1.5 rounded-full px-2 py-0.5 text-[11px] font-medium ring-1 ring-inset {{ $cPalette }}">
                                                    <span aria-hidden="true" class="inline-flex items-center">
                                                        @if ($cKind === 'ok')
                                                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                                                        @elseif ($cKind === 'starting')
                                                            <span class="h-1.5 w-1.5 rounded-full bg-amber-400 motion-safe:animate-pulse"></span>
                                                        @elseif ($cKind === 'paused')
                                                            <svg class="h-3 w-3" viewBox="0 0 16 16" fill="currentColor"><path d="M5 3.5h2v9H5zm4 0h2v9H9z"/></svg>
                                                        @elseif ($cKind === 'warn')
                                                            <svg class="h-3 w-3" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 4v4.5M8 11.5h.01"/></svg>
                                                        @elseif ($cKind === 'error')
                                                            <svg class="h-3 w-3" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 4.5 11.5 11.5M11.5 4.5 4.5 11.5"/></svg>
                                                        @else
                                                            <span class="h-1.5 w-1.5 rounded-full bg-zinc-500"></span>
                                                        @endif
                                                    </span>
                                                    {{ $cText }}
                                                </span>
                                                @if ($project->container_status && $project->container_state !== 'removed')
                                                    <span class="text-zinc-400">{{ $project->container_status }}</span>
                                                @endif
                                            @else
                                                <span x-show="state === null" class="inline-flex items-center gap-1.5 rounded-full bg-zinc-800/80 px-2 py-0.5 text-[11px] font-medium text-zinc-400 ring-1 ring-inset ring-zinc-700/80">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-zinc-500 motion-safe:animate-pulse" aria-hidden="true"></span>
                                                    comprobando…
                                                </span>
                                                @if ($project->isLoopback())
                                                    {{-- En desarrollo "apagado" es lo normal: gris, no rojo. --}}
                                                    <span x-show="state && state.up" x-cloak class="inline-flex items-center gap-1.5 rounded-full bg-emerald-500/10 px-2 py-0.5 text-[11px] font-medium text-emerald-300 ring-1 ring-inset ring-emerald-500/25">
                                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-400" aria-hidden="true"></span>
                                                        corriendo
                                                        <span class="tabular-nums text-emerald-200/75" x-text="state?.ms ? state.ms + ' ms' : ''"></span>
                                                    </span>
                                                    <span x-show="state && state.up === false" x-cloak class="inline-flex items-center gap-1.5 rounded-full bg-zinc-800/80 px-2 py-0.5 text-[11px] font-medium text-zinc-400 ring-1 ring-inset ring-zinc-700/80">
                                                        <span class="h-1.5 w-1.5 rounded-full border border-zinc-500" aria-hidden="true"></span>
                                                        detenido
                                                    </span>
                                                    <span class="text-zinc-400">· en tu equipo</span>
                                                @else
                                                    <span x-show="state && state.up" x-cloak class="inline-flex items-center gap-1.5 rounded-full bg-emerald-500/10 px-2 py-0.5 text-[11px] font-medium text-emerald-300 ring-1 ring-inset ring-emerald-500/25">
                                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-400" aria-hidden="true"></span>
                                                        en línea
                                                        <span class="tabular-nums text-emerald-200/75" x-text="state?.ms ? state.ms + ' ms' : ''"></span>
                                                    </span>
                                                    <span x-show="state && state.up === false" x-cloak class="inline-flex items-center gap-1.5 rounded-full bg-red-500/10 px-2 py-0.5 text-[11px] font-medium text-red-300 ring-1 ring-inset ring-red-500/25">
                                                        <svg class="h-3 w-3" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 4.5 11.5 11.5M11.5 4.5 4.5 11.5"/></svg>
                                                        sin respuesta
                                                        <span class="text-red-200/80" x-text="state?.status ? '(HTTP ' + state.status + ')' : ''"></span>
                                                    </span>
                                                @endif
                                            @endif
                                            @if (! $linkable)
                                                <span class="text-zinc-400">· solo estado</span>
                                            @endif
                                            @if ($project->discovered)
                                                <span class="text-zinc-400">· auto</span>
                                            @endif
                                        </div>
                                    @if ($linkable)
                                        </a>
                                    @else
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endforeach
            @endif
        </div>
    </div>
</x-app-layout>
