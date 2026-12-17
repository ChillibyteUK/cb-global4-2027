<?php
/**
 * Straight quotes and apostrophes on output.
 *
 * Content pasted in from Word or the old site arrives with curly quotes, and WordPress's wptexturize turns
 * straight ones curly on the way out. This theme uses straight ones everywhere: wptexturize is switched off
 * for text, and any curly quote or apostrophe that reaches the page (stored in the content or typed into a
 * block field) is flattened. The database is not rewritten, only the output.
 *
 * @package cb-global4-2027
 */

defined( 'ABSPATH' ) || exit;

/**
 * Replace curly single and double quotes (characters and their HTML entities) with straight ones.
 *
 * @param string $text Text or HTML.
 * @return string
 */
function cb_global4_2027_straighten_quotes( $text ) {
	if ( ! is_string( $text ) || '' === $text ) {
		return $text;
	}
	return str_replace(
		array( '‘', '’', '‚', '“', '”', '„', '&#8216;', '&#8217;', '&#8218;', '&#8220;', '&#8221;', '&#8222;', '&lsquo;', '&rsquo;', '&sbquo;', '&ldquo;', '&rdquo;', '&bdquo;', '&#x2018;', '&#x2019;', '&#x201C;', '&#x201D;' ),
		array( "'", "'", "'", '"', '"', '"', "'", "'", "'", '"', '"', '"', "'", "'", "'", '"', '"', '"', "'", "'", '"', '"' ),
		$text
	);
}

/**
 * Stop WordPress converting straight quotes to curly ones, then flatten what is already curly.
 *
 * @return void
 */
function cb_global4_2027_init_straight_quotes() {
	foreach ( array( 'the_content', 'the_title', 'the_excerpt', 'widget_text', 'widget_title', 'comment_text', 'term_name', 'list_cats' ) as $hook ) {
		remove_filter( $hook, 'wptexturize' );
	}
	remove_filter( 'wp_title', 'wptexturize' );
	remove_filter( 'single_post_title', 'wptexturize' );
	remove_filter( 'nav_menu_item_title', 'wptexturize' );

	foreach ( array( 'the_content', 'the_title', 'the_excerpt', 'get_the_excerpt', 'single_post_title', 'single_term_title', 'nav_menu_item_title', 'wp_nav_menu_items', 'widget_text', 'term_name' ) as $hook ) {
		add_filter( $hook, 'cb_global4_2027_straighten_quotes', 99 );
	}
}
add_action( 'init', 'cb_global4_2027_init_straight_quotes' );

/**
 * Same for the browser tab title and breadcrumb/document title parts.
 *
 * @param array $parts Title parts.
 * @return array
 */
function cb_global4_2027_straight_title_parts( $parts ) {
	return array_map( 'cb_global4_2027_straighten_quotes', $parts );
}
add_filter( 'document_title_parts', 'cb_global4_2027_straight_title_parts', 99 );

/**
 * Block-rendered output (dynamic blocks print attribute text straight into the page).
 *
 * @param string $html Rendered block.
 * @return string
 */
function cb_global4_2027_straight_block_output( $html ) {
	return cb_global4_2027_straighten_quotes( $html );
}
add_filter( 'render_block', 'cb_global4_2027_straight_block_output', 99 );
