<?php
/**
 * Converters: legacy card-style ACF blocks -> cb-global4-2027/cards.
 *
 * cb-icon-card-grid, cb-usp-cards, cb-button-cards, cb-charity-cards,
 * cb-contact-cards, cb-accreditations, cb-awards, cb-brochures.
 *
 * @package cb-global4-2027
 */

defined( 'ABSPATH' ) || exit;

/**
 * Icon slug, kept even if img/icons/<slug>.svg doesn't exist yet (get_icon()
 * renders nothing until the SVG is dropped in; legacy icons home, dental, pill,
 * school, horse-toy and shopping-bag are not in img/icons yet).
 *
 * @param mixed $slug Slug.
 * @return string
 */
function cb_migrate_cards_icon( $slug ) {
	$slug = is_string( $slug ) ? basename( $slug ) : '';
	if ( '' === $slug ) {
		return '';
	}
	return $slug;
}

/**
 * Convert one card row common bits (image, link).
 *
 * @param array $r Legacy row.
 * @return array Row with image/imageUrl/link/linkText/linkTarget.
 */
function cb_migrate_cards_common( array $r ) {
	$out = array();
	if ( ! empty( $r['image'] ) ) {
		$img = cb_migrate_image( $r['image'] );
		if ( $img['id'] ) {
			$out['image']    = $img['id'];
			$out['imageUrl'] = $img['url'];
		}
	}
	$l = cb_migrate_link( $r['link'] ?? ( $r['button'] ?? null ) );
	if ( '' !== $l['url'] ) {
		$out['link'] = $l['url'];
		if ( '' !== $l['title'] ) {
			$out['linkText'] = $l['title'];
		}
		if ( $l['blank'] ) {
			$out['linkTarget'] = true;
		}
	}
	return $out;
}

/**
 * Most common value of a list (first wins ties).
 *
 * @param array $vals Values.
 * @return string
 */
function cb_migrate_cards_mode( array $vals ) {
	if ( ! $vals ) {
		return '';
	}
	$c = array_count_values( $vals );
	arsort( $c );
	return (string) key( $c );
}

/**
 * Block attributes shared by the legacy heading/intro.
 *
 * @param array $d Legacy data.
 * @return array
 */
function cb_migrate_cards_head( array $d ) {
	$a = array();
	if ( ! empty( $d['heading'] ) ) {
		$a['heading'] = (string) $d['heading'];
	}
	if ( ! empty( $d['intro'] ) ) {
		$a['intro'] = (string) $d['intro'];
	}
	return $a;
}

/**
 * Icon card grid.
 */
function cb_migrate_cb_icon_card_grid( array $d, array $ctx ): array {
	$rows   = array();
	$styles = array();
	$aligns = array();
	$linked = 0;
	foreach ( (array) ( $d['cards'] ?? array() ) as $r ) {
		if ( ! is_array( $r ) ) {
			continue;
		}
		$text = 'wysiwyg' === ( $r['content_format'] ?? 'plain' ) ? ( $r['content_wysiwyg'] ?? '' ) : ( $r['content'] ?? '' );
		$row  = array(
			'icon'  => cb_migrate_cards_icon( $r['icon'] ?? '' ),
			'title' => (string) ( $r['title'] ?? '' ),
			'text'  => (string) $text,
		) + cb_migrate_cards_common( $r );
		if ( ! empty( $row['link'] ) && '#' !== $row['link'] ) {
			$linked++;
		}
		$styles[] = ! empty( $r['style'] ) ? $r['style'] : 'filled';
		$aligns[] = ( 'wysiwyg' === ( $r['content_format'] ?? '' ) || empty( $r['content_align'] ) ) ? 'center' : $r['content_align'];
		$rows[]   = $row;
	}
	$mode  = cb_migrate_cards_mode( $styles );
	$attrs = cb_migrate_cards_head( $d ) + array( 'cards' => $rows );
	if ( 'plain' === $mode ) {
		$attrs['style'] = 'plain';
	} elseif ( $linked * 2 > count( $rows ) ) {
		$attrs['style'] = 'service';
	}
	$cols = (int) ( $d['columns'] ?? 4 );
	if ( 3 !== $cols && $cols >= 2 && $cols <= 4 ) {
		$attrs['columns'] = $cols;
	}
	if ( 'left' === cb_migrate_cards_mode( $aligns ) ) {
		$attrs['align'] = 'left';
	} else {
		$attrs['align'] = 'center';
	}
	$btn = cb_migrate_link( $d['button'] ?? null );
	if ( '' !== $btn['url'] ) {
		$attrs['buttonUrl']   = $btn['url'];
		$attrs['buttonLabel'] = $btn['title'];
		if ( $btn['blank'] ) {
			$attrs['buttonBlank'] = true;
		}
	}
	return array( cb_migrate_block( 'cards', $attrs ) );
}

/**
 * USP cards: icon + one line of (HTML) text.
 */
function cb_migrate_cb_usp_cards( array $d, array $ctx ): array {
	$rows = array();
	foreach ( (array) ( $d['usp_cards'] ?? array() ) as $r ) {
		if ( ! is_array( $r ) ) {
			continue;
		}
		// The legacy <span>lead</span> becomes bold, as in the comps' trust bar.
		$html   = preg_replace( '#<span>(.*?)</span>#is', '<strong>$1</strong>', trim( (string) ( $r['content'] ?? '' ) ) );
		$rows[] = array(
			'icon'  => cb_migrate_cards_icon( $r['icon'] ?? '' ),
			'title' => '',
			'text'  => $html,
		);
	}
	$attrs = array( 'style' => 'plain', 'columns' => 3, 'cards' => $rows );
	return array( cb_migrate_block( 'cards', $attrs ) );
}

