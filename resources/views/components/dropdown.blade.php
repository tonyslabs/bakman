@props(['align' => 'right', 'width' => '48', 'contentClasses' => 'p-1 bg-zinc-900/95 backdrop-blur-md'])

@php
$alignmentClasses = match ($align) {
    'left' => 'mt-2 ltr:origin-top-left rtl:origin-top-right start-0',
    'top' => 'mt-2 origin-top',
    'top-left' => 'bottom-full mb-2 origin-bottom-left start-0',
    'top-right' => 'bottom-full mb-2 origin-bottom-right end-0',
    default => 'mt-2 ltr:origin-top-right rtl:origin-top-left end-0',
};

$width = match ($width) {
    '48' => 'w-48',
    '56' => 'w-56',
    default => $width,
};
@endphp

<div class="relative" x-data="{ open: false }" @click.outside="open = false" @keydown.escape.window="open = false" @close.stop="open = false">
    <div @click="open = ! open">
        {{ $trigger }}
    </div>

    <div x-show="open"
            x-transition:enter="transition ease-out duration-150"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-100"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="absolute z-50 {{ $width }} rounded-lg shadow-xl shadow-black/60 {{ $alignmentClasses }}"
            style="display: none;"
            @click="open = false">
        <div class="rounded-lg ring-1 ring-zinc-800 {{ $contentClasses }}">
            {{ $content }}
        </div>
    </div>
</div>
