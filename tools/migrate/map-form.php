<?php
/**
 * Converters: cb-landing-page-form and cb-text-form -> cb-global4-2027/form.
 * Dropped: landing form's "overlap hero" option (not in the new design).
 *
 * @package cb-global4-2027
 */

defined( 'ABSPATH' ) || exit;

/**
 * @param array $d   Legacy ACF data.
 * @param array $ctx Context.
 * @return array
 */
function cb_migrate_cb_landing_page_form( array $d, array $ctx ): array {
	$attrs = array(
		'tone'      => 'grey',
		'layout'    => 'split',
		'heading'   => (string) ( $d['heading'] ?? '' ),
		'intro'     => (string) ( $d['content'] ?? '' ),
		'formId'    => cb_migrate_cf7_id( $d['form_id'] ?? '' ),
		'cardTitle' => (string) ( $d['form_title'] ?? '' ),
		// Legacy default anchor.
		'anchor'    => 'form',
	);
	if ( ! empty( $d['show_contact_cta'] ) ) {
		$attrs['showContact'] = true;
		if ( ! empty( $d['cta_title'] ) ) {
			$attrs['contactTitle'] = (string) $d['cta_title'];
		}
		$attrs['contactText'] = ! empty( $d['cta_text'] ) ? (string) $d['cta_text'] : 'Our teams are always available should you wish to contact us instead. Please use one of the below buttons to get in touch.';
	}
	return array( cb_migrate_block( 'form', $attrs ) );
}

/**
 * @param array $d   Legacy ACF data.
 * @param array $ctx Context.
 * @return array
 */
function cb_migrate_cb_text_form( array $d, array $ctx ): array {
	$heading = (string) ( $d['heading'] ?? '' );
	$content = (string) ( $d['content'] ?? '' );
	$layout  = ( 'full_width' === ( $d['layout'] ?? '' ) || ( '' === $heading && '' === $content ) ) ? 'card' : 'split';
	return array(
		cb_migrate_block(
			'form',
			array(
				'tone'    => 'white',
				'layout'  => $layout,
				'heading' => $heading,
				'intro'   => 'split' === $layout ? $content : '',
				'formId'  => cb_migrate_cf7_id( $d['form_id'] ?? '' ),
			)
		),
	);
}

/**
 * Resolve a legacy form reference (CF7 stores a 7-char hash in the ACF field, or a numeric ID) to the form's post ID.
 *
 * @param mixed $ref Hash or ID.
 * @return int 0 when not found.
 */
function cb_migrate_cf7_id( $ref ) {
	global $wpdb;
	$ref = trim( (string) $ref );
	if ( '' === $ref ) {
		return 0;
	}
	if ( ctype_digit( $ref ) && 'wpcf7_contact_form' === get_post_type( (int) $ref ) ) {
		return (int) $ref;
	}
	$id = $wpdb->get_var( $wpdb->prepare( "SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = '_hash' AND meta_value LIKE %s LIMIT 1", $wpdb->esc_like( $ref ) . '%' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	return (int) $id;
}
