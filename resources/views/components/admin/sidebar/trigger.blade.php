<span data-slot="sidebar-trigger" x-data {{ $attributes }}>
    <x-admin.button
        variant="ghost"
        size="icon-sm"
        type="button"
        class="md:hidden!"
        @click="$store.sidebar.toggleMobile()"
    >
        <x-lucide-panel-left />
        <span class="sr-only">{{ __('common.toggle_sidebar') }}</span>
    </x-admin.button>

    <x-admin.button
        variant="ghost"
        size="icon-sm"
        type="button"
        class="hidden! md:inline-flex!"
        @click="$store.sidebar.toggle()"
    >
        <x-lucide-panel-left />
        <span class="sr-only">{{ __('common.toggle_sidebar') }}</span>
    </x-admin.button>
</span>
