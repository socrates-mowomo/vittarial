<?php
/**
 * Banner CTA — categoría prueba.
 *
 * Campos gestionados desde WooCommerce → Categorías de producto → editar prueba:
 *   mwm_prueba_cta_bg         : imagen de fondo (array ACF)
 *   mwm_prueba_cta_title      : título principal
 *   mwm_prueba_cta_text       : texto descriptivo (wpautop)
 *   mwm_prueba_cta_btn1_label : botón principal — texto
 *   mwm_prueba_cta_btn1_url   : botón principal — URL
 *   mwm_prueba_cta_btn2_label : botón secundario — texto (opcional)
 *   mwm_prueba_cta_btn2_url   : botón secundario — URL
 *
 * Estructura idéntica a wp-block-mwm-prefooter.
 *
 * @package mwm vittarial
 */
defined( 'ABSPATH' ) || exit;

$term = get_queried_object();

if ( ! function_exists( 'get_field' ) || ! ( $term instanceof WP_Term ) ) {
	return;
}

$bg_img     = get_field( 'mwm_prueba_cta_bg',          $term );
$title      = (string) get_field( 'mwm_prueba_cta_title',     $term );
$text       = (string) get_field( 'mwm_prueba_cta_text',      $term );
$btn1_label = (string) get_field( 'mwm_prueba_cta_btn1_label', $term );
$btn1_url   = (string) get_field( 'mwm_prueba_cta_btn1_url',   $term );
$btn2_label = (string) get_field( 'mwm_prueba_cta_btn2_label', $term );
$btn2_url   = (string) get_field( 'mwm_prueba_cta_btn2_url',   $term );

if ( ! $title && ! $text && ! $btn1_label && ! $btn2_label ) {
	return;
}

$bg_url = ! empty( $bg_img['url'] ) ? esc_url( $bg_img['url'] ) : '';
$bg_alt = ! empty( $bg_img['alt'] ) ? esc_attr( $bg_img['alt'] ) : '';
?>

<section class="vit-cat-prueba-cta">

	<div class="vit-cat-prueba-cta__media">
		<?php if ( $bg_url ) : ?>
		<img class="vit-cat-prueba-cta__bg-image" src="<?= $bg_url; ?>" alt="<?= $bg_alt; ?>">
		<?php else : ?>
		<div class="vit-cat-prueba-cta__bg-placeholder"></div>
		<?php endif; ?>
		<div class="vit-cat-prueba-cta__overlay" aria-hidden="true"></div>
	</div>

	<div class="vit-cat-prueba-cta__inner">

		<?php if ( $title ) : ?>
		<h2 class="vit-cat-prueba-cta__title"><?= esc_html( $title ); ?></h2>
		<?php endif; ?>

		<?php if ( $text ) : ?>
		<div class="vit-cat-prueba-cta__text">
			<?= wp_kses_post( wpautop( $text ) ); ?>
		</div>
		<?php endif; ?>

		<?php if ( $btn1_label || $btn2_label ) : ?>
		<div class="vit-cat-prueba-cta__buttons">

			<?php if ( $btn1_label ) : ?>
			<a class="vit-cat-prueba-cta__btn vit-cat-prueba-cta__btn--primary"
			   href="<?= $btn1_url ? esc_url( $btn1_url ) : '#'; ?>">
				<?= esc_html( $btn1_label ); ?>
			</a>
			<?php endif; ?>

			<?php if ( $btn2_label ) : ?>
			<a class="vit-cat-prueba-cta__btn vit-cat-prueba-cta__btn--secondary"
			   href="<?= $btn2_url ? esc_url( $btn2_url ) : '#'; ?>">
				<?= esc_html( $btn2_label ); ?>
			</a>
			<?php endif; ?>

		</div>
		<?php endif; ?>

	</div><!-- .inner -->

</section>
