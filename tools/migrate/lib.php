<?php
/**
 * Migration library: legacy ACF block comments -> native blocks.
 *
 * Not loaded by the theme at runtime. Run via WP-CLI:
 *   wp eval-file wp-content/themes/cb-global4-2027/tools/migrate/run.php dry-run post=ID type=page,post report=/path.json restore
 *
 * Each converter lives in tools/migrate/map-<new-block>.php and defines one
 * function per legacy block it handles, named cb_migrate_<legacy_slug_with_underscores>:
 *
 *   function cb_migrate_cb_hero( array $d, array $ctx ): array  // returns a list of blocks
 *
 * $d is the legacy block's ACF data, unflattened (repeaters are lists of rows,
 * image fields are attachment IDs, link fields are arrays with title/url/target).
 * $ctx has 'post_id' and 'post_type'. Return blocks built with cb_migrate_block().
 */

defined( 'ABSPATH' ) || exit;

const CB_MIGRATE_NS = 'cb-global4-2027';

/**
 * Unflatten ACF's block data (flat keys, "_field" refs, repeaters as rows + rows_0_name).
 *
 * @param array $flat Flat data from the block comment.
 * @return array
 */
function cb_migrate_unflatten( array $flat ) {
	$flat = array_filter( $flat, function ( $k ) {
		return 0 !== strpos( (string) $k, '_' );
	}, ARRAY_FILTER_USE_KEY );

	$out = array();
	foreach ( $flat as $key => $value ) {
		// Repeater row cell: base_N_rest where `base` is a numeric count key.
		if ( preg_match( '/^(.+?)_(\d+)_(.+)$/', $key, $m ) && isset( $flat[ $m[1] ] ) && is_numeric( $flat[ $m[1] ] ) ) {
			continue; // Handled when we reach the repeater key.
		}
		if ( is_numeric( $value ) && (int) $value > 0 && cb_migrate_has_rows( $flat, $key ) ) {
			$rows = array();
			for ( $i = 0; $i < (int) $value; $i++ ) {
				$sub = array();
				$pre = $key . '_' . $i . '_';
				foreach ( $flat as $k2 => $v2 ) {
					if ( 0 === strpos( $k2, $pre ) ) {
						$sub[ substr( $k2, strlen( $pre ) ) ] = $v2;
					}
				}
				$rows[] = cb_migrate_unflatten( $sub );
			}
			$out[ $key ] = $rows;
		} else {
			$out[ $key ] = $value;
		}
	}
	return $out;
}

/**
 * Whether any "<key>_0_*" cell exists (i.e. $key is a repeater count).
 *
 * @param array  $flat Flat data.
 * @param string $key  Candidate repeater key.
 * @return bool
 */
function cb_migrate_has_rows( array $flat, $key ) {
	$pre = $key . '_0_';
	foreach ( $flat as $k => $v ) {
		if ( 0 === strpos( $k, $pre ) ) {
			return true;
		}
	}
	return false;
}

/**
 * Build a parsed-block array for a native block.
 *
 * @param string $slug   Block slug without namespace, e.g. 'hero'.
 * @param array  $attrs  Attributes (omit defaults).
 * @param array  $inner  Inner blocks (parsed-block arrays), for blocks that use InnerBlocks.
 * @return array
 */
function cb_migrate_block( $slug, array $attrs = array(), array $inner = array() ) {
	$content = array();
	if ( $inner ) {
		$content[] = "\n";
		foreach ( $inner as $i => $b ) {
			$content[] = null;
			$content[] = "\n";
		}
	}
	return array(
		'blockName'    => CB_MIGRATE_NS . '/' . $slug,
		'attrs'        => $attrs,
		'innerBlocks'  => $inner,
		'innerHTML'    => implode( '', array_filter( $content, 'is_string' ) ),
		'innerContent' => $content,
	);
}

/**
 * A core paragraph/heading/list from an HTML snippet (parsed by WP itself).
 *
 * @param string $html Classic HTML (e.g. a wysiwyg field).
 * @return array List of parsed core blocks.
 */
