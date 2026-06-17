<?php
/**
 * Sección informativa — categoría prueba.
 *
 * Cinco bloques educativos con título estático y contenido dinámico
 * gestionado desde el editor de la categoría (ACF term meta).
 *
 * Tipos de contenido:
 *   mwm_prueba_que_son         → párrafos (wpautop)
 *   mwm_prueba_como_funciona   → lista numérica (una línea por ítem)
 *   mwm_prueba_beneficios      → checklist (una línea por ítem)
 *   mwm_prueba_cuando          → párrafos (wpautop)
 *   mwm_prueba_resultados      → párrafos (wpautop)
 *
 * @package mwm vittarial
 */
defined( 'ABSPATH' ) || exit;

$term = get_queried_object();

if ( ! function_exists( 'get_field' ) || ! ( $term instanceof WP_Term ) ) {
	return;
}

$que_son       = (string) get_field( 'mwm_prueba_que_son',       $term );
$como_funciona = (string) get_field( 'mwm_prueba_como_funciona', $term );
$beneficios    = (string) get_field( 'mwm_prueba_beneficios',    $term );
$cuando        = (string) get_field( 'mwm_prueba_cuando',        $term );
$resultados    = (string) get_field( 'mwm_prueba_resultados',    $term );

// No renderizar la sección si no hay ningún campo rellenado
if ( ! $que_son && ! $como_funciona && ! $beneficios && ! $cuando && ! $resultados ) {
	return;
}

// Lista (numérica o checklist): convierte textarea a array de ítems
$items_como_funciona = array_filter( array_map( 'trim', explode( "\n", $como_funciona ) ) );
$items_beneficios    = array_filter( array_map( 'trim', explode( "\n", $beneficios ) ) );
?>

<section class="vit-cat-prueba-info">
	<div class="vit-cat-prueba-info__inner">

		<?php if ( $que_son ) : ?>
		<div class="vit-cat-prueba-info__block">
			<h2 class="vit-cat-prueba-info__title">
				<?php esc_html_e( '¿Qué son los test de laboratorio?', 'mwm-author-mowomo' ); ?>
			</h2>
			<div class="vit-cat-prueba-info__text">
				<?= wp_kses_post( wpautop( $que_son ) ); ?>
			</div>
		</div>
		<?php endif; ?>

		<?php if ( ! empty( $items_como_funciona ) ) : ?>
		<div class="vit-cat-prueba-info__block">
			<h2 class="vit-cat-prueba-info__title">
				<?php esc_html_e( '¿Cómo funciona el proceso?', 'mwm-author-mowomo' ); ?>
			</h2>
			<ol class="vit-cat-prueba-info__list vit-cat-prueba-info__list--numbered">
				<?php foreach ( $items_como_funciona as $item ) : ?>
				<li><?= esc_html( $item ); ?></li>
				<?php endforeach; ?>
			</ol>
		</div>
		<?php endif; ?>

		<?php if ( ! empty( $items_beneficios ) ) : ?>
		<div class="vit-cat-prueba-info__block">
			<h2 class="vit-cat-prueba-info__title">
				<?php esc_html_e( 'Beneficios de realizar test de laboratorio', 'mwm-author-mowomo' ); ?>
			</h2>
			<ul class="vit-cat-prueba-info__list vit-cat-prueba-info__list--check">
				<?php foreach ( $items_beneficios as $item ) : ?>
				<li><?= esc_html( $item ); ?></li>
				<?php endforeach; ?>
			</ul>
		</div>
		<?php endif; ?>

		<?php if ( $cuando ) : ?>
		<div class="vit-cat-prueba-info__block">
			<h2 class="vit-cat-prueba-info__title">
				<?php esc_html_e( '¿Cuándo se recomiendan?', 'mwm-author-mowomo' ); ?>
			</h2>
			<div class="vit-cat-prueba-info__text">
				<?= wp_kses_post( wpautop( $cuando ) ); ?>
			</div>
		</div>
		<?php endif; ?>

		<?php if ( $resultados ) : ?>
		<div class="vit-cat-prueba-info__block">
			<h2 class="vit-cat-prueba-info__title">
				<?php esc_html_e( '¿Qué esperar de los resultados?', 'mwm-author-mowomo' ); ?>
			</h2>
			<div class="vit-cat-prueba-info__text">
				<?= wp_kses_post( wpautop( $resultados ) ); ?>
			</div>
		</div>
		<?php endif; ?>

	</div><!-- .inner -->
</section>
