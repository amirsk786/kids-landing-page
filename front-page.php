<?php
/**
 * Perfume Mania inspired storefront front page.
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
				<p class="aromiq-lede"><?php esc_html_e( 'Experience a world of luxurious fragrances crafted to elevate your presence and define your signature scent.', 'aromiq-perfume' ); ?></p>
				<a class="aromiq-button" href="<?php echo esc_url( aromiq_perfume_shop_url() ); ?>"><?php esc_html_e( 'Explore the Scent', 'aromiq-perfume' ); ?></a>
			</div>

			<div class="aromiq-hero-stage" aria-hidden="true">
				<span class="aromiq-orbit aromiq-orbit--one"></span>
				<span class="aromiq-orbit aromiq-orbit--two"></span>
				<div class="aromiq-bottle aromiq-bottle--hero"></div>
				<div class="aromiq-floating-card">
					<div class="aromiq-floating-thumb"></div>
					<div>
						<h3><?php esc_html_e( 'Velvet Rose Perfume', 'aromiq-perfume' ); ?></h3>
						<p><?php esc_html_e( 'Luxury in every note.', 'aromiq-perfume' ); ?></p>
					</div>
				</div>
			</div>
		</div>
	</section>

	<section class="aromiq-category-strip" aria-label="<?php esc_attr_e( 'Fragrance categories', 'aromiq-perfume' ); ?>">
		<?php
		$categories = array(
			array( 'label' => __( 'Women', 'aromiq-perfume' ), 'links' => __( 'Perfumes · Deo & Sprays · Body Mist', 'aromiq-perfume' ) ),
			array( 'label' => __( 'Men', 'aromiq-perfume' ), 'links' => __( 'Body Mist · Roll On · Perfumes', 'aromiq-perfume' ) ),
			array( 'label' => __( 'Giftsets', 'aromiq-perfume' ), 'links' => __( 'For Him · For Her · Combo’s', 'aromiq-perfume' ) ),
			array( 'label' => __( 'Unisex', 'aromiq-perfume' ), 'links' => __( 'Perfumes · Deo & Sprays · Combo’s', 'aromiq-perfume' ) ),
		);
		foreach ( $categories as $index => $category ) :
			?>
			<a class="aromiq-category-card" href="<?php echo esc_url( aromiq_perfume_shop_url() ); ?>">
				<span class="aromiq-category-icon aromiq-category-icon--<?php echo esc_attr( $index + 1 ); ?>" aria-hidden="true"></span>
				<strong><?php echo esc_html( $category['label'] ); ?></strong>
				<small><?php echo esc_html( $category['links'] ); ?></small>
			</a>
			<?php
		endforeach;
		?>
	</section>

	<section class="aromiq-video-showcase" id="video">
		<div class="aromiq-video-frame" aria-label="<?php esc_attr_e( 'Immersive fragrance video preview', 'aromiq-perfume' ); ?>">
			<span class="aromiq-play" aria-hidden="true">▶</span>
		</div>
		<div class="aromiq-video-products">
			<p class="aromiq-eyebrow"><?php esc_html_e( 'Immersive Video', 'aromiq-perfume' ); ?></p>
			<h2 class="aromiq-section-title"><?php esc_html_e( 'Fragrances Through Video', 'aromiq-perfume' ); ?></h2>
			<?php aromiq_perfume_product_grid( 4, 'compact' ); ?>
		</div>
	</section>

	<section class="aromiq-section aromiq-note-section" id="shop">
		<p class="aromiq-eyebrow"><?php esc_html_e( 'Premium Fragrances', 'aromiq-perfume' ); ?></p>
		<h2 class="aromiq-section-title"><?php esc_html_e( 'Explore Our Signature Fragrances', 'aromiq-perfume' ); ?></h2>
		<div class="aromiq-note-grid">
			<article><span>01</span><h3><?php esc_html_e( 'Fresh Floral', 'aromiq-perfume' ); ?></h3><p><?php esc_html_e( 'A refreshing and graceful fragrance with soft floral notes, designed to brighten everyday moments.', 'aromiq-perfume' ); ?></p></article>
			<article><span>02</span><h3><?php esc_html_e( 'Warm Amber', 'aromiq-perfume' ); ?></h3><p><?php esc_html_e( 'A smooth and elegant blend with warm undertones for a subtle yet memorable impression.', 'aromiq-perfume' ); ?></p></article>
			<article><span>03</span><h3><?php esc_html_e( 'Modern Woods', 'aromiq-perfume' ); ?></h3><p><?php esc_html_e( 'A bold and sophisticated scent crafted for modern elegance and lasting confidence.', 'aromiq-perfume' ); ?></p></article>
		</div>
	</section>

	<section class="aromiq-gender-section" id="for-him">
		<div class="aromiq-editorial-card aromiq-editorial-card--him">
			<div class="aromiq-bottle aromiq-bottle--editorial"></div>
			<p><?php esc_html_e( 'For Him', 'aromiq-perfume' ); ?></p>
		</div>
		<div class="aromiq-gender-content">
			<p class="aromiq-eyebrow"><?php esc_html_e( 'For Him', 'aromiq-perfume' ); ?></p>
			<h2 class="aromiq-section-title"><?php esc_html_e( 'Bold Scents for the Modern Man', 'aromiq-perfume' ); ?></h2>
			<div class="aromiq-tabs"><span class="aromiq-tab"><?php esc_html_e( 'Best Seller', 'aromiq-perfume' ); ?></span><span class="aromiq-tab"><?php esc_html_e( 'On Sale', 'aromiq-perfume' ); ?></span></div>
			<?php aromiq_perfume_product_grid( 4, 'mini' ); ?>
		</div>
	</section>

	<section class="aromiq-gender-section aromiq-gender-section--reverse" id="for-her">
		<div class="aromiq-editorial-card aromiq-editorial-card--her">
			<div class="aromiq-bottle aromiq-bottle--editorial"></div>
			<p><?php esc_html_e( 'For Her', 'aromiq-perfume' ); ?></p>
		</div>
		<div class="aromiq-gender-content">
			<p class="aromiq-eyebrow"><?php esc_html_e( 'For Her', 'aromiq-perfume' ); ?></p>
			<h2 class="aromiq-section-title"><?php esc_html_e( 'Elegant Fragrances for Every Woman', 'aromiq-perfume' ); ?></h2>
			<div class="aromiq-tabs"><span class="aromiq-tab"><?php esc_html_e( 'Best Seller', 'aromiq-perfume' ); ?></span><span class="aromiq-tab"><?php esc_html_e( 'On Sale', 'aromiq-perfume' ); ?></span></div>
			<?php aromiq_perfume_product_grid( 5, 'mini' ); ?>
		</div>
	</section>

	<section class="aromiq-image-ribbon" aria-hidden="true">
		<?php for ( $i = 1; $i <= 8; $i++ ) : ?>
			<span class="aromiq-ribbon-tile aromiq-ribbon-tile--<?php echo esc_attr( $i ); ?>"></span>
		<?php endfor; ?>
	</section>

	<section class="aromiq-band" id="collection">
		<div class="aromiq-section">
			<p class="aromiq-eyebrow"><?php esc_html_e( 'Our Collection', 'aromiq-perfume' ); ?></p>
			<h2 class="aromiq-section-title"><?php esc_html_e( 'Fragrances for Every Style', 'aromiq-perfume' ); ?></h2>
			<div class="aromiq-tabs aromiq-tabs--center"><span class="aromiq-tab"><?php esc_html_e( 'Best Seller', 'aromiq-perfume' ); ?></span><span class="aromiq-tab"><?php esc_html_e( 'Floral', 'aromiq-perfume' ); ?></span><span class="aromiq-tab"><?php esc_html_e( 'New Arrivals', 'aromiq-perfume' ); ?></span><span class="aromiq-tab"><?php esc_html_e( 'On Sale', 'aromiq-perfume' ); ?></span></div>
			<?php aromiq_perfume_product_grid( 8, 'shop' ); ?>
		</div>
	</section>

	<section class="aromiq-favorites">
		<div class="aromiq-favorite-copy">
			<p class="aromiq-eyebrow"><?php esc_html_e( 'Favorite Fragrances', 'aromiq-perfume' ); ?></p>
			<h2 class="aromiq-section-title"><?php esc_html_e( 'Refined Scents for Every Moment', 'aromiq-perfume' ); ?></h2>
			<a class="aromiq-button" href="<?php echo esc_url( aromiq_perfume_shop_url() ); ?>"><?php esc_html_e( 'Discover Collection', 'aromiq-perfume' ); ?></a>
		</div>
		<div class="aromiq-favorite-list">
			<?php
			$favorites = array(
				__( 'A light and refreshing fragrance with clean notes for everyday confidence.', 'aromiq-perfume' ),
				__( 'A deep and intense scent crafted for the night with richness and elegance.', 'aromiq-perfume' ),
				__( 'A smooth and refined aroma with subtle warmth and sophistication.', 'aromiq-perfume' ),
				__( 'A bold and energetic fragrance with rich undertones for a confident statement.', 'aromiq-perfume' ),
				__( 'A cool and calming scent with fresh aquatic notes for a relaxed modern feel.', 'aromiq-perfume' ),
			);
			foreach ( $favorites as $favorite ) :
				?>
				<article><span aria-hidden="true">✦</span><h3><?php echo esc_html( $favorite ); ?></h3></article>
				<?php
			endforeach;
			?>
		</div>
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
			<?php for ( $i = 1; $i <= 11; $i++ ) : ?>
				<div class="aromiq-gallery-tile aromiq-gallery-tile--<?php echo esc_attr( $i ); ?>"></div>
			<?php endfor; ?>
		</div>
	</section>
</main>
<?php
get_footer();
