@props(['side' => 'left'])

<aside
    data-slot="sidebar"
    data-side="{{ $side }}"
    x-data
    :data-collapsed="$store.sidebar.collapsed ? 'true' : null"
    class="group/sidebar relative hidden h-svh shrink-0 flex-col border-sidebar-border bg-sidebar text-sidebar-foreground transition-[width] duration-200 ease-linear md:sticky md:top-0 md:flex md:overflow-hidden {{ $side === 'right' ? 'border-l' : 'border-r' }}"
    :style="{ width: $store.sidebar.collapsed ? 'var(--sidebar-width-icon)' : 'var(--sidebar-width)' }"
    {{ $attributes }}
>
    {{ $slot }}
</aside>

<div class="md:hidden">
    <x-admin.sheet sync-with="$store.sidebar.mobileOpen">
        <x-admin.sheet.content side="{{ $side }}" style="width: var(--sidebar-width-mobile)" class="p-0">
            {{ $slot }}
        </x-admin.sheet.content>
    </x-admin.sheet>
</div>
