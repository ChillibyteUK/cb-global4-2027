/*!
 * cb-global4-2027 v1.0.0 (https://github.com/ChillibyteUK/cb-global4-2027)
 * Copyright 2026 Chillibyte - DS
 * Licensed under GPL-3.0
 */
(function () {
	'use strict';

	/**
	 * Mobile nav toggle. Wires any button with aria-controls pointing at a
	 * .navbar-collapse to show/hide it and keep aria-expanded in sync — this is
	 * the entire replacement for Bootstrap's Collapse component for this use case.
	 */
	function initNavToggle() {
	  document.querySelectorAll('.navbar-toggler[aria-controls]').forEach(toggler => {
	    const target = document.getElementById(toggler.getAttribute('aria-controls'));
	    if (!target) return;
	    toggler.addEventListener('click', () => {
	      const isOpen = target.classList.toggle('is-open');
	      toggler.setAttribute('aria-expanded', String(isOpen));
	    });

	    // Close after choosing a link — expected mobile nav behaviour.
	    target.querySelectorAll('a').forEach(link => {
	      link.addEventListener('click', () => {
	        target.classList.remove('is-open');
	        toggler.setAttribute('aria-expanded', 'false');
	      });
	    });
	  });
	}

	/**
	 * Click-to-open nav dropdowns. Each dropdown-toggle button shows/hides its
	 * linked .dropdown-menu and keeps aria-expanded in sync. Clicking elsewhere,
	 * or pressing Escape, closes whatever is open — this is the entire
	 * replacement for hover-based submenus.
	 */
	function initNavDropdowns() {
	  const toggles = document.querySelectorAll('.dropdown-toggle[aria-controls]');
	  function close(toggle) {
	    const menu = document.getElementById(toggle.getAttribute('aria-controls'));
	    if (!menu) return;
	    menu.classList.remove('is-open');
	    toggle.setAttribute('aria-expanded', 'false');
	  }

	  // Panels are positioned against the navbar: start each one under its own
	  // toggle, pulled back where it would run past the navbar's right edge.
	  function place(toggle, menu) {
	    if (!menu.classList.contains('dropdown-menu--panel') || !menu.offsetWidth) return;
	    const bar = menu.offsetParent.getBoundingClientRect();
	    const left = toggle.getBoundingClientRect().left - bar.left - 24;
	    menu.style.setProperty('--panel-left', `${Math.max(0, Math.min(left, bar.width - menu.offsetWidth))}px`);
	  }
	  window.addEventListener('resize', () => {
	    toggles.forEach(toggle => {
	      if (toggle.getAttribute('aria-expanded') !== 'true') return;
	      const menu = document.getElementById(toggle.getAttribute('aria-controls'));
	      if (menu) place(toggle, menu);
	    });
	  });
	  function closeAllExcept(except) {
	    toggles.forEach(toggle => {
	      if (toggle !== except) close(toggle);
	    });
	  }
	  toggles.forEach(toggle => {
	    const menu = document.getElementById(toggle.getAttribute('aria-controls'));
	    if (!menu) return;
	    toggle.addEventListener('click', event => {
	      event.stopPropagation();
	      const isOpen = menu.classList.toggle('is-open');
	      toggle.setAttribute('aria-expanded', String(isOpen));
	      closeAllExcept(toggle);
	      if (isOpen) place(toggle, menu);
	    });
	  });
	  document.addEventListener('click', event => {
	    if (event.target.closest('.dropdown-menu')) return;
	    closeAllExcept();
	  });
	  document.addEventListener('keydown', event => {
	    if (event.key !== 'Escape') return;
	    const openToggle = Array.from(toggles).find(toggle => toggle.getAttribute('aria-expanded') === 'true');
	    closeAllExcept();
	    if (openToggle) openToggle.focus();
	  });
	}

	/**
	 * Native <dialog> wiring — replaces Bootstrap's Modal component entirely.
	 * showModal()/close() do the heavy lifting (focus trap, Escape-to-close,
	 * ::backdrop); this just connects trigger/close buttons to a target dialog.
	 *
	 * Markup:
	 *   <button data-dialog-target="my-dialog">Open</button>
	 *   <dialog id="my-dialog">
	 *     <button data-dialog-close>Close</button>
	 *     ...
	 *   </dialog>
	 *
	 * A dialog containing <iframe data-src="..."> (click-to-play video embeds)
	 * only loads the iframe when the dialog opens — nothing is fetched or
	 * tracked until asked for — and unloads it again on close, so background
	 * playback stops the moment the modal closes.
	 */
	function initDialogs() {
	  document.querySelectorAll('[data-dialog-target]').forEach(trigger => {
	    const dialog = document.getElementById(trigger.getAttribute('data-dialog-target'));
	    if (!(dialog instanceof HTMLDialogElement)) return;
	    trigger.addEventListener('click', () => {
	      dialog.querySelectorAll('iframe[data-src]').forEach(frame => {
	        if (!frame.getAttribute('src')) frame.setAttribute('src', frame.getAttribute('data-src'));
	      });
	      dialog.showModal();
	    });
	    dialog.querySelectorAll('[data-dialog-close]').forEach(closeBtn => {
	      closeBtn.addEventListener('click', () => dialog.close());
	    });

	    // Click on the backdrop (the dialog element itself, outside its content) closes it.
	    dialog.addEventListener('click', event => {
	      if (event.target === dialog) dialog.close();
	    });

	    // Unload lazy iframes on close — removes the video from the page so
	    // playback (and tracking) stops, ready to load fresh next open.
	    dialog.addEventListener('close', () => {
	      dialog.querySelectorAll('iframe[data-src]').forEach(frame => {
	        frame.removeAttribute('src');
	      });
	    });
	  });
	}

	/**
	 * Share buttons ([data-share]) — the icon-only share control on single posts.
	 *
	 * Uses the Web Share API where the browser offers it (mobile), otherwise
	 * copies the article URL to the clipboard with a brief "Copied" confirmation.
	 * No share-provider links are rendered: nothing to style per network, no
	 * third-party endpoints, and it degrades to a plain copy on desktop.
	 */
	function initShareButtons() {
	  const buttons = document.querySelectorAll('[data-share]');
	  buttons.forEach(button => {
	    button.addEventListener('click', async () => {
	      const url = button.getAttribute('data-share-url') || window.location.href;
	      const title = button.getAttribute('data-share-title') || document.title;
	      if (navigator.share) {
	        try {
	          await navigator.share({
	            title,
	            url
	          });
	        } catch (err) {
	          // User dismissed the sheet — not an error.
	        }
	        return;
	      }
	      let copied = false;
	      if (navigator.clipboard) {
	        try {
	          await navigator.clipboard.writeText(url);
	          copied = true;
	        } catch (err) {
	          copied = false;
	        }
	      }
	      if (!copied) {
	        const input = document.createElement('textarea');
	        input.value = url;
	        input.setAttribute('readonly', '');
	        input.style.position = 'absolute';
	        input.style.left = '-9999px';
	        document.body.appendChild(input);
	        input.select();
	        try {
	          copied = document.execCommand('copy');
	        } catch (err) {
	          copied = false;
	        }
	        document.body.removeChild(input);
	      }
	      if (!copied) {
	        return;
	      }
	      const originalLabel = button.getAttribute('aria-label');
	      button.classList.add('is-copied');
	      button.setAttribute('aria-label', 'Link copied to clipboard');
	      window.setTimeout(() => {
	        button.classList.remove('is-copied');
	        if (originalLabel) {
	          button.setAttribute('aria-label', originalLabel);
	        }
	      }, 2000);
	    });
	  });
	}

	/**
	 * Smooth scroll via Lenis, synced with GSAP ScrollTrigger through a single
	 * gsap-ticker-driven loop — this sync is the whole point: Lenis on its own
	 * rAF loop leaves ScrollTrigger reading native scroll positions that no
	 * longer match what's on screen, desyncing every scroll-driven trigger on
	 * the page. Self-guarding: no-ops if the Lenis global isn't present;
	 * reduced-motion visitors get native scrolling instead of a hijacked one.
	 */
	function initLenis() {
	  if (typeof window.Lenis === 'undefined') return;
	  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
	  const lenis = new window.Lenis({
	    lerp: 0.1
	  });
	  if (typeof window.gsap !== 'undefined' && typeof window.ScrollTrigger !== 'undefined') {
	    try {
	      window.gsap.registerPlugin(window.ScrollTrigger);
	      lenis.on('scroll', window.ScrollTrigger.update);
	      window.gsap.ticker.add(time => {
	        lenis.raf(time * 1000);
	      });
	      window.gsap.ticker.lagSmoothing(0);
	      return;
	    } catch (error) {
	      // Fall through to a standalone rAF loop below.
	    }
	  }
	  function raf(time) {
	    lenis.raf(time);
	    requestAnimationFrame(raf);
	  }
	  requestAnimationFrame(raf);
	}

	/**
	 * Click-to-play video facades: thumbnail + play button swap for the real
	 * player on click. The iframe carries data-src only (same lazy pattern as
	 * dialog.js), so nothing is fetched until asked for; thumbnail and button
	 * hide while the frame unhides.
	 */
	function initVideoFacades() {
	  document.querySelectorAll('[data-video-facade]').forEach(root => {
	    const play = root.querySelector('[data-video-play]');
	    const frame = root.querySelector('[data-video-frame]');
	    if (!play || !frame) {
	      return;
	    }
	    play.addEventListener('click', () => {
	      const iframe = frame.querySelector('iframe[data-src]');
	      if (iframe && !iframe.getAttribute('src')) {
	        iframe.setAttribute('src', iframe.getAttribute('data-src'));
	      }
	      frame.hidden = false;
	      play.hidden = true;
	      const thumbnail = root.querySelector('[data-video-thumbnail]');
	      if (thumbnail) {
	        thumbnail.hidden = true;
	      }
	    }, {
	      once: true
	    });
	  });
	}

	/**
	 * Reveal-on-scroll: elements with [data-reveal] fade up once when they enter
	 * the viewport. CSS (sections.css) only hides them under .js and
	 * prefers-reduced-motion: no-preference, so no-JS and reduced-motion
	 * visitors always see the content.
	 */
	function initReveal() {
	  const items = document.querySelectorAll('[data-reveal]');
	  if (!items.length) return;
	  if (!('IntersectionObserver' in window)) {
	    items.forEach(el => el.classList.add('is-visible'));
	    return;
	  }
	  const io = new IntersectionObserver(entries => {
	    entries.forEach(entry => {
	      if (entry.isIntersecting) {
	        entry.target.classList.add('is-visible');
	        io.unobserve(entry.target);
	      }
	    });
	  }, {
	    rootMargin: '0px 0px -8% 0px',
	    threshold: 0.1
	  });
	  items.forEach(el => io.observe(el));
	}

	/**
	 * Fixed header: transparent over the opening dark band, solid navy once scrolled.
	 * If the page does not open with a dark band, the header is solid from the start.
	 */
	function initHeader() {
	  const header = document.getElementById('masthead');
	  if (!header) return;
	  const first = document.querySelector('#main > *');
	  const darkTop = first && first.matches('.cb-hero, .page-header, .section--dark');
	  if (!darkTop) {
	    header.classList.add('is-solid');
	    document.body.classList.add('has-solid-header');
	  }
	  const update = () => header.classList.toggle('is-scrolled', window.scrollY > 24);
	  update();
	  window.addEventListener('scroll', update, {
	    passive: true
	  });
	}

	/**
	 * Hero scroll parallax (port of the legacy GSAP version, vanilla):
	 * - the photo drifts from -6% to +6% of its own height across the hero's pass through the viewport;
	 * - the brand-logo-shaped holes in the scrim (SVG mask) scale from tiny to 1.2x and move 140 units,
	 *   so they open up as you scroll. On the home page they also grow in from nothing on load.
	 * Skipped for reduced motion (the holes then sit at their natural size).
	 */
	function initHeroParallax() {
	  const heroes = [...document.querySelectorAll('.cb-hero--has-bg')];
	  if (!heroes.length) return;
	  const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	  const clamp = v => Math.max(0, Math.min(1, v));
	  const ease = t => 1 - Math.pow(1 - t, 3);
	  const state = heroes.map(hero => {
	    const clip = hero.querySelector('.cb-hero__clip');
	    return {
	      hero,
	      bg: hero.querySelector('.cb-hero__bg'),
	      clip,
	      home: hero.classList.contains('cb-hero--home'),
	      reveal: reduced || !hero.classList.contains('cb-hero--home') ? 1 : 0,
	      tx: clip ? parseFloat(clip.dataset.targetX) : 0,
	      ty: clip ? parseFloat(clip.dataset.targetY) : 0,
	      hw: clip ? parseFloat(clip.dataset.halfW) : 0,
	      hh: clip ? parseFloat(clip.dataset.halfH) : 0,
	      base: clip ? parseFloat(clip.dataset.baseScale) : 1
	    };
	  });
	  const update = () => {
	    const vh = window.innerHeight;
	    state.forEach(h => {
	      const rect = h.hero.getBoundingClientRect();
	      if (rect.bottom < -50 || rect.top > vh + 50) return;
	      // 0 when the hero's top meets the viewport bottom, 1 when its bottom leaves the top.
	      const p = clamp((vh - rect.top) / (vh + rect.height));
	      if (h.bg && !reduced) {
	        const bgH = h.bg.offsetHeight;
	        h.bg.style.setProperty('--cb-parallax', `${(-0.06 + 0.12 * p) * bgH}px`);
	      }
	      if (h.clip && !reduced) {
	        const factor = 0.025 + (1.2 - 0.025) * p;
	        const s = h.base * factor * h.reveal;
	        const offset = -70 + 140 * p;
	        h.clip.setAttribute('transform', `translate(${h.tx - s * h.hw}, ${h.ty - s * h.hh + offset}) scale(${s})`);
	      }
	    });
	  };
	  let ticking = false;
	  const onScroll = () => {
	    if (ticking) return;
	    ticking = true;
	    requestAnimationFrame(() => {
	      ticking = false;
	      update();
	    });
	  };
	  window.addEventListener('scroll', onScroll, {
	    passive: true
	  });
	  window.addEventListener('resize', onScroll);
	  update();

	  // Home: the holes grow in from nothing over a second.
	  if (!reduced && state.some(h => h.home)) {
	    const start = performance.now();
	    const tick = now => {
	      const t = clamp((now - start) / 1000);
	      state.forEach(h => {
	        if (h.home) h.reveal = ease(t);
	      });
	      update();
	      if (t < 1) requestAnimationFrame(tick);
	    };
	    requestAnimationFrame(tick);
	  }
	}

	/**
	 * Quick links panel (single posts): marks the link of the h2 currently being read.
	 */
	function initQuickLinks() {
	  const links = [...document.querySelectorAll('.quick-links__list a')];
	  if (!links.length) return;
	  const targets = links.map(a => document.getElementById(decodeURIComponent(a.hash.slice(1)))).filter(Boolean);
	  const byId = new Map(links.map(a => [decodeURIComponent(a.hash.slice(1)), a]));
	  const setCurrent = id => {
	    links.forEach(a => a.classList.toggle('is-current', a === byId.get(id)));
	  };

	  // The current section is the last h2 that has crossed a line a little below the fixed header.
	  const update = () => {
	    const line = window.innerHeight * 0.3;
	    let current = null;
	    targets.forEach(t => {
	      if (t.getBoundingClientRect().top <= line) current = t.id;
	    });
	    setCurrent(current);
	  };
	  let ticking = false;
	  window.addEventListener('scroll', () => {
	    if (ticking) return;
	    ticking = true;
	    requestAnimationFrame(() => {
	      ticking = false;
	      update();
	    });
	  }, {
	    passive: true
	  });
	  update();
	}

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

})();
//# sourceMappingURL=theme.js.map
