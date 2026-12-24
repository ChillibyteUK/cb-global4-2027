<?php
/**
 * Menu panel fields: an icon, short title and intro line set on a page, pulled
 * through by the nav walker into the desktop dropdown panel. The same fields
 * exist on each menu item, for external links and per-menu wording. A dropdown
 * turns into a panel when more than half of its items have an intro.
 *
 * @package cb-global4-2027
 */

defined( 'ABSPATH' ) || exit;

/**
 * Read one menu panel field for a menu item. Values set on the menu item itself
 * win (the only option for custom links); page links otherwise use the page's.
 *
 * @param object $item Menu item.
 * @param string $key  'icon', 'title' or 'intro'.
 * @return string
 */
function cb_global4_2027_menu_field( $item, $key ) {
	$value = trim( (string) get_post_meta( (int) ( $item->ID ?? 0 ), '_cb_menu_' . $key, true ) );
	if ( '' === $value && 'post_type' === ( $item->type ?? '' ) && 'page' === ( $item->object ?? '' ) ) {
		$value = trim( (string) get_post_meta( (int) $item->object_id, '_cb_menu_' . $key, true ) );
	}
	return $value;
}

/**
 * The same three fields on each item in Appearance > Menus.
 *
 * @param int     $item_id Menu item ID.
 * @param WP_Post $item    Menu item.
 * @return void
 */
function cb_global4_2027_menu_item_fields( $item_id, $item ) {
	$icon = get_post_meta( $item_id, '_cb_menu_icon', true );
	?>
	<p class="description description-wide"><label for="cb-menu-icon-<?php echo (int) $item_id; ?>"><?php esc_html_e( 'Panel icon', 'cb-global4-2027' ); ?><br>
		<select class="widefat" id="cb-menu-icon-<?php echo (int) $item_id; ?>" name="cb_menu_item_icon[<?php echo (int) $item_id; ?>]">
			<option value=""><?php echo esc_html( 'page' === $item->object ? __( '— Use the page’s —', 'cb-global4-2027' ) : __( '— None —', 'cb-global4-2027' ) ); ?></option>
			<?php foreach ( get_icon_choices() as $slug => $label ) : ?>
				<option value="<?php echo esc_attr( $slug ); ?>" <?php selected( $icon, $slug ); ?>><?php echo esc_html( $label ); ?></option>
			<?php endforeach; ?>
		</select></label></p>
	<p class="description description-wide"><label for="cb-menu-title-<?php echo (int) $item_id; ?>"><?php esc_html_e( 'Panel title (optional)', 'cb-global4-2027' ); ?><br>
		<input class="widefat" type="text" id="cb-menu-title-<?php echo (int) $item_id; ?>" name="cb_menu_item_title[<?php echo (int) $item_id; ?>]" value="<?php echo esc_attr( get_post_meta( $item_id, '_cb_menu_title', true ) ); ?>"></label></p>
	<p class="description description-wide"><label for="cb-menu-intro-<?php echo (int) $item_id; ?>"><?php esc_html_e( 'Panel intro line', 'cb-global4-2027' ); ?><br>
		<input class="widefat" type="text" id="cb-menu-intro-<?php echo (int) $item_id; ?>" name="cb_menu_item_intro[<?php echo (int) $item_id; ?>]" value="<?php echo esc_attr( get_post_meta( $item_id, '_cb_menu_intro', true ) ); ?>"></label></p>
	<?php
}
add_action( 'wp_nav_menu_item_custom_fields', 'cb_global4_2027_menu_item_fields', 10, 2 );

/**
 * Save the per-item fields. Core has already checked the menu nonce by now;
 * programmatic menu updates post nothing, so they leave values alone.
 *
 * @param int $menu_id Menu ID.
 * @param int $item_id Menu item ID.
 * @return void
 */
function cb_global4_2027_menu_item_fields_save( $menu_id, $item_id ) {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	foreach ( array( 'icon', 'title', 'intro' ) as $key ) {
		// phpcs:ignore WordPress.Security.NonceVerification.Missing
		if ( ! isset( $_POST[ 'cb_menu_item_' . $key ][ $item_id ] ) ) {
			continue;
		}
		// phpcs:ignore WordPress.Security.NonceVerification.Missing
		$value = sanitize_text_field( wp_unslash( $_POST[ 'cb_menu_item_' . $key ][ $item_id ] ) );
		if ( '' === $value ) {
			delete_post_meta( $item_id, '_cb_menu_' . $key );
		} else {
			update_post_meta( $item_id, '_cb_menu_' . $key, $value );
		}
	}
}
add_action( 'wp_update_nav_menu_item', 'cb_global4_2027_menu_item_fields_save', 10, 2 );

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
