<div
    data-slot="sidebar-group-label"
    x-data
    x-show="! $store.sidebar.collapsed"
    {{ $attributes->merge(['class' => 'flex h-8 shrink-0 items-center rounded-md px-2 text-xs font-medium text-sidebar-foreground/70 outline-none']) }}
>{{ $slot }}</div>
