<?php
/**
 * Steps block: numbered steps, "row" (circles joined by a line) or "list" (dark numbered list).
 *
 * @package cb-global4-2027
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$cb_steps = array();
foreach ( ( isset( $attributes['steps'] ) && is_array( $attributes['steps'] ) ? $attributes['steps'] : array() ) as $cb_s ) {
	if ( is_array( $cb_s ) && ( ! empty( $cb_s['title'] ) || ! empty( $cb_s['text'] ) ) ) {
		$cb_steps[] = $cb_s;
	}
}
if ( ! $cb_steps ) {
	return;
}

$cb_style = ( isset( $attributes['style'] ) && 'list' === $attributes['style'] ) ? 'list' : 'row';

$cb_list = static function () use ( $cb_steps ) {
	$cols = max( 1, min( 4, count( $cb_steps ) ) );
	printf( '<ol class="cb-steps__list" style="--steps:%d" data-reveal>', (int) $cols );
	foreach ( $cb_steps as $i => $s ) {
		echo '<li class="cb-steps__step" style="--i:' . (int) $i . '"><span class="cb-steps__marker" aria-hidden="true">' . esc_html( str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT ) ) . '</span><div class="cb-steps__body">';
		if ( ! empty( $s['title'] ) ) {
			echo '<h3>' . esc_html( $s['title'] ) . '</h3>';
		}
		if ( ! empty( $s['text'] ) ) {
			echo wp_kses_post( wpautop( $s['text'] ) );
		}
		echo '</div></li>';
	}
	echo '</ol>';
};

if ( 'list' === $cb_style ) {
	cb_global4_2027_section_open( $attributes, 'cb-steps', array( 'cb-steps--list' ) );
	echo '<div class="cb-steps__split"><div class="cb-steps__intro">';
	cb_global4_2027_section_head( $attributes, array( 'row' => false ) );
	if ( ! empty( $attributes['buttonUrl'] ) ) {
		echo '<div class="btn-row">' . cb_global4_2027_link( ! empty( $attributes['buttonLabel'] ) ? $attributes['buttonLabel'] : __( 'Find out more', 'cb-global4-2027' ), $attributes['buttonUrl'], 'btn btn-accent' ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	if ( ! empty( $attributes['note'] ) ) {
		echo '<p class="cb-steps__note">' . esc_html( $attributes['note'] ) . '</p>';
	}
	echo '</div>';
	$cb_list();
	echo '</div>';
	cb_global4_2027_section_close();
	return;
}

cb_global4_2027_section_open( $attributes, 'cb-steps', array( 'cb-steps--row' ) );
cb_global4_2027_section_head( $attributes );
$cb_list();
cb_global4_2027_section_close();
