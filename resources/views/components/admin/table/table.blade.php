<div
    data-slot="table-container"
    class="relative w-full overflow-x-auto"
>
    <table
        data-slot="table"
        {{ $attributes->merge(['class' => 'w-full caption-bottom text-xs']) }}
    >{{ $slot }}</table>
</div>
