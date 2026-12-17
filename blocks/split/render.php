<?php
/**
 * Split block: text beside an image, a list of points, or a feature grid.
 *
 * @package cb-global4-2027
 *
 * @var array    $attributes Block attributes.
 * @var string   $content    Rendered inner blocks (body copy).
 */

defined( 'ABSPATH' ) || exit;

$layout   = in_array( $attributes['layout'] ?? '', array( 'text-image', 'text-points', 'feature-grid' ), true ) ? $attributes['layout'] : 'text-image';
$side     = 'left' === ( $attributes['imageSide'] ?? 'right' ) ? 'left' : 'right';
$split    = in_array( $attributes['split'] ?? '', array( '50-50', '60-40', '40-60' ), true ) ? $attributes['split'] : '50-50';
$styles   = array( 'photo', 'wide', 'native', 'portrait', 'panel' );
$style    = in_array( $attributes['imageStyle'] ?? '', $styles, true ) ? $attributes['imageStyle'] : 'photo';
$eyebrow  = trim( (string) ( $attributes['eyebrow'] ?? '' ) );
$heading  = trim( (string) ( $attributes['heading'] ?? '' ) );
$intro    = trim( (string) ( $attributes['intro'] ?? '' ) );
$fine     = trim( (string) ( $attributes['finePrint'] ?? '' ) );
$points   = is_array( $attributes['points'] ?? null ) ? $attributes['points'] : array();
$buttons  = is_array( $attributes['buttons'] ?? null ) ? $attributes['buttons'] : array();
$image_id = (int) ( $attributes['image'] ?? 0 );
$logo_id  = (int) ( $attributes['logo'] ?? 0 );
$over_id  = (int) ( $attributes['overlayLogo'] ?? 0 );
$tone     = $attributes['tone'] ?? 'white';

$points = array_values(
	array_filter(
		$points,
		function ( $p ) {
			return is_array( $p ) && ( ! empty( $p['title'] ) || ! empty( $p['text'] ) );
		}
	)
);

$has_image  = 'text-points' !== $layout && $image_id && cb_global4_2027_img( $image_id );
$has_points = 'text-image' !== $layout && $points;
if ( 'text-points' === $layout && ! $has_points ) {
	$layout = 'text-image';
}
$grid_points = 'feature-grid' === $layout;
$has_media   = 'text-points' === $layout ? (bool) $has_points : (bool) $has_image;
$dark        = 'dark' === $tone;

if ( 'feature-grid' === $layout && ! $has_points && ! $has_image ) {
	$has_media = false;
}

/**
 * Print the points either as icon rows or as a feature grid.
 *
 * @param array  $points Rows.
 * @param string $class  Wrapper class.
 */
$print_points = function ( $points, $class ) {
	echo '<ul class="' . esc_attr( $class ) . '" role="list">';
	foreach ( $points as $p ) {
		$icon = ! empty( $p['icon'] ) ? get_icon( sanitize_file_name( $p['icon'] ) ) : '';
		echo '<li class="cb-split__point">';
		if ( $icon ) {
			echo '<span class="icon-circle" aria-hidden="true">' . $icon . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- inline SVG from the theme's img/icons.
		}
		echo '<div class="cb-split__point-body">';
		if ( ! empty( $p['title'] ) ) {
			echo '<h3>' . esc_html( $p['title'] ) . '</h3>';
		}
		if ( ! empty( $p['text'] ) ) {
			echo '<p>' . wp_kses_post( $p['text'] ) . '</p>';
		}
		echo '</div></li>';
	}
	echo '</ul>';
};

$extra = array( 'cb-split--' . $layout, 'cb-split--' . $side, 'cb-split--s' . $split );
if ( ! $has_media ) {
	$extra[] = 'cb-split--solo';
}
cb_global4_2027_section_open( $attributes, 'cb-split', $extra );
?>
<div class="cb-split__grid">
	<div class="cb-split__text" data-reveal>
		<?php
		if ( $logo_id ) {
			echo cb_global4_2027_img( $logo_id, 'medium', array( 'class' => 'cb-split__logo' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image() escapes.
		}
		if ( $eyebrow ) {
			echo '<p class="eyebrow">' . esc_html( $eyebrow ) . '</p>';
		}
		if ( $heading ) {
			echo '<h2 class="cb-split__heading">' . wp_kses_post( $heading ) . '</h2>';
		}
		if ( $intro ) {
			echo '<div class="lead cb-split__intro">' . wp_kses_post( wpautop( $intro ) ) . '</div>';
		}
		if ( trim( $content ) ) {
			echo '<div class="cb-split__content">' . $content . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- rendered inner blocks.
		}
		if ( $grid_points && $has_points ) {
			$print_points( $points, 'cb-split__features' );
		}
		$btns = '';
		foreach ( $buttons as $i => $b ) {
			if ( ! is_array( $b ) || empty( $b['link'] ) ) {
				continue;
			}
			if ( 0 === $i ) {
				$cls = $dark ? 'btn btn-accent' : 'btn';
			} else {
				$cls = $dark ? 'btn btn-ghost-light' : 'btn btn-ghost';
			}
			$btns .= cb_global4_2027_link( $b['linkText'] ?? '', $b['link'], $cls, ! empty( $b['linkTarget'] ) );
		}
		if ( $btns ) {
			echo '<div class="btn-row">' . $btns . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped helper output.
		}
		if ( $fine ) {
			echo '<p class="cb-split__fine">' . esc_html( $fine ) . '</p>';
		}
		?>
	</div>
	<?php if ( $has_media ) { ?>
	<div class="cb-split__media cb-split__media--<?php echo esc_attr( 'text-points' === $layout ? 'points' : $style ); ?><?php echo ( ! empty( $attributes['blend'] ) && 'panel' === $style && 'text-points' !== $layout ) ? ' is-blend' : ''; ?>" data-reveal>
		<?php
		if ( 'text-points' === $layout ) {
			$print_points( $points, 'cb-split__rows' );
		} else {
			// A PNG/SVG at natural size is a graphic or badge with its own shape and transparent corners:
			// rounding and clipping it would fight the artwork, so the frame leaves it alone.
			$mime = get_post_mime_type( $image_id );
			echo '<div class="cb-split__frame' . ( 'native' === $style && in_array( $mime, array( 'image/png', 'image/svg+xml' ), true ) ? ' is-artwork' : '' ) . '">';
			echo cb_global4_2027_img( $image_id, 'large', array( 'class' => 'cb-split__img' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image() escapes.
			if ( $over_id ) {
				echo '<span class="cb-split__overlay">' . cb_global4_2027_img( $over_id, 'medium', array( 'class' => 'cb-split__overlay-logo' ) ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
			echo '</div>';
		}
		?>
	</div>
	<?php } ?>
</div>
<?php
cb_global4_2027_section_close();
