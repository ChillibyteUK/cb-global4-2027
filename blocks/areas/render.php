<?php
/**
 * Areas we cover: head-office card beside a grid of location links (local SEO).
 *
 * @package cb-global4-2027
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$title = trim( (string) ( $attributes['officeTitle'] ?? '' ) );
$label = trim( (string) ( $attributes['officeLabel'] ?? '' ) );
$text  = trim( (string) ( $attributes['officeText'] ?? '' ) );
$locs  = array_values(
	array_filter(
		is_array( $attributes['locations'] ?? null ) ? $attributes['locations'] : array(),
		static function ( $l ) {
			return is_array( $l ) && ! empty( $l['label'] ) && ! empty( $l['url'] );
		}
	)
);
if ( ! $locs && ! $title ) {
	return;
}

cb_global4_2027_section_open( $attributes, 'cb-areas', $title ? array( 'cb-areas--has-office' ) : array() );
cb_global4_2027_section_head( $attributes );
?>
<div class="cb-areas__grid">
	<?php if ( $title ) : ?>
		<div class="cb-areas__office">
			<span class="cb-areas__office-icon" aria-hidden="true"><?php echo function_exists( 'get_icon' ) ? get_icon( 'building-2' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- theme SVG. ?></span>
			<?php if ( $label ) : ?>
				<p class="eyebrow"><?php echo esc_html( $label ); ?></p>
			<?php endif; ?>
			<h3><?php echo esc_html( $title ); ?></h3>
			<?php if ( $text ) : ?>
				<p><?php echo esc_html( $text ); ?></p>
			<?php endif; ?>
		</div>
	<?php endif; ?>
	<?php if ( $locs ) : ?>
		<ul class="cb-areas__list" role="list">
			<?php foreach ( $locs as $l ) : ?>
				<li>
					<a class="tile" href="<?php echo esc_url( $l['url'] ); ?>">
						<span class="cb-areas__name"><?php echo esc_html( $l['label'] ); ?><?php if ( ! empty( $l['region'] ) ) : ?><small><?php echo esc_html( $l['region'] ); ?></small><?php endif; ?></span>
						<?php echo cb_global4_2027_arrow_svg(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>
</div>
<?php
cb_global4_2027_section_close();
