@props([
    'variant' => 'default',
    'size' => 'default',
    'href' => null,
    'type' => 'button',
])

@php
    $base = 'group/button inline-flex shrink-0 items-center justify-center bg-clip-padding font-medium whitespace-nowrap transition-all outline-none select-none focus-visible:border-ring focus-visible:ring-2 focus-visible:ring-ring/30 active:not-aria-[haspopup]:translate-y-px disabled:pointer-events-none disabled:opacity-50 [&_svg]:pointer-events-none [&_svg]:shrink-0 [&_svg:not([class*="size-"])]:size-4';

    $variantClasses = match ($variant) {
        'outline' => 'border border-border hover:bg-input/50 hover:text-foreground aria-expanded:bg-muted aria-expanded:text-foreground',
        'secondary' => 'border border-transparent bg-secondary text-secondary-foreground hover:bg-[color-mix(in_oklch,var(--secondary),var(--foreground)_5%)] aria-expanded:bg-secondary aria-expanded:text-secondary-foreground',
        'ghost' => 'border border-transparent hover:bg-muted hover:text-foreground aria-expanded:bg-muted aria-expanded:text-foreground',
        'destructive' => 'border border-transparent bg-destructive/10 text-destructive hover:bg-destructive/20 focus-visible:border focus-visible:border-destructive/40 focus-visible:ring-destructive/20',
        'link' => 'border border-transparent text-primary underline-offset-4 hover:underline',
        default => 'border border-transparent bg-primary text-primary-foreground hover:bg-primary/80',
    };

    $sizesClasses = match ($size) {
        'xs' => 'h-5 gap-1 rounded-sm px-2 text-[0.625rem] has-data-[icon=inline-end]:pr-1.5 has-data-[icon=inline-start]:pl-1.5 [&_svg:not([class*="size-"])]:size-2.5',
        'sm' => 'h-6 gap-1 rounded-md px-2 text-xs/relaxed has-data-[icon=inline-end]:pr-1.5 has-data-[icon=inline-start]:pl-1.5 [&_svg:not([class*="size-"])]:size-3',
        'lg' => 'h-8 gap-1 rounded-md px-2.5 text-xs/relaxed has-data-[icon=inline-end]:pr-2 has-data-[icon=inline-start]:pl-2 [&_svg:not([class*="size-"])]:size-4',
        'icon' => 'rounded-md size-7 [&_svg:not([class*="size-"])]:size-3.5',
        'icon-xs' => 'rounded-md size-5 rounded-sm [&_svg:not([class*="size-"])]:size-2.5',
        'icon-sm' => 'rounded-md size-6 [&_svg:not([class*="size-"])]:size-3',
        'icon-lg' => 'rounded-md size-8 [&_svg:not([class*="size-"])]:size-4',
        default => 'h-7 gap-1 rounded-md px-2 text-xs/relaxed has-data-[icon=inline-end]:pr-1.5 has-data-[icon=inline-start]:pl-1.5 [&_svg:not([class*="size-"])]:size-3.5',
    };

    $classes = implode(' ', [$base, $variantClasses, $sizesClasses]);
@endphp

@if($href)
    <a
        href="{{ $href }}"
        {{ $attributes->merge(['class' => $classes]) }}
    >{{ $slot }}</a>
@else
    <button
        data-slot="button"
        type="{{ $type }}"
        {{ $attributes->merge(['class' => $classes]) }}
    >{{ $slot }}</button>
@endif
