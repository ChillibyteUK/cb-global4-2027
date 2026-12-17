<?php
/**
 * Converter: cb-faqs -> cb-global4-2027/faqs.
 *
 * @package cb-global4-2027
 */

defined( 'ABSPATH' ) || exit;

/**
 * @param array $d   Legacy ACF data.
 * @param array $ctx Context.
 * @return array
 */
function cb_migrate_cb_faqs( array $d, array $ctx ): array {
	$items = array();
	foreach ( (array) ( $d['faqs'] ?? array() ) as $row ) {
		$items[] = array(
			'question' => html_entity_decode( (string) ( $row['question'] ?? '' ), ENT_QUOTES ),
			'answer'   => (string) ( $row['answer'] ?? '' ),
		);
	}
	$attrs = array(
		'heading' => (string) ( $d['heading'] ?? '' ),
		'items'   => $items,
	);
	$link  = cb_migrate_link( $d['button'] ?? null );
	if ( $link['url'] ) {
		$attrs['buttonUrl']   = $link['url'];
		$attrs['buttonLabel'] = $link['title'];
	}
	return array( cb_migrate_block( 'faqs', $attrs ) );
}
