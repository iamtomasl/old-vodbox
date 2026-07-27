@props(['size' => 'default'])

@php
    $sizeClasses = match ($size) {
        'sm' => 'h-6',
        default => 'h-7',
    };
@endphp

<div class="relative inline-flex w-full">
    <select
        data-slot="select"
        data-size="{{ $size }}"
        {{ $attributes->merge(['class' => "{$sizeClasses} w-full appearance-none rounded-md border border-input bg-input/20 pl-2 pr-7 text-xs/relaxed transition-colors outline-none focus-visible:border-ring focus-visible:ring-2 focus-visible:ring-ring/30 disabled:cursor-not-allowed disabled:opacity-50 aria-invalid:border-destructive aria-invalid:ring-2 aria-invalid:ring-destructive/20 dark:bg-input/30 dark:aria-invalid:border-destructive/50 dark:aria-invalid:ring-destructive/40"]) }}
    >
        {{ $slot }}
    </select>

    <x-lucide-chevron-down class="pointer-events-none absolute top-1/2 right-2 size-3.5 -translate-y-1/2 text-muted-foreground" />
</div>
