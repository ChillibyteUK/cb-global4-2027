<?php
/**
 * Converters -> cb-global4-2027/quotes (cb-text-testimonial, cb-quote-slider, cb-trustpilot-banner).
 */

defined( 'ABSPATH' ) || exit;

/**
 * "Name – Role" -> array( name, role ).
 *
 * @param string $author Legacy author string.
 * @return array{0:string,1:string}
 */
function cb_migrate_quotes_split_author( $author ) {
	$author = trim( (string) $author );
	$parts  = preg_split( '/\s+[–—-]\s+|,\s+/u', $author, 2 );
	return array( trim( $parts[0] ), isset( $parts[1] ) ? trim( $parts[1] ) : '' );
}

/**
 * Legacy cb-text-testimonial -> quotes (dark-quote: text left, quote card right).
 *
 * @param array $d   ACF data.
 * @param array $ctx Context.
 * @return array
 */
function cb_migrate_cb_text_testimonial( array $d, array $ctx ): array {
	list( $name, $role ) = cb_migrate_quotes_split_author( $d['author'] ?? '' );
	$attrs               = array_filter(
		array(
			'tone'    => 'dark',
			'style'   => 'dark-quote',
			'heading' => trim( (string) ( $d['heading'] ?? '' ) ),
			'intro'   => trim( (string) ( $d['content'] ?? '' ) ),
			'quote'   => trim( (string) ( $d['testimonial'] ?? '' ) ),
			'name'    => $name,
			'role'    => $role,
		),
		function ( $v ) {
			return '' !== $v;
		}
	);
	return array( cb_migrate_block( 'quotes', $attrs ) );
}

/**
 * Legacy cb-quote-slider -> one quotes block per slide (panel style, avatar from the slide image).
 *
 * @param array $d   ACF data.
 * @param array $ctx Context.
 * @return array
 */
function cb_migrate_cb_quote_slider( array $d, array $ctx ): array {
	$out = array();
	foreach ( (array) ( $d['quotes'] ?? array() ) as $row ) {
		list( $name, $role ) = cb_migrate_quotes_split_author( $row['attribution'] ?? '' );
		$img                 = cb_migrate_image( $row['image'] ?? 0 );
		$attrs               = array_filter(
			array(
				'tone'     => 'match',
				'quote'    => trim( wp_strip_all_tags( (string) ( $row['quote'] ?? '' ) ) ),
				'name'     => $name,
				'role'     => $role,
				'image'    => $img['id'],
				'imageUrl' => $img['url'],
			),
			function ( $v ) {
				return '' !== $v && 0 !== $v;
			}
		);
		$out[] = cb_migrate_block( 'quotes', $attrs );
	}
	return $out;
}

/**
 * Legacy cb-trustpilot-banner (no fields, hard-coded headline + remote widget) -> quotes (rating style).
 * The score/count/link now come from Site-Wide Settings (review_score / review_count / review_url).
 *
 * @param array $d   ACF data.
 * @param array $ctx Context.
 * @return array
 */
function cb_migrate_cb_trustpilot_banner( array $d, array $ctx ): array {
	return array(
		cb_migrate_block(
			'quotes',
			array(
				'tone'       => 'dark',
				'style'      => 'rating',
				'heading'    => 'Proud to be rated ‘Excellent’ on Trustpilot for our customer service.',
				'showRating' => true,
			)
		),
	);
}
