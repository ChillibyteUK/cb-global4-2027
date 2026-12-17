<?php
/**
 * Hero block: dark band under the site header. Layouts: page, home, form.
 *
 * @package cb-global4-2027
 *
 * @var array    $attributes Block attributes.
 * @var string   $content    Inner blocks HTML (form layout).
 */

defined( 'ABSPATH' ) || exit;

$layout = isset( $attributes['layout'] ) && in_array( $attributes['layout'], array( 'page', 'home', 'form' ), true ) ? $attributes['layout'] : 'page';
$eyebrow = isset( $attributes['eyebrow'] ) ? trim( $attributes['eyebrow'] ) : '';
$heading = isset( $attributes['heading'] ) ? trim( $attributes['heading'] ) : '';
$lead    = isset( $attributes['lead'] ) ? trim( $attributes['lead'] ) : '';
$bg_id   = ! empty( $attributes['bgImage'] ) ? (int) $attributes['bgImage'] : 0;
$side_id = ! empty( $attributes['sideImage'] ) && 'form' !== $layout ? (int) $attributes['sideImage'] : 0;
$overlay = isset( $attributes['overlay'] ) ? max( 0, min( 95, (int) $attributes['overlay'] ) ) : 70;
$short   = 'form' === $layout && ! empty( $attributes['formShortcode'] ) ? trim( $attributes['formShortcode'] ) : '';
$aside   = 'form' === $layout && ( $short || '' !== trim( (string) $content ) );

if ( function_exists( 'cb_global4_2027_last_tone' ) ) {
	cb_global4_2027_last_tone( 'dark' );
}

$crumbs = '';
if ( ! empty( $attributes['breadcrumb'] ) && function_exists( 'cb_global4_2027_breadcrumbs' ) ) {
	ob_start();
	cb_global4_2027_breadcrumbs();
	$crumbs = trim( (string) ob_get_clean() );
}

$classes = array( 'cb-hero', 'cb-hero--' . $layout );
if ( $bg_id ) {
	$classes[] = 'cb-hero--has-bg';
}
if ( $side_id || $aside ) {
	$classes[] = 'cb-hero--has-side';
}

$buttons = cb_global4_2027_link( $attributes['primaryLabel'] ?? '', $attributes['primaryUrl'] ?? '', 'btn btn-accent', ! empty( $attributes['primaryBlank'] ) )
	. cb_global4_2027_link( $attributes['secondaryLabel'] ?? '', $attributes['secondaryUrl'] ?? '', 'btn btn-ghost-light', ! empty( $attributes['secondaryBlank'] ) );

// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() escapes.
echo '<section ' . get_block_wrapper_attributes( array( 'class' => implode( ' ', $classes ) ) ) . '>';

if ( 'home' === $layout && ! $bg_id ) {
	echo '<div class="cb-hero__fx" aria-hidden="true"></div>';
}
if ( $bg_id ) {
	$bg_url = wp_get_attachment_image_url( $bg_id, 'full' );
	// The photo is a CSS background (navy gradient blended over it), oversized so it can drift on scroll.
	echo '<div class="cb-hero__bg" aria-hidden="true" style="--cb-hero-bg-image:url(\'' . esc_url( $bg_url ) . '\')"></div>';

	$mask_file = cb_global4_2027_brand_file( 'hero-mask.php' );
	$mask      = file_exists( $mask_file ) ? include $mask_file : null;
	if ( is_array( $mask ) && ! empty( $mask['paths'] ) ) {
		// Dark scrim rect punched through with brand-logo-shaped holes (SVG mask); hero-parallax.js scales and moves the holes with scroll.
		$vb_w   = 1440;
		$vb_h   = 720;
		$scale  = ( $vb_h * 1.3 ) / $mask['height'];
		$lx     = ( $vb_w * 0.75 ) - ( $mask['width'] * $scale / 2 );
		$ly     = ( $vb_h - $mask['height'] * $scale ) / 2;
		$mid    = wp_unique_id( 'cb-hero-mask-' );
		?>
		<svg class="cb-hero__scrim" viewBox="0 0 <?php echo (int) $vb_w; ?> <?php echo (int) $vb_h; ?>" preserveAspectRatio="xMidYMid slice" aria-hidden="true" style="--cb-hero-overlay:<?php echo (int) $overlay; ?>">
			<defs>
				<mask id="<?php echo esc_attr( $mid ); ?>" maskUnits="userSpaceOnUse" x="0" y="0" width="<?php echo (int) $vb_w; ?>" height="<?php echo (int) $vb_h; ?>">
					<rect x="0" y="0" width="<?php echo (int) $vb_w; ?>" height="<?php echo (int) $vb_h; ?>" fill="#fff" />
					<g class="cb-hero__clip" fill="#000" transform="translate(<?php echo esc_attr( $lx ); ?>, <?php echo esc_attr( $ly ); ?>) scale(<?php echo esc_attr( $scale ); ?>)" data-target-x="<?php echo esc_attr( $vb_w * 0.75 ); ?>" data-target-y="<?php echo esc_attr( $vb_h / 2 ); ?>" data-half-w="<?php echo esc_attr( $mask['width'] / 2 ); ?>" data-half-h="<?php echo esc_attr( $mask['height'] / 2 ); ?>" data-base-scale="<?php echo esc_attr( $scale ); ?>">
						<?php foreach ( $mask['paths'] as $d ) : ?>
							<path d="<?php echo esc_attr( $d ); ?>" />
						<?php endforeach; ?>
					</g>
				</mask>
			</defs>
			<rect class="cb-hero__scrim-rect" x="0" y="0" width="<?php echo (int) $vb_w; ?>" height="<?php echo (int) $vb_h; ?>" mask="url(#<?php echo esc_attr( $mid ); ?>)" />
		</svg>
		<?php
	} else {
		echo '<div class="cb-hero__scrim cb-hero__scrim--plain" style="--cb-hero-overlay:' . (int) $overlay . '" aria-hidden="true"></div>';
	}
}
?>
<div class="cb-hero__inner">
	<div class="cb-hero__copy">
		<?php if ( $eyebrow ) : ?>
			<p class="eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
		<?php endif; ?>
		<?php if ( $heading ) : ?>
			<h1 class="cb-hero__title"><?php echo wp_kses_post( nl2br( $heading ) ); ?></h1>
		<?php endif; ?>
		<?php if ( $lead ) : ?>
			<div class="lead cb-hero__lead"><?php echo wp_kses_post( wpautop( $lead ) ); ?></div>
		<?php endif; ?>
		<?php if ( $buttons ) : ?>
			<div class="btn-row cb-hero__buttons"><?php echo $buttons; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in cb_global4_2027_link(). ?></div>
		<?php endif; ?>
	</div>
	<?php if ( $side_id ) : ?>
		<div class="cb-hero__side"><?php echo cb_global4_2027_img( $side_id, 'large', array( 'class' => 'cb-hero__side-img' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
	<?php elseif ( $aside ) : ?>
		<div class="cb-hero__side cb-hero__form">
			<?php
			echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- inner blocks, already rendered.
			if ( $short ) {
				echo do_shortcode( $short ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
			?>
		</div>
	<?php endif; ?>
</div>
</section>
<?php if ( $crumbs ) : ?>
<div class="cb-crumbs"><div class="section__inner"><?php echo $crumbs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- theme breadcrumb markup. ?></div></div>
<?php endif; ?>
