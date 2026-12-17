<?php
/**
 * Single post: dark article header, content with prev/next, related posts.
 *
 * @package cb-global4-2027
 */

get_header();

while ( have_posts() ) {
	the_post();

	$cb_minutes  = function_exists( 'estimate_reading_time_in_minutes' ) ? estimate_reading_time_in_minutes( get_the_content() ) : 0;
	$cb_cats     = get_the_category();
	$cb_primary  = $cb_cats ? $cb_cats[0] : null;
	$cb_prev     = get_previous_post();
	$cb_next     = get_next_post();
	$cb_links    = function_exists( 'cb_global4_2027_quick_links' ) ? cb_global4_2027_quick_links() : array();
	$cb_related  = $cb_primary ? get_posts(
		array(
			'post_type'           => 'post',
			'posts_per_page'      => 3,
			'post__not_in'        => array( get_the_ID() ),
			'category__in'        => array( $cb_primary->term_id ),
			'ignore_sticky_posts' => true,
		)
	) : array();

	get_template_part(
		'template-parts/page-header',
		null,
		array(
			'meta' => array( get_the_date(), $cb_minutes ? $cb_minutes . ' min read' : '' ),
		)
	);
	?>
<div class="section article">
	<div class="section__inner article__grid">
		<article <?php post_class( 'article__content' ); ?>>
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="article__image"><?php the_post_thumbnail( 'large' ); ?></div>
			<?php endif; ?>
			<?php the_content(); ?>

			<nav class="article__prev-next" aria-label="<?php esc_attr_e( 'Post navigation', 'cb-global4-2027' ); ?>">
				<?php if ( $cb_prev ) : ?>
					<a class="tile" href="<?php echo esc_url( get_permalink( $cb_prev ) ); ?>"><span>&larr; <?php echo esc_html( get_the_title( $cb_prev ) ); ?></span></a>
				<?php endif; ?>
				<?php if ( $cb_next ) : ?>
					<a class="tile" href="<?php echo esc_url( get_permalink( $cb_next ) ); ?>"><span><?php echo esc_html( get_the_title( $cb_next ) ); ?> &rarr;</span></a>
				<?php endif; ?>
			</nav>
		</article>

		<?php if ( $cb_links ) : ?>
			<aside class="article__aside">
				<nav class="quick-links" aria-labelledby="quick-links-heading">
					<p id="quick-links-heading" class="eyebrow"><?php esc_html_e( 'Quick links', 'cb-global4-2027' ); ?></p>
					<ol class="quick-links__list">
						<?php foreach ( $cb_links as $cb_link ) : ?>
							<li><a href="#<?php echo esc_attr( $cb_link['id'] ); ?>"><?php echo esc_html( $cb_link['text'] ); ?></a></li>
						<?php endforeach; ?>
					</ol>
				</nav>
			</aside>
		<?php endif; ?>
	</div>
	<?php if ( $cb_related ) : ?>
		<div class="section__inner">
		<section class="article__related" aria-labelledby="related-heading">
			<h2 id="related-heading" class="eyebrow"><?php esc_html_e( 'Related posts', 'cb-global4-2027' ); ?></h2>
			<div class="article__related-grid">
				<?php foreach ( $cb_related as $cb_rel ) : ?>
					<a class="card is-hover" href="<?php echo esc_url( get_permalink( $cb_rel ) ); ?>">
						<h3><?php echo esc_html( get_the_title( $cb_rel ) ); ?></h3>
						<p><?php echo esc_html( get_the_date( '', $cb_rel ) ); ?></p>
					</a>
				<?php endforeach; ?>
			</div>
		</section>
		</div>
	<?php endif; ?>
</div>
	<?php
}

get_footer();
