<button
    type="button"
    data-slot="sidebar-rail"
    x-data
    @click="$store.sidebar.toggle()"
    aria-label="{{ __('common.toggle_sidebar') }}"
    class="absolute inset-y-0 right-0 hidden w-4 cursor-col-resize items-center justify-center after:absolute after:inset-y-0 after:right-0 after:w-px after:bg-transparent hover:after:bg-sidebar-border md:flex"
></button>
