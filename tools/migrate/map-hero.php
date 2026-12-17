<?php
/**
 * Converter: legacy acf/cb-hero -> cb-global4-2027/hero.
 *
 * Legacy fields: hero_title (may hold <span> and newlines), hero_subtitle (-> eyebrow),
 * hero_content (-> lead), primary_cta / secondary_cta (links), background_image (ID),
 * badge (ID -> side image), badge_size (dropped). Layout is `home` on the front page.
 *
 * @package cb-global4-2027
 */

defined( 'ABSPATH' ) || exit;

/**
 * Convert one cb-hero block.
 *
 * @param array $d   Legacy data.
 * @param array $ctx Context (post_id, post_type).
 * @return array
 */
function cb_migrate_cb_hero( array $d, array $ctx ) {
	$post_id = (int) ( $ctx['post_id'] ?? 0 );
	$home    = $post_id && 'page' === get_post_type( $post_id ) && (int) get_option( 'page_on_front' ) === $post_id;
	$slug    = $post_id ? get_post_field( 'post_name', $post_id ) : '';

	$title = isset( $d['hero_title'] ) ? trim( str_replace( array( "\r\n", "\r" ), "\n", (string) $d['hero_title'] ) ) : '';
	$title = preg_replace( '/\s*\n\s*/', '<br>', $title );

	$lead = isset( $d['hero_content'] ) ? trim( str_replace( "\r\n", "\n", (string) $d['hero_content'] ) ) : '';
	$p    = cb_migrate_link( $d['primary_cta'] ?? '' );
	$s    = cb_migrate_link( $d['secondary_cta'] ?? '' );
	$bg   = cb_migrate_image( $d['background_image'] ?? 0 );
	$side = cb_migrate_image( $d['badge'] ?? 0 );

	$attrs = array(
		'layout'     => $home ? 'home' : 'page',
		'breadcrumb' => ! $home && 'contact' !== $slug,
	);
	if ( $attrs['breadcrumb'] ) {
		unset( $attrs['breadcrumb'] ); // Default is true.
	} else {
		$attrs['breadcrumb'] = false;
	}
	$map = array(
		'eyebrow'        => trim( (string) ( $d['hero_subtitle'] ?? '' ) ),
		'heading'        => $title,
		'lead'           => $lead,
		'primaryLabel'   => $p['title'],
		'primaryUrl'     => $p['url'],
		'secondaryLabel' => $s['title'],
		'secondaryUrl'   => $s['url'],
	);
	foreach ( $map as $k => $v ) {
		if ( '' !== $v ) {
			$attrs[ $k ] = $v;
		}
	}
	if ( $p['blank'] ) {
		$attrs['primaryBlank'] = true;
	}
	if ( $s['blank'] ) {
		$attrs['secondaryBlank'] = true;
	}
	if ( $bg['id'] ) {
		$attrs['bgImage']    = $bg['id'];
		$attrs['bgImageUrl'] = $bg['url'];
	}
	if ( $side['id'] ) {
		$attrs['sideImage']    = $side['id'];
		$attrs['sideImageUrl'] = $side['url'];
	}
	return array( cb_migrate_block( 'hero', $attrs ) );
}
