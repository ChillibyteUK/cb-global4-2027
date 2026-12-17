/**
 * Feed block front-end behaviour (plain script, no build step).
 *
 * 1. Filter buttons on a list (`[data-feed-filters]` + `[data-feed-list]`, case studies).
 * 2. The news index (`[data-feed-index]`): category buttons + year select filter
 *    client-side; the search box asks the server (admin-ajax `cb_post_index_search`,
 *    handler in inc/post-index.php) and swaps the results in.
 */
( function () {
	function ready( fn ) {
		if ( 'loading' === document.readyState ) {
			document.addEventListener( 'DOMContentLoaded', fn );
		} else {
			fn();
		}
	}

	function initListFilters( box ) {
		var section = box.closest( '.cb-feed' );
		var list = section && section.querySelector( '[data-feed-list]' );
		if ( ! list ) {
			return;
		}
		var selects = Array.prototype.slice.call( box.querySelectorAll( 'select[data-feed-filter]' ) );
		function apply() {
			list.querySelectorAll( '[data-feed-item]' ).forEach( function ( item ) {
				item.hidden = ! selects.every( function ( sel ) {
					var f = sel.value;
					var terms = ( item.dataset[ sel.dataset.feedFilter ] || '' ).split( ' ' );
					return 'all' === f || terms.indexOf( f ) !== -1;
				} );
			} );
		}
		selects.forEach( function ( sel ) {
			sel.addEventListener( 'change', apply );
		} );
	}

	function initIndex( root ) {
		var results = root.querySelector( '[data-feed-results]' );
		var search = root.querySelector( '[data-feed-search]' );
		var reset = root.querySelector( '[data-feed-reset]' );
		var yearSel = root.querySelector( '[data-feed-year]' );
		var catSel = root.querySelector( '[data-feed-category]' );
		if ( ! results ) {
			return;
		}

		function activeCat() {
			return catSel ? catSel.value : 'all';
		}

		function apply() {
			var cat = activeCat();
			var year = yearSel ? yearSel.value : 'all';
			results.querySelectorAll( '.cb-post-index__year-group' ).forEach( function ( group ) {
				var any = false;
				group.querySelectorAll( '.cb-post-index__item' ).forEach( function ( item ) {
					var cats = ( item.dataset.category || '' ).split( ' ' );
					var ok = ( 'all' === cat || cats.indexOf( cat ) !== -1 ) && ( 'all' === year || item.dataset.year === year );
					item.hidden = ! ok;
					if ( ok ) {
						any = true;
					}
				} );
				group.hidden = ! any;
			} );
		}

		function resetFilters() {
			if ( catSel ) {
				catSel.value = 'all';
			}
			if ( yearSel ) {
				yearSel.value = 'all';
			}
		}

		if ( catSel ) {
			catSel.addEventListener( 'change', function () {
				apply();
			} );
		}
		if ( yearSel ) {
			yearSel.addEventListener( 'change', apply );
		}

		// Category archives redirect here with ?filter={slug}.
		var wanted = new URLSearchParams( window.location.search ).get( 'filter' );
		if ( wanted && catSel && catSel.querySelector( 'option[value="' + wanted.replace( /"/g, '' ) + '"]' ) ) {
			catSel.value = wanted;
			apply();
		}

		function runSearch( term ) {
			var data = new FormData();
			data.append( 'action', 'cb_post_index_search' );
			data.append( 'nonce', results.dataset.nonce );
			data.append( 'search_term', term );
			data.append( 'category', activeCat() );
			fetch( results.dataset.ajaxUrl, { method: 'POST', body: data } )
				.then( function ( r ) {
					return r.json();
				} )
				.then( function ( r ) {
					if ( r && r.success ) {
						results.innerHTML = r.data.html;
						apply();
					}
				} )
				.catch( function () {} );
		}

		if ( search ) {
			var timer;
			search.addEventListener( 'input', function () {
				clearTimeout( timer );
				timer = setTimeout( function () {
					runSearch( search.value.trim() );
				}, 300 );
			} );
		}
		if ( reset ) {
			reset.addEventListener( 'click', function () {
				if ( search ) {
					search.value = '';
				}
				resetFilters();
				runSearch( '' );
			} );
		}
	}

	ready( function () {
		document.querySelectorAll( '[data-feed-filters]' ).forEach( initListFilters );
		document.querySelectorAll( '[data-feed-index]' ).forEach( initIndex );
	} );
}() );
