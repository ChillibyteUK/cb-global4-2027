<?php
/**
 * FAQs block — two-column: eyebrow, heading and help text left, accordion right.
 *
 * @package cb-global4-2027
 */

defined( 'ABSPATH' ) || exit;

$items = array();
foreach ( (array) ( $attributes['items'] ?? array() ) as $row ) {
	$q = isset( $row['question'] ) ? trim( (string) $row['question'] ) : '';
	$a = isset( $row['answer'] ) ? trim( (string) $row['answer'] ) : '';
	if ( '' !== $q && '' !== $a ) {
		$items[] = array(
			'question' => $q,
			'answer'   => $a,
		);
	}
}
if ( ! $items ) {
	return;
}

// One FAQPage per page: skip questions an earlier FAQs block already queued.
static $queued = array();
$new_items      = array();
foreach ( $items as $item ) {
	$hash = md5( $item['question'] );
	if ( ! isset( $queued[ $hash ] ) ) {
		$queued[ $hash ] = true;
		$new_items[]     = $item;
	}
}
if ( $new_items && function_exists( 'queue_faq_schema' ) ) {
	queue_faq_schema( $new_items );
}

$eyebrow    = $attributes['eyebrow'] ?? '';
$heading    = $attributes['heading'] ?? '';
$intro      = $attributes['intro'] ?? '';
$phone      = $attributes['showPhone'] ? cb_global4_2027_get_setting( 'phone' ) : '';
$btn_label  = $attributes['buttonLabel'] ?? '';
$btn_url    = $attributes['buttonUrl'] ?? '';
$open_first = ! empty( $attributes['openFirst'] );
$group      = 'faqs-' . wp_unique_id();

cb_global4_2027_section_open( $attributes, 'cb-faqs' );
?>
<div class="cb-faqs__layout">
	<div class="cb-faqs__intro">
		<?php if ( $eyebrow ) : ?>
			<p class="eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
		<?php endif; ?>
		<?php if ( $heading ) : ?>
			<h2><?php echo wp_kses_post( $heading ); ?></h2>
		<?php endif; ?>
		<?php if ( $intro ) : ?>
			<div class="lead"><?php echo wp_kses_post( wpautop( $intro ) ); ?></div>
		<?php endif; ?>
		<?php if ( $phone ) : ?>
			<p class="cb-faqs__help"><?php esc_html_e( "Can't find your answer? Call us on", 'cb-global4-2027' ); ?> <a href="tel:<?php echo esc_attr( parse_phone( $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a>.</p>
		<?php endif; ?>
		<?php echo cb_global4_2027_link( $btn_label, $btn_url, 'btn btn-accent' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</div>
	<div class="cb-faqs__list">
		<?php foreach ( $items as $i => $item ) : ?>
			<details class="cb-faqs__item" name="<?php echo esc_attr( $group ); ?>"<?php echo ( 0 === $i && $open_first ) ? ' open' : ''; ?>>
				<summary>
					<span class="cb-faqs__question"><?php echo esc_html( $item['question'] ); ?></span>
					<span class="cb-faqs__icon" aria-hidden="true">
						<svg width="14" height="14" viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M7 1v12M1 7h12"/></svg>
					</span>
				</summary>
				<div class="cb-faqs__answer"><?php echo wp_kses_post( wpautop( $item['answer'] ) ); ?></div>
			</details>
		<?php endforeach; ?>
	</div>
</div>
<?php
cb_global4_2027_section_close();
