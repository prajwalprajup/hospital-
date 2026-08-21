import './bootstrap';
import * as bootstrap from 'bootstrap';
import initPrefetch from './prefetch';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

initPrefetch();
Alpine.start();
