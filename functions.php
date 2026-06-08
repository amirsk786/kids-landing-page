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
 * Return curated demo products for stores that have not installed WooCommerce yet.
 *
 * @return array<int, array<string, string|bool>>
 */
function aromiq_perfume_demo_product_data() {
	return array(
		array( 'name' => __( 'Malesuad', 'aromiq-perfume' ), 'price' => '$199.00', 'note' => __( 'Velvet rose and clean musk', 'aromiq-perfume' ), 'sale' => false ),
		array( 'name' => __( 'Rhoncus', 'aromiq-perfume' ), 'price' => '$89.00', 'note' => __( 'Amber spice for evenings', 'aromiq-perfume' ), 'sale' => true ),
		array( 'name' => __( 'Porttitor', 'aromiq-perfume' ), 'price' => '$220.00', 'note' => __( 'Citrus, jasmine, and cedar', 'aromiq-perfume' ), 'sale' => false ),
		array( 'name' => __( 'Integer', 'aromiq-perfume' ), 'price' => '$178.00', 'note' => __( 'Sandalwood and soft leather', 'aromiq-perfume' ), 'sale' => false ),
		array( 'name' => __( 'Laciniest', 'aromiq-perfume' ), 'price' => '$203.00', 'note' => __( 'Powdery iris and tonka bean', 'aromiq-perfume' ), 'sale' => false ),
		array( 'name' => __( 'Praesent', 'aromiq-perfume' ), 'price' => '$140.00', 'note' => __( 'Fresh aquatic mineral notes', 'aromiq-perfume' ), 'sale' => true ),
		array( 'name' => __( 'Yefficitur', 'aromiq-perfume' ), 'price' => '$99.00', 'note' => __( 'Pear, peony, and white woods', 'aromiq-perfume' ), 'sale' => false ),
		array( 'name' => __( 'Tagittis', 'aromiq-perfume' ), 'price' => '$204.00', 'note' => __( 'Smoky oud and golden resin', 'aromiq-perfume' ), 'sale' => false ),
	);
}

/**
 * Render demo product cards when WooCommerce products are not available.
 *
 * @param int    $limit Number of products to display.
 * @param string $layout Card layout modifier.
 * @return void
 */
function aromiq_perfume_demo_products( $limit = 4, $layout = 'default' ) {
	$products = array_slice( aromiq_perfume_demo_product_data(), 0, absint( $limit ) );
	$index    = 0;

	foreach ( $products as $product ) :
		$index++;
		?>
		<article class="aromiq-product-card aromiq-product-card--<?php echo esc_attr( $layout ); ?>">
			<?php if ( $product['sale'] ) : ?>
				<span class="aromiq-sale-badge"><?php esc_html_e( 'Sale', 'aromiq-perfume' ); ?></span>
			<?php endif; ?>
			<div class="aromiq-product-visual aromiq-product-visual--<?php echo esc_attr( $index ); ?>" aria-hidden="true"></div>
			<div class="aromiq-product-actions" aria-hidden="true"><span><?php esc_html_e( 'Quick View', 'aromiq-perfume' ); ?></span><span><?php esc_html_e( 'Wishlist', 'aromiq-perfume' ); ?></span></div>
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
 * @param int    $limit Number of products to display.
 * @param string $layout Card layout modifier.
 * @return void
 */
function aromiq_perfume_product_grid( $limit = 4, $layout = 'default' ) {
	$limit = absint( $limit );

	if ( class_exists( 'WooCommerce' ) && shortcode_exists( 'products' ) ) {
		echo '<div class="aromiq-woocommerce-grid aromiq-woocommerce-grid--' . esc_attr( $layout ) . '">';
		echo do_shortcode( '[products limit="' . $limit . '" columns="4" orderby="date" order="DESC"]' );
		echo '</div>';
		return;
	}

	echo '<div class="aromiq-product-grid aromiq-product-grid--' . esc_attr( $layout ) . '">';
	aromiq_perfume_demo_products( $limit, $layout );
	echo '</div>';
}
