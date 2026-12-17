<?php
/**
 * Form block — a Contact Form 7 form in the white card, alone or beside text.
 *
 * @package cb-global4-2027
 */

defined( 'ABSPATH' ) || exit;

$form_id = (int) ( $attributes['formId'] ?? 0 );
if ( ! $form_id ) {
	return;
}

$layout     = 'card' === ( $attributes['layout'] ?? 'split' ) ? 'card' : 'split';
$heading    = $attributes['heading'] ?? '';
$eyebrow    = $attributes['eyebrow'] ?? '';
$intro      = $attributes['intro'] ?? '';
$card_title = $attributes['cardTitle'] ?? '';
$phone      = cb_global4_2027_get_setting( 'phone' );
$email      = cb_global4_2027_get_setting( 'email' );
$show_cta   = ! empty( $attributes['showContact'] ) && ( $phone || $email );

cb_global4_2027_section_open( $attributes, 'cb-form cb-form--' . $layout );
?>
<div class="cb-form__layout">
	<?php if ( 'card' === $layout ) : ?>
		<?php if ( $eyebrow || $heading || $intro ) : ?>
			<div class="cb-form__text cb-form__text--centre">
				<?php if ( $eyebrow ) : ?>
					<p class="eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
				<?php endif; ?>
				<?php if ( $heading ) : ?>
					<h2><?php echo wp_kses_post( $heading ); ?></h2>
				<?php endif; ?>
				<?php if ( $intro ) : ?>
					<div class="lead"><?php echo wp_kses_post( wpautop( $intro ) ); ?></div>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	<?php else : ?>
		<div class="cb-form__text">
			<?php if ( $eyebrow ) : ?>
				<p class="eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
			<?php endif; ?>
			<?php if ( $heading ) : ?>
				<h2><?php echo wp_kses_post( $heading ); ?></h2>
			<?php endif; ?>
			<?php if ( $intro ) : ?>
				<div class="lead"><?php echo wp_kses_post( wpautop( $intro ) ); ?></div>
			<?php endif; ?>
			<?php if ( $show_cta ) : ?>
				<?php if ( ! empty( $attributes['contactTitle'] ) || ! empty( $attributes['contactText'] ) ) : ?>
					<div class="cb-form__contact-text">
						<?php if ( ! empty( $attributes['contactTitle'] ) ) : ?>
							<h3><?php echo esc_html( $attributes['contactTitle'] ); ?></h3>
						<?php endif; ?>
						<?php if ( ! empty( $attributes['contactText'] ) ) : ?>
							<p><?php echo wp_kses_post( $attributes['contactText'] ); ?></p>
						<?php endif; ?>
					</div>
				<?php endif; ?>
				<div class="btn-row cb-form__contact">
					<?php if ( $phone ) : ?>
						<a class="btn" href="tel:<?php echo esc_attr( parse_phone( $phone ) ); ?>"><?php echo get_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- theme SVG. ?><?php echo esc_html( $phone ); ?></a>
					<?php endif; ?>
					<?php if ( $email ) : ?>
						<a class="btn btn-ghost" href="mailto:<?php echo esc_attr( antispambot( $email ) ); ?>"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg><?php esc_html_e( 'Email our team', 'cb-global4-2027' ); ?></a>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
	<?php endif; ?>
	<div class="cb-form__card">
		<?php if ( $card_title ) : ?>
			<h3 class="cb-form__card-title"><?php echo esc_html( $card_title ); ?></h3>
		<?php endif; ?>
		<?php echo do_shortcode( '[contact-form-7 id="' . $form_id . '"]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</div>
</div>
<?php
cb_global4_2027_section_close();
