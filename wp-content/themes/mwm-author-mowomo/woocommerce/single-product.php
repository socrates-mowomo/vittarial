<?php
/**
 * The Template for displaying all single products
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/single-product.php.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 1.6.4
 */
defined( 'ABSPATH' ) || exit;

get_header();
?>

<main id="primary" class="site-main mwm-wc-single-product" role="main">
	<?php
	// Breadcrumbs se renderizan dentro del hero del producto (override del content-single-product.php).
	if ( function_exists( 'remove_action' ) ) {
		remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
	}

	/**
		 * Hook: woocommerce_before_main_content.
		 *
		 * @hooked woocommerce_output_content_wrapper - 10 (outputs opening divs for the content)
		 */
		do_action( 'woocommerce_before_main_content' );
		?>

		<?php while ( have_posts() ) : ?>
			<?php the_post(); ?>

			<?php
			// Forzamos el uso del override del theme.
			if ( function_exists( 'wc_get_template' ) ) {
				wc_get_template( 'content-single-product.php' );
			} else {
				wc_get_template_part( 'content', 'single-product' );
			}
			?>

		<?php endwhile; ?>

		<?php
		/**
		 * Hook: woocommerce_after_main_content.
		 *
		 * @hooked woocommerce_output_content_wrapper_end - 10 (outputs closing divs for the content)
		 */
		do_action( 'woocommerce_after_main_content' );
		?>

		<?php
		/**
		 * Hook: woocommerce_sidebar.
		 *
		 * @hooked woocommerce_get_sidebar - 10
		 */
		// Sidebar desactivado para la ficha de producto (layout full-width según Figma).
		// do_action( 'woocommerce_sidebar' );
		?>
</main>

<?php
get_footer();

