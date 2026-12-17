<?php
/**
 * Helpers for the feed block. Kept inside the block directory so the shared
 * theme files stay untouched. Required from render.php with require_once.
 *
 * @package cb-global4-2027
 */

defined( 'ABSPATH' ) || exit;

/**
 * YouTube video ID from a watch / embed / shorts / youtu.be URL (ACF url field, string).
 *
 * @param string|array $url URL, or an ACF link array.
 * @return string Empty when no ID is found.
 */
function cb_feed_youtube_id( $url ) {
	if ( is_array( $url ) ) {
		$url = isset( $url['url'] ) ? $url['url'] : '';
	}
	if ( ! $url ) {
		return '';
	}
	if ( preg_match( '/(?:youtube\.com\/(?:watch\?(?:[^#]*&)?v=|embed\/|shorts\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $url, $m ) ) {
		return $m[1];
	}
	return '';
}

/**
 * Heading tag for items: h3 under a section heading, h2 when the block has none.
 *
 * @param array $attributes Block attributes.
 * @return string
 */
function cb_feed_item_tag( $attributes ) {
	return empty( $attributes['heading'] ) ? 'h2' : 'h3';
}

/**
 * Query for the latest / related posts.
 *
 * @param array $attributes Block attributes.
 * @param bool  $related    Exclude the current post.
 * @return WP_Post[]
 */
function cb_feed_get_posts( $attributes, $related ) {
	$count = isset( $attributes['count'] ) ? (int) $attributes['count'] : 3;
	$args  = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => $count > 0 ? $count : 3,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
		'orderby'             => 'date',
		'order'               => 'DESC',
	);
	$cats  = isset( $attributes['categories'] ) ? array_filter( array_map( 'intval', (array) $attributes['categories'] ) ) : array();
	if ( $cats ) {
		$args['category__in'] = array_values( $cats );
	}
	if ( $related ) {
		$current = (int) get_the_ID();
		if ( $current ) {
			$args['post__not_in'] = array( $current );
		}
	}
	$query = new WP_Query( $args );
	return $query->posts;
}

/**
 * Case-study posts: all of them, or an ordered selection of IDs.
 *
 * @param array|null $ids Post IDs, or null for every published case study.
 * @return WP_Post[]
 */
function cb_feed_get_case_studies( $ids = null ) {
	$args = array(
		'post_type'      => 'case_study',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'no_found_rows'  => true,
	);
	if ( null !== $ids ) {
		$ids = array_values( array_filter( array_map( 'intval', (array) $ids ) ) );
		if ( ! $ids ) {
			return array();
		}
		$args['post__in'] = $ids;
		$args['orderby']  = 'post__in';
	}
	$query = new WP_Query( $args );
	return $query->posts;
}

/**
 * Case-study image tile: photo background, logo chip top left, title and link at the bottom.
 *
 * The case_study post type stores its own fields as plain post meta (ACF):
 * the featured image is the tile photo; an optional `logo` meta key (an
 * attachment ID) shows as a chip. Both are optional.
 *
 * @param WP_Post $post_item Case study.
 * @param string  $tag       Heading tag for the title.
 * @return void
 */
