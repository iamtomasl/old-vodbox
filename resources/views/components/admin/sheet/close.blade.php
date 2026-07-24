<button
    data-slot="sheet-close"
    @click="open = false"
    {{ $attributes->merge(['type' => 'button']) }}
>{{ $slot }}</button>
