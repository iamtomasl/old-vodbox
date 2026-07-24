import Alpine from 'alpinejs';
import ajax from '@imacrayon/alpine-ajax';
import anchor from '@alpinejs/anchor';

window.Alpine = Alpine;
Alpine.plugin(ajax);
Alpine.plugin(anchor);

history.replaceState({ ...(history.state ?? {}), __ajax: true }, '');

Alpine.start();
