<x-admin.pagination.link
    aria-label="Go to previous page"
    size="default"
    {{ $attributes->merge(['class' => 'pl-2!']) }}
>
    <x-lucide-chevron-left data-icon="inline-start" />
    <span class="hidden sm:block">{{ $slot }}</span>
</x-admin.pagination.link>
