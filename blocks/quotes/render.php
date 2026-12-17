<?php
/**
 * Quote / testimonial block.
 *
 * Styles: panel | dark-quote | rating. The rating panel is a static star
 * badge (no remote widget); score, count and link come from Site-Wide Settings.
 *
 * @package cb-global4-2027
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$style  = in_array( $attributes['style'] ?? '', array( 'panel', 'dark-quote', 'rating' ), true ) ? $attributes['style'] : 'panel';
$quote  = trim( (string) ( $attributes['quote'] ?? '' ) );
$name   = trim( (string) ( $attributes['name'] ?? '' ) );
$role   = trim( (string) ( $attributes['role'] ?? '' ) );
$avatar = (int) ( $attributes['image'] ?? 0 );
$rating = 'rating' === $style || ! empty( $attributes['showRating'] );

if ( 'rating' !== $style && '' === $quote ) {
	return;
}

$headline = trim( (string) ( $attributes['ratingHeadline'] ?? '' ) );
$score    = trim( (string) cb_global4_2027_get_setting( 'review_score' ) );
$count    = trim( (string) cb_global4_2027_get_setting( 'review_count' ) );
$rev_url  = trim( (string) cb_global4_2027_get_setting( 'review_url' ) );
$cta_url  = trim( (string) ( $attributes['ctaUrl'] ?? '' ) );
$cta_text = trim( (string) ( $attributes['ctaText'] ?? '' ) );

$star = '<svg class="cb-quotes__star" width="26" height="26" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><path d="M12 2.5l2.94 6.1 6.56.9-4.8 4.6 1.2 6.6L12 17.5l-5.9 3.2 1.2-6.6-4.8-4.6 6.56-.9z"/></svg>';

$print_quote = function () use ( $quote, $name, $role, $avatar ) {
	?>
	<figure class="cb-quotes__figure">
		<svg class="cb-quotes__glyph" width="32" height="24" viewBox="0 0 32 24" fill="currentColor" aria-hidden="true" focusable="false"><path d="M0 24V14.4C0 6.2 4.5 1.1 12 0l1.4 3.3C9.7 4.5 8 7 7.7 10h5.6v14H0zm18.6 0V14.4C18.6 6.2 23.1 1.1 30.6 0L32 3.3c-3.7 1.2-5.4 3.7-5.7 6.7h5.6v14H18.6z"/></svg>
		<blockquote class="cb-quotes__quote"><p><?php echo nl2br( esc_html( $quote ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- nl2br() of an escaped string. ?></p></blockquote>
		<?php if ( $name || $role || $avatar ) { ?>
		<figcaption class="cb-quotes__caption">
			<?php
			if ( $avatar ) {
				echo cb_global4_2027_img( $avatar, 'thumbnail', array( 'class' => 'cb-quotes__avatar' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image() escapes.
			}
			?>
			<span class="cb-quotes__who">
				<?php if ( $name ) { ?>
				<strong class="cb-quotes__name"><?php echo esc_html( $name ); ?></strong>
				<?php } ?>
				<?php if ( $role ) { ?>
				<span class="cb-quotes__role"><?php echo esc_html( $role ); ?></span>
				<?php } ?>
			</span>
		</figcaption>
		<?php } ?>
	</figure>
	<?php
};

$print_rating = function () use ( $star, $headline, $score, $count, $rev_url ) {
	?>
	<div class="cb-quotes__rating">
		<p class="cb-quotes__rating-label"><?php esc_html_e( 'Customer reviews', 'cb-global4-2027' ); ?></p>
		<div class="cb-quotes__stars" role="img" aria-label="<?php echo esc_attr( $score ? sprintf( /* translators: %s: rating out of 5 */ __( 'Rated %s out of 5 stars', 'cb-global4-2027' ), $score ) : __( 'Five star rating', 'cb-global4-2027' ) ); ?>">
			<?php echo str_repeat( $star, 5 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
		</div>
		<?php if ( $headline ) { ?>
		<p class="cb-quotes__rating-headline"><?php echo esc_html( $headline ); ?></p>
		<?php } ?>
		<?php if ( $score ) { ?>
		<p class="cb-quotes__rating-meta">
			<?php
			if ( $count ) {
				/* translators: 1: score, 2: review count */
				printf( esc_html__( '%1$s out of 5 from %2$s reviews', 'cb-global4-2027' ), esc_html( $score ), esc_html( $count ) );
			} else {
				/* translators: %s: score */
				printf( esc_html__( '%s out of 5', 'cb-global4-2027' ), esc_html( $score ) );
			}
			?>
		</p>
		<?php } ?>
		<?php if ( $rev_url ) { ?>
		<a class="link-arrow" href="<?php echo esc_url( $rev_url ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Read our reviews', 'cb-global4-2027' ); ?> <?php echo cb_global4_2027_arrow_svg(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
		<?php } ?>
	</div>
	<?php
};

