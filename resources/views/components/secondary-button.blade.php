<button {{ $attributes->merge([
    'type' => 'button',
    'class' => 'inline-flex items-center justify-center gap-1.5 rounded-md bg-zinc-900 px-4 py-2 text-sm font-medium text-zinc-200 shadow-sm ring-1 ring-inset ring-zinc-700/80 transition-colors duration-150 hover:bg-zinc-800 hover:text-zinc-100 hover:ring-zinc-600 active:bg-zinc-800/80 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-500 focus-visible:ring-offset-2 focus-visible:ring-offset-zinc-950 disabled:pointer-events-none disabled:opacity-50',
]) }}>
    {{ $slot }}
</button>