function cb_migrate_html_to_blocks( $html ) {
	$html = trim( (string) $html );
	if ( '' === $html ) {
		return array();
	}
	$converted = function_exists( 'wpautop' ) ? wpautop( $html ) : $html;
	$blocks    = array();
	if ( preg_match_all( '#<(p|h[1-6]|ul|ol)\b[^>]*>.*?</\1>#is', $converted, $m ) ) {
		foreach ( $m[0] as $i => $frag ) {
			$tag = strtolower( $m[1][ $i ] );
			if ( 'p' === $tag ) {
				$blocks[] = array( 'blockName' => 'core/paragraph', 'attrs' => array(), 'innerBlocks' => array(), 'innerHTML' => $frag, 'innerContent' => array( $frag ) );
			} elseif ( in_array( $tag, array( 'ul', 'ol' ), true ) ) {
				$attrs = 'ol' === $tag ? array( 'ordered' => true ) : array();
				preg_match_all( '#<li\b[^>]*>.*?</li>#is', $frag, $li );
				$kids = array();
				foreach ( $li[0] as $item ) {
					$kids[] = array( 'blockName' => 'core/list-item', 'attrs' => array(), 'innerBlocks' => array(), 'innerHTML' => $item, 'innerContent' => array( $item ) );
				}
				$content = array( "<$tag>" );
				foreach ( $kids as $k ) {
					$content[] = null;
				}
				$content[] = "</$tag>";
				$blocks[]  = array( 'blockName' => 'core/list', 'attrs' => $attrs, 'innerBlocks' => $kids, 'innerHTML' => "<$tag></$tag>", 'innerContent' => $content );
			} else {
				$level    = (int) substr( $tag, 1 );
				$blocks[] = array( 'blockName' => 'core/heading', 'attrs' => 2 === $level ? array() : array( 'level' => $level ), 'innerBlocks' => array(), 'innerHTML' => $frag, 'innerContent' => array( $frag ) );
			}
		}
	}
	return $blocks;
}

/**
 * A link field (ACF array) as url/title/target, or empties.
 *
 * @param mixed $link ACF link array.
 * @return array{url:string,title:string,blank:bool}
 */
function cb_migrate_link( $link ) {
	if ( ! is_array( $link ) ) {
		return array( 'url' => '', 'title' => '', 'blank' => false );
	}
	$url = isset( $link['url'] ) ? $link['url'] : '';
	$url = preg_replace( '#^https?://(www\.)?(global4\.local|g4new\.local)#i', '', $url );
	return array(
		'url'   => $url,
		'title' => isset( $link['title'] ) ? $link['title'] : '',
		'blank' => isset( $link['target'] ) && '_blank' === $link['target'],
	);
}

/**
 * Attachment ID + preview URL for an image field (ID or ACF array).
 *
 * @param mixed $img ID or array with 'ID'/'id'.
 * @return array{id:int,url:string}
 */
function cb_migrate_image( $img ) {
	$id = is_array( $img ) ? (int) ( $img['ID'] ?? $img['id'] ?? 0 ) : (int) $img;
	return array(
		'id'  => $id,
		'url' => $id ? (string) wp_get_attachment_url( $id ) : '',
	);
}

/**
 * Convert one parsed block (recursively). Unknown legacy blocks are kept and reported.
 *
 * @param array $block Parsed block.
 * @param array $ctx   Context.
 * @param array $log   Collected report entries (by reference).
 * @return array List of parsed blocks.
 */
