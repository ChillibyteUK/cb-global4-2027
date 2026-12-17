<?php
/**
 * Project-specific helpers.
 *
 * Reusable functions that only make sense for this project (unlike
 * inc/utilities.php, which stays project-agnostic). Add to this file rather
 * than scattering one-off functions across templates.
 *
 * @package cb-global4-2027
 */

defined( 'ABSPATH' ) || exit;

/**
 * Excerpt derived from the post's own content, ignoring the manual excerpt
 * field entirely.
 *
 * Unlike get_the_excerpt() (which prefers a hand-written excerpt that may be
 * stale, empty, or auto-filled by an SEO plugin), this always reads
 * post_content: block delimiters, shortcodes and tags are stripped, whitespace
 * collapsed, and the remainder trimmed to $length words. Returns '' when the
 * post has no readable text (e.g. an empty placeholder), so callers can hide
 * the excerpt element altogether.
 *
 * @param int|WP_Post|null $post   Post to excerpt. Defaults to the loop post.
 * @param int               $length Words to keep.
 * @return string Plain-text excerpt (unescaped — escape at output).
 */
function cb_global4_2027_content_excerpt( $post = null, $length = 30 ) {
	$post = get_post( $post );

	if ( ! $post ) {
		return '';
	}

	$text = strip_shortcodes( $post->post_content );
	$text = excerpt_remove_blocks( $text );
	$text = wp_strip_all_tags( $text );
	$text = trim( preg_replace( '/\s+/', ' ', $text ) );

	if ( '' === $text ) {
		return '';
	}

	return wp_trim_words( $text, absint( $length ), '…' );
}

/**
 * A file/attachment reference as an array with a 'url' key (empty array when
 * there is no attachment). Stands in for ACF's File field "array" return
 * format, because the stored value is still an attachment ID.
 *
 * @param int|string $attachment_id Attachment ID.
 * @return array{url?:string}
 */
function cb_global4_2027_attachment_field( $attachment_id ) {
	$url = $attachment_id ? wp_get_attachment_url( (int) $attachment_id ) : '';
	return $url ? array( 'url' => $url ) : array();
}

/**
 * Breadcrumb trail for the current singular view: Home / (section index) / (ancestors) / Current.
 * Landing pages (PPC) get none. Used by the hero block's `breadcrumb` option and page headers.
 *
 * @return void
 */
function cb_global4_2027_breadcrumbs() {
	if ( is_singular( 'landing_page' ) || is_front_page() ) {
		return;
	}

	$items = array(
		array(
			'title' => __( 'Home', 'cb-global4-2027' ),
			'url'   => home_url( '/' ),
		),
	);

	if ( is_singular( 'post' ) ) {
		$index = get_page_by_path( 'news' );
	} elseif ( is_singular( 'case_study' ) ) {
		$type  = get_post_type_object( 'case_study' );
		$slug  = $type && ! empty( $type->rewrite['slug'] ) ? $type->rewrite['slug'] : 'customers';
		$index = get_page_by_path( $slug );
	} elseif ( is_singular( 'webinar' ) ) {
		$index = get_page_by_path( 'webinars' );
	} else {
		$index = null;
	}
	if ( $index ) {
		$items[] = array(
			'title' => get_the_title( $index ),
			'url'   => get_permalink( $index ),
		);
	}
	if ( is_page() ) {
		foreach ( array_reverse( get_post_ancestors( get_the_ID() ) ) as $ancestor_id ) {
			$items[] = array(
				'title' => get_the_title( $ancestor_id ),
				'url'   => get_permalink( $ancestor_id ),
			);
		}
	}
	$items[] = array(
		'title' => get_the_title(),
		'url'   => '',
	);

	echo '<nav class="cb-breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'cb-global4-2027' ) . '">';
	foreach ( $items as $i => $item ) {
		if ( $i > 0 ) {
			echo '<span aria-hidden="true">/</span>';
		}
		if ( $item['url'] ) {
			echo '<a href="' . esc_url( $item['url'] ) . '">' . esc_html( $item['title'] ) . '</a>';
		} else {
			echo '<b aria-current="page">' . esc_html( $item['title'] ) . '</b>';
		}
	}
	echo '</nav>';
}
