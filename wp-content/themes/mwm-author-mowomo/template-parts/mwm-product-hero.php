<?php
/**
 * Template part: Product hero (Woo single)
 *
 * Expected vars:
 * - $product (WC_Product)
 */

defined( 'ABSPATH' ) || exit;

if ( ! isset( $product ) || ! $product instanceof WC_Product ) {
	return;
}

$product_id = (int) $product->get_id();
$image_id   = (int) $product->get_image_id();
$gallery    = array_map( 'absint', (array) $product->get_gallery_image_ids() );

if ( $image_id > 0 ) {
	array_unshift( $gallery, $image_id );
	$gallery = array_values( array_unique( $gallery ) );
}

$main_image_id = $gallery[0] ?? 0;

$cta_text = get_theme_mod( 'vittarial_header_cta_text', __( 'Reserva tu primera consulta', 'mwm-author-mowomo' ) );
$cta_url  = get_theme_mod( 'vittarial_header_cta_url', home_url( '/' ) );
?>

<section class="mwm-wc-product-hero" aria-label="<?php echo esc_attr_x( 'Hero del producto', 'product hero', 'mwm-author-mowomo' ); ?>">
	<div class="mwm-max-1">
		<div class="mwm-wc-product-hero__inner">
			<div class="mwm-wc-product-hero__breadcrumbs">
				<?php
				if ( function_exists( 'woocommerce_breadcrumb' ) ) {
					woocommerce_breadcrumb(
						array(
							'wrap_before' => '<ol class="mwm-wc-product-hero__crumbs" aria-label="breadcrumbs">',
							'wrap_after'  => '</ol>',
							'before'      => '<li class="mwm-wc-product-hero__crumb">',
							'after'       => '</li>',
							'delimiter'   => '',
							'home'        => _x( 'Inicio', 'breadcrumb', 'mwm-author-mowomo' ),
						)
					);
				}
				?>
			</div>
	
			<?php if ( ! empty( $cta_text ) && ! empty( $cta_url ) ) : ?>
				<a class="mwm-wc-product-hero__cta" href="<?php echo esc_url( $cta_url ); ?>">
					<?php echo esc_html( $cta_text ); ?>
				</a>
			<?php endif; ?>
	
			<div class="mwm-wc-product-hero__grid">
				<div class="mwm-wc-product-hero__media">
					<?php if ( ! empty( $gallery ) ) : ?>
						<div class="mwm-wc-product-hero__thumbs" aria-label="<?php echo esc_attr_x( 'Miniaturas del producto', 'product gallery', 'mwm-author-mowomo' ); ?>">
							<?php foreach ( array_slice( $gallery, 0, 4 ) as $thumb_id ) : ?>
								<button class="mwm-wc-product-hero__thumb" type="button" data-image-id="<?php echo esc_attr( (string) $thumb_id ); ?>">
									<?php
									echo wp_get_attachment_image(
										$thumb_id,
										'woocommerce_thumbnail',
										false,
										array( 'class' => 'mwm-wc-product-hero__thumb-img' )
									);
									?>
								</button>
							<?php endforeach; ?>
						</div>
	
						<figure class="mwm-wc-product-hero__image">
							<?php
							echo wp_get_attachment_image(
								$main_image_id,
								'woocommerce_single',
								false,
								array( 'class' => 'mwm-wc-product-hero__image-img' )
							);
							?>
						</figure>
					<?php else : ?>
						<figure class="mwm-wc-product-hero__image mwm-wc-product-hero__image--placeholder">
							<span class="mwm-wc-product-hero__placeholder"><?php esc_html_e( 'Sin imagen', 'mwm-author-mowomo' ); ?></span>
						</figure>
					<?php endif; ?>
	
					<div class="mwm-wc-product-hero__sample">
						<?php esc_html_e( 'Sangre venosa', 'mwm-author-mowomo' ); ?>
					</div>
				</div>
	
				<div class="mwm-wc-product-hero__content">
					<h1 class="mwm-wc-product-hero__title"><?php the_title(); ?></h1>
	
					<?php if ( has_excerpt() ) : ?>
						<p class="mwm-wc-product-hero__subtitle"><?php echo wp_kses_post( get_the_excerpt() ); ?></p>
					<?php endif; ?>
	
					<div class="mwm-wc-product-hero__price">
						<?php woocommerce_template_single_price(); ?>
					</div>
	
					<div class="mwm-wc-product-hero__desc">
						<?php woocommerce_template_single_excerpt(); ?>
					</div>
	
					<div class="mwm-wc-product-hero__add">
						<?php woocommerce_template_single_add_to_cart(); ?>
					</div>
	
					<div class="mwm-wc-product-hero__actions">
						<a class="mwm-wc-product-hero__btn mwm-wc-product-hero__btn--outline" href="<?php echo esc_url( get_permalink( $product_id ) ); ?>">
							<?php esc_html_e( 'Descargar folleto', 'mwm-author-mowomo' ); ?>
						</a>
	
						<button class="mwm-wc-product-hero__btn mwm-wc-product-hero__btn--outline" type="button">
							<?php esc_html_e( 'Compartir', 'mwm-author-mowomo' ); ?>
						</button>
					</div>
	
					<ul class="mwm-wc-product-hero__highlights" role="list">
						<li class="mwm-wc-product-hero__highlight"><?php esc_html_e( 'Envío en X horas', 'mwm-author-mowomo' ); ?></li>
						<li class="mwm-wc-product-hero__highlight"><?php esc_html_e( 'Resultado en x días', 'mwm-author-mowomo' ); ?></li>
					</ul>
				</div>
			</div>
		</div>
	</div>
</section>

