@props(['ratio'])

<div
    data-slot="aspect-ratio"
    style="--ratio: {{ $ratio }}"
    {{ $attributes->merge(['class' => 'relative aspect-(--ratio)']) }}
>{{ $slot }}</div>
