<?php
/**
 * Single product — related products grid.
 *
 * @package mwm-author-mowomo
 */

defined('ABSPATH') || exit;

global $product;

if (!$product instanceof WC_Product) {
	return;
}

$product_id = (int) $product->get_id();

$term_ids = wp_get_post_terms( $product_id, 'product_cat', array( 'fields' => 'ids' ) );
$term_ids = is_array( $term_ids ) ? array_values( array_filter( array_map( 'intval', $term_ids ) ) ) : array();

$related_ids = array();
if ( ! empty( $term_ids ) ) {
	$q = new WP_Query(
		array(
			'post_type'           => 'product',
			'post_status'         => 'publish',
			'posts_per_page'      => 4,
			'fields'              => 'ids',
			'ignore_sticky_posts' => 1,
			'post__not_in'        => array( $product_id ),
			'tax_query'           => array(
				array(
					'taxonomy' => 'product_cat',
					'field'    => 'term_id',
					'terms'    => $term_ids,
					'operator' => 'IN',
				),
			),
		)
	);
	$related_ids = $q->posts;
}

if (empty($related_ids)) {
	return;
}

$cta_text = get_theme_mod('vittarial_header_cta_text', __('Habla con nuestro equipo', 'mwm-author-mowomo'));
$cta_url = get_theme_mod('vittarial_header_cta_url', home_url('/'));
?>

<section class="mwm-related-products"
	aria-label="<?php echo esc_attr__('Productos relacionados', 'mwm-author-mowomo'); ?>">
	<div class="mwm-related-products__container mwm-max-1">
		<h2 class="mwm-related-products__main-title is-style-h2">
			<?php esc_html_e('Productos relacionados', 'mwm-author-mowomo'); ?></h2>

		<div class="mwm-related-products__carousel swiper" data-mwm-related-products>
			<div class="swiper-wrapper">
				<?php
				foreach ($related_ids as $rid) {
					$rid = (int) $rid;
					if ($rid <= 0) {
						continue;
					}

					$rel = wc_get_product($rid);
					if (!$rel instanceof WC_Product) {
						continue;
					}

					$link = get_permalink($rid);
					$title = wp_strip_all_tags($rel->get_name());

					$img_id = (int) $rel->get_image_id();
					$img_url = $img_id ? wp_get_attachment_image_url($img_id, 'large') : wc_placeholder_img_src('large');

					$excerpt_raw = $rel->get_short_description();
					$excerpt = $excerpt_raw ? wp_trim_words(wp_strip_all_tags($excerpt_raw), 28, '…') : '';

					$price_html = $rel->get_price_html();
					?>
					<div class="swiper-slide mwm-related-products__slide">
						<article class="mwm-related-products__card">
							<div class="mwm-related-products__image-container">
								<a href="<?php echo esc_url($link); ?>">
									<img class="mwm-related-products__img" src="<?php echo esc_url((string) $img_url); ?>"
										alt="<?php echo esc_attr($title); ?>" loading="lazy" decoding="async">
								</a>
							</div>
							<div class="mwm-related-products__content">
								<div class="mwm-related-products__info">
									<h3 class="mwm-related-products__title is-style-h3">
										<a href="<?php echo esc_url($link); ?>"><?php echo esc_html($title); ?></a>
									</h3>
									<?php if ($excerpt !== ''): ?>
										<p class="mwm-related-products__description"><?php echo esc_html($excerpt); ?></p>
									<?php endif; ?>
									<?php if ($price_html): ?>
										<span class="mwm-related-products__price">
											Desde
											<?php echo wp_kses_post($price_html); ?>
										</span>
									<?php endif; ?>
								</div>
								<?php if ($cta_text && $cta_url): ?>
									<a class="mwm-related-products__link" href="<?php echo esc_url($cta_url); ?>">
										<?php echo esc_html($cta_text); ?>

										<span class="mwm-related-products__arrow" aria-hidden="true">
											<svg width="12" height="12" viewBox="0 0 12 12" fill="none"
												xmlns="http://www.w3.org/2000/svg">
												<g clip-path="url(#clip0_1_3642)">
													<path
														d="M8 2.5C8 2.871 8.3665 3.425 8.7375 3.89C9.2145 4.49 9.7845 5.0135 10.438 5.413C10.928 5.7125 11.522 6 12 6M12 6C11.522 6 10.9275 6.2875 10.438 6.587C9.7845 6.987 9.2145 7.5105 8.7375 8.1095C8.3665 8.575 8 9.13 8 9.5M12 6L3.71548e-07 6"
														stroke="#415C6B" />
												</g>
												<defs>
													<clipPath id="clip0_1_3642">
														<rect width="12" height="12" fill="white"
															transform="translate(12) rotate(90)" />
													</clipPath>
												</defs>
											</svg>

										</span>
									</a>
								<?php endif; ?>
							</div>
						</article>
					</div>
					<?php
				}
				?>
			</div>
		</div>
	</div>
</section>