@props([
    'href' => null,
    'isActive' => false,
    'size' => 'icon',
])

<x-public.button
    data-slot="pagination-link"
    data-active="{{ $isActive }}"
    :aria-current="$isActive ? 'page' : null"
    :variant="$isActive ? 'outline' : 'ghost'"
    size="{{ $size }}"
    :href="$href"
    {{ $attributes }}
>{{ $slot }}</x-public.button>
