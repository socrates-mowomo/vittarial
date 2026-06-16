<?php
/**
 * WooCommerce single product layout (hooks-based).
 */
defined('ABSPATH') || exit;

/**
 * Register single product layout hooks.
 */
add_action('wp', function () {
	if (!function_exists('is_product') || !is_product()) {
		return;
	}

	// Remove default single-product pieces; we render our own layout.
	remove_action('woocommerce_before_single_product_summary', 'woocommerce_show_product_sale_flash', 10);
	remove_action('woocommerce_before_single_product_summary', 'woocommerce_show_product_images', 20);

	remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_title', 5);
	remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_rating', 10);
	remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_price', 10);
	remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_excerpt', 20);
	remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_add_to_cart', 30);
	remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40);
	remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_sharing', 50);

	remove_action('woocommerce_after_single_product_summary', 'woocommerce_output_product_data_tabs', 10);
	remove_action('woocommerce_after_single_product_summary', 'woocommerce_upsell_display', 15);
	remove_action('woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20);

	// Our layout.
	add_action('woocommerce_single_product_summary', 'mwm_wc_single_product_render_hero', 5);
	add_action('woocommerce_after_single_product_summary', 'mwm_wc_single_product_render_tabs', 10);
	add_action('woocommerce_after_single_product_summary', 'mwm_wc_single_product_render_related', 20);
}, 20);

/**
 * Hero (media + summary) matching Vittarial design.
 */
