<?php
/**
 * 404 template.
 *
 * @package cb-global4-2027
 */

get_header();
?>
<section class="page-header section section--dark">
	<div class="section__inner page-header__inner">
		<p class="eyebrow"><?php esc_html_e( 'Error 404', 'cb-global4-2027' ); ?></p>
		<h1><?php esc_html_e( 'Page not found', 'cb-global4-2027' ); ?></h1>
		<p class="lead"><?php esc_html_e( "The page you're looking for doesn't exist or has moved.", 'cb-global4-2027' ); ?></p>
		<div class="btn-row">
			<a class="btn btn-accent" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to the home page', 'cb-global4-2027' ); ?></a>
			<?php $cb_phone = cb_global4_2027_get_setting( 'phone' ); ?>
			<?php if ( $cb_phone ) : ?>
				<a class="btn btn-ghost-light" href="tel:<?php echo esc_attr( parse_phone( $cb_phone ) ); ?>"><?php echo esc_html( 'Call ' . $cb_phone ); ?></a>
			<?php endif; ?>
		</div>
	</div>
</section>
<?php
get_footer();
