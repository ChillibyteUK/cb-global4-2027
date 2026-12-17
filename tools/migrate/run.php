<?php
/**
 * Runner. See lib.php for usage. Keeps the original content in post meta
 * `_cb_migrate_orig_content` (first run only) so a post can be restored.
 */

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/lib.php';
foreach ( glob( __DIR__ . '/map-*.php' ) as $f ) {
	require_once $f;
}

// Positional args (wp eval-file passes them in $args): dry-run, restore, post=ID[,ID], type=page,post, report=/path.json
$opts = array();
foreach ( isset( $args ) ? $args : array() as $a ) {
	if ( false !== strpos( $a, '=' ) ) {
		list( $k, $v ) = explode( '=', $a, 2 );
		$opts[ $k ]    = $v;
	} else {
		$opts[ $a ] = true;
	}
}

$q = array(
	'post_type'      => isset( $opts['type'] ) ? explode( ',', $opts['type'] ) : array_values( array_diff( get_post_types(), array( 'revision', 'nav_menu_item' ) ) ),
	'post_status'    => 'any',
	'posts_per_page' => -1,
	'fields'         => 'ids',
	'orderby'        => 'ID',
	'order'          => 'ASC',
);
if ( isset( $opts['post'] ) ) {
	$q['post__in'] = array_map( 'intval', explode( ',', $opts['post'] ) );
}
$ids    = get_posts( $q );
$report = array();
$changed = 0;

foreach ( $ids as $id ) {
	$post = get_post( $id );
	if ( isset( $opts['restore'] ) ) {
		$orig = get_post_meta( $id, '_cb_migrate_orig_content', true );
		if ( $orig ) {
			wp_update_post( array( 'ID' => $id, 'post_content' => wp_slash( $orig ) ) );
			echo "restored $id\n";
		}
		continue;
	}
	$src = get_post_meta( $id, '_cb_migrate_orig_content', true );
	if ( ! $src && false === strpos( $post->post_content, '<!-- wp:acf/' ) ) {
		continue;
	}
	$src = $src ? $src : $post->post_content; // Re-runs always start from the original.
	list( $new, $log ) = cb_migrate_content( $src, array( 'post_id' => $id, 'post_type' => $post->post_type ) );
	$report[ $id ] = array( 'type' => $post->post_type, 'slug' => $post->post_name, 'blocks' => $log );
	if ( ! isset( $opts['dry-run'] ) ) {
		if ( ! get_post_meta( $id, '_cb_migrate_orig_content', true ) ) {
			update_post_meta( $id, '_cb_migrate_orig_content', wp_slash( $post->post_content ) );
		}
		wp_update_post( array( 'ID' => $id, 'post_content' => wp_slash( $new ) ) );
		$changed++;
	}
}

$summary = array();
foreach ( $report as $r ) {
	foreach ( $r['blocks'] as $b ) {
		$key = $b['legacy'] . ' => ' . $b['status'];
		$summary[ $key ] = ( $summary[ $key ] ?? 0 ) + 1;
	}
}
ksort( $summary );
foreach ( $summary as $k => $n ) {
	echo str_pad( (string) $n, 5, ' ', STR_PAD_LEFT ) . '  ' . $k . "\n";
}
echo count( $report ) . " posts with ACF blocks; $changed written.\n";
if ( isset( $opts['report'] ) ) {
	file_put_contents( $opts['report'], wp_json_encode( $report, JSON_PRETTY_PRINT ) );
}
