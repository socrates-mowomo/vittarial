<?php
/**
 * Single product — breadcrumbs (WooCommerce).
 *
 * @package mwm-author-mowomo
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'woocommerce_breadcrumb' ) ) {
	return;
}

woocommerce_breadcrumb(
	array(
		'delimiter'   => ' &gt; ',
		'wrap_before' => '<nav class="mwm-single-product__breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'woocommerce' ) . '"><div class="mwm-single-product__breadcrumb-list">',
		'wrap_after'  => '</div></nav>',
		'before'      => '<span class="mwm-single-product__breadcrumb-item">',
		'after'       => '</span>',
		'home'        => _x( 'Inicio', 'breadcrumb', 'mwm-author-mowomo' ),
	)
);
