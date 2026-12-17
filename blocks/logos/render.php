<?php
/**
 * Logos block: row | grid | marquee.
 *
 * @package cb-global4-2027
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$style = in_array( $attributes['style'] ?? '', array( 'row', 'grid', 'marquee' ), true ) ? $attributes['style'] : 'grid';
$rows  = array();
foreach ( is_array( $attributes['logos'] ?? null ) ? $attributes['logos'] : array() as $r ) {
	if ( is_array( $r ) && ! empty( $r['image'] ) && wp_attachment_is_image( (int) $r['image'] ) ) {
		$rows[] = $r;
	}
}
if ( ! $rows ) {
	return;
}

$cols  = in_array( (string) ( $attributes['columns'] ?? '6' ), array( '3', '4', '5', '6' ), true ) ? (string) $attributes['columns'] : '6';
$left  = 'left' === ( $attributes['align'] ?? 'center' );
$mono  = ! empty( $attributes['mono'] );
$label = trim( (string) ( $attributes['heading'] ?? '' ) );

/**
 * One logo <img>; decorative (empty alt) when $decorative or when there is no name and no alt text.
 *
 * @param array $r           Row.
 * @param bool  $decorative  Force empty alt (aria-hidden copy).
 * @return string
 */
$logo_img = function ( $r, $decorative = false ) {
	$id   = (int) $r['image'];
	$name = trim( (string) ( $r['name'] ?? '' ) );
	if ( '' === $name ) {
		$name = trim( (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) );
	}
	if ( '' === $name ) {
		$name = trim( wp_strip_all_tags( get_the_title( $id ) ) ); // Last resort: the media title, so a logo is never an unnamed image.
	}
	return wp_get_attachment_image(
		$id,
		'medium',
		false,
		array(
			'class'   => 'cb-logos__img',
			'alt'     => $decorative ? '' : $name,
			'loading' => 'lazy',
		)
	);
};

/**
 * One logo item, linked when it has a URL (never linked in the aria-hidden marquee copy).
 *
 * @param array $r          Row.
 * @param bool  $decorative Aria-hidden copy.
 * @return string
 */
$logo_item = function ( $r, $decorative = false ) use ( $logo_img ) {
	$img = $logo_img( $r, $decorative );
	$url = trim( (string) ( $r['link'] ?? '' ) );
	if ( $url && ! $decorative ) {
		$name = trim( (string) ( $r['name'] ?? '' ) );
		if ( '' === $name ) {
			$name = trim( (string) ( $r['linkText'] ?? '' ) );
		}
		$img = sprintf( '<a class="cb-logos__link" href="%s" target="_blank" rel="noopener"%s>%s</a>', esc_url( $url ), $name ? ' aria-label="' . esc_attr( $name ) . '"' : '', $img );
	}
	return '<li class="cb-logos__item">' . $img . '</li>';
};

$extra = array( 'cb-logos--' . $style );
if ( $mono ) {
	$extra[] = 'is-mono';
}
if ( 'grid' === $style && $left ) {
	$extra[] = 'is-left';
}

if ( 'marquee' === $style ) {
	$extra[] = 'cb-logos--full';
	cb_global4_2027_section_open( $attributes, 'cb-logos', $extra, false );
	echo '<div class="cb-logos__inner">';
} else {
	cb_global4_2027_section_open( $attributes, 'cb-logos', $extra );
}

if ( 'grid' === $style ) {
	cb_global4_2027_section_head( $attributes, array( 'row' => false ) );
} elseif ( $label ) {
	echo '<p class="cb-logos__label">' . esc_html( $label ) . '</p>';
}

if ( 'marquee' === $style ) {
	$duration = max( 20, count( $rows ) * 4 );
	?>
	<div class="cb-logos__marquee" style="--marquee-duration: <?php echo (int) $duration; ?>s;">
		<div class="cb-logos__track">
			<ul class="cb-logos__list" role="list">
				<?php
				foreach ( $rows as $r ) {
					echo $logo_item( $r ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in closure.
				}
				?>
			</ul>
			<ul class="cb-logos__list cb-logos__list--copy" role="list" aria-hidden="true">
				<?php
				foreach ( $rows as $r ) {
					echo $logo_item( $r, true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in closure.
				}
				?>
			</ul>
		</div>
	</div>
	<?php
	echo '</div>';
	cb_global4_2027_section_close( false );
} else {
	?>
	<ul class="cb-logos__list" role="list" style="--logo-cols: <?php echo esc_attr( $cols ); ?>;">
		<?php
		foreach ( $rows as $r ) {
			echo $logo_item( $r ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in closure.
		}
		?>
	</ul>
	<?php
	cb_global4_2027_section_close();
}
