<h2
    data-slot="sheet-title"
    :id="$id('sheet-title')"
    {{ $attributes->merge(['class' => 'text-sm font-medium text-foreground']) }}
>{{ $slot }}</h2>
