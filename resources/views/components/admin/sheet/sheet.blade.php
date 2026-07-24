@props(['open' => false])

<div
    data-slot="sheet"
    x-data="{ open: @js($open) }"
    x-id="['sheet']"
    x-effect="document.body.style.overflow = open ? 'hidden' : ''"
>{{ $slot }}</div>
