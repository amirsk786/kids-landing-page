<?php
/**
 * Theme header.
 *
 * @package Aromiq_Perfume
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'aromiq-perfume' ); ?></a>
<header class="aromiq-site-header">
	<div class="aromiq-header-inner">
		<a class="aromiq-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<span class="aromiq-brand-mark" aria-hidden="true">A</span>
				<span><?php bloginfo( 'name' ); ?></span>
			<?php endif; ?>
		</a>

		<nav class="aromiq-nav" data-aromiq-nav aria-label="<?php esc_attr_e( 'Primary menu', 'aromiq-perfume' ); ?>">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu( array(
					'theme_location' => 'primary',
					'container'      => false,
					'items_wrap'     => '<ul class="aromiq-menu">%3$s</ul>',
					'depth'          => 3,
				) );
			} else {
				?>
				<a href="#home"><?php esc_html_e( 'Home', 'aromiq-perfume' ); ?></a>
				<a href="#shop"><?php esc_html_e( 'Category', 'aromiq-perfume' ); ?></a>
				<a href="<?php echo esc_url( aromiq_perfume_shop_url() ); ?>"><?php esc_html_e( 'Shop', 'aromiq-perfume' ); ?></a>
				<a href="#video"><?php esc_html_e( 'Elements', 'aromiq-perfume' ); ?></a>
				<a href="#collection"><?php esc_html_e( 'Fragrance', 'aromiq-perfume' ); ?></a>
				<a href="#contact"><?php esc_html_e( 'Pages', 'aromiq-perfume' ); ?></a>
				<?php
			}
			?>
		</nav>

		<div class="aromiq-actions">
			<a class="aromiq-icon-button" href="<?php echo esc_url( function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/cart/' ) ); ?>" aria-label="<?php esc_attr_e( 'Cart', 'aromiq-perfume' ); ?>">🛒</a>
			<a class="aromiq-button" href="<?php echo esc_url( aromiq_perfume_shop_url() ); ?>"><?php esc_html_e( 'Shop Now', 'aromiq-perfume' ); ?></a>
			<button class="aromiq-menu-toggle" type="button" data-aromiq-menu-toggle aria-expanded="false" aria-label="<?php esc_attr_e( 'Toggle menu', 'aromiq-perfume' ); ?>">☰</button>
		</div>
	</div>
</header>
