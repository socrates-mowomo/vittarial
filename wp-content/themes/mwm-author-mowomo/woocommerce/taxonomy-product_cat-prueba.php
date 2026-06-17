<?php
/**
 * Template for product category: prueba (ID 38).
 *
 * Overrides the default archive-product.php only for this category.
 * WooCommerce template hierarchy: taxonomy-product_cat-{slug}.php
 *
 * Sections (template-parts/woocommerce/cat-prueba/):
 *   hero.php, pruebas.php, productos-destacados.php, faqs.php, banner-cta.php
 *
 * @package mwm vittarial
 */
defined( 'ABSPATH' ) || exit;

get_header();

get_template_part( 'template-parts/woocommerce/cat-prueba/hero' );
get_template_part( 'template-parts/woocommerce/cat-prueba/pruebas' );
get_template_part( 'template-parts/woocommerce/cat-prueba/productos-destacados' );
get_template_part( 'template-parts/woocommerce/cat-prueba/informacion' );
get_template_part( 'template-parts/woocommerce/cat-prueba/faqs' );
get_template_part( 'template-parts/woocommerce/cat-prueba/banner-cta' );

get_footer();
