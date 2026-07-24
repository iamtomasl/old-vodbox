<span
    data-slot="tooltip-trigger"
    x-ref="trigger"
    :aria-describedby="open ? $id('tooltip') : null"
    @mouseenter="open = true"
    @mouseleave="open = false"
    @focusin="open = true"
    @focusout="open = false"
    {{ $attributes->merge(['class' => 'inline-flex']) }}
>{{ $slot }}</span>
