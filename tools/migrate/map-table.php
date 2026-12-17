<?php
/**
 * Converter: cb-support-table -> cb-global4-2027/table.
 * Legacy tick columns (Core / Advanced / Complete) become "yes"/"no" cells.
 *
 * @package cb-global4-2027
 */

defined( 'ABSPATH' ) || exit;

/**
 * @param array $d   Legacy ACF data.
 * @param array $ctx Context.
 * @return array
 */
function cb_migrate_cb_support_table( array $d, array $ctx ): array {
	$rows = array();
	foreach ( (array) ( $d['rows'] ?? array() ) as $row ) {
		$rows[] = array(
			'label' => html_entity_decode( (string) ( $row['text'] ?? '' ), ENT_QUOTES ),
			'c0'    => ! empty( $row['core'] ) ? 'yes' : 'no',
			'c1'    => ! empty( $row['advanced'] ) ? 'yes' : 'no',
			'c2'    => ! empty( $row['complete'] ) ? 'yes' : 'no',
		);
	}
	$attrs = array(
		'heading'     => (string) ( $d['heading'] ?? '' ),
		'intro'       => (string) ( $d['content'] ?? '' ),
		'firstColumn' => ! empty( $d['service_name'] ) ? (string) $d['service_name'] : 'Service',
		'columns'     => array(
			array( 'label' => 'Core' ),
			array( 'label' => 'Advanced' ),
			array( 'label' => 'Complete' ),
		),
		'rows'        => $rows,
	);
	$link  = cb_migrate_link( $d['button'] ?? null );
	if ( $link['url'] ) {
		$attrs['buttonUrl']   = $link['url'];
		$attrs['buttonLabel'] = $link['title'];
	}
	return array( cb_migrate_block( 'table', $attrs ) );
}
