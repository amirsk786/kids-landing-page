<?php
/**
 * Theme footer.
 *
 * @package Aromiq_Perfume
 */
?>
<footer class="aromiq-site-footer" id="contact">
	<div class="aromiq-footer-inner">
		<div>
			<h2><?php bloginfo( 'name' ); ?></h2>
			<p><?php esc_html_e( 'Experience luxurious fragrances crafted to elevate your presence and define your signature scent.', 'aromiq-perfume' ); ?></p>
		</div>
		<div>
			<h3><?php esc_html_e( 'Contact', 'aromiq-perfume' ); ?></h3>
			<ul class="aromiq-footer-list">
				<li><a href="tel:180065013012">1800-6501-3012</a></li>
				<li><a href="mailto:contact@yourdomain.com">contact@yourdomain.com</a></li>
				<li><?php esc_html_e( '123 Perfume Avenue, Scent City, SC 45678', 'aromiq-perfume' ); ?></li>
			</ul>
		</div>
		<div>
			<h3><?php esc_html_e( 'Shop', 'aromiq-perfume' ); ?></h3>
			<ul class="aromiq-footer-list">
				<li><a href="<?php echo esc_url( aromiq_perfume_shop_url() ); ?>"><?php esc_html_e( 'Best Seller', 'aromiq-perfume' ); ?></a></li>
				<li><a href="<?php echo esc_url( aromiq_perfume_shop_url() ); ?>"><?php esc_html_e( 'Floral', 'aromiq-perfume' ); ?></a></li>
				<li><a href="<?php echo esc_url( aromiq_perfume_shop_url() ); ?>"><?php esc_html_e( 'Giftsets', 'aromiq-perfume' ); ?></a></li>
			</ul>
		</div>
		<div>
			<h3><?php esc_html_e( 'Follow', 'aromiq-perfume' ); ?></h3>
			<ul class="aromiq-footer-list">
				<li><a href="https://www.instagram.com/"><?php esc_html_e( 'Instagram', 'aromiq-perfume' ); ?></a></li>
				<li><a href="https://www.facebook.com/"><?php esc_html_e( 'Facebook', 'aromiq-perfume' ); ?></a></li>
				<li><a href="https://www.pinterest.com/"><?php esc_html_e( 'Pinterest', 'aromiq-perfume' ); ?></a></li>
			</ul>
		</div>
	</div>
	<div class="aromiq-copyright">© <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'All rights reserved.', 'aromiq-perfume' ); ?></div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