cb_global4_2027_section_open( $attributes, 'cb-quotes', array( 'cb-quotes--' . $style ) );

if ( 'panel' === $style ) {
	cb_global4_2027_section_head( $attributes );
	?>
	<div class="cb-quotes__panel<?php echo $rating ? ' has-rating' : ''; ?>" data-reveal>
		<div class="cb-quotes__main"><?php $print_quote(); ?></div>
		<?php
		if ( $rating ) {
			$print_rating();
		}
		?>
	</div>
	<?php
} elseif ( 'dark-quote' === $style ) {
	$eyebrow = trim( (string) ( $attributes['eyebrow'] ?? '' ) );
	$heading = trim( (string) ( $attributes['heading'] ?? '' ) );
	$intro   = trim( (string) ( $attributes['intro'] ?? '' ) );
	$has_txt = $eyebrow || $heading || $intro || ( $cta_url && $cta_text );
	$dark    = 'dark' === ( $attributes['tone'] ?? '' );
	?>
	<div class="cb-quotes__split<?php echo $has_txt ? '' : ' is-solo'; ?>" data-reveal>
		<?php if ( $has_txt ) { ?>
		<div class="cb-quotes__text">
			<?php if ( $eyebrow ) { ?>
			<p class="eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
			<?php } ?>
			<?php if ( $heading ) { ?>
			<h2><?php echo wp_kses_post( $heading ); ?></h2>
			<?php } ?>
			<?php if ( $intro ) { ?>
			<div class="lead"><?php echo wp_kses_post( wpautop( $intro ) ); ?></div>
			<?php } ?>
			<?php
			$btn = cb_global4_2027_link( $cta_text, $cta_url, $dark ? 'btn btn-accent' : 'btn', ! empty( $attributes['ctaBlank'] ) );
			if ( $btn && $cta_text ) {
				echo '<div class="btn-row">' . $btn . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped helper.
			}
			?>
		</div>
		<?php } ?>
		<div class="cb-quotes__card">
			<?php $print_quote(); ?>
			<?php
			if ( $rating ) {
				$print_rating();
			}
			?>
		</div>
	</div>
	<?php
} else {
	// Rating only: heading beside the rating panel.
	$eyebrow = trim( (string) ( $attributes['eyebrow'] ?? '' ) );
	$heading = trim( (string) ( $attributes['heading'] ?? '' ) );
	$intro   = trim( (string) ( $attributes['intro'] ?? '' ) );
	?>
	<div class="cb-quotes__split" data-reveal>
		<div class="cb-quotes__text">
			<?php if ( $eyebrow ) { ?>
			<p class="eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
			<?php } ?>
			<?php if ( $heading ) { ?>
			<h2><?php echo wp_kses_post( $heading ); ?></h2>
			<?php } ?>
			<?php if ( $intro ) { ?>
			<div class="lead"><?php echo wp_kses_post( wpautop( $intro ) ); ?></div>
			<?php } ?>
		</div>
		<?php $print_rating(); ?>
	</div>
	<?php
}

cb_global4_2027_section_close();