function cb_feed_case_study_tile( $post_item, $tag = 'h3' ) {
	$id        = $post_item->ID;
	$terms     = get_the_terms( $id, 'industry' );
	$industry  = ( $terms && ! is_wp_error( $terms ) ) ? implode( ' ', wp_list_pluck( $terms, 'slug' ) ) : '';
	$sterms    = get_the_terms( $id, 'solution' );
	$solution  = ( $sterms && ! is_wp_error( $sterms ) ) ? implode( ' ', wp_list_pluck( $sterms, 'slug' ) ) : '';
	$logo_id   = (int) get_post_meta( $id, 'logo', true );
	$photo     = get_post_thumbnail_id( $id );
	$tag       = in_array( $tag, array( 'h2', 'h3', 'h4' ), true ) ? $tag : 'h3';
	?>
	<a class="feed-tile<?= $photo ? '' : ' feed-tile--plain'; ?>" href="<?= esc_url( get_permalink( $id ) ); ?>" data-feed-item data-industry="<?= esc_attr( $industry ); ?>" data-solution="<?= esc_attr( $solution ); ?>">
		<?php if ( $photo ) { ?>
		<span class="feed-tile__media"><?= cb_global4_2027_img( $photo, 'large', array( 'class' => 'feed-tile__img', 'alt' => '', 'loading' => 'lazy' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
		<?php } ?>
		<?php if ( $logo_id ) { ?>
		<span class="feed-tile__logo"><?= cb_global4_2027_img( $logo_id, 'medium', array( 'loading' => 'lazy' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
		<?php } ?>
		<span class="feed-tile__body">
			<<?= $tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- whitelisted above. ?> class="feed-tile__title"><?= esc_html( get_the_title( $id ) ); ?></<?= $tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<?php $desc = trim( (string) get_post_meta( $id, 'card_description', true ) ); ?>
			<?php if ( $desc ) { ?>
			<span class="feed-tile__desc"><?= esc_html( $desc ); ?></span>
			<?php } ?>
			<span class="feed-tile__cta"><?= esc_html__( 'View case study', 'cb-global4-2027' ); ?> <?= cb_global4_2027_arrow_svg(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
		</span>
	</a>
	<?php
}

/**
 * Human file meta for an attachment: "PDF · 2 MB".
 *
 * @param int $attachment_id Attachment ID.
 * @return string
 */
function cb_feed_file_meta( $attachment_id ) {
	$path = get_attached_file( $attachment_id );
	$ext  = $path ? strtoupper( pathinfo( $path, PATHINFO_EXTENSION ) ) : '';
	$size = ( $path && file_exists( $path ) ) ? size_format( filesize( $path ) ) : '';
	return implode( ' · ', array_filter( array( $ext, $size ) ) );
}

/**
 * Webinar row: video thumbnail with play button, "On demand" eyebrow, title,
 * presenters, description, "Watch now"; an optional file-download strip below.
 * Fields come from the webinar post type's own meta (presenters, overview,
 * youtube_link, file_download (attachment ID), download_button_title).
 *
 * @param WP_Post $post_item Webinar.
 * @param string  $tag       Heading tag.
 * @return void
 */
function cb_feed_webinar_row( $post_item, $tag = 'h3' ) {
	$id         = $post_item->ID;
	$title      = get_the_title( $id );
	$presenters = trim( (string) get_post_meta( $id, 'presenters', true ) );
	$overview   = trim( (string) get_post_meta( $id, 'overview', true ) );
	$yt_id      = cb_feed_youtube_id( get_post_meta( $id, 'youtube_link', true ) );
	$file_id    = (int) get_post_meta( $id, 'file_download', true );
	$file_url   = $file_id ? wp_get_attachment_url( $file_id ) : '';
	$btn_label  = trim( (string) get_post_meta( $id, 'download_button_title', true ) );
	$dialog_id  = 'feed-video-' . $id;
	$thumb_id   = get_post_thumbnail_id( $id );
	$tag        = in_array( $tag, array( 'h2', 'h3', 'h4' ), true ) ? $tag : 'h3';

	$people = array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', $presenters ) ) );

	$thumb = '';
	if ( $thumb_id ) {
		$thumb = cb_global4_2027_img( $thumb_id, 'large', array( 'alt' => '', 'loading' => 'lazy' ) );
	} elseif ( $yt_id ) {
		$thumb = '<img src="' . esc_url( "https://i.ytimg.com/vi/{$yt_id}/hqdefault.jpg" ) . '" alt="" loading="lazy" width="480" height="360">';
	}
	?>
	<article class="feed-row">
		<?php if ( $yt_id ) { ?>
		<button type="button" class="feed-row__media" data-dialog-target="<?= esc_attr( $dialog_id ); ?>" aria-label="<?= esc_attr( sprintf( /* translators: %s: webinar title */ __( 'Play video: %s', 'cb-global4-2027' ), $title ) ); ?>">
			<?= $thumb; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<span class="feed-row__play" aria-hidden="true"><svg width="26" height="26" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z" /></svg></span>
		</button>
		<?php } else { ?>
		<div class="feed-row__media"><?= $thumb; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
		<?php } ?>
		<div class="feed-row__body">
			<p class="eyebrow"><?= esc_html__( 'On demand', 'cb-global4-2027' ); ?></p>
			<<?= $tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> class="feed-row__title"><?= esc_html( $title ); ?></<?= $tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<?php if ( $people ) { ?>
			<p class="feed-row__with"><?= esc_html( __( 'With', 'cb-global4-2027' ) . ' ' . implode( '; ', $people ) ); ?></p>
			<?php } ?>
			<?php if ( '' !== $overview ) { ?>
			<div class="feed-row__text"><?= wp_kses_post( wpautop( $overview ) ); ?></div>
			<?php } ?>
			<?php if ( $yt_id ) { ?>
			<button type="button" class="link-arrow feed-row__watch" data-dialog-target="<?= esc_attr( $dialog_id ); ?>"><?= esc_html__( 'Watch now', 'cb-global4-2027' ); ?> <?= cb_global4_2027_arrow_svg(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
			<?php } ?>
		</div>
	</article>
	<?php if ( $file_url ) { ?>
	<div class="feed-strip">
		<span class="icon-circle"><?= get_icon( 'file-chart-column' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
		<div class="feed-strip__text">
			<p class="feed-strip__title"><?= esc_html( get_the_title( $file_id ) ); ?></p>
			<?php $meta = cb_feed_file_meta( $file_id ); ?>
			<?php if ( $meta ) { ?>
			<p class="feed-strip__meta"><?= esc_html( $meta ); ?></p>
			<?php } ?>
		</div>
		<a class="btn feed-strip__btn" href="<?= esc_url( $file_url ); ?>" target="_blank" rel="noopener"><?= esc_html( '' !== $btn_label ? $btn_label : __( 'Download', 'cb-global4-2027' ) ); ?></a>
	</div>
	<?php } ?>
	<?php if ( $yt_id ) { ?>
	<dialog id="<?= esc_attr( $dialog_id ); ?>" class="feed-dialog" aria-label="<?= esc_attr( $title ); ?>">
		<button type="button" data-dialog-close class="feed-dialog__close" aria-label="<?= esc_attr__( 'Close video', 'cb-global4-2027' ); ?>">
			<svg width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 4l12 12M16 4L4 16" /></svg>
		</button>
		<div class="feed-dialog__player">
			<iframe data-src="<?= esc_url( "https://www.youtube-nocookie.com/embed/{$yt_id}?autoplay=1&rel=0" ); ?>" title="<?= esc_attr( $title ); ?>" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
		</div>
	</dialog>
	<?php } ?>
	<?php
}
