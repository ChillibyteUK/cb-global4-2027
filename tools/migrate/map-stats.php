<?php
/**
 * Converters: cb-stat-spinner, cb-text-2-counters, cb-text-stat-slider,
 * cb-charity-spinner -> cb-global4-2027/stats.
 *
 * @package cb-global4-2027
 */

defined( 'ABSPATH' ) || exit;

/**
 * Stat spinner: repeater of figure/suffix/description (a band).
 */
function cb_migrate_cb_stat_spinner( array $d, array $ctx ): array {
	$items = array();
	foreach ( (array) ( $d['stats'] ?? array() ) as $r ) {
		if ( ! is_array( $r ) || ( '' === (string) ( $r['stat'] ?? '' ) && empty( $r['description'] ) ) ) {
			continue;
		}
		$items[] = array(
			'figure'  => (string) ( $r['stat'] ?? '' ),
			'suffix'  => (string) ( $r['suffix'] ?? '' ),
			'caption' => (string) ( $r['description'] ?? '' ),
		);
	}
	return array( cb_migrate_block( 'stats', array( 'style' => 'band', 'tone' => 'grey', 'items' => $items ) ) );
}

/**
 * Text + two percentage counters.
 */
function cb_migrate_cb_text_2_counters( array $d, array $ctx ): array {
	$items = array();
	foreach ( array( 1, 2 ) as $n ) {
		if ( '' === (string) ( $d[ 'number_' . $n ] ?? '' ) ) {
			continue;
		}
		$items[] = array(
			'figure'  => (string) $d[ 'number_' . $n ],
			'suffix'  => '%',
			'caption' => (string) ( $d[ 'description_' . $n ] ?? '' ),
		);
	}
	$attrs = array( 'style' => 'split', 'items' => $items );
	if ( ! empty( $d['heading'] ) ) {
		$attrs['heading'] = (string) $d['heading'];
	}
	if ( ! empty( $d['content'] ) ) {
		$attrs['intro'] = (string) $d['content'];
	}
	if ( 'stats_text' === ( $d['direction'] ?? '' ) ) {
		$attrs['flip'] = true;
	}
	if ( ! $items && empty( $attrs['heading'] ) && empty( $attrs['intro'] ) ) {
		return array(); // Legacy block was an empty placeholder.
	}
	return array( cb_migrate_block( 'stats', $attrs ) );
}

/**
 * Text + stat slider: slides become plain stat items (no crossfade).
 */
function cb_migrate_cb_text_stat_slider( array $d, array $ctx ): array {
	$items = array();
	foreach ( (array) ( $d['stats'] ?? array() ) as $r ) {
		if ( ! is_array( $r ) ) {
			continue;
		}
		$items[] = array(
			'caption' => trim( (string) ( $r['title'] ?? '' ) ),
			'text'    => trim( (string) ( $r['content'] ?? '' ) ),
			'icon'    => ( function_exists( 'cb_migrate_cards_icon' ) ? cb_migrate_cards_icon( $r['icon'] ?? '' ) : '' ),
		);
	}
	$attrs = array( 'style' => 'cards', 'columns' => 2, 'items' => $items );
	if ( ! empty( $d['heading'] ) ) {
		$attrs['heading'] = (string) $d['heading'];
	}
	if ( ! empty( $d['content'] ) ) {
		$attrs['intro'] = (string) $d['content'];
	}
	return array( cb_migrate_block( 'stats', $attrs ) );
}

/**
 * Charity spinner: text + buttons, one big pound counter.
 */
function cb_migrate_cb_charity_spinner( array $d, array $ctx ): array {
	$attrs = array(
		'style' => 'split',
		'tone'  => 'grey',
		'items' => array(
			array(
				'figure'  => (string) ( $d['card_value'] ?? '' ),
				'prefix'  => '£',
				'caption' => (string) ( $d['card_title'] ?? '' ),
				'text'    => (string) ( $d['card_subtitle'] ?? '' ),
			),
		),
	);
	foreach ( array( 'eyebrow', 'heading' ) as $k ) {
		if ( ! empty( $d[ $k ] ) ) {
			$attrs[ $k ] = (string) $d[ $k ];
		}
	}
	if ( ! empty( $d['content'] ) ) {
		$attrs['intro'] = (string) $d['content'];
	}
	foreach ( array( 1, 2 ) as $n ) {
		$l = cb_migrate_link( $d[ 'button_' . $n ] ?? null );
		if ( '' !== $l['url'] ) {
			$attrs[ 1 === $n ? 'buttonUrl' : 'button2Url' ]     = $l['url'];
			$attrs[ 1 === $n ? 'buttonLabel' : 'button2Label' ] = $l['title'];
		}
	}
	return array( cb_migrate_block( 'stats', $attrs ) );
}
