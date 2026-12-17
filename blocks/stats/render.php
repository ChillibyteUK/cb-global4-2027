<?php
/**
 * Stats block: band, cards or split (text + counters).
 *
 * @package cb-global4-2027
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$cb_items = array();
foreach ( ( isset( $attributes['items'] ) && is_array( $attributes['items'] ) ? $attributes['items'] : array() ) as $cb_it ) {
	if ( is_array( $cb_it ) && ( '' !== trim( (string) ( $cb_it['figure'] ?? '' ) ) || ! empty( $cb_it['caption'] ) || ! empty( $cb_it['text'] ) ) ) {
		$cb_items[] = $cb_it;
	}
}
if ( ! $cb_items ) {
	return;
}

$cb_style = isset( $attributes['style'] ) ? $attributes['style'] : 'band';
if ( ! in_array( $cb_style, array( 'band', 'cards', 'split' ), true ) ) {
	$cb_style = 'band';
}
$cb_count_up = ! isset( $attributes['countUp'] ) || $attributes['countUp'];
$cb_cols     = (int) ( isset( $attributes['columns'] ) ? $attributes['columns'] : 0 );
if ( $cb_cols < 2 || $cb_cols > 4 ) {
	$cb_cols = max( 1, min( 4, count( $cb_items ) ) );
}

/**
 * The figure with prefix/suffix. A plain number (not a year) is wrapped so view.js can count it up.
 *
 * @param array $it       Item.
 * @param bool  $animate  Allow count-up.
 * @return string HTML.
 */
$cb_figure = static function ( $it, $animate ) {
	$figure = trim( (string) ( $it['figure'] ?? '' ) );
	$prefix = (string) ( $it['prefix'] ?? '' );
	$suffix = (string) ( $it['suffix'] ?? '' );
	if ( '' === $figure && '' === $prefix && '' === $suffix ) {
		return '';
	}
	$html = '';
	if ( '' !== $prefix ) {
		$html .= '<span class="cb-stat__affix">' . esc_html( $prefix ) . '</span>';
	}
	$plain   = str_replace( ',', '', $figure );
	$numeric = '' !== $figure && preg_match( '/^\d+(\.\d+)?$/', $plain ) && ( preg_match( '/^\d{1,3}(,\d{3})+(\.\d+)?$/', $figure ) || false === strpos( $figure, ',' ) );
	$is_year = $numeric && preg_match( '/^(19|20)\d{2}$/', $figure );
	if ( $animate && $numeric && ! $is_year ) {
		$group = false !== strpos( $figure, ',' ) ? '1' : '0';
		$html .= '<span aria-hidden="true" data-count-to="' . esc_attr( $plain ) . '" data-count-group="' . esc_attr( $group ) . '">' . esc_html( $figure ) . '</span><span class="visually-hidden">' . esc_html( $figure ) . '</span>';
	} else {
		$html .= esc_html( $figure );
	}
	if ( '' !== $suffix ) {
		$html .= '<span class="cb-stat__affix">' . esc_html( $suffix ) . '</span>';
	}
	return $html;
};

/**
 * One stat.
 *
 * @param array    $it     Item.
 * @param string   $style  Block style.
 * @param callable $figure Figure renderer.
 * @param bool     $animate Count-up allowed.
 * @return void
 */
$cb_stat = static function ( $it, $style, $figure, $animate ) {
	$fig     = $figure( $it, $animate );
	$caption = (string) ( $it['caption'] ?? '' );
	$text    = (string) ( $it['text'] ?? '' );
	$source  = (string) ( $it['source'] ?? '' );
	$icon    = ( '' === $fig && ! empty( $it['icon'] ) ) ? get_icon( $it['icon'] ) : '';
	echo '<div class="cb-stat">';
	if ( $icon ) {
		echo '<span class="icon-circle" aria-hidden="true">' . $icon . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- theme SVG.
	}
	if ( 'cards' === $style ) {
		if ( $fig ) {
			echo '<p class="cb-stat__figure">' . $fig . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in closure.
		}
		if ( $caption ) {
			echo '<h3 class="cb-stat__caption">' . esc_html( $caption ) . '</h3>';
		}
	} else {
		if ( $fig ) {
			echo '<p class="cb-stat__figure">' . $fig . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		if ( $caption ) {
			echo '<p class="cb-stat__caption">' . esc_html( $caption ) . '</p>';
		}
	}
	if ( '' !== trim( $text ) ) {
		echo '<div class="cb-stat__text">' . wp_kses_post( wpautop( $text ) ) . '</div>';
	}
	if ( $source ) {
		echo '<p class="cb-stat__source">' . esc_html( $source ) . '</p>';
	}
	echo '</div>';
};

if ( 'split' === $cb_style ) {
	cb_global4_2027_section_open( $attributes, 'cb-stats', array( 'cb-stats--split', ! empty( $attributes['flip'] ) ? 'cb-stats--flip' : '' ) );
	echo '<div class="cb-stats__split"><div class="cb-stats__text">';
	cb_global4_2027_section_head( $attributes, array( 'row' => false ) );
	$cb_btns = '';
	if ( ! empty( $attributes['buttonUrl'] ) ) {
		$cb_btns .= cb_global4_2027_link( ! empty( $attributes['buttonLabel'] ) ? $attributes['buttonLabel'] : __( 'Find out more', 'cb-global4-2027' ), $attributes['buttonUrl'], 'btn' );
	}
	if ( ! empty( $attributes['button2Url'] ) ) {
		$cb_btns .= cb_global4_2027_link( ! empty( $attributes['button2Label'] ) ? $attributes['button2Label'] : __( 'Find out more', 'cb-global4-2027' ), $attributes['button2Url'], 'btn btn-ghost' );
	}
	if ( $cb_btns ) {
		echo '<div class="btn-row">' . $cb_btns . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built by cb_global4_2027_link().
	}
	echo '</div><div class="cb-stats__items" data-reveal>';
	foreach ( $cb_items as $cb_it ) {
		$cb_stat( $cb_it, 'split', $cb_figure, $cb_count_up );
	}
	echo '</div></div>';
	cb_global4_2027_section_close();
	return;
}

cb_global4_2027_section_open( $attributes, 'cb-stats', array( 'cb-stats--' . $cb_style ) );
cb_global4_2027_section_head( $attributes );
printf( '<div class="cb-stats__grid" style="--cols:%d" data-reveal>', (int) $cb_cols );
foreach ( $cb_items as $cb_it ) {
	$cb_stat( $cb_it, $cb_style, $cb_figure, $cb_count_up );
}
echo '</div>';
cb_global4_2027_section_close();
