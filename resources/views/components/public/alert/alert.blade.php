@props(['variant' => 'default'])

@php
    $base = 'group/alert relative grid w-full gap-0.5 rounded-lg border px-4 py-3 text-left text-sm has-data-[slot=alert-action]:relative has-data-[slot=alert-action]:pr-18 has-[>svg]:grid-cols-[auto_1fr] has-[>svg]:gap-x-2.5 *:[svg]:row-span-2 *:[svg]:translate-y-0.5 *:[svg]:text-current *:[svg:not([class*="size-"])]:size-4';

    $variantClasses = match ($variant) {
        'destructive' => 'bg-card text-destructive *:data-[slot=alert-description]:text-destructive/90 *:[svg]:text-current',
        default => 'bg-card text-card-foreground',
    };

    $classes = implode(' ', [$base, $variantClasses]);
@endphp

<div
    data-slot="alert"
    role="alert"
    {{ $attributes->merge(['class' => $classes]) }}
>{{ $slot }}</div>
