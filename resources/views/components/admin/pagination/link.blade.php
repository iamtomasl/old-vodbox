@props([
    'is_active' => false,
    'size' => 'icon',
])

<x-admin.button
    data-slot="pagination-link"
    data-active="{{ $is_active }}"
    :variant="$is_active ? 'outline' : 'ghost'"
    size="{{ $size }}"
>{{ $slot }}</x-admin.button>
