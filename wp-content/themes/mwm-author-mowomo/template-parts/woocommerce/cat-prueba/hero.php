<?php
/**
 * Hero — categoría prueba (ID 38).
 *
 * Campos dinámicos (term meta, registrados en functions.php):
 *   - vittarial_cat_hero_image_id  → imagen de fondo (fallback: thumbnail_id de WooCommerce)
 *   - vittarial_cat_title_wysiwyg  → título enriquecido (fallback: nombre de la categoría)
 *   - vittarial_cat_title_emphasis → texto destacado dentro del título
 *   - vittarial_cat_desc_wysiwyg   → descripción enriquecida (fallback: descripción del término)
 *
 * @package mwm vittarial
 */
defined( 'ABSPATH' ) || exit;

$term    = get_queried_object();
$term_id = isset( $term->term_id ) ? (int) $term->term_id : 0;
$keys    = mwm_vittarial_category_meta_keys();

$image_id = $term_id ? get_term_meta( $term_id, $keys['image_id'], true ) : '';
if ( ! $image_id && $term_id ) {
	$image_id = get_term_meta( $term_id, 'thumbnail_id', true );
}

$title    = $term_id ? get_term_meta( $term_id, $keys['title'], true ) : '';
$emphasis = $term_id ? get_term_meta( $term_id, $keys['emphasis'], true ) : '';
$desc     = $term_id ? get_term_meta( $term_id, $keys['desc'], true ) : '';

if ( ! $title ) {
	$title = isset( $term->name ) ? esc_html( $term->name ) : '';
}
if ( ! $desc && isset( $term->description ) && $term->description ) {
	$desc = $term->description;
}

$image_url = $image_id ? wp_get_attachment_image_url( (int) $image_id, 'full' ) : '';
?>

<section class="vit-cat-prueba-hero">

	<div class="vit-cat-prueba-hero__bg"
		<?php if ( $image_url ) : ?>
			style="background-image: url('<?= esc_url( $image_url ); ?>');"
		<?php endif; ?>
	></div>

	<div class="vit-cat-prueba-hero__overlay"></div>

	<div class="vit-cat-prueba-hero__content">

		<?php if ( $title ) : ?>
			<h1 class="vit-cat-prueba-hero__title">
				<?= wp_kses_post( $title ); ?>
				<?php if ( $emphasis ) : ?>
					<em class="vit-cat-prueba-hero__emphasis"><?= esc_html( $emphasis ); ?></em>
				<?php endif; ?>
			</h1>
		<?php endif; ?>

		<?php if ( $desc ) : ?>
			<div class="vit-cat-prueba-hero__desc">
				<?= wp_kses_post( $desc ); ?>
			</div>
		<?php endif; ?>

	</div>

</section>
