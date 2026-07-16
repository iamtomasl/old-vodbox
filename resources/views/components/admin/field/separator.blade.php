<div
    data-slot="field-separator"
    data-content="{{ !empty($slot) }}"
    {{ $attributes->merge(['class' => 'relative -my-2 h-5 text-xs/relaxed group-data-[variant=outline]/field-group:-mb-2']) }}
>
    <div class="absolute inset-0 top-1/2"></div>
    @isset($slot)
        <span
            data-slot="field-separator-content"
            class="relative mx-auto block w-fit bg-background px-2 text-muted-foreground"
        >{{ $slot }}</span>
    @endisset
</div>
