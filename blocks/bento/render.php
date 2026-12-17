<?php
/**
 * Bento gallery block: fixed eight-tile photo mosaic.
 *
 * @package cb-global4-2027
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$focus_map = array(
	'top'    => 'center 0%',
	'upper'  => 'center 30%',
	'center' => 'center',
	'lower'  => 'center 60%',
	'bottom' => 'center 100%',
);
$items     = array_values( is_array( $attributes['items'] ?? null ) ? array_slice( $attributes['items'], 0, 8 ) : array() );
if ( ! array_filter( $items, static fn( $it ) => is_array( $it ) && ! empty( $it['image'] ) ) ) {
	return;
}

cb_global4_2027_section_open( $attributes, 'cb-bento' );
cb_global4_2027_section_head( $attributes );
?>
<div class="cb-bento__grid">
	<?php
	foreach ( $items as $i => $it ) {
		$id = is_array( $it ) ? (int) ( $it['image'] ?? 0 ) : 0;
		if ( ! $id || ! wp_attachment_is_image( $id ) ) {
			continue;
		}
		$pos = $focus_map[ $it['focus'] ?? 'center' ] ?? 'center';
		?>
	<figure class="cb-bento__tile cb-bento__tile--<?php echo (int) $i + 1; ?>">
		<?php echo cb_global4_2027_img( $id, 'large', array( 'class' => 'cb-bento__img', 'style' => 'object-position:' . $pos ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</figure>
		<?php
	}
	?>
</div>
<?php
cb_global4_2027_section_close();
