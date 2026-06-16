<?php
/**
 * Single product — gallery (thumbs + main image).
 *
 * @package mwm-author-mowomo
 */

defined('ABSPATH') || exit;

global $product;

if (!$product instanceof WC_Product) {
	return;
}

$product_id = (int) $product->get_id();

$image_ids = array();
$featured = $product->get_image_id();
if ($featured) {
	$image_ids[] = (int) $featured;
}

$gallery_ids = $product->get_gallery_image_ids();
if (!empty($gallery_ids)) {
	foreach ($gallery_ids as $gid) {
		$gid = (int) $gid;
		if ($gid && !in_array($gid, $image_ids, true)) {
			$image_ids[] = $gid;
		}
	}
}

$main_image_id = !empty($image_ids) ? (int) $image_ids[0] : 0;
$main_src = $main_image_id ? wp_get_attachment_image_url($main_image_id, 'large') : wc_placeholder_img_src('large');
$main_srcset = $main_image_id ? wp_get_attachment_image_srcset($main_image_id, 'large') : '';
$main_sizes = $main_image_id ? wp_get_attachment_image_sizes($main_image_id, 'large') : '';
$main_alt = $main_image_id ? (string) trim((string) get_post_meta($main_image_id, '_wp_attachment_image_alt', true)) : '';
if ($main_alt === '') {
	$main_alt = wp_strip_all_tags($product->get_name());
}

$short_desc = $product->get_short_description();
?>


<div class="mwm-single-product__gallery">
	<?php if (!empty($image_ids)): ?>
		<?php
		$mobile_swiper_id = 'mwm-single-product-mobile-' . $product_id;
		?>
		<div class="mwm-single-product__mobile-gallery mwm-only-mobile swiper" id="<?php echo esc_attr($mobile_swiper_id); ?>" data-mwm-product-mobile-gallery>
			<div class="swiper-wrapper">
				<?php foreach ($image_ids as $idx => $img_id): ?>
					<?php
					$full_src = wp_get_attachment_image_url((int) $img_id, 'large');
					$full_srcset = wp_get_attachment_image_srcset((int) $img_id, 'large');
					$full_sizes = wp_get_attachment_image_sizes((int) $img_id, 'large');
					if (!$full_src) {
						continue;
					}
					$alt = (string) trim((string) get_post_meta((int) $img_id, '_wp_attachment_image_alt', true));
					if ($alt === '') {
						$alt = sprintf(
							/* translators: %d: image index */
							__('Imagen %d', 'mwm-author-mowomo'),
							(int) $idx + 1
						);
					}
					?>
					<div class="swiper-slide">
						<img
							class="mwm-single-product__mobile-image"
							src="<?php echo esc_url((string) $full_src); ?>"
							<?php if ($full_srcset): ?> srcset="<?php echo esc_attr((string) $full_srcset); ?>" <?php endif; ?>
							<?php if ($full_sizes): ?> sizes="<?php echo esc_attr((string) $full_sizes); ?>" <?php endif; ?>
							alt="<?php echo esc_attr($alt); ?>"
							loading="<?php echo $idx === 0 ? 'eager' : 'lazy'; ?>"
							decoding="async"
						>
					</div>
				<?php endforeach; ?>
			</div>
			<!-- <div class="swiper-pagination"></div> -->
		</div>

		<?php
		$thumbs_swiper_id = 'mwm-single-product-thumbs-' . $product_id;
		$thumbs_prev_id = $thumbs_swiper_id . '-prev';
		$thumbs_next_id = $thumbs_swiper_id . '-next';
		?>
		<div class="mwm-single-product__thumbs-wrap mwm-only-desktop" data-mwm-single-product-thumbs>
			<button type="button" class="mwm-single-product__thumbs-nav mwm-single-product__thumbs-nav--prev" id="<?php echo esc_attr($thumbs_prev_id); ?>" aria-label="<?php echo esc_attr__('Anterior', 'mwm-author-mowomo'); ?>">
				<span aria-hidden="true">‹</span>
			</button>

			<div class="mwm-single-product__thumbs mwm-single-product__thumbs-swiper swiper" id="<?php echo esc_attr($thumbs_swiper_id); ?>" data-mwm-thumbs-swiper data-mwm-thumbs-prev="#<?php echo esc_attr($thumbs_prev_id); ?>" data-mwm-thumbs-next="#<?php echo esc_attr($thumbs_next_id); ?>" role="list">
				<div class="swiper-wrapper">
					<?php foreach ($image_ids as $idx => $img_id): ?>
						<?php
						$thumb_src = wp_get_attachment_image_url((int) $img_id, 'woocommerce_thumbnail');
						$full_src = wp_get_attachment_image_url((int) $img_id, 'large');
						$full_srcset = wp_get_attachment_image_srcset((int) $img_id, 'large');
						$full_sizes = wp_get_attachment_image_sizes((int) $img_id, 'large');
						if (!$thumb_src || !$full_src) {
							continue;
						}
						$thumb_alt = (string) trim((string) get_post_meta((int) $img_id, '_wp_attachment_image_alt', true));
						if ($thumb_alt === '') {
							$thumb_alt = sprintf(
								/* translators: %d: thumb index */
								__('Miniatura %d', 'mwm-author-mowomo'),
								(int) $idx + 1
							);
						}
						?>
						<div class="swiper-slide">
							<button type="button" class="mwm-single-product__thumb<?php echo $idx === 0 ? ' is-active' : ''; ?>"
								data-mwm-product-src="<?php echo esc_url($full_src); ?>" <?php if ($full_srcset): ?>
									data-mwm-product-srcset="<?php echo esc_attr((string) $full_srcset); ?>" <?php endif; ?> <?php if ($full_sizes): ?> data-mwm-product-sizes="<?php echo esc_attr((string) $full_sizes); ?>" <?php endif; ?>
								data-mwm-product-alt="<?php echo esc_attr($thumb_alt); ?>"
								aria-label="<?php echo esc_attr($thumb_alt); ?>"
								aria-pressed="<?php echo $idx === 0 ? 'true' : 'false'; ?>">
								<img src="<?php echo esc_url($thumb_src); ?>" alt="" width="70" height="70" loading="lazy" decoding="async">
							</button>
						</div>
					<?php endforeach; ?>
				</div>
			</div>

			<button type="button" class="mwm-single-product__thumbs-nav mwm-single-product__thumbs-nav--next" id="<?php echo esc_attr($thumbs_next_id); ?>" aria-label="<?php echo esc_attr__('Siguiente', 'mwm-author-mowomo'); ?>">
				<span aria-hidden="true">›</span>
			</button>
		</div>
	<?php endif; ?>

	<div class="mwm-single-product__main-img">
		<img id="mwm-single-product-main-image-<?php echo esc_attr((string) $product_id); ?>"
			class="mwm-single-product__main-image" src="<?php echo esc_url((string) $main_src); ?>" <?php if ($main_srcset): ?> srcset="<?php echo esc_attr((string) $main_srcset); ?>" <?php endif; ?> <?php if ($main_sizes): ?> sizes="<?php echo esc_attr((string) $main_sizes); ?>" <?php endif; ?>
			alt="<?php echo esc_attr($main_alt); ?>" loading="eager" decoding="async">
	</div>
</div>

<?php if ($short_desc): ?>
	<div class="mwm-single-product__short-cort">
		<?php echo wp_kses_post(wpautop($short_desc)); ?>
	</div>
<?php endif; ?>