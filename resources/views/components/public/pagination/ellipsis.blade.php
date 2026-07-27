<span
    data-slot="pagination-ellipsis"
    aria-hidden="true"
    {{ $attributes->merge(['class' => 'flex size-9 items-center justify-center [&_svg:not([class*="size-"])]:size-4']) }}
>
    <x-lucide-more-horizontal />
    <span class="sr-only">More pages</span>
</span>
