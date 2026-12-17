<?php
/**
 * Converters for the `feed` block: cb-all-customers, cb-selected-case-studies,
 * cb-post-index, cb-related-posts and cb-webinars all become
 * cb-global4-2027/feed with a different `source`.
 *
 * Lossy: the legacy block's wrapper colour (e.g. navy background on
 * cb-related-posts) is block-level metadata, not ACF data, so the converter
 * does not see it; the new block defaults to the white tone. Set the tone
 * by hand (or patch it in from the parsed block in run.php) where needed.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Legacy cb-all-customers: every case study.
 *
 * @param array $d   Unflattened data (none).
 * @param array $ctx Context.
 * @return array
 */
function cb_migrate_cb_all_customers( array $d, array $ctx ) {
	return array( cb_migrate_block( 'feed', array( 'source' => 'case_studies' ) ) );
}

/**
 * Legacy cb-selected-case-studies: heading + up to three related case_study IDs.
 *
 * @param array $d   Unflattened data (heading, case_studies = list of post IDs).
 * @param array $ctx Context.
 * @return array
 */
function cb_migrate_cb_selected_case_studies( array $d, array $ctx ) {
	$ids = array();
	foreach ( (array) ( $d['case_studies'] ?? array() ) as $id ) {
		if ( is_object( $id ) ) {
			$id = $id->ID;
		} elseif ( is_array( $id ) ) {
			$id = $id['ID'] ?? $id['id'] ?? 0;
		}
		$id = (int) $id;
		if ( $id ) {
			$ids[] = $id;
		}
	}
	$attrs = array(
		'source'      => 'selected_case_studies',
		'selectedIds' => $ids,
	);
	if ( ! empty( $d['heading'] ) ) {
		$attrs['heading'] = (string) $d['heading'];
	}
	return array( cb_migrate_block( 'feed', $attrs ) );
}

/**
 * Legacy cb-post-index: the filterable, searchable news index.
 *
 * @param array $d   Unflattened data (none).
 * @param array $ctx Context.
 * @return array
 */
function cb_migrate_cb_post_index( array $d, array $ctx ) {
	return array( cb_migrate_block( 'feed', array( 'source' => 'post_index' ) ) );
}

/**
 * Legacy cb-related-posts: heading, optional category IDs, count; the legacy
 * block always showed a "View all news" button to /news/.
 *
 * @param array $d   Unflattened data (heading, categories, count).
 * @param array $ctx Context.
 * @return array
 */
function cb_migrate_cb_related_posts( array $d, array $ctx ) {
	$cats = array();
	foreach ( (array) ( $d['categories'] ?? array() ) as $c ) {
		$c = (int) ( is_array( $c ) ? ( $c['term_id'] ?? 0 ) : ( is_object( $c ) ? $c->term_id : $c ) );
		if ( $c ) {
			$cats[] = $c;
		}
	}
	$count = (int) ( $d['count'] ?? 0 );
	$attrs = array(
		'source'       => 'related_posts',
		'count'        => $count > 0 ? $count : 3,
		'showViewAll'  => true,
		'viewAllLabel' => 'View all news',
		'viewAllUrl'   => '/news/',
	);
	if ( $cats ) {
		$attrs['categories'] = $cats;
	}
	if ( ! empty( $d['heading'] ) ) {
		$attrs['heading'] = (string) $d['heading'];
	}
	return array( cb_migrate_block( 'feed', $attrs ) );
}

/**
 * Legacy cb-webinars: all webinar posts (data comes from the CPT's own meta).
 *
 * @param array $d   Unflattened data (none).
 * @param array $ctx Context.
 * @return array
 */
function cb_migrate_cb_webinars( array $d, array $ctx ) {
	return array( cb_migrate_block( 'feed', array( 'source' => 'webinars' ) ) );
}
