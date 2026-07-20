@props(['variant' => 'default'])

@php
    $base = 'mb-2 flex shrink-0 items-center justify-center [&_svg]:pointer-events-none [&_svg]:shrink-0';

    $variantClasses = match ($variant) {
        'icon' => 'flex size-8 shrink-0 items-center justify-center rounded-md bg-muted text-foreground [&_svg:not([class*="size-"])]:size-4',
        default => 'bg-transparent',
    };

    $classes = implode(' ', [$base, $variantClasses]);
@endphp

<div
    data-slot="empty-media"
    {{ $attributes->merge(['class' => $classes]) }}
>{{ $slot }}</div>
