<?php
/**
 * Creates/updates the client's "Test page" designs as real pages.
 *
 *   wp eval-file wp-content/themes/cb-global4-2027/tools/testpages/run.php [only=slug] [dry-run]
 *
 * Each tools/testpages/page-*.php returns an array:
 *   'key'        => 'telephony'               stable key (stored in post meta _cb_testpage)
 *   'post_type'  => 'page' | 'landing_page' | 'case_study'
 *   'match'      => array( 'path' => 'services/cloud-telephony' )  existing post to REPLACE the content of (by page path / post_name+type)
 *   'title'      => 'Cloud Telephony'         used when creating
 *   'slug'       => 'co-managed-it'           used when creating
 *   'parent'     => 'services/managed-it-services'   page path of the parent (when creating)
 *   'status'     => 'publish'
 *   'yoast'      => array( 'title' => ..., 'desc' => ... )   optional
 *   'blocks'     => array( parsed blocks built with cb_tp() )
 *   'placeholders' => array( 'strings that are placeholder/unverified copy' )
 * Replacing keeps the previous content in post meta _cb_testpage_prev_content (first time only) and in revisions.
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/migrate/lib.php';

/**
 * Build a native block. cb_tp( 'cards', array( ... attrs ), array( inner blocks ) ).
 *
 * @param string $slug  Block slug without namespace.
 * @param array  $attrs Attributes.
 * @param array  $inner Inner blocks.
 * @return array
 */
function cb_tp( $slug, array $attrs = array(), array $inner = array() ) {
	return cb_migrate_block( $slug, $attrs, $inner );
}

/**
 * A core paragraph.
 *
 * @param string $html Inner HTML (inline markup allowed).
 * @return array
 */
function cb_tp_p( $html ) {
	$h = '<p>' . $html . '</p>';
	return array( 'blockName' => 'core/paragraph', 'attrs' => array(), 'innerBlocks' => array(), 'innerHTML' => $h, 'innerContent' => array( $h ) );
}

/**
 * A core list.
 *
 * @param string[] $items List items (inline markup allowed).
 * @return array
 */
function cb_tp_ul( array $items ) {
	$kids = array();
	foreach ( $items as $i ) {
		$h      = '<li>' . $i . '</li>';
		$kids[] = array( 'blockName' => 'core/list-item', 'attrs' => array(), 'innerBlocks' => array(), 'innerHTML' => $h, 'innerContent' => array( $h ) );
	}
	$content = array( '<ul class="wp-block-list">' );
	foreach ( $kids as $k ) {
		$content[] = null;
	}
	$content[] = '</ul>';
	return array( 'blockName' => 'core/list', 'attrs' => array(), 'innerBlocks' => $kids, 'innerHTML' => '<ul class="wp-block-list"></ul>', 'innerContent' => $content );
}

/**
 * Attachment ID by (partial) file name in the media library, 0 if none.
 *
 * @param string $needle File name fragment.
 * @return int
 */
function cb_tp_media( $needle ) {
	global $wpdb;
	$id = $wpdb->get_var( $wpdb->prepare( "SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key='_wp_attached_file' AND meta_value LIKE %s ORDER BY post_id DESC LIMIT 1", '%' . $wpdb->esc_like( $needle ) . '%' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	return (int) $id;
}

/**
 * Image attrs pair for an attachment ID: array( 'image' => id, 'imageUrl' => url ).
 *
 * @param int    $id   Attachment ID.
 * @param string $name Attribute base name.
 * @return array
 */
function cb_tp_img( $id, $name = 'image' ) {
	return $id ? array( $name => (int) $id, $name . 'Url' => (string) wp_get_attachment_url( $id ) ) : array();
}

$opts = array();
foreach ( isset( $args ) ? $args : array() as $a ) {
	if ( false !== strpos( $a, '=' ) ) {
		list( $k, $v ) = explode( '=', $a, 2 );
		$opts[ $k ]    = $v;
	} else {
		$opts[ $a ] = true;
	}
}

$report = array();
foreach ( glob( __DIR__ . '/page-*.php' ) as $file ) {
	$def = include $file;
	if ( ! is_array( $def ) || empty( $def['key'] ) ) {
		continue;
	}
	if ( isset( $opts['only'] ) && $opts['only'] !== $def['key'] ) {
		continue;
	}
	$content = serialize_blocks( $def['blocks'] );
	$post_id = 0;
	if ( ! empty( $def['match']['path'] ) ) {
		$p = get_page_by_path( $def['match']['path'], OBJECT, $def['post_type'] );
		$post_id = $p ? $p->ID : 0;
	} elseif ( ! empty( $def['match']['id'] ) ) {
		$post_id = (int) $def['match']['id'];
	}
	if ( ! $post_id ) {
		$existing = get_posts( array( 'post_type' => $def['post_type'], 'meta_key' => '_cb_testpage', 'meta_value' => $def['key'], 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids' ) );
		$post_id  = $existing ? $existing[0] : 0;
	}
	$action = $post_id ? 'replaced' : 'created';
	if ( isset( $opts['dry-run'] ) ) {
		$report[] = $def['key'] . ': would be ' . $action . ' (' . strlen( $content ) . ' bytes)';
		continue;
	}
	if ( $post_id ) {
		if ( ! get_post_meta( $post_id, '_cb_testpage_prev_content', true ) ) {
			update_post_meta( $post_id, '_cb_testpage_prev_content', wp_slash( get_post_field( 'post_content', $post_id ) ) );
		}
		wp_update_post( array( 'ID' => $post_id, 'post_content' => wp_slash( $content ) ) );
	} else {
		$parent = 0;
		if ( ! empty( $def['parent'] ) ) {
			$pp     = get_page_by_path( $def['parent'] );
			$parent = $pp ? $pp->ID : 0;
		}
		$post_id = wp_insert_post(
			array(
				'post_type'    => $def['post_type'],
				'post_status'  => isset( $def['status'] ) ? $def['status'] : 'publish',
				'post_title'   => $def['title'],
				'post_name'    => isset( $def['slug'] ) ? $def['slug'] : sanitize_title( $def['title'] ),
				'post_parent'  => $parent,
				'post_content' => wp_slash( $content ),
			)
		);
	}
	update_post_meta( $post_id, '_cb_testpage', $def['key'] );
	if ( ! empty( $def['yoast'] ) ) {
		if ( ! empty( $def['yoast']['title'] ) ) {
			update_post_meta( $post_id, '_yoast_wpseo_title', $def['yoast']['title'] );
		}
		if ( ! empty( $def['yoast']['desc'] ) ) {
			update_post_meta( $post_id, '_yoast_wpseo_metadesc', $def['yoast']['desc'] );
		}
	}
	if ( ! empty( $def['placeholders'] ) ) {
		update_post_meta( $post_id, '_cb_testpage_placeholders', $def['placeholders'] );
	}
	$report[] = $def['key'] . ': ' . $action . ' #' . $post_id . ' ' . get_permalink( $post_id );
}
echo implode( "\n", $report ) . "\n";
