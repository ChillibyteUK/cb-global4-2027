<?php
/**
 * Single `download` post. Normally never seen: inc/downloads.php redirects the
 * permalink straight to the file. Renders only for a download with no file yet.
 *
 * @package cb-global4-2027
 */

get_header();

while ( have_posts() ) {
	the_post();
	get_template_part( 'template-parts/page-header' );
	?>
<div class="section">
	<div class="section__inner">
		<p><?php esc_html_e( 'No file is currently available for this download.', 'cb-global4-2027' ); ?></p>
	</div>
</div>
	<?php
}

get_footer();
