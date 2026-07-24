<button
    data-slot="sheet-trigger"
    @click="open = true"
    {{ $attributes->merge(['type' => 'button']) }}
>{{ $slot }}</button>
