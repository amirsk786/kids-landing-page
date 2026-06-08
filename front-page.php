<?php
/**
 * Perfume storefront front page.
 *
 * @package Aromiq_Perfume
 */

get_header();
?>
<main id="primary">
	<section class="aromiq-hero" id="home">
		<div class="aromiq-hero-inner">
			<div class="aromiq-hero-copy">
				<p class="aromiq-eyebrow"><?php esc_html_e( 'Signature Scent', 'aromiq-perfume' ); ?></p>
				<h1 class="aromiq-title"><?php esc_html_e( 'Find Your Signature Scent with Aromiq', 'aromiq-perfume' ); ?></h1>
				<p class="aromiq-lede"><?php esc_html_e( 'Experience luxurious fragrances crafted to elevate your presence, define your mood, and leave a memorable trail everywhere you go.', 'aromiq-perfume' ); ?></p>
				<div class="aromiq-hero-actions">
					<a class="aromiq-button" href="<?php echo esc_url( aromiq_perfume_shop_url() ); ?>"><?php esc_html_e( 'Explore the Scent', 'aromiq-perfume' ); ?></a>
					<a class="aromiq-button aromiq-button--light" href="#collection"><?php esc_html_e( 'Discover Collection', 'aromiq-perfume' ); ?></a>
				</div>
				<div class="aromiq-hero-stats" aria-label="<?php esc_attr_e( 'Store highlights', 'aromiq-perfume' ); ?>">
					<div class="aromiq-stat"><strong>120+</strong><span><?php esc_html_e( 'Premium blends', 'aromiq-perfume' ); ?></span></div>
					<div class="aromiq-stat"><strong>4.9</strong><span><?php esc_html_e( 'Average rating', 'aromiq-perfume' ); ?></span></div>
					<div class="aromiq-stat"><strong>24h</strong><span><?php esc_html_e( 'Gift dispatch', 'aromiq-perfume' ); ?></span></div>
				</div>
			</div>
			<div class="aromiq-hero-art" aria-hidden="true">
				<div class="aromiq-bottle"></div>
				<div class="aromiq-floating-card">
					<h3><?php esc_html_e( 'Velvet Rose Perfume', 'aromiq-perfume' ); ?></h3>
					<p><?php esc_html_e( 'Luxury in every note with floral warmth, creamy musk, and soft amber.', 'aromiq-perfume' ); ?></p>
				</div>
			</div>
		</div>
	</section>

	<section class="aromiq-section aromiq-split" id="video">
		<div class="aromiq-video-card" aria-label="<?php esc_attr_e( 'Immersive fragrance video preview', 'aromiq-perfume' ); ?>">
			<span class="aromiq-play" aria-hidden="true">▶</span>
		</div>
		<div>
			<p class="aromiq-eyebrow"><?php esc_html_e( 'Immersive Video', 'aromiq-perfume' ); ?></p>
			<h2 class="aromiq-section-title"><?php esc_html_e( 'Fragrances Through Video', 'aromiq-perfume' ); ?></h2>
			<p class="aromiq-lede"><?php esc_html_e( 'Bring your perfume ritual to life with a cinematic hero area, smooth product storytelling, and WooCommerce-ready shopping paths.', 'aromiq-perfume' ); ?></p>
			<div class="aromiq-feature-list">
				<div class="aromiq-feature-item"><span>01</span><div><h3><?php esc_html_e( 'Premium Notes', 'aromiq-perfume' ); ?></h3><p><?php esc_html_e( 'Highlight floral, woody, spicy, and aromatic fragrance families.', 'aromiq-perfume' ); ?></p></div></div>
				<div class="aromiq-feature-item"><span>02</span><div><h3><?php esc_html_e( 'Shop-Ready Layouts', 'aromiq-perfume' ); ?></h3><p><?php esc_html_e( 'Product grids automatically use WooCommerce products when available.', 'aromiq-perfume' ); ?></p></div></div>
			</div>
		</div>
	</section>

	<section class="aromiq-section" id="shop">
		<p class="aromiq-eyebrow"><?php esc_html_e( 'Premium Fragrances', 'aromiq-perfume' ); ?></p>
		<h2 class="aromiq-section-title"><?php esc_html_e( 'Explore Our Signature Fragrances', 'aromiq-perfume' ); ?></h2>
		<p class="aromiq-lede"><?php esc_html_e( 'A refreshing and graceful selection designed to brighten everyday moments and create subtle, memorable impressions.', 'aromiq-perfume' ); ?></p>
		<?php aromiq_perfume_product_grid( 4 ); ?>
	</section>

	<section class="aromiq-band" id="collection">
		<div class="aromiq-section">
			<p class="aromiq-eyebrow"><?php esc_html_e( 'Our Collection', 'aromiq-perfume' ); ?></p>
			<h2 class="aromiq-section-title"><?php esc_html_e( 'Fragrances for Every Style', 'aromiq-perfume' ); ?></h2>
			<div class="aromiq-collection-grid">
				<article class="aromiq-collection-card" id="for-him" style="--card-gradient: linear-gradient(135deg, #8d6a57, #2a1a16);"><h3><?php esc_html_e( 'For Him', 'aromiq-perfume' ); ?></h3><p><?php esc_html_e( 'Bold scents for the modern man.', 'aromiq-perfume' ); ?></p><a class="aromiq-button aromiq-button--light" href="<?php echo esc_url( aromiq_perfume_shop_url() ); ?>"><?php esc_html_e( 'Shop Men', 'aromiq-perfume' ); ?></a></article>
				<article class="aromiq-collection-card" id="for-her" style="--card-gradient: linear-gradient(135deg, #f1b9ad, #813b4b);"><h3><?php esc_html_e( 'For Her', 'aromiq-perfume' ); ?></h3><p><?php esc_html_e( 'Elegant fragrances for every woman.', 'aromiq-perfume' ); ?></p><a class="aromiq-button aromiq-button--light" href="<?php echo esc_url( aromiq_perfume_shop_url() ); ?>"><?php esc_html_e( 'Shop Women', 'aromiq-perfume' ); ?></a></article>
				<article class="aromiq-collection-card" style="--card-gradient: linear-gradient(135deg, #d8b66e, #596048);"><h3><?php esc_html_e( 'Giftsets', 'aromiq-perfume' ); ?></h3><p><?php esc_html_e( 'Curated boxes for unforgettable occasions.', 'aromiq-perfume' ); ?></p><a class="aromiq-button aromiq-button--light" href="<?php echo esc_url( aromiq_perfume_shop_url() ); ?>"><?php esc_html_e( 'Shop Gifts', 'aromiq-perfume' ); ?></a></article>
			</div>
		</div>
	</section>

	<section class="aromiq-section">
		<p class="aromiq-eyebrow"><?php esc_html_e( 'Favorite Fragrances', 'aromiq-perfume' ); ?></p>
		<h2 class="aromiq-section-title"><?php esc_html_e( 'Refined Scents for Every Moment', 'aromiq-perfume' ); ?></h2>
		<div class="aromiq-tabs" aria-label="<?php esc_attr_e( 'Product categories', 'aromiq-perfume' ); ?>">
			<span class="aromiq-tab"><?php esc_html_e( 'Best Seller', 'aromiq-perfume' ); ?></span>
			<span class="aromiq-tab"><?php esc_html_e( 'Floral', 'aromiq-perfume' ); ?></span>
			<span class="aromiq-tab"><?php esc_html_e( 'New Arrivals', 'aromiq-perfume' ); ?></span>
			<span class="aromiq-tab"><?php esc_html_e( 'On Sale', 'aromiq-perfume' ); ?></span>
		</div>
		<?php aromiq_perfume_product_grid( 8 ); ?>
	</section>

	<section class="aromiq-section" id="testimonials">
		<p class="aromiq-eyebrow"><?php esc_html_e( 'Testimonials', 'aromiq-perfume' ); ?></p>
		<h2 class="aromiq-section-title"><?php esc_html_e( 'Customers Are Saying', 'aromiq-perfume' ); ?></h2>
		<div class="aromiq-testimonial-grid">
			<article class="aromiq-testimonial"><div class="aromiq-stars">★★★★★</div><blockquote><?php esc_html_e( 'The bottle looked gorgeous on my vanity and the scent lasted all evening without feeling heavy.', 'aromiq-perfume' ); ?></blockquote><cite><?php esc_html_e( '— Maria Clarke', 'aromiq-perfume' ); ?></cite></article>
			<article class="aromiq-testimonial"><div class="aromiq-stars">★★★★★</div><blockquote><?php esc_html_e( 'A polished shopping experience with elegant product sections and a premium boutique feel.', 'aromiq-perfume' ); ?></blockquote><cite><?php esc_html_e( '— Elysse Hopes', 'aromiq-perfume' ); ?></cite></article>
		</div>
	</section>

	<section class="aromiq-section" id="gallery">
		<p class="aromiq-eyebrow"><?php esc_html_e( 'Gallery', 'aromiq-perfume' ); ?></p>
		<h2 class="aromiq-section-title"><?php esc_html_e( 'A Glimpse Into Our Fragrance World', 'aromiq-perfume' ); ?></h2>
		<div class="aromiq-gallery-grid" aria-hidden="true">
			<?php for ( $i = 1; $i <= 6; $i++ ) : ?>
				<div class="aromiq-gallery-tile" style="--tile-gradient: linear-gradient(135deg, hsl(<?php echo esc_attr( 12 + $i * 15 ); ?> 54% 84%), hsl(<?php echo esc_attr( 345 + $i * 8 ); ?> 32% 38%));"></div>
			<?php endfor; ?>
		</div>
	</section>
</main>
<?php
get_footer();
