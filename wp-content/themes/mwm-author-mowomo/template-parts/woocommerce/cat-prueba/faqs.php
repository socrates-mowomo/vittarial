<?php
/**
 * Preguntas frecuentes — categoría prueba.
 *
 * Datos gestionados desde WooCommerce → Categorías de producto → editar prueba:
 *   mwm_prueba_faqs         : repeater [ pregunta (text) + respuesta (textarea) ]
 *   mwm_prueba_faq_cta_url  : url del enlace de contacto (opcional)
 *
 * La flecha (guidance_up-arrow.svg) rota 180° en estado cerrado (↓)
 * y vuelve a 0° al abrir (↑). Sin JS: el atributo [open] de <details>
 * activa el cambio vía CSS.
 *
 * @package mwm vittarial
 */
defined( 'ABSPATH' ) || exit;

$term = get_queried_object();

if ( ! function_exists( 'get_field' ) || ! ( $term instanceof WP_Term ) ) {
	return;
}

$faqs    = get_field( 'mwm_prueba_faqs',        $term );
$cta_url = (string) get_field( 'mwm_prueba_faq_cta_url', $term );

if ( empty( $faqs ) ) {
	return;
}

$svg_path = get_template_directory() . '/assets/images/icons/guidance_up-arrow.svg';
?>

<section class="vit-cat-prueba-faqs">
	<div class="vit-cat-prueba-faqs__inner">

		<h2 class="vit-cat-prueba-faqs__title">
			<?php esc_html_e( 'Preguntas frecuentes sobre ', 'mwm-author-mowomo' ); ?><span class="vit-cat-prueba-faqs__title-accent"><?php esc_html_e( 'pruebas de laboratorio', 'mwm-author-mowomo' ); ?></span>
		</h2>

		<div class="vit-cat-prueba-faqs__list">

			<?php foreach ( $faqs as $faq ) :
				$question = sanitize_text_field( $faq['pregunta'] ?? '' );
				$answer   = $faq['respuesta'] ?? '';
				if ( ! $question ) continue;
			?>
			<details class="vit-cat-prueba-faqs__item">
				<summary class="vit-cat-prueba-faqs__summary">
					<span class="vit-cat-prueba-faqs__question"><?= esc_html( $question ); ?></span>
					<span class="vit-cat-prueba-faqs__arrow" aria-hidden="true">
						<?php if ( file_exists( $svg_path ) ) include $svg_path; ?>
					</span>
				</summary>
				<?php if ( $answer ) : ?>
				<div class="vit-cat-prueba-faqs__answer">
					<?= wp_kses_post( wpautop( $answer ) ); ?>
				</div>
				<?php endif; ?>
			</details>
			<?php endforeach; ?>

		</div><!-- .list -->

		<?php if ( $cta_url ) : ?>
		<div class="vit-cat-prueba-faqs__footer">
			<p class="vit-cat-prueba-faqs__footer-note">
				<?php esc_html_e( '¿Tienes más preguntas?', 'mwm-author-mowomo' ); ?>
			</p>
			<a class="vit-cat-prueba-faqs__footer-link" href="<?= esc_url( $cta_url ); ?>">
				<?php esc_html_e( 'Habla con nuestro equipo', 'mwm-author-mowomo' ); ?>
				<span class="vit-cat-prueba-faqs__footer-arrow" aria-hidden="true">
					<?php if ( file_exists( $svg_path ) ) include $svg_path; ?>
				</span>
			</a>
		</div>
		<?php endif; ?>

	</div><!-- .inner -->
</section>
