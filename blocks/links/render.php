<?php
/**
 * Link grid: tiles, chips or pills, 2-4 columns, optional trailing outline tile.
 *
 * @package cb-global4-2027
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$style = isset( $attributes['style'] ) && in_array( $attributes['style'], array( 'tiles', 'chips', 'pills' ), true ) ? $attributes['style'] : 'tiles';
$cols  = isset( $attributes['columns'] ) ? max( 2, min( 4, (int) $attributes['columns'] ) ) : 3;
$items = isset( $attributes['items'] ) && is_array( $attributes['items'] ) ? $attributes['items'] : array();
$items = array_values(
	array_filter(
		$items,
		function ( $i ) {
			return is_array( $i ) && ! empty( $i['label'] ) && ! empty( $i['url'] );
		}
	)
);
$t_label = trim( $attributes['trailingLabel'] ?? '' );
$t_url   = trim( $attributes['trailingUrl'] ?? '' );
if ( ! $items && ! ( $t_label && $t_url ) ) {
	return;
}

$item_class = array(
	'tiles' => 'tile',
	'chips' => 'cb-links__chip',
	'pills' => 'pill',
);

cb_global4_2027_section_open( $attributes, 'cb-links', array( 'cb-links--' . $style ) );
cb_global4_2027_section_head( $attributes );
?>
<ul class="cb-links__grid" style="--cols:<?php echo (int) $cols; ?>">
	<?php foreach ( $items as $item ) : ?>
		<li>
			<a class="<?php echo esc_attr( $item_class[ $style ] ); ?>" href="<?php echo esc_url( $item['url'] ); ?>">
				<span><?php echo esc_html( $item['label'] ); ?></span>
				<?php echo 'tiles' === $style ? cb_global4_2027_arrow_svg() : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
			</a>
		</li>
	<?php endforeach; ?>
	<?php if ( $t_label && $t_url ) : ?>
		<li>
			<a class="<?php echo esc_attr( $item_class[ $style ] ); ?> cb-links__more" href="<?php echo esc_url( $t_url ); ?>">
				<span><?php echo esc_html( $t_label ); ?></span>
				<?php echo cb_global4_2027_arrow_svg(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
			</a>
		</li>
	<?php endif; ?>
</ul>
<?php
cb_global4_2027_section_close();