function mwm_wc_single_product_render_hero(): void
{
	global $product;

	if (!$product instanceof WC_Product) {
		return;
	}

	$product_id = (int) $product->get_id();

	$subtitle = (string) get_post_meta($product_id, 'mwm_product_subtitle', true);
	$subtitle = trim(wp_strip_all_tags($subtitle));

	$brochure_url = (string) get_post_meta($product_id, 'mwm_product_brochure_url', true);
	$brochure_url = $brochure_url ? esc_url($brochure_url) : '';

	$sample_label = (string) get_post_meta($product_id, 'mwm_product_sample_label', true);
	$sample_label = trim(wp_strip_all_tags($sample_label));

	$highlight_1 = (string) get_post_meta($product_id, 'mwm_product_highlight_1', true);
	$highlight_2 = (string) get_post_meta($product_id, 'mwm_product_highlight_2', true);
	$highlight_1 = trim(wp_strip_all_tags($highlight_1));
	$highlight_2 = trim(wp_strip_all_tags($highlight_2));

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
	?>
	<section class="mwm-wc-product-hero">
		<div class="mwm-max-1">
			<div class="mwm-wc-product-hero__inner">
				<div class="mwm-wc-product-hero__breadcrumbs">
					<?php
					if (function_exists('woocommerce_breadcrumb')) {
						woocommerce_breadcrumb(
							array(
								'wrap_before' => '<nav class="woocommerce-breadcrumb" aria-label="' . esc_attr__('Breadcrumb', 'mwm-author-mowomo') . '"><ul class="mwm-wc-product-hero__crumbs">',
								'wrap_after' => '</ul></nav>',
								'before' => '<li class="mwm-wc-product-hero__crumb">',
								'after' => '</li>',
								'delimiter' => '',
							)
						);
					}
					?>
				</div>
	
				<div class="mwm-wc-product-hero__grid">
					<div class="mwm-wc-product-hero__media">
						<?php if (!empty($image_ids)): ?>
							<div class="mwm-wc-product-hero__thumbs" role="list">
								<?php foreach ($image_ids as $idx => $img_id): ?>
									<?php
									$thumb_src = wp_get_attachment_image_url($img_id, 'woocommerce_thumbnail');
									$full_src = wp_get_attachment_image_url($img_id, 'large');
									if (!$thumb_src || !$full_src) {
										continue;
									}
									?>
									<button class="mwm-wc-product-hero__thumb" type="button"
										data-mwm-product-thumb="<?php echo esc_attr($full_src); ?>"
										aria-label="<?php echo esc_attr(sprintf(__('Ver imagen %d', 'mwm-author-mowomo'), $idx + 1)); ?>">
										<img class="mwm-wc-product-hero__thumb-img" src="<?php echo esc_url($thumb_src); ?>" alt="">
									</button>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>
	
						<figure class="mwm-wc-product-hero__image">
							<img id="mwm-wc-product-main-image" class="mwm-wc-product-hero__image-img"
								src="<?php echo esc_url($main_src); ?>" <?php if ($main_srcset): ?>
									srcset="<?php echo esc_attr($main_srcset); ?>" <?php endif; ?> 	<?php if ($main_sizes): ?>
									sizes="<?php echo esc_attr($main_sizes); ?>" <?php endif; ?> alt="" loading="eager"
								decoding="async">
						</figure>
	
						<?php if ($sample_label): ?>
							<div class="mwm-wc-product-hero__sample">
								<?php echo esc_html($sample_label); ?>
							</div>
						<?php endif; ?>
					</div>
	
					<div class="mwm-wc-product-hero__summary">
						<h1 class="mwm-wc-product-hero__title"><?php the_title(); ?></h1>
	
						<?php if ($subtitle): ?>
							<p class="mwm-wc-product-hero__subtitle"><?php echo esc_html($subtitle); ?></p>
						<?php endif; ?>

						<div class="mwm-wc-product-hero__meta">
							<div class="mwm-wc-product-hero__price">
								<?php woocommerce_template_single_price(); ?>
							</div>

							<div class="mwm-wc-product-hero__rating" aria-label="<?php echo esc_attr__('Valoración', 'mwm-author-mowomo'); ?>">
								<div class="mwm-wc-product-hero__rating-badge">
									<?php if ($product->get_rating_count() > 0): ?>
										<?php woocommerce_template_single_rating(); ?>
									<?php else: ?>
										<span class="mwm-wc-product-hero__stars" aria-hidden="true">
											<?php for ($i = 0; $i < 5; $i++): ?>
												<svg class="mwm-wc-product-hero__star" width="16" height="16" viewBox="0 0 24 24" fill="none"
													xmlns="http://www.w3.org/2000/svg">
													<path
														d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21 12 17.27z"
														fill="currentColor" />
												</svg>
											<?php endfor; ?>
										</span>
									<?php endif; ?>
								</div>
							</div>
						</div>
	
						<?php
						$short_desc = $product->get_short_description();
						if ($short_desc):
							?>
							<div class="mwm-wc-product-hero__desc">
								<?php echo wp_kses_post(wpautop($short_desc)); ?>
							</div>
						<?php endif; ?>
	
						<div class="mwm-wc-product-hero__add">
							<?php woocommerce_template_single_add_to_cart(); ?>
						</div>
	
						<div class="mwm-wc-product-hero__actions">
							<?php if ($brochure_url): ?>
								<a class="mwm-wc-product-hero__btn" href="<?php echo esc_url($brochure_url); ?>" target="_blank"
									rel="noopener noreferrer">
									<?php esc_html_e('Descargar folleto', 'mwm-author-mowomo'); ?>
								</a>
							<?php endif; ?>
	
							<button class="mwm-wc-product-hero__btn" type="button"
								data-mwm-share="<?php echo esc_attr(get_permalink($product_id)); ?>">
								<?php esc_html_e('Compartir', 'mwm-author-mowomo'); ?>
							</button>
						</div>
	
						<?php if ($highlight_1 || $highlight_2): ?>
							<ul class="mwm-wc-product-hero__highlights">
								<?php if ($highlight_1): ?>
									<li class="mwm-wc-product-hero__highlight"><?php echo esc_html($highlight_1); ?></li>
								<?php endif; ?>
								<?php if ($highlight_2): ?>
									<li class="mwm-wc-product-hero__highlight"><?php echo esc_html($highlight_2); ?></li>
								<?php endif; ?>
							</ul>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</div>
	</section>

	<script>
		(() => {
			const root = document.querySelector('#product-<?php echo esc_js((string) $product_id); ?>');
			if (!root) return;

			const main = root.querySelector('#mwm-wc-product-main-image');
			if (main) {
				root.querySelectorAll('[data-mwm-product-thumb]').forEach((btn) => {
					btn.addEventListener('click', () => {
						const src = btn.getAttribute('data-mwm-product-thumb');
						if (src) main.setAttribute('src', src);
					});
				});
			}

			const shareBtn = root.querySelector('[data-mwm-share]');
			if (shareBtn) {
				shareBtn.addEventListener('click', async () => {
					const url = shareBtn.getAttribute('data-mwm-share') || window.location.href;
					try {
						if (navigator.share) {
							await navigator.share({ url });
							return;
						}
					} catch (e) { }
					try {
						await navigator.clipboard.writeText(url);
						shareBtn.classList.add('is-copied');
						setTimeout(() => shareBtn.classList.remove('is-copied'), 1200);
					} catch (e) {
						window.prompt('Copia este enlace:', url);
					}
				});
			}
		})();
	</script>
	<?php
}

