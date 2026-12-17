<?php
/**
 * Feed block: case studies, news posts and webinars, server-rendered.
 *
 * source: posts | related_posts | post_index | case_studies | selected_case_studies | webinars
 *
 * @package cb-global4-2027
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/helpers.php';

$source = isset( $attributes['source'] ) ? $attributes['source'] : 'posts';
$tag    = cb_feed_item_tag( $attributes );

// Gather the items first: an empty feed renders nothing at all.
$items = array();
switch ( $source ) {
	case 'case_studies':
		$items = cb_feed_get_case_studies();
		break;
	case 'selected_case_studies':
		$items = cb_feed_get_case_studies( isset( $attributes['selectedIds'] ) ? $attributes['selectedIds'] : array() );
		break;
	case 'webinars':
		$items = get_posts(
			array(
				'post_type'      => 'webinar',
				'post_status'    => 'publish',
				'posts_per_page' => -1,
				'orderby'        => 'date',
				'order'          => 'DESC',
				'no_found_rows'  => true,
			)
		);
		break;
	case 'related_posts':
		$items = cb_feed_get_posts( $attributes, true );
		break;
	case 'post_index':
		$index_query = new WP_Query(
			array(
				'post_type'           => 'post',
				'post_status'         => 'publish',
				'posts_per_page'      => -1,
				'ignore_sticky_posts' => true,
				'orderby'             => 'date',
				'order'               => 'DESC',
			)
		);
		$items       = $index_query->posts;
		break;
	default:
		$source = 'posts';
		$items  = cb_feed_get_posts( $attributes, false );
}

if ( ! $items ) {
	return;
}

$show_view_all = 'post_index' !== $source && ! empty( $attributes['showViewAll'] ) && ! empty( $attributes['viewAllUrl'] );
$view_all      = '';
if ( $show_view_all ) {
	$label    = ! empty( $attributes['viewAllLabel'] ) ? $attributes['viewAllLabel'] : __( 'View all', 'cb-global4-2027' );
	$view_all = '<a class="link-arrow feed__all" href="' . esc_url( $attributes['viewAllUrl'] ) . '">' . esc_html( $label ) . ' ' . cb_global4_2027_arrow_svg() . '</a>';
}

$feed_classes = array( 'cb-feed--' . str_replace( '_', '-', $source ) );
if ( empty( $attributes['heading'] ) && ( 'post_index' === $source || ( 'case_studies' === $source && ! empty( $attributes['showFilter'] ) ) ) ) {
	$feed_classes[] = 'cb-feed--filters-first'; // Filters open the section: no big gap under the breadcrumbs.
}
cb_global4_2027_section_open( $attributes, 'cb-feed', $feed_classes );

ob_start();
cb_global4_2027_section_head( $attributes );
$head = ob_get_clean();
if ( $head || $view_all ) {
	echo '<div class="feed__top"><div class="feed__head">' . $head . '</div>' . $view_all . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
}

if ( 'case_studies' === $source || 'selected_case_studies' === $source ) {
	if ( 'case_studies' === $source && ! empty( $attributes['showFilter'] ) ) {
		$filters = array(
			'industry' => array( __( 'All industries', 'cb-global4-2027' ), __( 'Industry', 'cb-global4-2027' ), array() ),
			'solution' => array( __( 'All services', 'cb-global4-2027' ), __( 'Service', 'cb-global4-2027' ), array() ),
		);
		foreach ( $items as $item ) {
			foreach ( $filters as $tax => $f ) {
				$terms = get_the_terms( $item->ID, $tax );
				if ( $terms && ! is_wp_error( $terms ) ) {
					foreach ( $terms as $term ) {
						$filters[ $tax ][2][ $term->slug ] = $term->name;
					}
				}
			}
		}
		$out = '';
		foreach ( $filters as $tax => $f ) {
			asort( $f[2] );
			if ( ! $f[2] ) {
				continue;
			}
			$out .= '<label class="feed-index__field"><span class="screen-reader-text">' . esc_html( $f[1] ) . '</span><select data-feed-filter="' . esc_attr( $tax ) . '"><option value="all">' . esc_html( $f[0] ) . '</option>';
			foreach ( $f[2] as $slug => $name ) {
				$out .= '<option value="' . esc_attr( $slug ) . '">' . esc_html( $name ) . '</option>';
			}
			$out .= '</select></label>';
		}
		if ( $out ) {
			echo '<div class="feed-index__tools feed__select" data-feed-filters>' . $out . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped parts.
		}
	}
	echo '<div class="feed__tiles" data-feed-list>';
	foreach ( $items as $item ) {
		cb_feed_case_study_tile( $item, $tag );
	}
	echo '</div>';
} elseif ( 'webinars' === $source ) {
	echo '<div class="feed__rows">';
	foreach ( $items as $item ) {
		cb_feed_webinar_row( $item, $tag );
	}
	echo '</div>';
} elseif ( 'post_index' === $source ) {
	$years      = array();
	$categories = array();
	foreach ( $items as $item ) {
		$year           = get_the_date( 'Y', $item );
		$years[ $year ] = $year;
		foreach ( get_the_category( $item->ID ) as $category ) {
			if ( in_array( $category->slug, array( 'uncategorized', 'uncategorised' ), true ) ) {
				continue;
			}
			$categories[ $category->slug ] = $category->name;
		}
	}
	krsort( $years );
	asort( $categories );
	?>
	<div data-feed-index>
		<div class="feed-index__controls">
			<div class="feed-index__tools">
				<label class="feed-index__field">
					<span class="screen-reader-text"><?= esc_html__( 'Category', 'cb-global4-2027' ); ?></span>
					<select data-feed-category>
						<option value="all"><?= esc_html__( 'All categories', 'cb-global4-2027' ); ?></option>
						<?php foreach ( $categories as $slug => $name ) { ?>
						<option value="<?= esc_attr( $slug ); ?>"><?= esc_html( $name ); ?></option>
						<?php } ?>
					</select>
				</label>
				<label class="feed-index__field">
					<span class="screen-reader-text"><?= esc_html__( 'Year', 'cb-global4-2027' ); ?></span>
					<select data-feed-year>
						<option value="all"><?= esc_html__( 'All years', 'cb-global4-2027' ); ?></option>
						<?php foreach ( $years as $year ) { ?>
						<option value="<?= esc_attr( $year ); ?>"><?= esc_html( $year ); ?></option>
						<?php } ?>
					</select>
				</label>
				<label class="feed-index__field feed-index__search">
					<span class="screen-reader-text"><?= esc_html__( 'Search posts', 'cb-global4-2027' ); ?></span>
					<input type="search" data-feed-search placeholder="<?= esc_attr__( 'Search posts…', 'cb-global4-2027' ); ?>">
				</label>
				<button type="button" class="btn btn-ghost btn-sm" data-feed-reset><?= esc_html__( 'Clear', 'cb-global4-2027' ); ?></button>
			</div>
		</div>
		<div class="feed-index__results" data-feed-results aria-live="polite" data-ajax-url="<?= esc_url( admin_url( 'admin-ajax.php' ) ); ?>" data-nonce="<?= esc_attr( wp_create_nonce( 'cb_post_index_search' ) ); ?>">
			<?php cb_render_post_index_results( $items ); ?>
		</div>
	</div>
	<?php
} else {
	echo '<div class="feed__cards">';
	foreach ( $items as $item ) {
		cb_render_post_index_card( $item );
	}
	echo '</div>';
}

cb_global4_2027_section_close();
