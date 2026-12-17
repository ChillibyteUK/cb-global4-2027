<?php
/**
 * Single case study. The opening hero and stats band run full width, the story
 * sits beside a sticky "At a glance" card, and trailing feed/CTA blocks run full
 * width again. Everything is still ordinary blocks: only the layout is here.
 *
 * @package cb-global4-2027
 */

get_header();

while ( have_posts() ) {
	the_post();

	$cb_blocks = array_values(
		array_filter(
			parse_blocks( get_the_content() ),
			static function ( $b ) {
				return ! empty( $b['blockName'] ) || '' !== trim( (string) $b['innerHTML'] );
			}
		)
	);
	$cb_names  = static function ( $b ) {
		return isset( $b['blockName'] ) ? $b['blockName'] : '';
	};
	$cb_ns     = 'cb-global4-2027/';
	$cb_head   = array();
	$cb_tail   = array();
	while ( $cb_blocks && in_array( $cb_names( $cb_blocks[0] ), array( $cb_ns . 'hero', $cb_ns . 'stats' ), true ) ) {
		$cb_head[] = array_shift( $cb_blocks );
	}
	while ( $cb_blocks && in_array( $cb_names( $cb_blocks[ count( $cb_blocks ) - 1 ] ), array( $cb_ns . 'feed', $cb_ns . 'cta', $cb_ns . 'logos' ), true ) ) {
		array_unshift( $cb_tail, array_pop( $cb_blocks ) );
	}

	$cb_render = static function ( $blocks ) {
		$out = '';
		foreach ( $blocks as $b ) {
			$out .= render_block( $b );
		}
		return apply_filters( 'the_content', $out ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- core filter.
	};

	$cb_terms = static function ( $taxonomy ) {
		$t = get_the_terms( get_the_ID(), $taxonomy );
		return ( $t && ! is_wp_error( $t ) ) ? $t : array();
	};
	$cb_rows  = array();
	$cb_rows[ __( 'Customer', 'cb-global4-2027' ) ] = esc_html( get_the_title() );
	foreach ( array( 'industry' => __( 'Sector', 'cb-global4-2027' ), 'solution' => __( 'Services', 'cb-global4-2027' ) ) as $cb_tax => $cb_label ) {
		$cb_list = array();
		foreach ( $cb_terms( $cb_tax ) as $cb_t ) {
			$cb_list[] = esc_html( $cb_t->name );
		}
		if ( $cb_list ) {
			$cb_rows[ $cb_label ] = implode( ', ', $cb_list );
		}
	}

	echo $cb_render( $cb_head ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- rendered blocks.
	?>
<div class="cs-layout section">
	<div class="section__inner cs-layout__grid">
		<div class="cs-layout__main"><?php echo $cb_render( $cb_blocks ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- rendered blocks. ?></div>
		<aside class="cs-glance" aria-labelledby="cs-glance-title">
			<h2 id="cs-glance-title" class="eyebrow"><?php esc_html_e( 'At a glance', 'cb-global4-2027' ); ?></h2>
			<dl>
				<?php foreach ( $cb_rows as $cb_label => $cb_value ) : ?>
					<div>
						<dt><?php echo esc_html( $cb_label ); ?></dt>
						<dd><?php echo $cb_value; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?></dd>
					</div>
				<?php endforeach; ?>
			</dl>
			<div class="cs-glance__actions">
				<button type="button" class="btn btn-ghost btn-sm" data-share data-share-title="<?php echo esc_attr( get_the_title() ); ?>"><?php esc_html_e( 'Share this story', 'cb-global4-2027' ); ?></button>
			</div>
		</aside>
	</div>
</div>
	<?php
	echo $cb_render( $cb_tail ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- rendered blocks.
}

get_footer();
