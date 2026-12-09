<?php
/**
 * Site header: <head>, skip link, navbar. Styles: src/scss/layout/_header.scss.
 *
 * @package Boilerplate
 */

use Boilerplate\Nav\NavWalker;

defined( 'ABSPATH' ) || exit;
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="visually-hidden-focusable skip-link" href="#main"><?php esc_html_e( 'Sari la conținut', 'boilerplate' ); ?></a>

<header class="site-header">
	<nav class="navbar navbar-expand-lg" aria-label="<?php esc_attr_e( 'Navigare principală', 'boilerplate' ); ?>" data-module="nav">
		<div class="container">
			<a class="navbar-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
				<?php
				$logo_id = (int) get_theme_mod( 'custom_logo' );
				if ( $logo_id ) {
					echo wp_get_attachment_image( $logo_id, 'full', false, array( 'class' => 'site-logo', 'alt' => get_bloginfo( 'name' ), 'loading' => 'eager' ) );
				} else {
					bloginfo( 'name' );
				}
				?>
			</a>

			<button class="navbar-toggler" type="button" aria-controls="primary-menu" aria-expanded="false" aria-label="<?php esc_attr_e( 'Deschide meniul', 'boilerplate' ); ?>">
				<span class="navbar-toggler-icon"></span>
			</button>

			<div class="collapse navbar-collapse" id="primary-menu">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'navbar-nav ms-auto',
						'depth'          => 2,
						'fallback_cb'    => false,
						'walker'         => new NavWalker(),
					)
				);
				?>
			</div>
		</div>
	</nav>
</header>

<main id="main" class="site-main">
