<?php
/**
 * Intro block: eyebrow + heading + lead + optional inner content + buttons.
 *
 * @package cb-global4-2027
 *
 * @var array  $attributes Block attributes.
 * @var string $content    Inner blocks HTML.
 */

defined( 'ABSPATH' ) || exit;

$layout  = isset( $attributes['layout'] ) && 'split' === $attributes['layout'] ? 'split' : 'stack';
$eyebrow = trim( $attributes['eyebrow'] ?? '' );
$heading = trim( $attributes['heading'] ?? '' );
$lead    = trim( $attributes['intro'] ?? '' );
$body    = trim( (string) $content );
$rows    = isset( $attributes['buttons'] ) && is_array( $attributes['buttons'] ) ? $attributes['buttons'] : array();

if ( '' === $heading && '' === $lead && '' === $body && '' === $eyebrow && ! $rows ) {
	return;
}

$tone    = $attributes['tone'] ?? 'white';
$buttons = '';
foreach ( $rows as $i => $row ) {
	$btn_class = 0 === $i ? ( 'dark' === $tone ? 'btn btn-accent' : 'btn' ) : ( 'dark' === $tone ? 'btn btn-ghost-light' : 'btn btn-ghost' );
	$buttons  .= cb_global4_2027_link( $row['label'] ?? '', $row['url'] ?? '', $btn_class );
}

cb_global4_2027_section_open( $attributes, 'cb-intro', array( 'cb-intro--' . $layout ) );
?>
<div class="cb-intro__head">
	<?php if ( $eyebrow ) : ?>
		<p class="eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
	<?php endif; ?>
	<?php if ( $heading ) : ?>
		<h2><?php echo wp_kses_post( $heading ); ?></h2>
	<?php endif; ?>
</div>
<?php if ( $lead || $body || $buttons ) : ?>
	<div class="cb-intro__body">
		<?php if ( $lead ) : ?>
			<div class="lead"><?php echo wp_kses_post( wpautop( $lead ) ); ?></div>
		<?php endif; ?>
		<?php if ( $body ) : ?>
			<div class="cb-intro__content"><?php echo $body; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- rendered inner blocks. ?></div>
		<?php endif; ?>
		<?php if ( $buttons ) : ?>
			<div class="btn-row"><?php echo $buttons; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in cb_global4_2027_link(). ?></div>
		<?php endif; ?>
	</div>
<?php endif; ?>
<?php
cb_global4_2027_section_close();
