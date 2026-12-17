<?php
/**
 * Converters -> cb-global4-2027/logos (cb-logo-grid, cb-logo-marquee).
 */

defined( 'ABSPATH' ) || exit;

/**
 * Gallery value (list of IDs, or ACF image arrays) -> `logos` rows.
 *
 * @param mixed $gallery Legacy gallery.
 * @return array
 */
function cb_migrate_logos_rows( $gallery ) {
	$rows = array();
	foreach ( (array) $gallery as $g ) {
		$img = cb_migrate_image( $g );
		if ( ! $img['id'] ) {
			continue;
		}
		$name   = trim( (string) get_post_meta( $img['id'], '_wp_attachment_image_alt', true ) );
		$rows[] = array(
			'image'    => $img['id'],
			'imageUrl' => $img['url'],
			'name'     => '' !== $name ? $name : trim( wp_strip_all_tags( get_the_title( $img['id'] ) ) ),
			'link'     => '',
		);
	}
	return $rows;
}

/**
 * Legacy cb-logo-grid -> logos (grid).
 *
 * @param array $d   ACF data.
 * @param array $ctx Context.
 * @return array
 */
function cb_migrate_cb_logo_grid( array $d, array $ctx ): array {
	$cols  = (string) ( $d['columns'] ?? '6' );
	$attrs = array_filter(
		array(
			'style'   => 'grid',
			'heading' => trim( (string) ( $d['heading'] ?? '' ) ),
			'intro'   => trim( (string) ( $d['intro'] ?? '' ) ),
			'columns' => in_array( $cols, array( '3', '4', '5' ), true ) ? $cols : '',
			'align'   => 'left' === ( $d['alignment'] ?? '' ) ? 'left' : '',
			'logos'   => cb_migrate_logos_rows( $d['logos'] ?? array() ),
		),
		function ( $v ) {
			return '' !== $v && array() !== $v;
		}
	);
	return array( cb_migrate_block( 'logos', $attrs ) );
}

/**
 * Legacy cb-logo-marquee -> logos (marquee, dark strip as before).
 *
 * @param array $d   ACF data.
 * @param array $ctx Context.
 * @return array
 */
function cb_migrate_cb_logo_marquee( array $d, array $ctx ): array {
	return array(
		cb_migrate_block(
			'logos',
			array(
				'style' => 'marquee',
				'tone'  => 'dark',
				'logos' => cb_migrate_logos_rows( $d['logos'] ?? array() ),
			)
		),
	);
}
