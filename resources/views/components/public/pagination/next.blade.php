<x-public.pagination.link
    aria-label="Go to next page"
    size="default"
    {{ $attributes->merge(['class' => 'pr-2!']) }}
>
    <span class="hidden sm:block">{{ $slot }}</span>
    <x-lucide-chevron-right data-icon="inline-end" />
</x-public.pagination.link>
