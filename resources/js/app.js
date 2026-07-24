import Alpine from 'alpinejs';
import ajax from '@imacrayon/alpine-ajax';
import anchor from '@alpinejs/anchor';
import focus from '@alpinejs/focus';

window.Alpine = Alpine;
Alpine.plugin(ajax);
Alpine.plugin(anchor);
Alpine.plugin(focus);

history.replaceState({ ...(history.state ?? {}), __ajax: true }, '');

Alpine.start();
