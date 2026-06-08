<?php
/**
 * Aromiq Perfume Landing theme functions.
 *
 * @package Aromiq_Perfume
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'aromiq_perfume_setup' ) ) {
	/**
	 * Register theme supports and menus.
	 */
	function aromiq_perfume_setup() {
		load_theme_textdomain( 'aromiq-perfume', get_template_directory() . '/languages' );

		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'custom-logo', array(
			'height'      => 90,
			'width'       => 220,
			'flex-height' => true,
			'flex-width'  => true,
		) );
		add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
		add_theme_support( 'woocommerce' );
		add_theme_support( 'wc-product-gallery-zoom' );
		add_theme_support( 'wc-product-gallery-lightbox' );
		add_theme_support( 'wc-product-gallery-slider' );

		register_nav_menus( array(
			'primary' => __( 'Primary Menu', 'aromiq-perfume' ),
			'footer'  => __( 'Footer Menu', 'aromiq-perfume' ),
		) );
	}
}
add_action( 'after_setup_theme', 'aromiq_perfume_setup' );

/**
 * Enqueue theme assets.
 */
function aromiq_perfume_scripts() {
	wp_enqueue_style(
		'aromiq-perfume-fonts',
		'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Inter:wght@400;600;700;800;900&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'aromiq-perfume-style', get_stylesheet_uri(), array( 'aromiq-perfume-fonts' ), wp_get_theme()->get( 'Version' ) );
	wp_enqueue_script( 'aromiq-perfume-navigation', get_template_directory_uri() . '/assets/js/navigation.js', array(), wp_get_theme()->get( 'Version' ), true );
}
add_action( 'wp_enqueue_scripts', 'aromiq_perfume_scripts' );

/**
 * Return a shop URL that gracefully falls back when WooCommerce is inactive.
 *
 * @return string
 */
function aromiq_perfume_shop_url() {
	if ( function_exists( 'wc_get_page_permalink' ) ) {
		return wc_get_page_permalink( 'shop' );
	}

	return home_url( '/shop/' );
}

/**
 * Render demo product cards when WooCommerce products are not available.
 *
 * @return void
 */
function aromiq_perfume_demo_products() {
	$products = array(
		array( 'name' => __( 'Velvet Rose', 'aromiq-perfume' ), 'price' => '$199.00', 'note' => __( 'Soft floral signature', 'aromiq-perfume' ), 'sale' => false ),
		array( 'name' => __( 'Amber Noir', 'aromiq-perfume' ), 'price' => '$89.00', 'note' => __( 'Warm evening blend', 'aromiq-perfume' ), 'sale' => true ),
		array( 'name' => __( 'Citrus Aura', 'aromiq-perfume' ), 'price' => '$220.00', 'note' => __( 'Bright daily freshness', 'aromiq-perfume' ), 'sale' => false ),
		array( 'name' => __( 'Sandal Mist', 'aromiq-perfume' ), 'price' => '$178.00', 'note' => __( 'Smooth woody trail', 'aromiq-perfume' ), 'sale' => false ),
	);

	foreach ( $products as $product ) :
		?>
		<article class="aromiq-product-card">
			<?php if ( $product['sale'] ) : ?>
				<span class="aromiq-sale-badge"><?php esc_html_e( 'Sale', 'aromiq-perfume' ); ?></span>
			<?php endif; ?>
			<div class="aromiq-product-visual" aria-hidden="true"></div>
			<h3><?php echo esc_html( $product['name'] ); ?></h3>
			<p><?php echo esc_html( $product['note'] ); ?></p>
			<strong class="aromiq-price"><?php echo esc_html( $product['price'] ); ?></strong>
			<a class="aromiq-mini-button" href="<?php echo esc_url( aromiq_perfume_shop_url() ); ?>"><?php esc_html_e( 'Add to cart', 'aromiq-perfume' ); ?></a>
		</article>
		<?php
	endforeach;
}

/**
 * Render WooCommerce products when present, otherwise show curated demo products.
 *
 * @param int $limit Number of products to display.
 * @return void
 */
function aromiq_perfume_product_grid( $limit = 4 ) {
	if ( class_exists( 'WooCommerce' ) && shortcode_exists( 'products' ) ) {
		echo do_shortcode( '[products limit="' . absint( $limit ) . '" columns="4" orderby="date" order="DESC"]' );
		return;
	}

	echo '<div class="aromiq-product-grid">';
	aromiq_perfume_demo_products();
	echo '</div>';
}
