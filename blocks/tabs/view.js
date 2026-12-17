/**
 * Tabs front-end behaviour. Plain script (not built): enhances
 * [data-cb-tabs] into ARIA tabs on desktop (>= 992px) and an exclusive
 * accordion below that. Without JS every panel is shown.
 */
( function () {
	var query = window.matchMedia( '(min-width: 992px)' );

	function init( root ) {
		var tabs = Array.prototype.slice.call( root.querySelectorAll( '.cb-tabs__tab' ) );
		var list = root.querySelector( '.cb-tabs__list' );
		var holder = root.querySelector( '.cb-tabs__panels' );
		var headings = tabs.map( function ( t ) { return t.parentNode; } );
		if ( ! tabs.length ) {
			return;
		}
		var panels = tabs.map( function ( t ) {
			return document.getElementById( t.getAttribute( 'aria-controls' ) );
		} );
		var current = 0;
		var isDesktop = query.matches;

		function show( index, focus ) {
			current = index;
			tabs.forEach( function ( tab, i ) {
				var on = i === index;
				panels[ i ].hidden = ! on;
				headings[ i ].classList.toggle( 'is-open', on );
				if ( isDesktop ) {
					tab.setAttribute( 'aria-selected', on ? 'true' : 'false' );
					tab.tabIndex = on ? 0 : -1;
				} else {
					tab.setAttribute( 'aria-expanded', on ? 'true' : 'false' );
				}
			} );
			if ( focus ) {
				tabs[ index ].focus();
			}
		}

		function mode() {
			isDesktop = query.matches;
			root.classList.add( 'is-enhanced' );
			if ( isDesktop ) {
				list.setAttribute( 'role', 'tablist' );
				list.setAttribute( 'aria-orientation', 'vertical' );
				headings.forEach( function ( h ) { h.setAttribute( 'role', 'none' ); } );
				// Desktop: panels live together beside the tab list.
				panels.forEach( function ( p ) { holder.appendChild( p ); } );
				tabs.forEach( function ( tab, i ) {
					tab.setAttribute( 'role', 'tab' );
					tab.removeAttribute( 'aria-expanded' );
					panels[ i ].setAttribute( 'role', 'tabpanel' );
				} );
			} else {
				list.removeAttribute( 'aria-orientation' );
				list.removeAttribute( 'role' );
				headings.forEach( function ( h ) { h.removeAttribute( 'role' ); } );
				// Mobile accordion: each panel sits directly under its button.
				panels.forEach( function ( p, i ) { headings[ i ].after( p ); } );
				tabs.forEach( function ( tab, i ) {
					tab.removeAttribute( 'role' );
					tab.removeAttribute( 'aria-selected' );
					tab.tabIndex = 0;
					panels[ i ].setAttribute( 'role', 'region' );
				} );
			}
			show( current, false );
		}

		tabs.forEach( function ( tab, i ) {
			tab.addEventListener( 'click', function () {
				if ( ! isDesktop && i === current ) {
					// Mobile accordion: allow closing the open item.
					panels[ i ].hidden = true;
					tab.setAttribute( 'aria-expanded', 'false' );
					headings[ i ].classList.remove( 'is-open' );
					current = -1;
					return;
				}
				show( i, false );
			} );
			tab.addEventListener( 'keydown', function ( e ) {
				if ( ! isDesktop ) {
					return;
				}
				var next = null;
				if ( 'ArrowDown' === e.key || 'ArrowRight' === e.key ) {
					next = ( i + 1 ) % tabs.length;
				} else if ( 'ArrowUp' === e.key || 'ArrowLeft' === e.key ) {
					next = ( i - 1 + tabs.length ) % tabs.length;
				} else if ( 'Home' === e.key ) {
					next = 0;
				} else if ( 'End' === e.key ) {
					next = tabs.length - 1;
				}
				if ( null !== next ) {
					e.preventDefault();
					show( next, true );
				}
			} );
		} );

		if ( query.addEventListener ) {
			query.addEventListener( 'change', function () {
				if ( current < 0 ) {
					current = 0;
				}
				mode();
			} );
		}
		mode();
	}

	function run() {
		document.querySelectorAll( '[data-cb-tabs]' ).forEach( init );
	}
	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', run );
	} else {
		run();
	}
}() );
