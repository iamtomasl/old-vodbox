<div
    data-slot="card-footer"
    {{ $attributes->merge(['class' => 'flex items-center rounded-b-lg px-(--card-spacing) [.border-t]:pt-(--card-spacing)']) }}
>{{ $slot }}</div>
