<?php
/**
 * Table block — a real <table> in a horizontally scrolling wrapper.
 * Cells: "yes" renders a tick, "no" a cross, anything else is text.
 *
 * @package cb-global4-2027
 */

defined( 'ABSPATH' ) || exit;

$columns = array();
foreach ( (array) ( $attributes['columns'] ?? array() ) as $col ) {
	$columns[] = isset( $col['label'] ) ? (string) $col['label'] : '';
}
$rows = array_values( array_filter( (array) ( $attributes['rows'] ?? array() ), 'is_array' ) );
if ( ! $rows ) {
	return;
}

$first      = $attributes['firstColumn'] ?? '';
$btn_label  = $attributes['buttonLabel'] ?? '';
$btn_url    = $attributes['buttonUrl'] ?? '';
$has_text   = ! empty( $attributes['eyebrow'] ) || ! empty( $attributes['heading'] ) || ! empty( $attributes['intro'] ) || $btn_url;
$layout_cls = $has_text ? 'cb-table__layout cb-table__layout--split' : 'cb-table__layout';

cb_global4_2027_section_open( $attributes, 'cb-table' );
?>
<div class="<?php echo esc_attr( $layout_cls ); ?>">
	<?php if ( $has_text ) : ?>
		<div class="cb-table__text">
			<?php if ( ! empty( $attributes['eyebrow'] ) ) : ?>
				<p class="eyebrow"><?php echo esc_html( $attributes['eyebrow'] ); ?></p>
			<?php endif; ?>
			<?php if ( ! empty( $attributes['heading'] ) ) : ?>
				<h2><?php echo wp_kses_post( $attributes['heading'] ); ?></h2>
			<?php endif; ?>
			<?php if ( ! empty( $attributes['intro'] ) ) : ?>
				<div class="lead"><?php echo wp_kses_post( wpautop( $attributes['intro'] ) ); ?></div>
			<?php endif; ?>
			<?php echo cb_global4_2027_link( $btn_label, $btn_url, 'btn btn-accent' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div>
	<?php endif; ?>
	<div class="cb-table__scroll" tabindex="0" role="region" aria-label="<?php echo esc_attr( wp_strip_all_tags( $attributes['heading'] ?? '' ) ? wp_strip_all_tags( $attributes['heading'] ) : __( 'Table', 'cb-global4-2027' ) ); ?>">
		<table class="cb-table__table">
			<thead>
				<tr>
					<th scope="col"><?php echo esc_html( $first ); ?></th>
					<?php foreach ( $columns as $label ) : ?>
						<th scope="col"><?php echo esc_html( $label ); ?></th>
					<?php endforeach; ?>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( $rows as $row ) : ?>
					<tr>
						<th scope="row"><?php echo esc_html( $row['label'] ?? '' ); ?></th>
						<?php foreach ( $columns as $i => $label ) : ?>
							<?php
							$val  = isset( $row[ 'c' . $i ] ) ? trim( (string) $row[ 'c' . $i ] ) : '';
							$low  = strtolower( $val );
							$attr = '' !== $label ? ' data-label="' . esc_attr( $label ) . '"' : '';
							?>
							<?php if ( 'yes' === $low ) : ?>
								<td class="cb-table__check"<?php echo $attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><svg class="cb-table__icon cb-table__icon--yes" width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 8.5l3.5 3.5L13 4"/></svg><span class="cb-table__sr"><?php esc_html_e( 'Included', 'cb-global4-2027' ); ?></span></td>
							<?php elseif ( 'no' === $low ) : ?>
								<td class="cb-table__check"<?php echo $attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><svg class="cb-table__icon cb-table__icon--no" width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 3l10 10M13 3L3 13"/></svg><span class="cb-table__sr"><?php esc_html_e( 'Not included', 'cb-global4-2027' ); ?></span></td>
							<?php else : ?>
								<td<?php echo $attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $val ); ?></td>
							<?php endif; ?>
						<?php endforeach; ?>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>
</div>
<?php
cb_global4_2027_section_close();
