<?php
/**
 * Page template. Layouts are built from native blocks; when the content does
 * not open with a hero block a plain page header is added so every page has
 * an h1 and a breadcrumb.
 *
 * @package cb-global4-2027
 */

get_header();

while ( have_posts() ) {
	the_post();
	if ( ! has_block( 'cb-global4-2027/hero' ) && ! is_front_page() && ! cb_global4_2027_is_landing() ) {
		get_template_part( 'template-parts/page-header' );
	}
	the_content();
}

get_footer();
