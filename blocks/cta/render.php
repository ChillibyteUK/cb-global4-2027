<?php
/**
 * CTA block: dark rounded panel or full-width inset band.
 *
 * @package cb-global4-2027
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$variant = isset( $attributes['variant'] ) && 'band' === $attributes['variant'] ? 'band' : 'panel';
$eyebrow = trim( $attributes['eyebrow'] ?? '' );
$heading = trim( $attributes['heading'] ?? '' );
$text    = trim( $attributes['text'] ?? '' );
$note    = trim( $attributes['note'] ?? '' );
$button  = cb_global4_2027_link( $attributes['buttonLabel'] ?? '', $attributes['buttonUrl'] ?? '', 'btn btn-accent', ! empty( $attributes['buttonBlank'] ) );

$phone = '';
if ( $button && ! empty( $attributes['showPhone'] ) ) {
	$phone = trim( $attributes['phone'] ?? '' );
	if ( '' === $phone && function_exists( 'cb_global4_2027_get_setting' ) ) {
		$phone = trim( (string) cb_global4_2027_get_setting( 'phone' ) );
	}
}

if ( '' === $heading && '' === $text && ! $button ) {
	return;
}

$classes = array( 'cb-cta--' . $variant );
if ( $button ) {
	$classes[] = 'cb-cta--has-action';
}

// The panel sits on a white section; the band is itself the dark section.
cb_global4_2027_section_open( array( 'tone' => 'band' === $variant ? 'dark' : 'white' ), 'cb-cta', $classes );
echo '<div class="cb-cta__panel">';
?>
<div class="cb-cta__main">
	<?php if ( $eyebrow ) : ?>
		<p class="eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
	<?php endif; ?>
	<?php if ( $heading ) : ?>
		<h2 class="cb-cta__heading"><?php echo wp_kses_post( $heading ); ?></h2>
	<?php endif; ?>
	<?php if ( $text ) : ?>
		<div class="cb-cta__text"><?php echo wp_kses_post( wpautop( $text ) ); ?></div>
	<?php endif; ?>
</div>
<?php if ( $button ) : ?>
	<div class="cb-cta__action">
		<?php echo $button; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in cb_global4_2027_link(). ?>
		<?php if ( $phone ) : ?>
			<p class="cb-cta__phone">
				<?php esc_html_e( 'Or call us on', 'cb-global4-2027' ); ?>
				<a href="tel:<?php echo esc_attr( parse_phone( $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a>
			</p>
		<?php endif; ?>
		<?php if ( $note ) : ?>
			<p class="cb-cta__note"><?php echo esc_html( $note ); ?></p>
		<?php endif; ?>
	</div>
<?php elseif ( $note ) : ?>
	<p class="cb-cta__note"><?php echo esc_html( $note ); ?></p>
<?php endif; ?>
<?php
echo '</div>';
cb_global4_2027_section_close();
