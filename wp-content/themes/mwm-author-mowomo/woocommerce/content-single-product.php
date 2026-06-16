<?php
/**
 * The template for displaying product content in the single-product.php template
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/content-single-product.php.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 3.6.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

do_action( 'woocommerce_before_single_product' );

if ( post_password_required() ) {
	echo get_the_password_form(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	return;
}

if ( ! $product instanceof WC_Product ) {
	return;
}
?>

<div id="product-<?php the_ID(); ?>" <?php wc_product_class( '', $product ); ?>>
	<section class="mwm-single-product">
		<div class="mwm-single-product__container mwm-max-1">
			<?php do_action( 'mwm_wc_single_product_breadcrumbs' ); ?>

			<div class="mwm-single-product__main-grid">
				<div class="mwm-single-product__gallery-wrap">
					<?php
					/**
					 * Hook: woocommerce_before_single_product_summary.
					 */
					do_action( 'woocommerce_before_single_product_summary' );
					?>
				</div>

				<div class="mwm-single-product__info">
					<?php
					/**
					 * Hook: woocommerce_single_product_summary.
					 */
					do_action( 'woocommerce_single_product_summary' );
					?>
				</div>
			</div>

			<?php
			/**
			 * Hook: woocommerce_after_single_product_summary.
			 */
			do_action( 'woocommerce_after_single_product_summary' );
			?>
		</div>
	</section>
</div>

<?php do_action( 'woocommerce_after_single_product' ); ?>
