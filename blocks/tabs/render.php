<?php
/**
 * Tabs block — vertical tabs on desktop, accordion below 992px.
 *
 * Markup: a list of tab buttons, then a block of panels. Below 992px view.js moves each panel under its
 * button to make an accordion. Without JavaScript every panel is simply shown in order. view.js (a plain,
 * unbuilt script wired through block.json "viewScript") adds the tab/accordion
 * behaviour and ARIA.
 *
 * @package cb-global4-2027
 */

defined( 'ABSPATH' ) || exit;

$items = array();
foreach ( (array) ( $attributes['items'] ?? array() ) as $row ) {
	if ( '' !== trim( (string) ( $row['title'] ?? '' ) ) ) {
		$items[] = $row;
	}
}
if ( ! $items ) {
	return;
}

$uid = 'tabs-' . wp_unique_id();

cb_global4_2027_section_open( $attributes, 'cb-tabs' );
cb_global4_2027_section_head( $attributes );
?>
<div class="cb-tabs__grid" data-cb-tabs>
	<div class="cb-tabs__list">
		<?php foreach ( $items as $i => $item ) : ?>
			<h3 class="cb-tabs__heading">
				<button type="button" class="cb-tabs__tab" id="<?php echo esc_attr( $uid . '-tab-' . $i ); ?>" aria-controls="<?php echo esc_attr( $uid . '-panel-' . $i ); ?>" aria-expanded="<?php echo 0 === $i ? 'true' : 'false'; ?>">
					<span><?php echo esc_html( $item['title'] ); ?></span>
					<svg class="cb-tabs__icon" width="14" height="14" viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M7 1v12M1 7h12"/></svg>
				</button>
			</h3>
		<?php endforeach; ?>
	</div>
	<div class="cb-tabs__panels">
		<?php foreach ( $items as $i => $item ) : ?>
			<div class="cb-tabs__panel" id="<?php echo esc_attr( $uid . '-panel-' . $i ); ?>" role="region" aria-labelledby="<?php echo esc_attr( $uid . '-tab-' . $i ); ?>">
				<?php if ( ! empty( $item['image'] ) ) : ?>
					<div class="cb-tabs__image"><?php echo cb_global4_2027_img( (int) $item['image'], 'large' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
				<?php endif; ?>
				<?php if ( ! empty( $item['content'] ) ) : ?>
					<div class="cb-tabs__content"><?php echo wp_kses_post( wpautop( $item['content'] ) ); ?></div>
				<?php endif; ?>
			</div>
		<?php endforeach; ?>
	</div>
</div>
<?php
cb_global4_2027_section_close();
