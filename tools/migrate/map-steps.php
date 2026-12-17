<?php
/**
 * Converter: cb-numbered-steps -> cb-global4-2027/steps (style row).
 *
 * @package cb-global4-2027
 */

defined( 'ABSPATH' ) || exit;

/**
 * Numbered steps.
 */
function cb_migrate_cb_numbered_steps( array $d, array $ctx ): array {
	$steps = array();
	foreach ( (array) ( $d['steps'] ?? array() ) as $s ) {
		if ( ! is_array( $s ) || ( empty( $s['title'] ) && empty( $s['content'] ) ) ) {
			continue;
		}
		$steps[] = array(
			'title' => trim( (string) ( $s['title'] ?? '' ) ),
			'text'  => trim( (string) ( $s['content'] ?? '' ) ),
		);
	}
	$attrs = array( 'steps' => $steps );
	if ( ! empty( $d['title_text'] ) ) {
		$attrs['heading'] = trim( (string) $d['title_text'] );
	}
	return array( cb_migrate_block( 'steps', $attrs ) );
}
