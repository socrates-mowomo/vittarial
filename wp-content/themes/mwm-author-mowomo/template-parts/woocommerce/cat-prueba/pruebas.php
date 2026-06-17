<?php
/**
 * Pruebas — sección de cards de análisis (cat prueba).
 *
 * Lee los items desde el term meta 'vittarial_cat_prueba_items',
 * gestionados desde WooCommerce → Categorías de producto → prueba.
 * Cada item: image_id, title, desc, link.
 *
 * @package mwm vittarial
 */
defined( 'ABSPATH' ) || exit;

$prueba_term = get_term_by( 'slug', 'prueba', 'product_cat' );
if ( ! $prueba_term ) {
	return;
}

$items = get_term_meta( (int) $prueba_term->term_id, 'vittarial_cat_prueba_items', true );
if ( ! is_array( $items ) || empty( $items ) ) {
	return;
}
?>

<section class="vit-cat-prueba-cats">
	<div class="vit-cat-prueba-cats__inner">

		<h2 class="vit-cat-prueba-cats__heading"><?php esc_html_e( 'Nuestras pruebas', 'mwm-author-mowomo' ); ?></h2>

		<div class="vit-cat-prueba-cats__grid">

			<?php foreach ( $items as $item ) :
				$image_id = absint( $item['image_id'] ?? 0 );
				$title    = $item['title'] ?? '';
				$desc     = $item['desc'] ?? '';
				$link     = $item['link'] ?? '';
				if ( ! $title ) {
					continue;
				}
			?>

			<div class="vit-cat-prueba-cats__card">

				<div class="vit-cat-prueba-cats__card-body">

					<?php if ( $image_id ) : ?>
					<div class="vit-cat-prueba-cats__icon" aria-hidden="true">
						<?php echo wp_get_attachment_image( $image_id, array( 64, 64 ), false, array( 'class' => 'vit-cat-prueba-cats__icon-img' ) ); ?>
					</div>
					<?php endif; ?>

					<h3 class="vit-cat-prueba-cats__card-title"><?= esc_html( $title ); ?></h3>

					<?php if ( $desc ) : ?>
					<p class="vit-cat-prueba-cats__card-desc"><?= esc_html( $desc ); ?></p>
					<?php endif; ?>

				</div>

				<?php if ( $link ) : ?>
				<a class="vit-cat-prueba-cats__card-link" href="<?= esc_url( $link ); ?>">
					<?php esc_html_e( 'Ver todas', 'mwm-author-mowomo' ); ?>
					<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
						<path d="M6 3L11 8L6 13" stroke="#25DBBF" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
				</a>
				<?php endif; ?>

			</div>

			<?php endforeach; ?>

		</div>

	</div>
</section>
