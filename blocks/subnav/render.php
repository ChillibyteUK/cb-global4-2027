<?php
/**
 * Sub-navigation pill row. The pill whose URL matches the current page gets aria-current="page".
 *
 * @package cb-global4-2027
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$items = isset( $attributes['items'] ) && is_array( $attributes['items'] ) ? $attributes['items'] : array();
$label = trim( $attributes['label'] ?? '' );
$items = array_values(
	array_filter(
		$items,
		function ( $i ) {
			return is_array( $i ) && ! empty( $i['label'] ) && ! empty( $i['url'] );
		}
	)
);
if ( ! $items ) {
	return;
}

/**
 * Normalise a URL to host-less path without trailing slash, so root-relative and absolute forms compare equal.
 *
 * @param string $url URL.
 * @return string
 */
$normalise = function ( $url ) {
	$path = wp_parse_url( $url, PHP_URL_PATH );
	return untrailingslashit( strtolower( (string) $path ) );
};

$request = $normalise( isset( $_SERVER['REQUEST_URI'] ) ? esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '' );
$current = is_singular() ? $normalise( get_permalink() ) : $request;
?>
<nav <?php echo get_block_wrapper_attributes( array( 'class' => 'cb-subnav' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> aria-label="<?php echo esc_attr( $label ? $label : __( 'Section navigation', 'cb-global4-2027' ) ); ?>">
	<div class="section__inner cb-subnav__inner">
		<?php if ( $label ) : ?>
			<span class="cb-subnav__label"><?php echo esc_html( $label ); ?></span>
		<?php endif; ?>
		<ul class="cb-subnav__list">
			<?php
			foreach ( $items as $item ) :
				$path       = '#' === substr( $item['url'], 0, 1 ) ? '' : $normalise( $item['url'] );
				$is_current = '' !== $path && $path === $current;
				?>
				<li>
					<?php if ( $is_current ) : ?>
						<a class="pill cb-subnav__pill is-current" href="<?php echo esc_url( $item['url'] ); ?>" aria-current="page"><?php echo esc_html( $item['label'] ); ?></a>
					<?php else : ?>
						<a class="pill cb-subnav__pill" href="<?php echo esc_url( $item['url'] ); ?>"><?php echo esc_html( $item['label'] ); ?></a>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</nav>
