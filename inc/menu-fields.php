<?php
/**
 * Menu panel fields: an icon, short title and intro line set on a page, pulled
 * through by the nav walker into the desktop dropdown panel. A dropdown turns
 * into a panel when more than half of its items are pages with an intro.
 *
 * @package cb-global4-2027
 */

defined( 'ABSPATH' ) || exit;

/**
 * Read one menu panel field for a menu item. Only page links carry them.
 *
 * @param object $item Menu item.
 * @param string $key  'icon', 'title' or 'intro'.
 * @return string
 */
function cb_global4_2027_menu_field( $item, $key ) {
	if ( 'post_type' !== ( $item->type ?? '' ) || 'page' !== ( $item->object ?? '' ) ) {
		return '';
	}
	return trim( (string) get_post_meta( (int) $item->object_id, '_cb_menu_' . $key, true ) );
}

/**
 * Add the "Menu panel" box to the page editor.
 *
 * @return void
 */
function cb_global4_2027_menu_fields_box() {
	add_meta_box( 'cb-menu-fields', __( 'Menu panel', 'cb-global4-2027' ), 'cb_global4_2027_menu_fields_render', 'page', 'side' );
}
add_action( 'add_meta_boxes', 'cb_global4_2027_menu_fields_box' );

/**
 * Box markup.
 *
 * @param WP_Post $post Page being edited.
 * @return void
 */
function cb_global4_2027_menu_fields_render( $post ) {
	wp_nonce_field( 'cb_menu_fields', 'cb_menu_fields_nonce' );
	$icon = get_post_meta( $post->ID, '_cb_menu_icon', true );
	?>
	<p><label for="cb-menu-icon"><?php esc_html_e( 'Icon', 'cb-global4-2027' ); ?></label>
		<select class="widefat" id="cb-menu-icon" name="cb_menu_icon">
			<option value=""><?php esc_html_e( '— None —', 'cb-global4-2027' ); ?></option>
			<?php foreach ( get_icon_choices() as $slug => $label ) : ?>
				<option value="<?php echo esc_attr( $slug ); ?>" <?php selected( $icon, $slug ); ?>><?php echo esc_html( $label ); ?></option>
			<?php endforeach; ?>
		</select></p>
	<p><label for="cb-menu-title"><?php esc_html_e( 'Menu title (optional)', 'cb-global4-2027' ); ?></label>
		<input class="widefat" type="text" id="cb-menu-title" name="cb_menu_title" value="<?php echo esc_attr( get_post_meta( $post->ID, '_cb_menu_title', true ) ); ?>"></p>
	<p><label for="cb-menu-intro"><?php esc_html_e( 'Intro line', 'cb-global4-2027' ); ?></label>
		<input class="widefat" type="text" id="cb-menu-intro" name="cb_menu_intro" value="<?php echo esc_attr( get_post_meta( $post->ID, '_cb_menu_intro', true ) ); ?>"></p>
	<p class="description"><?php esc_html_e( 'Shown in the desktop navigation panel only.', 'cb-global4-2027' ); ?></p>
	<?php
}

/**
 * Save the fields.
 *
 * @param int $post_id Page ID.
 * @return void
 */
function cb_global4_2027_menu_fields_save( $post_id ) {
	if ( ! isset( $_POST['cb_menu_fields_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['cb_menu_fields_nonce'] ), 'cb_menu_fields' ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	foreach ( array( 'icon', 'title', 'intro' ) as $key ) {
		$value = isset( $_POST[ 'cb_menu_' . $key ] ) ? sanitize_text_field( wp_unslash( $_POST[ 'cb_menu_' . $key ] ) ) : '';
		if ( '' === $value ) {
			delete_post_meta( $post_id, '_cb_menu_' . $key );
		} else {
			update_post_meta( $post_id, '_cb_menu_' . $key, $value );
		}
	}
}
add_action( 'save_post_page', 'cb_global4_2027_menu_fields_save' );
