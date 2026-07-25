@props(['href' => null, 'match' => null, 'tooltip' => null, 'type' => 'button'])

@php
    $base = 'peer/menu-button flex w-full items-center gap-2 overflow-hidden rounded-md p-2 text-left text-sm outline-none ring-sidebar-ring transition-[width,height,padding] hover:bg-sidebar-accent hover:text-sidebar-accent-foreground focus-visible:ring-2 disabled:pointer-events-none disabled:opacity-50 [&>svg]:size-4 [&>svg]:shrink-0 [&>span:last-child]:truncate group-data-[collapsed=true]/sidebar:size-8 group-data-[collapsed=true]/sidebar:justify-center group-data-[collapsed=true]/sidebar:p-2 [&>span:last-child]:group-data-[collapsed=true]/sidebar:hidden text-sidebar-foreground';

    // Path to reactively compare against the current URL. Defaults to the
    // href's own path (exact-match behavior); pass an explicit prefix (e.g.
    // "/admin/categories") so a link stays "active" across create/edit/etc.
    $matchPath = $match ?? parse_url($href ?? '', PHP_URL_PATH);

    $activeExpr = "\$store.nav.currentPath.startsWith(" . json_encode($matchPath) . ")";
@endphp

<x-admin.tooltip>
    <x-admin.tooltip.trigger class="w-full">
        @if ($href)
            <a
                href="{{ $href }}"
                data-slot="sidebar-menu-button"
                x-data
                :aria-current="{{ $activeExpr }} ? 'page' : null"
                :class="{{ $activeExpr }} ? 'bg-sidebar-accent font-medium text-sidebar-accent-foreground' : ''"
                {{ $attributes->merge(['class' => $base]) }}
            >{{ $slot }}</a>
        @else
            <button
                type="{{ $type }}"
                data-slot="sidebar-menu-button"
                {{ $attributes->merge(['class' => $base]) }}
            >{{ $slot }}</button>
        @endif
    </x-admin.tooltip.trigger>

    @if ($tooltip)
        <x-admin.tooltip.content side="right" show-when="$store.sidebar.collapsed">
            {{ $tooltip }}
        </x-admin.tooltip.content>
    @endif
</x-admin.tooltip>