/**
 * Button cards: title, text, button.
 */
function cb_migrate_cb_button_cards( array $d, array $ctx ): array {
	$rows = array();
	foreach ( (array) ( $d['cards'] ?? array() ) as $r ) {
		if ( ! is_array( $r ) ) {
			continue;
		}
		$rows[] = array(
			'title' => (string) ( $r['title'] ?? '' ),
			'text'  => (string) ( $r['content'] ?? '' ),
		) + cb_migrate_cards_common( $r );
	}
	return array( cb_migrate_block( 'cards', array( 'style' => 'light', 'linkMode' => 'button', 'columns' => min( 4, max( 2, count( $rows ) ) ), 'cards' => $rows ) ) );
}

/**
 * Charity cards: photo, title, description, link.
 */
function cb_migrate_cb_charity_cards( array $d, array $ctx ): array {
	$rows = array();
	foreach ( (array) ( $d['cards'] ?? array() ) as $r ) {
		if ( ! is_array( $r ) ) {
			continue;
		}
		$rows[] = array(
			'title' => (string) ( $r['title'] ?? '' ),
			'text'  => (string) ( $r['description'] ?? '' ),
		) + cb_migrate_cards_common( $r );
	}
	$attrs = cb_migrate_cards_head( $d ) + array( 'style' => 'light', 'imageMode' => 'photo', 'columns' => 2, 'cards' => $rows );
	return array( cb_migrate_block( 'cards', $attrs ) );
}

/**
 * Contact cards.
 */
function cb_migrate_cb_contact_cards( array $d, array $ctx ): array {
	$rows = array();
	foreach ( (array) ( $d['cards'] ?? array() ) as $r ) {
		if ( ! is_array( $r ) ) {
			continue;
		}
		$rows[] = array(
			'icon'  => cb_migrate_cards_icon( $r['icon'] ?? '' ),
			'title' => (string) ( $r['title'] ?? '' ),
			'text'  => (string) ( $r['content'] ?? '' ),
			'phone' => (string) ( $r['phone'] ?? '' ),
			'ext'   => (string) ( $r['ext'] ?? '' ),
			'email' => (string) ( $r['email'] ?? '' ),
		);
	}
	$attrs = array( 'style' => 'contact', 'columns' => 4, 'cards' => $rows );
	if ( ! empty( $d['overlap_previous'] ) ) {
		$attrs['overlap'] = true;
	}
	return array( cb_migrate_block( 'cards', $attrs ) );
}

/**
 * Accreditations: logo, name, description.
 */
function cb_migrate_cb_accreditations( array $d, array $ctx ): array {
	$rows = array();
	foreach ( (array) ( $d['accreditations'] ?? array() ) as $r ) {
		if ( ! is_array( $r ) ) {
			continue;
		}
		$rows[] = array(
			'title' => (string) ( $r['name'] ?? '' ),
			'text'  => (string) ( $r['description'] ?? '' ),
		) + cb_migrate_cards_common( $r );
	}
	$attrs = cb_migrate_cards_head( $d ) + array( 'style' => 'logo', 'tone' => 'grey', 'columns' => 3, 'cards' => $rows );
	return array( cb_migrate_block( 'cards', $attrs ) );
}

/**
 * Awards: badge, name, detail.
 */
function cb_migrate_cb_awards( array $d, array $ctx ): array {
	$rows = array();
	foreach ( (array) ( $d['awards'] ?? array() ) as $r ) {
		if ( ! is_array( $r ) ) {
			continue;
		}
		$rows[] = array(
			'title' => (string) ( $r['award_name'] ?? '' ),
			'text'  => (string) ( $r['award_detail'] ?? '' ),
		) + cb_migrate_cards_common( array( 'image' => $r['award'] ?? 0 ) );
	}
	$attrs = ( ! empty( $d['heading'] ) ? array( 'heading' => (string) $d['heading'] ) : array() ) + array( 'style' => 'logo', 'tone' => 'grey', 'columns' => 4, 'cards' => $rows );
	return array( cb_migrate_block( 'cards', $attrs ) );
}

/**
 * Brochures: cover image, title, file (size worked out at render).
 */
function cb_migrate_cb_brochures( array $d, array $ctx ): array {
	$rows = array();
	foreach ( (array) ( $d['brochures'] ?? array() ) as $r ) {
		if ( ! is_array( $r ) ) {
			continue;
		}
		$file_id = is_array( $r['file'] ?? null ) ? (int) ( $r['file']['ID'] ?? $r['file']['id'] ?? 0 ) : (int) ( $r['file'] ?? 0 );
		if ( ! $file_id ) {
			continue;
		}
		$row = array(
			'title'    => (string) ( $r['title'] ?? '' ),
			'file'     => $file_id,
			'fileName' => basename( (string) get_attached_file( $file_id ) ),
		);
		$img = cb_migrate_image( $r['image'] ?? 0 );
		if ( $img['id'] ) {
			$row['image']    = $img['id'];
			$row['imageUrl'] = $img['url'];
		}
		$rows[] = $row;
	}
	$attrs = ( ! empty( $d['heading'] ) ? array( 'heading' => (string) $d['heading'] ) : array() ) + array( 'style' => 'download', 'tone' => 'grey', 'columns' => 3, 'cards' => $rows );
	return array( cb_migrate_block( 'cards', $attrs ) );
}
