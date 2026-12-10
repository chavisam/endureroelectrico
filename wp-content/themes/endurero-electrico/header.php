<?php
/**
 * The header.
 *
 * @package Endurero_Electrico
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
<a class="skip-link" href="#contenido"><?php esc_html_e( 'Saltar al contenido', 'endurero-electrico' ); ?></a>
<div class="roadbook-progress" aria-hidden="true"><span class="roadbook-progress__bar"></span></div>
<header class="site-header">
	<div class="site-header__inner">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'Endurero Eléctrico, inicio', 'endurero-electrico' ); ?>">
			<img class="brand__logo" src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/logo-endurero-electrico-111.png' ); ?>" alt="" width="650" height="250">
		</a>
		<nav class="site-nav" aria-label="<?php esc_attr_e( 'Navegación principal', 'endurero-electrico' ); ?>">
			<button class="site-nav__toggle" type="button" aria-expanded="false" aria-controls="primary-menu">
				<span class="site-nav__toggle-icon" aria-hidden="true"></span>
				<span class="site-nav__toggle-label"><?php esc_html_e( 'Abrir menú', 'endurero-electrico' ); ?></span>
			</button>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_id'        => 'primary-menu',
					'menu_class'     => 'site-nav__list',
					'fallback_cb'    => 'ee_fallback_menu',
					'depth'          => 1,
				)
			);
			?>
		</nav>
	</div>
</header>