function cb_migrate_convert_block( array $block, array $ctx, array &$log ) {
	$name = $block['blockName'];
	if ( $name && 0 === strpos( $name, 'acf/' ) ) {
		$legacy = substr( $name, 4 );
		$fn     = 'cb_migrate_' . str_replace( '-', '_', $legacy );
		$data   = isset( $block['attrs']['data'] ) && is_array( $block['attrs']['data'] ) ? cb_migrate_unflatten( $block['attrs']['data'] ) : array();
		if ( function_exists( $fn ) ) {
			try {
				$ctx['block'] = $block['attrs'];
				$new          = call_user_func( $fn, $data, $ctx );
				$new          = cb_migrate_apply_legacy_tone( $new, $block['attrs'] );
				$new          = cb_migrate_apply_legacy_anchor( $new, $block['attrs'] );
				$log[] = array( 'legacy' => $legacy, 'status' => 'converted', 'new' => array_map( function ( $b ) { return $b['blockName']; }, $new ) );
				return $new;
			} catch ( Throwable $e ) {
				$log[] = array( 'legacy' => $legacy, 'status' => 'error', 'message' => $e->getMessage() );
				return array( $block );
			}
		}
		$log[] = array( 'legacy' => $legacy, 'status' => 'no-converter' );
		return array( $block );
	}
	if ( $block['innerBlocks'] ) {
		$new_inner = array();
		foreach ( $block['innerBlocks'] as $child ) {
			foreach ( cb_migrate_convert_block( $child, $ctx, $log ) as $c ) {
				$new_inner[] = $c;
			}
		}
		$block['innerBlocks']  = $new_inner;
		$content               = array();
		$content[]             = $block['innerContent'][0] ?? '';
		foreach ( $new_inner as $i => $unused ) {
			$content[] = null;
		}
		$content[]              = end( $block['innerContent'] ) ?: '';
		$block['innerContent']  = $content;
	}
	return array( $block );
}

/**
 * Convert a whole post_content string. Returns [ new_content, log ].
 *
 * @param string $content Post content.
 * @param array  $ctx     Context.
 * @return array{0:string,1:array}
 */
function cb_migrate_content( $content, array $ctx ) {
	$log    = array();
	$blocks = parse_blocks( $content );
	$out    = array();
	foreach ( $blocks as $b ) {
		foreach ( cb_migrate_convert_block( $b, $ctx, $log ) as $nb ) {
			$out[] = $nb;
		}
	}
	return array( serialize_blocks( $out ), $log );
}

/**
 * Legacy blocks carried their section colour as core block-support attrs
 * (backgroundColor: grey-100, navy-800 ...). Map that to the new `tone`
 * attribute on every converted block that has one (overrides a converter's guess).
 *
 * @param array $blocks Converted blocks.
 * @param array $legacy Legacy block-comment attrs.
 * @return array
 */
function cb_migrate_apply_legacy_tone( array $blocks, array $legacy ) {
	if ( empty( $legacy['backgroundColor'] ) ) {
		return $blocks;
	}
	$bg = $legacy['backgroundColor'];
	if ( 0 === strpos( $bg, 'navy-' ) ) {
		$tone = 'dark';
	} elseif ( 0 === strpos( $bg, 'grey-' ) || 0 === strpos( $bg, 'blue-' ) ) {
		$tone = 'grey';
	} elseif ( 'white' === $bg ) {
		$tone = 'white';
	} else {
		return $blocks;
	}
	foreach ( $blocks as $i => $b ) {
		$type = WP_Block_Type_Registry::get_instance()->get_registered( $b['blockName'] );
		if ( $type && isset( $type->attributes['tone'] ) ) {
			$blocks[ $i ]['attrs']['tone'] = $tone;
		}
	}
	return $blocks;
}

/**
 * Legacy blocks could carry an HTML anchor (`anchor: faqs`) that links like /contact/#faqs jump to.
 * Put it on the first converted block that supports anchors, unless the converter already set one.
 *
 * @param array $blocks Converted blocks.
 * @param array $legacy Legacy block-comment attrs.
 * @return array
 */
function cb_migrate_apply_legacy_anchor( array $blocks, array $legacy ) {
	if ( empty( $legacy['anchor'] ) ) {
		return $blocks;
	}
	foreach ( $blocks as $i => $b ) {
		if ( ! empty( $b['attrs']['anchor'] ) ) {
			return $blocks; // The converter already chose one.
		}
		$type = WP_Block_Type_Registry::get_instance()->get_registered( $b['blockName'] );
		if ( $type && ! empty( $type->supports['anchor'] ) ) {
			$blocks[ $i ]['attrs']['anchor'] = sanitize_title( $legacy['anchor'] );
			return $blocks;
		}
	}
	return $blocks;
}
