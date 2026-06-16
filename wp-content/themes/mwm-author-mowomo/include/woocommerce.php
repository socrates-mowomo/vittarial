<?php
/**
 * WooCommerce — single product layout (hooks + template-parts).
 *
 * @package mwm-author-mowomo
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register single product layout on product pages only.
 */
add_action(
	'wp',
	function () {
		if ( ! function_exists( 'is_product' ) || ! is_product() ) {
			return;
		}

		// Breadcrumb: default is on before_main_content; theme single-product may already remove it.
		remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
		remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
		remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );

		// Before summary.
		remove_action( 'woocommerce_before_single_product_summary', 'woocommerce_show_product_sale_flash', 10 );
		remove_action( 'woocommerce_before_single_product_summary', 'woocommerce_show_product_images', 20 );

		// Summary defaults.
		remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_title', 5 );
		remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_rating', 10 );
		remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_price', 10 );
		remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_excerpt', 20 );
		remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_add_to_cart', 30 );
		remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40 );
		remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_sharing', 50 );

		if ( function_exists( 'WC' ) && isset( WC()->structured_data ) && WC()->structured_data ) {
			remove_action( 'woocommerce_single_product_summary', array( WC()->structured_data, 'generate_product_data' ), 60 );
		}

		// After summary.
		remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_product_data_tabs', 10 );
		remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_upsell_display', 15 );
		remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20 );

		// Custom layout.
		add_action( 'mwm_wc_single_product_breadcrumbs', 'mwm_wc_single_product_render_breadcrumbs', 10 );
		add_action( 'woocommerce_before_single_product_summary', 'mwm_wc_single_product_render_gallery', 10 );
		add_action( 'woocommerce_single_product_summary', 'mwm_wc_single_product_render_summary', 10 );
		add_action( 'woocommerce_after_single_product_summary', 'mwm_wc_single_product_render_tabs', 10 );
		add_action( 'woocommerce_after_single_product', 'mwm_wc_single_product_render_related', 10 );

		// Restore JSON-LD after custom summary markup.
		if ( function_exists( 'WC' ) && isset( WC()->structured_data ) && WC()->structured_data ) {
			add_action( 'woocommerce_single_product_summary', array( WC()->structured_data, 'generate_product_data' ), 60 );
		} elseif ( class_exists( 'WC_Structured_Data' ) ) {
			add_action( 'woocommerce_single_product_summary', array( 'WC_Structured_Data', 'generate_product_data' ), 60 );
		}
	},
	20
);

/**
 * @return void
 */
function mwm_wc_single_product_render_breadcrumbs(): void {
	get_template_part( 'template-parts/woocommerce/single-product', 'breadcrumbs' );
}

/**
 * @return void
 */
function mwm_wc_single_product_render_gallery(): void {
	get_template_part( 'template-parts/woocommerce/single-product', 'gallery' );
}

/**
 * @return void
 */
function mwm_wc_single_product_render_summary(): void {
	get_template_part( 'template-parts/woocommerce/single-product', 'summary' );
}

/**
 * @return void
 */
function mwm_wc_single_product_render_tabs(): void {
	get_template_part( 'template-parts/woocommerce/single-product', 'tabs' );
}

/**
 * @return void
 */
function mwm_wc_single_product_render_related(): void {
	get_template_part( 'template-parts/woocommerce/single-product', 'related' );
}
