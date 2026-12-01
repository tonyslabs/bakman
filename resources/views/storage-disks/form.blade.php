<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-zinc-100 leading-tight">
            {{ $disk->exists ? 'Editar disco' : 'Nuevo disco' }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-zinc-900 shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ $disk->exists ? route('storage-disks.update', $disk) : route('storage-disks.store') }}">
                    @csrf
                    @if ($disk->exists) @method('PUT') @endif

                    <div class="mb-5 border-b border-zinc-800 pb-4"><h3 class="text-base font-semibold text-zinc-100">Disco</h3><p class="mt-1 text-sm text-zinc-400">Identificá el almacenamiento disponible.</p></div>

                    <div class="mb-4">
                        <x-input-label for="name" value="Nombre" />
                        <x-text-input id="name" name="name" class="mt-1 block w-full" value="{{ old('name', $disk->name ?: 'Disco externo') }}" required autofocus />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div class="mb-5 border-b border-zinc-800 pb-4"><h3 class="text-base font-semibold text-zinc-100">Ubicación</h3><p class="mt-1 text-sm text-zinc-400">Indicá la ruta montada dentro del contenedor.</p></div>

                    <div class="mb-6">
                        <x-input-label for="path" value="Ruta dentro del contenedor" />
                        <x-text-input id="path" name="path" class="mt-1 block w-full font-mono" value="{{ old('path', $disk->path) }}" placeholder="/mnt/external" required />
                        <p class="mt-1 text-sm text-zinc-500">
                            Montá el volumen en <code>docker-compose.yml</code>, por ejemplo <code>/mnt/mi-disco:/mnt/external:ro</code>.
                        </p>
                        <x-input-error :messages="$errors->get('path')" class="mt-2" />
                    </div>

                    <div class="flex items-center gap-4">
                        <x-primary-button>Guardar</x-primary-button>
                        <a href="{{ $disk->exists ? route('files.show', $disk) : route('files.index') }}" class="text-zinc-400 hover:underline">Cancelar</a>
                    </div>
                </form>

                @if ($disk->exists)
                    <form method="POST" action="{{ route('storage-disks.destroy', $disk) }}" class="mt-8 border-t border-zinc-800 pt-6"
                          onsubmit="return confirm('¿Quitar este disco de bakman? No se borra ningún archivo.')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-sm text-red-400 hover:text-red-300">Quitar disco</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
