@props(['messages'])

@if ($messages)
    <ul {{ $attributes->merge(['class' => 'space-y-1 text-xs font-medium text-red-400']) }}>
        @foreach ((array) $messages as $message)
            <li class="flex items-start gap-1.5">
                <span aria-hidden="true" class="mt-0.5 select-none">•</span>
                <span>{{ $message }}</span>
            </li>
        @endforeach
    </ul>
@endif
