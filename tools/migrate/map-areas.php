<?php
/**
 * Converter: legacy acf/cb-areas-we-cover -> cb-global4-2027/areas.
 *
 * Legacy fields: heading, intro, head_office_label/_title/_description, locations (repeater: link{title,url,target}, region).
 * (Hidden on the legacy live site for now, but needed again for local SEO, so it is migrated whole.)
 *
 * @package cb-global4-2027
 */

defined( 'ABSPATH' ) || exit;

/**
 * Convert one cb-areas-we-cover block.
 *
 * @param array $d   Legacy data.
 * @param array $ctx Context.
 * @return array
 */
function cb_migrate_cb_areas_we_cover( array $d, array $ctx ) {
	$locs = array();
	foreach ( is_array( $d['locations'] ?? null ) ? $d['locations'] : array() as $row ) {
		$l = cb_migrate_link( $row['link'] ?? '' );
		if ( '' === $l['url'] ) {
			continue;
		}
		$locs[] = array(
			'label'  => $l['title'],
			'region' => trim( (string) ( $row['region'] ?? '' ) ),
			'url'    => $l['url'],
		);
	}
	$attrs = array();
	$map   = array(
		'heading'     => trim( (string) ( $d['heading'] ?? '' ) ),
		'intro'       => trim( (string) ( $d['intro'] ?? '' ) ),
		'officeLabel' => trim( (string) ( $d['head_office_label'] ?? '' ) ),
		'officeTitle' => trim( (string) ( $d['head_office_title'] ?? '' ) ),
		'officeText'  => trim( (string) ( $d['head_office_description'] ?? '' ) ),
	);
	foreach ( $map as $k => $v ) {
		if ( '' !== $v ) {
			$attrs[ $k ] = $v;
		}
	}
	if ( $locs ) {
		$attrs['locations'] = $locs;
	}
	return array( cb_migrate_block( 'areas', $attrs ) );
}
