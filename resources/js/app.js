import Alpine from 'alpinejs';
import ajax from '@imacrayon/alpine-ajax';
import anchor from '@alpinejs/anchor';
import focus from '@alpinejs/focus';

window.Alpine = Alpine;
Alpine.plugin(ajax);
Alpine.plugin(anchor);
Alpine.plugin(focus);

history.replaceState({ ...(history.state ?? {}), __ajax: true }, '');

document.addEventListener('alpine:init', () => {
    Alpine.store('sidebar', {
        collapsed: window.__sidebarCollapsed ?? false,
        mobileOpen: false,

        toggle() {
            this.collapsed = !this.collapsed;
            document.cookie = `sidebar_state=${this.collapsed ? 'collapsed' : 'expanded'}; path=/; max-age=${60 * 60 * 24 * 365}`;
        },

        toggleMobile() {
            this.mobileOpen = !this.mobileOpen;
        },
    });
});

document.addEventListener('keydown', (event) => {
    if ((event.metaKey || event.ctrlKey) && event.key === 'b') {
        event.preventDefault();
        Alpine.store('sidebar').toggle();
    }
});

Alpine.start();
