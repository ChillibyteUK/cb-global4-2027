<?php
/**
 * Plain dark page header (breadcrumb, h1, optional meta line) for views that
 * do not open with a hero block. Args: 'meta' (array of strings), 'lead' (string).
 *
 * @package cb-global4-2027
 */

$cb_args = wp_parse_args(
	isset( $args ) ? $args : array(),
	array(
		'meta' => array(),
		'lead' => '',
	)
);
?>
<section class="page-header section section--dark">
	<div class="section__inner page-header__inner">
		<h1><?php the_title(); ?></h1>
		<?php if ( $cb_args['lead'] ) : ?>
			<p class="lead"><?php echo esc_html( $cb_args['lead'] ); ?></p>
		<?php endif; ?>
		<?php if ( $cb_args['meta'] ) : ?>
			<p class="page-header__meta"><?php echo esc_html( implode( ' · ', array_filter( $cb_args['meta'] ) ) ); ?></p>
		<?php endif; ?>
	</div>
</section>
<div class="cb-crumbs"><div class="section__inner"><?php cb_global4_2027_breadcrumbs(); ?></div></div>
