<?php
/**
 * Converter: cb-tabbed-content -> cb-global4-2027/tabs.
 *
 * @package cb-global4-2027
 */

defined( 'ABSPATH' ) || exit;

/**
 * @param array $d   Legacy ACF data.
 * @param array $ctx Context.
 * @return array
 */
function cb_migrate_cb_tabbed_content( array $d, array $ctx ): array {
	$items = array();
	foreach ( (array) ( $d['items'] ?? array() ) as $row ) {
		$items[] = array(
			'title'    => (string) ( $row['label'] ?? '' ),
			'content'  => (string) ( $row['content'] ?? '' ),
			'image'    => 0,
			'imageUrl' => '',
		);
	}
	return array(
		cb_migrate_block(
			'tabs',
			array(
				'heading' => (string) ( $d['heading'] ?? '' ),
				'intro'   => (string) ( $d['intro'] ?? '' ),
				'items'   => $items,
			)
		),
	);
}
