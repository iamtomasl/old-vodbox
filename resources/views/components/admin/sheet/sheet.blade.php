@props(['open' => false, 'syncWith' => null])

<div
    data-slot="sheet"
    x-data="{
        open: @js($open),
        init() {
            @if ($syncWith)
                this.$watch('open', (value) => { {{ $syncWith }} = value; });
                this.$watch(() => {{ $syncWith }}, (value) => { this.open = value; });
            @endif
        },
    }"
    x-id="['sheet']"
    x-effect="document.body.style.overflow = open ? 'hidden' : ''"
>{{ $slot }}</div>
