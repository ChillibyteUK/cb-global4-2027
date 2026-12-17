/**
 * Count-up for numeric figures in the Stats block. Plain script (no build):
 * the server renders the final value, this only animates it when it scrolls
 * into view. Does nothing under prefers-reduced-motion or without
 * IntersectionObserver.
 */
( function () {
	'use strict';

	var els = document.querySelectorAll( '[data-count-to]' );
	if ( ! els.length || ! ( 'IntersectionObserver' in window ) ) {
		return;
	}
	if ( window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
		return;
	}

	function format( value, decimals, group ) {
		var out = value.toFixed( decimals );
		if ( group ) {
			var parts = out.split( '.' );
			parts[ 0 ] = parts[ 0 ].replace( /\B(?=(\d{3})+(?!\d))/g, ',' );
			out = parts.join( '.' );
		}
		return out;
	}

	function run( el ) {
		var target = parseFloat( el.getAttribute( 'data-count-to' ) );
		if ( isNaN( target ) ) {
			return;
		}
		var raw = el.getAttribute( 'data-count-to' );
		var decimals = raw.indexOf( '.' ) > -1 ? raw.length - raw.indexOf( '.' ) - 1 : 0;
		var group = el.getAttribute( 'data-count-group' ) === '1';
		var duration = 1400;
		var start = null;

		function step( now ) {
			if ( null === start ) {
				start = now;
			}
			var t = Math.min( ( now - start ) / duration, 1 );
			var eased = 1 - Math.pow( 1 - t, 3 );
			el.textContent = format( target * eased, decimals, group );
			if ( t < 1 ) {
				window.requestAnimationFrame( step );
			} else {
				el.textContent = format( target, decimals, group );
			}
		}

		el.textContent = format( 0, decimals, group );
		window.requestAnimationFrame( step );
	}

	var io = new IntersectionObserver(
		function ( entries ) {
			entries.forEach( function ( entry ) {
				if ( entry.isIntersecting ) {
					io.unobserve( entry.target );
					run( entry.target );
				}
			} );
		},
		{ threshold: 0.4 }
	);
	els.forEach( function ( el ) {
		io.observe( el );
	} );
}() );
