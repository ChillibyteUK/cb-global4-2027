import { initNavToggle } from './nav-toggle';
import { initNavDropdowns } from './nav-dropdown';
import { initDialogs } from './dialog';
import { initShareButtons } from './share';
import { initLenis } from './lenis-init';
import { initVideoFacades } from './video-facade';
import { initReveal } from './reveal';
import { initHeader } from './header';
import { initHeroParallax } from './hero-parallax';
import { initQuickLinks } from './quick-links';

document.addEventListener('DOMContentLoaded', () => {
	initLenis();
	initNavToggle();
	initNavDropdowns();
	initDialogs();
	initShareButtons();
	initVideoFacades();
	initReveal();
	initHeader();
	initQuickLinks();
	initHeroParallax();
});
