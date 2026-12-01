<button {{ $attributes->merge([
    'type' => 'submit',
    'class' => 'inline-flex items-center justify-center gap-1.5 rounded-md bg-red-950/70 px-4 py-2 text-sm font-medium text-red-200 shadow-sm ring-1 ring-inset ring-red-500/45 transition-colors duration-150 hover:bg-red-600 hover:text-white hover:ring-red-500 active:bg-red-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-500 focus-visible:ring-offset-2 focus-visible:ring-offset-zinc-950 disabled:pointer-events-none disabled:opacity-50',
]) }}>
    {{ $slot }}
</button>
