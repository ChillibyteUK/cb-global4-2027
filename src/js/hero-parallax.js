/**
 * Hero scroll parallax (port of the legacy GSAP version, vanilla):
 * - the photo drifts from -6% to +6% of its own height across the hero's pass through the viewport;
 * - the brand-logo-shaped holes in the scrim (SVG mask) scale from tiny to 1.2x and move 140 units,
 *   so they open up as you scroll. On the home page they also grow in from nothing on load.
 * Skipped for reduced motion (the holes then sit at their natural size).
 */
export function initHeroParallax() {
	const heroes = [ ...document.querySelectorAll( '.cb-hero--has-bg' ) ];
	if ( ! heroes.length ) return;

	const reduced = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	const clamp = ( v ) => Math.max( 0, Math.min( 1, v ) );
	const ease = ( t ) => 1 - Math.pow( 1 - t, 3 );

	const state = heroes.map( ( hero ) => {
		const clip = hero.querySelector( '.cb-hero__clip' );
		return {
			hero,
			bg: hero.querySelector( '.cb-hero__bg' ),
			clip,
			home: hero.classList.contains( 'cb-hero--home' ),
			reveal: reduced || ! hero.classList.contains( 'cb-hero--home' ) ? 1 : 0,
			tx: clip ? parseFloat( clip.dataset.targetX ) : 0,
			ty: clip ? parseFloat( clip.dataset.targetY ) : 0,
			hw: clip ? parseFloat( clip.dataset.halfW ) : 0,
			hh: clip ? parseFloat( clip.dataset.halfH ) : 0,
			base: clip ? parseFloat( clip.dataset.baseScale ) : 1,
		};
	} );

	const update = () => {
		const vh = window.innerHeight;
		state.forEach( ( h ) => {
			const rect = h.hero.getBoundingClientRect();
			if ( rect.bottom < -50 || rect.top > vh + 50 ) return;
			// 0 when the hero's top meets the viewport bottom, 1 when its bottom leaves the top.
			const p = clamp( ( vh - rect.top ) / ( vh + rect.height ) );
			if ( h.bg && ! reduced ) {
				const bgH = h.bg.offsetHeight;
				h.bg.style.setProperty( '--cb-parallax', `${ ( -0.06 + 0.12 * p ) * bgH }px` );
			}
			if ( h.clip && ! reduced ) {
				const factor = 0.025 + ( 1.2 - 0.025 ) * p;
				const s = h.base * factor * h.reveal;
				const offset = -70 + 140 * p;
				h.clip.setAttribute( 'transform', `translate(${ h.tx - s * h.hw }, ${ h.ty - s * h.hh + offset }) scale(${ s })` );
			}
		} );
	};

	let ticking = false;
	const onScroll = () => {
		if ( ticking ) return;
		ticking = true;
		requestAnimationFrame( () => {
			ticking = false;
			update();
		} );
	};
	window.addEventListener( 'scroll', onScroll, { passive: true } );
	window.addEventListener( 'resize', onScroll );
	update();

	// Home: the holes grow in from nothing over a second.
	if ( ! reduced && state.some( ( h ) => h.home ) ) {
		const start = performance.now();
		const tick = ( now ) => {
			const t = clamp( ( now - start ) / 1000 );
			state.forEach( ( h ) => {
				if ( h.home ) h.reveal = ease( t );
			} );
			update();
			if ( t < 1 ) requestAnimationFrame( tick );
		};
		requestAnimationFrame( tick );
	}
}
