<?php
/**
 * Staff testimonials block: two quote tiles inside a six-photo mosaic.
 *
 * @package cb-global4-2027
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$quotes = array();
foreach ( array_slice( is_array( $attributes['quotes'] ?? null ) ? $attributes['quotes'] : array(), 0, 2 ) as $q ) {
	if ( is_array( $q ) && '' !== trim( (string) ( $q['quote'] ?? '' ) ) ) {
		$quotes[] = $q;
	}
}
if ( ! $quotes ) {
	return;
}
$photos = array_values( is_array( $attributes['photos'] ?? null ) ? array_slice( $attributes['photos'], 0, 6 ) : array() );

$glyph = '<svg class="cb-staffq__glyph" width="32" height="24" viewBox="0 0 32 24" aria-hidden="true"><path d="M0 24V14C0 6 4 1 12 0l1 4c-4 1-6 4-6 8h6v12zM19 24V14c0-8 4-13 12-14l1 4c-4 1-6 4-6 8h6v12z"/></svg>';

cb_global4_2027_section_open( $attributes, 'cb-staffq' );
cb_global4_2027_section_head( $attributes );
?>
<div class="cb-staffq__grid">
	<?php
	foreach ( $quotes as $i => $q ) {
		$id   = (int) ( $q['image'] ?? 0 );
		$name = trim( (string) ( $q['name'] ?? '' ) );
		?>
	<figure class="cb-staffq__quote cb-staffq__quote--<?php echo $i ? 'dark' : 'light'; ?>" style="grid-area:q<?php echo (int) $i + 1; ?>">
		<div class="cb-staffq__body">
			<?php echo $glyph; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static markup. ?>
			<blockquote><?php echo esc_html( $q['quote'] ); ?></blockquote>
		</div>
		<?php if ( $name || ! empty( $q['role'] ) ) { ?>
		<figcaption>
			<span class="cb-staffq__avatar">
				<?php
				if ( $id && wp_attachment_is_image( $id ) ) {
					echo cb_global4_2027_img( $id, 'thumbnail', array( 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				} else {
					echo esc_html( mb_strtoupper( mb_substr( $name, 0, 1 ) ) );
				}
				?>
			</span>
			<span class="cb-staffq__who">
				<?php if ( $name ) { ?><b><?php echo esc_html( $name ); ?></b><?php } ?>
				<?php if ( ! empty( $q['role'] ) ) { ?><span><?php echo esc_html( $q['role'] ); ?></span><?php } ?>
			</span>
		</figcaption>
		<?php } ?>
	</figure>
		<?php
	}
	for ( $p = 0; $p < 6; $p++ ) {
		$id = (int) ( $photos[ $p ]['image'] ?? 0 );
		if ( ! $id || ! wp_attachment_is_image( $id ) ) {
			continue;
		}
		?>
	<figure class="cb-staffq__photo" style="grid-area:p<?php echo (int) $p + 1; ?>"><?php echo cb_global4_2027_img( $id, 'large' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></figure>
		<?php
	}
	?>
</div>
<?php
cb_global4_2027_section_close();
