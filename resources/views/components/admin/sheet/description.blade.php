<p
    data-slot="sheet-description"
    :id="$id('sheet-description')"
    {{ $attributes->merge(['class' => 'text-xs/relaxed text-muted-foreground']) }}
>{{ $slot }}</p>
