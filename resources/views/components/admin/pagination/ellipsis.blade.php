<span
    data-slot="pagination-ellipsis"
    aria-hidden="true"
    {{ $attributes->merge(['class' => 'flex size-7 items-center justify-center [&_svg:not([class*="size-"])]:size-3.5']) }}
>
    <x-lucide-more-horizontal />
    <span class="sr-only">More pages</span>
</span>
