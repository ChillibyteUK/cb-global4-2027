<?php
/**
 * Footer template: full (five columns) or landing (minimal) variant.
 *
 * @package cb-global4-2027
 */

$cb_landing = function_exists( 'cb_global4_2027_is_landing' ) && cb_global4_2027_is_landing();
$cb_phone   = cb_global4_2027_get_setting( 'phone' );
$cb_logo    = cb_global4_2027_brand_file( 'img/logo-light.svg' );
$cb_reg     = cb_global4_2027_get_setting( 'company_number' );
?>
</main>

<footer id="footer">
	<div class="container">
		<?php if ( ! $cb_landing ) : ?>
		<div class="footer-grid">
			<div class="footer-brand">
				<?php if ( file_exists( $cb_logo ) ) : ?>
					<img src="<?php echo esc_url( cb_global4_2027_brand_file( 'img/logo-light.svg', true ) ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" width="132" height="24">
				<?php endif; ?>
				<?php if ( cb_global4_2027_get_setting( 'footer_blurb' ) ) : ?>
					<p><?php echo esc_html( cb_global4_2027_get_setting( 'footer_blurb' ) ); ?></p>
				<?php endif; ?>
				<?php if ( cb_global4_2027_get_setting( 'address' ) ) : ?>
					<p><?php echo nl2br( esc_html( cb_global4_2027_get_setting( 'address' ) ) ); ?></p>
				<?php endif; ?>
				<?php if ( $cb_phone ) : ?>
					<p><a class="footer-phone" href="tel:<?php echo esc_attr( parse_phone( $cb_phone ) ); ?>"><?php echo esc_html( $cb_phone ); ?></a></p>
				<?php endif; ?>
			</div>
			<?php
			for ( $i = 1; $i <= 4; $i++ ) {
				$loc = 'footer-' . $i;
				if ( ! has_nav_menu( $loc ) ) {
					continue;
				}
				$menus = get_nav_menu_locations();
				$menu  = wp_get_nav_menu_object( $menus[ $loc ] );
				echo '<nav class="footer-col" aria-label="' . esc_attr( $menu->name ) . '"><p class="footer-heading">' . esc_html( $menu->name ) . '</p>';
				wp_nav_menu(
					array(
						'theme_location' => $loc,
						'menu_class'     => 'footer-menu',
						'container'      => false,
						'depth'          => 1,
					)
				);
				echo '</nav>';
			}
			?>
		</div>
		<?php endif; ?>
		<div class="footer-bottom">
			<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( get_bloginfo( 'name' ) ); ?><?php echo $cb_reg ? '. ' . esc_html( $cb_reg ) : ''; ?></p>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer',
					'menu_class'     => 'footer-legal',
					'container'      => false,
					'fallback_cb'    => false,
					'depth'          => 1,
				)
			);
			?>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
