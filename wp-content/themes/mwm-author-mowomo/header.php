<?php
/**
 * Theme header.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<?php
$site_header_classes = 'site-header';

if ( is_front_page() ) {
	$site_header_classes .= ' site-header--home';
} else {
	$site_header_classes .= ' site-header--solid';
}

$menu_icon_file  = get_template_directory() . '/assets/images/icons/menu.php';
$close_icon_file = get_template_directory() . '/assets/images/icons/close.php';
?>
<header id="site-header" class="<?php echo esc_attr( $site_header_classes ); ?>" role="banner">
	<div class="site-header__inner mwm-max-1">
		<div class="site-branding">
			<?php
			$logo_light_url = get_theme_mod( 'vittarial_header_logo_light', '' );
			?>
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
				<?php if ( ! empty( $logo_light_url ) ) : ?>
					<a class="custom-logo-link custom-logo-link--light" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
						<img
							class="custom-logo custom-logo--light"
							src="<?php echo esc_url( $logo_light_url ); ?>"
							alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>"
							decoding="async"
							loading="eager"
						/>
					</a>
				<?php endif; ?>
			<?php else : ?>
				<a class="site-title" href="<?php echo esc_url( home_url( '/' ) ); ?>" title="<?php echo esc_attr( get_bloginfo( 'name', 'display' ) ); ?>">
					<?php bloginfo( 'name' ); ?>
				</a>
			<?php endif; ?>
		</div>

		<nav id="site-primary-navigation" class="site-navigation site-navigation--primary" aria-label="<?php esc_attr_e( 'Menú principal', 'mwm-author-mowomo' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'menu menu--primary',
					'fallback_cb'    => false,
					'menu_id'        => 'site-primary-menu',
					'depth'          => 3,
				)
			);
			?>
		</nav>

		<?php
		$cta_text = get_theme_mod( 'vittarial_header_cta_text', __( 'Reserva tu primera consulta', 'mwm-author-mowomo' ) );
		$cta_url  = get_theme_mod( 'vittarial_header_cta_url', home_url( '/' ) );
		if ( $cta_text && $cta_url ) :
			?>
		<a class="site-header__cta" href="<?php echo esc_url( $cta_url ); ?>">
			<?php echo esc_html( $cta_text ); ?>
		</a>
		<?php endif; ?>

		<button
			class="site-header__menu-toggle"
			type="button"
			aria-expanded="false"
			aria-controls="site-primary-navigation"
		>
			<span class="site-header__menu-toggle-icon site-header__menu-toggle-icon--menu" aria-hidden="true">
				<?php if ( file_exists( $menu_icon_file ) ) : ?>
					<?php include $menu_icon_file; ?>
				<?php endif; ?>
			</span>
			<span class="site-header__menu-toggle-icon site-header__menu-toggle-icon--close" aria-hidden="true">
				<?php if ( file_exists( $close_icon_file ) ) : ?>
					<?php include $close_icon_file; ?>
				<?php endif; ?>
			</span>
			<span class="screen-reader-text"><?php esc_html_e( 'Abrir menú principal', 'mwm-author-mowomo' ); ?></span>
		</button>

	</div>
</header>
