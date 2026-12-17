<?php
/**
 * Gallery block: even grid or mosaic of images with optional captions.
 *
 * @package cb-global4-2027
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$layout = 'mosaic' === ( $attributes['layout'] ?? 'grid' ) ? 'mosaic' : 'grid';
$cols   = in_array( (string) ( $attributes['columns'] ?? '3' ), array( '2', '3', '4' ), true ) ? (string) $attributes['columns'] : '3';
$items  = array();
foreach ( is_array( $attributes['items'] ?? null ) ? $attributes['items'] : array() as $it ) {
	if ( is_array( $it ) && ! empty( $it['image'] ) && wp_attachment_is_image( (int) $it['image'] ) ) {
		$items[] = $it;
	}
}
if ( ! $items ) {
	return;
}

cb_global4_2027_section_open( $attributes, 'cb-gallery', array( 'cb-gallery--' . $layout ) );
cb_global4_2027_section_head( $attributes );
?>
<ul class="cb-gallery__list" role="list" style="--gallery-cols: <?php echo esc_attr( $cols ); ?>;">
	<?php
	foreach ( $items as $it ) {
		$caption = trim( (string) ( $it['caption'] ?? '' ) );
		?>
	<li class="cb-gallery__item">
		<figure class="cb-gallery__figure">
			<?php echo cb_global4_2027_img( (int) $it['image'], 'large', array( 'class' => 'cb-gallery__img' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image() escapes. ?>
			<?php if ( $caption ) { ?>
			<figcaption class="cb-gallery__caption"><?php echo esc_html( $caption ); ?></figcaption>
			<?php } ?>
		</figure>
	</li>
		<?php
	}
	?>
</ul>
<?php
cb_global4_2027_section_close();
