/**
 * Quick links panel (single posts): marks the link of the h2 currently being read.
 */
export function initQuickLinks() {
	const links = [ ...document.querySelectorAll( '.quick-links__list a' ) ];
	if ( ! links.length ) return;

	const targets = links
		.map( ( a ) => document.getElementById( decodeURIComponent( a.hash.slice( 1 ) ) ) )
		.filter( Boolean );
	const byId = new Map( links.map( ( a ) => [ decodeURIComponent( a.hash.slice( 1 ) ), a ] ) );

	const setCurrent = ( id ) => {
		links.forEach( ( a ) => a.classList.toggle( 'is-current', a === byId.get( id ) ) );
	};

	// The current section is the last h2 that has crossed a line a little below the fixed header.
	const update = () => {
		const line = window.innerHeight * 0.3;
		let current = null;
		targets.forEach( ( t ) => {
			if ( t.getBoundingClientRect().top <= line ) current = t.id;
		} );
		setCurrent( current );
	};
	let ticking = false;
	window.addEventListener(
		'scroll',
		() => {
			if ( ticking ) return;
			ticking = true;
			requestAnimationFrame( () => {
				ticking = false;
				update();
			} );
		},
		{ passive: true }
	);
	update();
}
