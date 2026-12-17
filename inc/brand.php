<?php
/**
 * Brand switch.
 *
 * One codebase serves several brands that differ only in colours, typeface
 * and imagery. Choose the brand with a constant in wp-config.php:
 *
 *     define( 'CB_BRAND', 'global4' );   // default if not defined
 *
 * Each brand lives in brands/<brand>/: brand.css (overrides the semantic
 * tokens from src/css/tokens.css and declares its @font-face), fonts/, and a
 * generated theme.json (colour palette for the block editor).
 *
 * @package cb-global4-2027
 */

defined( 'ABSPATH' ) || exit;

/**
 * Active brand slug. Falls back to the default if the folder doesn't exist.
 *
 * @return string
 */
function cb_global4_2027_brand() {
	static $brand = null;
	if ( null === $brand ) {
		$brand = defined( 'CB_BRAND' ) ? sanitize_key( CB_BRAND ) : 'global4';
		if ( ! is_dir( get_template_directory() . '/brands/' . $brand ) ) {
			$brand = 'global4';
		}
	}
	return $brand;
}

/**
 * Path/URL helper for a file inside the active brand's folder.
 *
 * @param string $file Relative path, e.g. 'img/logo.svg'.
 * @param bool   $url  True for a URL, false for a filesystem path.
 * @return string
 */
function cb_global4_2027_brand_file( $file, $url = false ) {
	$rel = '/brands/' . cb_global4_2027_brand() . '/' . ltrim( $file, '/' );
	return $url ? get_template_directory_uri() . $rel : get_template_directory() . $rel;
}

/**
 * Brand stylesheet — front end and block editor.
 *
 * @return void
 */
function cb_global4_2027_enqueue_brand_css() {
	$abs = cb_global4_2027_brand_file( 'brand.css' );
	if ( file_exists( $abs ) ) {
		wp_enqueue_style( 'cb-global4-2027-brand', cb_global4_2027_brand_file( 'brand.css', true ), array( 'cb-global4-2027-theme' ), filemtime( $abs ) );
	}
}
add_action( 'wp_enqueue_scripts', 'cb_global4_2027_enqueue_brand_css', 20 );

/**
 * Same stylesheet inside the editor iframe.
 *
 * @param array $settings Editor settings.
 * @return array
 */
function cb_global4_2027_brand_editor_styles( $settings ) {
	$abs = cb_global4_2027_brand_file( 'brand.css' );
	if ( file_exists( $abs ) ) {
		$settings['styles'][] = array( 'css' => str_replace( 'url("fonts/', 'url("' . cb_global4_2027_brand_file( 'fonts/', true ), file_get_contents( $abs ) ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	}
	return $settings;
}
add_filter( 'block_editor_settings_all', 'cb_global4_2027_brand_editor_styles' );

/**
 * Preload the active brand's fonts.
 *
 * @return void
 */
function cb_global4_2027_preload_brand_fonts() {
	foreach ( glob( cb_global4_2027_brand_file( 'fonts' ) . '/*.woff2' ) as $font_path ) {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( cb_global4_2027_brand_file( 'fonts/' . basename( $font_path ), true ) )
		);
	}
}
add_action( 'wp_head', 'cb_global4_2027_preload_brand_fonts', 1 );

/**
 * Layer the active brand's generated theme.json palette over the base one.
 *
 * @param WP_Theme_JSON_Data $data Theme JSON data.
 * @return WP_Theme_JSON_Data
 */
function cb_global4_2027_brand_theme_json( $data ) {
	$file = cb_global4_2027_brand_file( 'theme.json' );
	if ( ! file_exists( $file ) ) {
		return $data;
	}
	$brand = json_decode( file_get_contents( $file ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	return is_array( $brand ) ? $data->update_with( $brand ) : $data;
}
add_filter( 'wp_theme_json_data_theme', 'cb_global4_2027_brand_theme_json' );
