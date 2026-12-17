<?php
/**
 * Converter: legacy acf/cb-cta -> cb-global4-2027/cta.
 *
 * Legacy fields: eyebrow, heading, content, button (link), fine_print (-> note), border (dropped).
 *
 * @package cb-global4-2027
 */

defined( 'ABSPATH' ) || exit;

/**
 * Convert one cb-cta block.
 *
 * @param array $d   Legacy data.
 * @param array $ctx Context.
 * @return array
 */
function cb_migrate_cb_cta( array $d, array $ctx ) {
	$b     = cb_migrate_link( $d['button'] ?? '' );
	$attrs = array();
	$map   = array(
		'eyebrow'     => trim( (string) ( $d['eyebrow'] ?? '' ) ),
		'heading'     => trim( (string) ( $d['heading'] ?? '' ) ),
		'text'        => trim( (string) ( $d['content'] ?? '' ) ),
		'buttonLabel' => $b['title'],
		'buttonUrl'   => $b['url'],
		'note'        => trim( (string) ( $d['fine_print'] ?? '' ) ),
	);
	foreach ( $map as $k => $v ) {
		if ( '' !== $v ) {
			$attrs[ $k ] = $v;
		}
	}
	if ( $b['blank'] ) {
		$attrs['buttonBlank'] = true;
	}
	return array( cb_migrate_block( 'cta', $attrs ) );
}
