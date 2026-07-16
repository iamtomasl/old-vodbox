@props(['variant' => 'default'])

@php
    $base = 'group/alert relative grid w-full gap-0.5 rounded-lg border px-2 py-1.5 text-left text-xs/relaxed has-data-[slot=alert-action]:relative has-data-[slot=alert-action]:pr-18 has-[>svg]:grid-cols-[auto_1fr] has-[>svg]:gap-x-1.5 *:[svg]:row-span-2 *:[svg]:translate-y-0.5 *:[svg]:text-current *:[svg:not([class*="size-"])]:size-3.5';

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
