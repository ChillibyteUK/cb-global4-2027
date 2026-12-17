<?php
/**
 * Header template. The landing-page variant (logo + phone only) is chosen by
 * the 'landing' page template/CPT; see cb_global4_2027_is_landing().
 *
 * @package cb-global4-2027
 */

$cb_landing = function_exists( 'cb_global4_2027_is_landing' ) && cb_global4_2027_is_landing();
$cb_phone   = cb_global4_2027_get_setting( 'phone' );
$cb_cta     = cb_global4_2027_get_setting( 'header_cta_label' );
$cb_cta_url = cb_global4_2027_get_setting( 'header_cta_url' );
$cb_logo    = cb_global4_2027_brand_file( 'img/logo-light.svg' );
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<script>document.documentElement.classList.add('js');</script>
<a class="skip-link" href="#main">Skip to content</a>
<?php wp_body_open(); ?>

<header id="masthead"<?php echo $cb_landing ? ' class="header--landing"' : ''; ?>>
	<nav class="navbar container" aria-label="Primary navigation">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="navbar-brand" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?> home">
			<?php if ( file_exists( $cb_logo ) ) : ?>
				<img src="<?php echo esc_url( cb_global4_2027_brand_file( 'img/logo-light.svg', true ) ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" width="150" height="27">
			<?php else : ?>
				<?php bloginfo( 'name' ); ?>
			<?php endif; ?>
		</a>

		<?php if ( ! $cb_landing ) : ?>
		<button class="navbar-toggler" type="button" aria-expanded="false" aria-controls="primary-menu" aria-label="Toggle navigation">
			<svg width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
				<path d="M2 5h16M2 10h16M2 15h16" />
			</svg>
		</button>

		<div class="navbar-collapse" id="primary-menu">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'menu_class'     => 'navbar-nav',
					'container'      => false,
					'fallback_cb'    => false,
					'walker'         => new CB_Global_4_Companies_2027_Nav_Walker(),
				)
			);
			?>
		</div>
		<?php endif; ?>

		<?php if ( $cb_phone || ( $cb_cta && $cb_cta_url && ! $cb_landing ) ) : ?>
		<div class="header-cta">
			<?php if ( $cb_phone ) : ?>
				<a class="header-phone" href="tel:<?php echo esc_attr( parse_phone( $cb_phone ) ); ?>"><?php echo esc_html( $cb_phone ); ?></a>
			<?php endif; ?>
			<?php if ( $cb_cta && $cb_cta_url && ! $cb_landing ) : ?>
				<a class="btn btn-ghost-light btn-sm" href="<?php echo esc_url( $cb_cta_url ); ?>"><?php echo esc_html( $cb_cta ); ?></a>
			<?php endif; ?>
		</div>
		<?php endif; ?>
	</nav>
</header>

<main id="main">
