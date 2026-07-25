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
    Alpine.store('nav', {
        currentPath: window.location.pathname,
    });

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

    Alpine.store('theme', {
        dark: window.__darkMode ?? false,

        toggle() {
            this.dark = !this.dark;
            document.documentElement.classList.toggle('dark', this.dark);
            document.cookie = `dark_mode=${this.dark ? 'dark' : 'light'}; path=/; max-age=${60 * 60 * 24 * 365}`;
        },
    });
});

document.addEventListener('keydown', (event) => {
    if ((event.metaKey || event.ctrlKey) && event.key === 'b') {
        event.preventDefault();
        Alpine.store('sidebar').toggle();
    }
});

const originalPushState = history.pushState;
history.pushState = function (...args) {
    originalPushState.apply(history, args);
    window.dispatchEvent(new Event('locationchange'));
};

window.addEventListener('popstate', () => {
    window.dispatchEvent(new Event('locationchange'));
});

window.addEventListener('locationchange', () => {
    Alpine.store('nav').currentPath = window.location.pathname;
    Alpine.store('sidebar').mobileOpen = false;
});

Alpine.start();