/**
 * Tabs matching Vittarial design (custom UI; content comes from Woo tabs filter).
 */
function mwm_wc_single_product_render_tabs(): void
{
	$tabs = apply_filters('woocommerce_product_tabs', array());
	if (empty($tabs)) {
		return;
	}

	$tabs = array_filter(
		$tabs,
		static function ($tab) {
			return !empty($tab['callback']);
		}
	);

	if (empty($tabs)) {
		return;
	}

	$tabs = array_slice($tabs, 0, 6, true);
	?>
	<section class="mwm-wc-product-tabs" data-mwm-tabs>

		<div class="mwm-max-1">
			<div class="mwm-wc-product-tabs__nav" role="tablist"
				aria-label="<?php esc_attr_e('Contenido del producto', 'mwm-author-mowomo'); ?>">
				<?php
				$is_first = true;
				foreach ($tabs as $key => $tab):
					$tab_id = 'tab-' . sanitize_title($key);
					?>
					<button class="mwm-wc-product-tabs__tab<?php echo $is_first ? ' is-active' : ''; ?>" type="button"
						role="tab" aria-selected="<?php echo $is_first ? 'true' : 'false'; ?>"
						aria-controls="<?php echo esc_attr($tab_id); ?>" data-mwm-tab="<?php echo esc_attr($tab_id); ?>">
						<?php echo esc_html(wp_strip_all_tags($tab['title'])); ?>
					</button>
					<?php
					$is_first = false;
				endforeach;
				?>
			</div>

			<?php
			$is_first = true;
			foreach ($tabs as $key => $tab):
				$tab_id = 'tab-' . sanitize_title($key);
				?>
				<div id="<?php echo esc_attr($tab_id); ?>"
					class="mwm-wc-product-tabs__panel<?php echo $is_first ? ' is-active' : ''; ?>" role="tabpanel">
					<?php call_user_func($tab['callback'], $key, $tab); ?>
				</div>
				<?php
				$is_first = false;
			endforeach;
			?>
		</div>

	</section>

	<script>
		(() => {
			const tabs = document.querySelector('[data-mwm-tabs]');
			if (!tabs) return;
			const buttons = Array.from(tabs.querySelectorAll('[data-mwm-tab]'));
			const panels = Array.from(tabs.querySelectorAll('.mwm-wc-product-tabs__panel'));
			const activate = (id) => {
				buttons.forEach((b) => {
					const active = b.getAttribute('data-mwm-tab') === id;
					b.classList.toggle('is-active', active);
					b.setAttribute('aria-selected', active ? 'true' : 'false');
				});
				panels.forEach((p) => p.classList.toggle('is-active', p.id === id));
			};
			buttons.forEach((b) => b.addEventListener('click', () => activate(b.getAttribute('data-mwm-tab'))));
		})();
	</script>
	<?php
}

/**
 * Related products section (theme template-part).
 */
function mwm_wc_single_product_render_related(): void
{
	global $product;

	if (!$product instanceof WC_Product) {
		return;
	}

	get_template_part(
		'template-parts/mwm-product-related',
		null,
		array(
			'product' => $product,
		)
	);
}

