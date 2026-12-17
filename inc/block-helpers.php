<?php
/**
 * Shared render helpers for the native blocks (render.php files).
 *
 * Every block's section chrome (tone, eyebrow, heading, intro) comes from
 * here so a brand or design change is made once.
 *
 * @package cb-global4-2027
 */

defined( 'ABSPATH' ) || exit;

/**
 * Tracks the tone of the previous section on the page so a block set to
 * "match" can alternate (white/grey) instead of repeating the previous one.
 *
 * @param string|null $set Tone just rendered, or null to read.
 * @return string
 */
function cb_global4_2027_last_tone( $set = null ) {
	static $last = 'dark'; // The hero (dark) usually opens the page.
	if ( null !== $set ) {
		$last = $set;
	}
	return $last;
}

/**
 * Opening markup for a section: <section class="section section--{tone} {block}"><div class="section__inner">.
 * Close with cb_global4_2027_section_close().
 *
 * @param array  $attributes Block attributes (tone, anchor handled by core).
 * @param string $block      Block class, e.g. 'cb-cards'.
 * @param array  $extra      Extra wrapper classes.
 * @param bool   $inner      False to skip the .section__inner wrapper (full-bleed blocks).
 * @return void
 */
function cb_global4_2027_section_open( $attributes, $block, $extra = array(), $inner = true ) {
	$tone = isset( $attributes['tone'] ) ? $attributes['tone'] : 'white';
	if ( 'match' === $tone ) {
		$tone = ( 'white' === cb_global4_2027_last_tone() ) ? 'grey' : 'white';
	}
	if ( ! in_array( $tone, array( 'white', 'grey', 'dark' ), true ) ) {
		$tone = 'white';
	}
	cb_global4_2027_last_tone( $tone );

	$classes = array_merge( array( 'section', 'section--' . $tone, $block ), $extra );
	// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() escapes.
	echo '<section ' . get_block_wrapper_attributes( array( 'class' => implode( ' ', $classes ) ) ) . '>';
	if ( $inner ) {
		echo '<div class="section__inner">';
	}
}

/**
 * Closing markup matching cb_global4_2027_section_open().
 *
 * @param bool $inner Same value passed to section_open().
 * @return void
 */
function cb_global4_2027_section_close( $inner = true ) {
	echo $inner ? '</div></section>' : '</section>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

/**
 * Eyebrow + heading + intro header row. Prints nothing if all three are empty.
 *
 * @param array $attributes Block attributes.
 * @param array $args       'level' (heading level, default 2), 'row' (true: heading and intro side by side).
 * @return void
 */
function cb_global4_2027_section_head( $attributes, $args = array() ) {
	$eyebrow = isset( $attributes['eyebrow'] ) ? $attributes['eyebrow'] : '';
	$heading = isset( $attributes['heading'] ) ? $attributes['heading'] : '';
	$intro   = isset( $attributes['intro'] ) ? $attributes['intro'] : '';
	if ( '' === $eyebrow && '' === $heading && '' === $intro ) {
		return;
	}
	$level = isset( $args['level'] ) ? (int) $args['level'] : 2;
	$row   = ! isset( $args['row'] ) || $args['row'];
	if ( $eyebrow ) {
		echo '<p class="eyebrow">' . esc_html( $eyebrow ) . '</p>';
	}
	echo '<div class="section-head' . ( $row ? '' : ' section-head--stack' ) . '">';
	if ( $heading ) {
		printf( '<h%1$d>%2$s</h%1$d>', $level, wp_kses_post( $heading ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- $level cast to int.
	}
	if ( $intro ) {
		// Legacy copy often has typed bullets ("•<tab>item" lines): turn those runs into a real list.
		$intro = preg_replace_callback(
			'/(?:^|\R)((?:[ \t]*[•·▪-][ \t]+[^\r\n]+(?:\R|$))+)/u',
			static function ( $m ) {
				$items = preg_split( '/\R/', trim( $m[1] ) );
				$li    = '';
				foreach ( $items as $it ) {
					$li .= '<li>' . trim( preg_replace( '/^[ \t]*[•·▪-][ \t]+/u', '', $it ) ) . '</li>';
				}
				return "\n\n<ul>" . $li . "</ul>\n\n";
			},
			$intro
		);
		echo '<div class="lead">' . wp_kses_post( wpautop( $intro ) ) . '</div>';
	}
	echo '</div>';
}

/**
 * <img> for an attachment ID (responsive srcset, lazy by default).
 *
 * @param int          $id    Attachment ID.
 * @param string       $size  Image size.
 * @param array|string $attr  Extra attributes (class etc.).
 * @return string Empty string when there's no image.
 */
function cb_global4_2027_img( $id, $size = 'large', $attr = array() ) {
	$id = (int) $id;
	return $id ? wp_get_attachment_image( $id, $size, false, $attr ) : '';
}

/**
 * Link rendered as a button/anchor. Empty when there is no URL.
 *
 * @param string $label  Link text.
 * @param string $url    URL.
 * @param string $class  Classes, e.g. 'btn btn-accent'.
 * @param bool   $blank  Open in a new tab.
 * @return string
 */
function cb_global4_2027_link( $label, $url, $class = 'btn', $blank = false ) {
	if ( '' === (string) $url ) {
		return '';
	}
	return sprintf(
		'<a class="%s" href="%s"%s>%s</a>',
		esc_attr( $class ),
		esc_url( $url ),
		$blank ? ' target="_blank" rel="noopener"' : '',
		esc_html( '' !== (string) $label ? $label : $url )
	);
}

/**
 * Inline SVG arrow used by cards and links.
 *
 * @return string
 */
function cb_global4_2027_arrow_svg() {
	return '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>';
}
