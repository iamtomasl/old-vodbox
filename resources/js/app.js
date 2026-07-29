import Alpine from 'alpinejs';
import ajax from '@imacrayon/alpine-ajax';
import anchor from '@alpinejs/anchor';
import focus from '@alpinejs/focus';
import Hls from 'hls.js';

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

    Alpine.data('videoPlayer', (src, viewUrl) => ({
        hls: null,
        levels: [],
        viewRecorded: false,

        init() {
            const video = this.$refs.video;

            if (Hls.isSupported()) {
                this.hls = new Hls();
                this.hls.loadSource(src);
                this.hls.attachMedia(video);

                this.hls.on(Hls.Events.MANIFEST_PARSED, (event, data) => {
                    this.levels = data.levels.map((level, index) => ({
                        index,
                        height: level.height,
                    }));
                });
            } else if (video.canPlayType('application/vnd.apple.mpegurl')) {
                // Safari has native HLS support, no hls.js needed
                video.src = src;
            }

            video.addEventListener('play', () => this.recordView(viewUrl));
        },

        recordView(viewUrl) {
            if (this.viewRecorded) {
                return;
            }

            this.viewRecorded = true;

            fetch(viewUrl, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    Accept: 'application/json',
                },
            });
        },

        setLevel(index) {
            if (this.hls) {
                this.hls.currentLevel = Number(index);
            }
        },

        destroy() {
            this.hls?.destroy();
        },
    }));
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
