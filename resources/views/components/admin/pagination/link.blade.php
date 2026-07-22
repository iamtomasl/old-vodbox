@props([
    'href' => null,
    'isActive' => false,
    'size' => 'icon',
])

<x-admin.button
    data-slot="pagination-link"
    data-active="{{ $isActive }}"
    :aria-current="$isActive ? 'page' : null"
    :variant="$isActive ? 'outline' : 'ghost'"
    size="{{ $size }}"
    :href="$href"
    {{ $attributes }}
>{{ $slot }}</x-admin.button>
