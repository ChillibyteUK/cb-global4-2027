<?php
/**
 * Converters -> cb-global4-2027/split (cb-text-image, cb-text-usps, cb-split-feature-list).
 *
 * Note: the legacy block's backgroundColor/textColor live on the block comment, not in the
 * ACF data passed to converters, so tone is a per-block default (see each function).
 */

defined( 'ABSPATH' ) || exit;

/**
 * Wysiwyg / textarea HTML -> core blocks suitable as the split block's inner blocks.
 *
 * @param string $html Legacy content.
 * @return array
 */
function cb_migrate_split_body( $html ) {
	$html = trim( (string) $html );
	if ( '' === $html ) {
		return array();
	}
	// A bare-text <div> (e.g. a styled "stat" line) becomes a bold paragraph; other divs are unwrapped.
	$html = preg_replace_callback(
		'#<div\b[^>]*>(.*?)</div>#is',
		function ( $m ) {
			return preg_match( '#<(p|ul|ol|h[1-6]|div)\b#i', $m[1] ) ? $m[1] : '<p><strong>' . trim( $m[1] ) . '</strong></p>';
		},
		$html
	);
	// Drop editor attributes (data-pm-slice, class, style) so the saved HTML matches core's save().
	$html = preg_replace( '#<(p|ul|ol|li|h[1-6])\b[^>]*>#i', '<$1>', $html );
	$html = preg_replace( '#<(span)\b[^>]*>(.*?)</span>#is', '$2', $html );

	$blocks = cb_migrate_html_to_blocks( $html );
	foreach ( $blocks as &$b ) {
		// Match what core/heading and core/list save() output in current WordPress.
		if ( 'core/heading' === $b['blockName'] ) {
			$b['innerHTML']       = preg_replace( '#^<(h[1-6])>#', '<$1 class="wp-block-heading">', $b['innerHTML'] );
			$b['innerContent']    = array( $b['innerHTML'] );
		} elseif ( 'core/list' === $b['blockName'] ) {
			$tag                  = ! empty( $b['attrs']['ordered'] ) ? 'ol' : 'ul';
			$b['innerHTML']       = "<$tag class=\"wp-block-list\"></$tag>";
			$b['innerContent'][0] = "<$tag class=\"wp-block-list\">";
		}
	}
	unset( $b );
	return $blocks;
}

/**
 * Link field -> a `buttons` row.
 *
 * @param mixed $link ACF link.
 * @return array|null
 */
function cb_migrate_split_button( $link ) {
	$l = cb_migrate_link( $link );
	if ( '' === $l['url'] ) {
		return null;
	}
	return array(
		'link'       => $l['url'],
		'linkText'   => $l['title'],
		'linkTarget' => $l['blank'],
	);
}

/**
 * Drop empty-string/zero/empty-array attributes so defaults apply.
 *
 * @param array $attrs Attributes.
 * @return array
 */
function cb_migrate_split_clean( array $attrs ) {
	return array_filter(
		$attrs,
		function ( $v ) {
			return ! ( '' === $v || 0 === $v || array() === $v || false === $v );
		}
	);
}

/**
 * Plain text / textarea (newlines) -> the rich-ish string used by the `intro` attribute.
 *
 * @param string $text Text.
 * @return string
 */
function cb_migrate_split_text( $text ) {
	return trim( (string) $text );
}

/**
 * Legacy cb-text-image -> split (text-image).
 *
 * @param array $d   ACF data.
 * @param array $ctx Context.
 * @return array
 */
function cb_migrate_cb_text_image( array $d, array $ctx ): array {
	$img    = cb_migrate_image( $d['image'] ?? 0 );
	$logo   = cb_migrate_image( $d['logo'] ?? 0 );
	$over   = cb_migrate_image( $d['image_logo'] ?? 0 );
	$btn    = cb_migrate_split_button( $d['link'] ?? '' );
	$split  = $d['split'] ?? '50-50';
	$attrs  = array(
		'tone'           => 'match',
		'layout'         => 'text-image',
		'imageSide'      => ( 'image-text' === ( $d['order'] ?? '' ) ) ? 'left' : 'right',
		'split'          => in_array( $split, array( '60-40', '40-60' ), true ) ? $split : '',
		'eyebrow'        => (string) ( $d['eyebrow'] ?? '' ),
		'heading'        => (string) ( $d['heading'] ?? '' ),
		'image'          => $img['id'],
		'imageUrl'       => $img['url'],
		'imageStyle'     => ( '16-9' === ( $d['image_aspect'] ?? '' ) ) ? 'wide' : 'native',
		'logo'           => $logo['id'],
		'logoUrl'        => $logo['url'],
		'overlayLogo'    => $over['id'],
		'overlayLogoUrl' => $over['url'],
		'buttons'        => $btn ? array( $btn ) : array(),
	);
	return array( cb_migrate_block( 'split', cb_migrate_split_clean( $attrs ), cb_migrate_split_body( $d['content'] ?? '' ) ) );
}

/**
 * Legacy cb-text-usps -> split (text-points).
 *
 * @param array $d   ACF data.
 * @param array $ctx Context.
 * @return array
 */
function cb_migrate_cb_text_usps( array $d, array $ctx ): array {
	$buttons = array_values( array_filter( array( cb_migrate_split_button( $d['button_1'] ?? '' ), cb_migrate_split_button( $d['button_2'] ?? '' ) ) ) );
	$points  = array();
	foreach ( (array) ( $d['usps'] ?? array() ) as $row ) {
		$points[] = array(
			'title' => (string) ( $row['title'] ?? '' ),
			'text'  => cb_migrate_split_text( $row['content'] ?? '' ),
			'icon'  => '',
		);
	}
	$attrs = array(
		'tone'    => 'match',
		'layout'  => 'text-points',
		'eyebrow' => (string) ( $d['eyebrow'] ?? '' ),
		'heading' => (string) ( $d['heading'] ?? '' ),
		'points'  => $points,
		'buttons' => $buttons,
	);
	return array( cb_migrate_block( 'split', cb_migrate_split_clean( $attrs ), cb_migrate_split_body( $d['content'] ?? '' ) ) );
}

/**
 * Legacy cb-split-feature-list -> split (text-points): intro + link + fine print left, points right.
 *
 * @param array $d   ACF data.
 * @param array $ctx Context.
 * @return array
 */
function cb_migrate_cb_split_feature_list( array $d, array $ctx ): array {
	$btn    = cb_migrate_split_button( $d['link'] ?? '' );
	$points = array();
	foreach ( (array) ( $d['points'] ?? array() ) as $row ) {
		$points[] = array(
			'title' => (string) ( $row['title'] ?? '' ),
			'text'  => cb_migrate_split_text( $row['content'] ?? '' ),
			'icon'  => '',
		);
	}
	$attrs = array(
		'tone'      => 'dark', // All four published uses sat on a navy band.
		'layout'    => 'text-points',
		'heading'   => (string) ( $d['heading'] ?? '' ),
		'intro'     => cb_migrate_split_text( $d['intro'] ?? '' ),
		'points'    => $points,
		'buttons'   => $btn ? array( $btn ) : array(),
		'finePrint' => (string) ( $d['fine_print'] ?? '' ),
	);
	return array( cb_migrate_block( 'split', cb_migrate_split_clean( $attrs ) ) );
}
