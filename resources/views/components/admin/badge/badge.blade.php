@props(['variant' => 'default'])

@php
    $base = 'group/badge inline-flex h-5 w-fit shrink-0 items-center justify-center gap-1 overflow-hidden rounded-full px-2 py-0.5 text-[0.625rem] font-medium whitespace-nowrap transition-all focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 has-data-[icon=inline-end]:pr-1.5 has-data-[icon=inline-start]:pl-1.5 aria-invalid:border-destructive aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 [&>svg]:pointer-events-none [&>svg]:size-2.5!';

    $variantClasses = match ($variant) {
        'secondary' => 'border border-transparent bg-secondary text-secondary-foreground [a]:hover:bg-secondary/80',
        'destructive' => 'border border-transparent bg-destructive/10 text-destructive focus-visible:ring-destructive/20 dark:bg-destructive/20 dark:focus-visible:ring-destructive/40 [a]:hover:bg-destructive/20',
        'outline' => 'border border-border bg-input/20 text-foreground dark:bg-input/30 [a]:hover:bg-muted [a]:hover:text-muted-foreground',
        'ghost' => 'border border-transparent hover:bg-muted hover:text-muted-foreground dark:hover:bg-muted/50',
        'link' => 'border border-transparent text-primary underline-offset-4 hover:underline',
        default => 'border border-transparent bg-primary text-primary-foreground [a]:hover:bg-primary/80',
    };

    $classes = implode(' ', [$base, $variantClasses]);
@endphp

<span
    data-slot="badge"
    {{ $attributes->merge(['class' => $classes]) }}
>{{ $slot }}</span>
