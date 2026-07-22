import Alpine from 'alpinejs';
import ajax from '@imacrayon/alpine-ajax';

window.Alpine = Alpine;
Alpine.plugin(ajax);

history.replaceState({ ...(history.state ?? {}), __ajax: true }, '');

Alpine.start();
