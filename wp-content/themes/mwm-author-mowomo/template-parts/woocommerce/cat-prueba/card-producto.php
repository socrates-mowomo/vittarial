<?php
/**
 * Tarjeta de producto — versión v1 (vit-product-card-v1).
 *
 * Uso en un loop:
 *   get_template_part( 'template-parts/woocommerce/cat-prueba/card-producto', null,
 *       array( 'product_id' => get_the_ID() ) );
 *
 * Si no se pasa product_id se usa get_the_ID() del contexto global (loop normal).
 *
 * @package mwm vittarial
 */
defined( 'ABSPATH' ) || exit;

$args       = isset( $args ) && is_array( $args ) ? $args : array();
$product_id = ! empty( $args['product_id'] ) ? (int) $args['product_id'] : get_the_ID();

$product = wc_get_product( $product_id );
if ( ! $product ) {
	return;
}

$subtitle         = function_exists( 'get_field' ) ? (string) get_field( 'mwm_prueba_tipo',             $product_id ) : '';
$tipo_muestra     = function_exists( 'get_field' ) ? (string) get_field( 'mwm_prueba_tipo_muestra',     $product_id ) : '';
$tiempo_resultado = function_exists( 'get_field' ) ? (string) get_field( 'mwm_prueba_tiempo_resultado', $product_id ) : '';
$caracteristicas_raw = function_exists( 'get_field' ) ? get_field( 'mwm_prueba_caracteristicas', $product_id ) : '';
if ( is_array( $caracteristicas_raw ) ) {
	// Dato heredado del campo checkbox anterior (ACF devuelve array)
	$caracteristicas = array_values( array_filter( $caracteristicas_raw ) );
} elseif ( is_serialized( $caracteristicas_raw ) ) {
	// String serializado legado leído directamente de postmeta
	$caracteristicas = array_values( array_filter( (array) maybe_unserialize( $caracteristicas_raw ) ) );
} else {
	// Nuevo formato textarea: una característica por línea
	$caracteristicas = array_values( array_filter( array_map( 'trim', explode( "\n", (string) $caracteristicas_raw ) ) ) );
}

$img_id     = get_post_thumbnail_id( $product_id );
$price      = $product->get_regular_price();
$short_desc = $product->get_short_description();
$link       = get_permalink( $product_id );
$title      = get_the_title( $product_id );
?>

<article class="vit-product-card-v1">

	<!-- Imagen -->
	<div class="vit-product-card-v1__img-wrap">
		<?php if ( $img_id ) : ?>
		<?php echo wp_get_attachment_image( $img_id, 'medium_large', false, array(
			'class'   => 'vit-product-card-v1__img',
			'loading' => 'lazy',
			'alt'     => esc_attr( $title ),
		) ); ?>
		<?php else : ?>
		<div class="vit-product-card-v1__img vit-product-card-v1__img--placeholder"></div>
		<?php endif; ?>
	</div>

	<!-- Cuerpo -->
	<div class="vit-product-card-v1__body">

		<div class="vit-product-card-v1__header">
			<?php if ( $subtitle ) : ?>
			<span class="vit-product-card-v1__subtitle"><?= esc_html( $subtitle ); ?></span>
			<?php endif; ?>
			<h3 class="vit-product-card-v1__title"><?= esc_html( $title ); ?></h3>
		</div>

		<?php if ( $short_desc ) : ?>
		<p class="vit-product-card-v1__desc"><?= wp_kses_post( $short_desc ); ?></p>
		<?php endif; ?>

		<?php if ( $price ) : ?>
		<p class="vit-product-card-v1__price">
			<?php esc_html_e( 'Desde', 'mwm-author-mowomo' ); ?> <?= wp_kses_post( wc_price( $price ) ); ?>
		</p>
		<?php endif; ?>

		<?php if ( $tipo_muestra || $tiempo_resultado ) : ?>
		<div class="vit-product-card-v1__highlights">
			<?php if ( $tipo_muestra ) : ?>
			<span class="vit-product-card-v1__highlight"><?= esc_html( $tipo_muestra ); ?></span>
			<?php endif; ?>
			<?php if ( $tiempo_resultado ) : ?>
			<span class="vit-product-card-v1__highlight"><?= esc_html( $tiempo_resultado ); ?></span>
			<?php endif; ?>
		</div>
		<?php endif; ?>

		<?php if ( ! empty( $caracteristicas ) ) : ?>
		<div class="vit-product-card-v1__tags">
			<?php foreach ( $caracteristicas as $label ) :
				if ( ! $label ) continue;
			?>
			<span class="vit-product-card-v1__tag"><?= esc_html( $label ); ?></span>
			<?php endforeach; ?>
		</div>
		<?php endif; ?>

		<a class="vit-product-card-v1__cta" href="<?= esc_url( $link ); ?>">
			<?php esc_html_e( 'Más información', 'mwm-author-mowomo' ); ?>
		</a>

	</div><!-- .body -->

</article>
