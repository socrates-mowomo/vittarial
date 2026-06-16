<?php
/**
 * Single product — title, price, excerpt, add to cart, CTAs, highlights.
 *
 * @package mwm-author-mowomo
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( ! $product instanceof WC_Product ) {
	return;
}

$product_id = (int) $product->get_id();

$downloads = $product->get_downloads();

$subtitle     = trim( wp_strip_all_tags( (string) get_post_meta( $product_id, 'mwm_product_subtitle', true ) ) );
$brochure_url = (string) get_post_meta( $product_id, 'downloads', true );
$brochure_url = $brochure_url ? esc_url( $brochure_url ) : '';

$highlight_1 = trim( wp_strip_all_tags( (string) get_post_meta( $product_id, 'mwm_product_highlight_1', true ) ) );
$highlight_2 = trim( wp_strip_all_tags( (string) get_post_meta( $product_id, 'mwm_product_highlight_2', true ) ) );

$results = '';
if ( function_exists( 'get_field' ) ) {
	$results = trim( wp_strip_all_tags( (string) get_field( 'mwm_product_results', $product_id ) ) );
}
if ( $results === '' ) {
	$results = trim( wp_strip_all_tags( (string) get_post_meta( $product_id, 'mwm_product_results', true ) ) );
}

$benefits = array();
if ( function_exists( 'have_rows' ) && function_exists( 'get_sub_field' ) ) {
	if ( have_rows( 'mwm_product_benefits', $product_id ) ) {
		while ( have_rows( 'mwm_product_benefits', $product_id ) ) {
			the_row();
			$text = trim( wp_strip_all_tags( (string) get_sub_field( 'benefit_text' ) ) );
			if ( $text !== '' ) {
				$benefits[] = $text;
			}
		}
	}
}

$modalities = array();
if ( function_exists( 'have_rows' ) && function_exists( 'get_sub_field' ) ) {
	if ( have_rows( 'mwm_product_modality', $product_id ) ) {
		while ( have_rows( 'mwm_product_modality', $product_id ) ) {
			the_row();
			$text = trim( wp_strip_all_tags( (string) get_sub_field( 'modality_text' ) ) );
			if ( $text !== '' ) {
				$modalities[] = $text;
			}
		}
	}
}

$long_desc = $product->get_description();
?>

<div class="mwm-single-product__information">
	<h1 class="mwm-single-product__title is-style-h1"><?php the_title(); ?></h1>
	
	<?php if ( $subtitle !== '' ) : ?>
		<h2 class="mwm-single-product__subtitle is-style-h2"><?php echo esc_html( $subtitle ); ?></h2>
	<?php endif; ?>
	
	<div class="mwm-single-product__price is-style-h3">
		<span class="mwm-single-product__price-label">
			Desde
		</span>
		<?php woocommerce_template_single_price(); ?>

		<!-- <div class="woocommerce">
			<div class="comment-form-rating">
				<select name="rating" id="rating" required style="display:none;">
					<option value=""><?php esc_html_e( 'Puntuar…', 'woocommerce' ); ?></option>
					<option value="5">5</option>
					<option value="4">4</option>
					<option value="3">3</option>
					<option value="2">2</option>
					<option value="1">1</option>
				</select>
			</div>
		</div> -->
	</div>
	
	<?php if ( $long_desc ) : ?>
		<div class="mwm-single-product__short-desc">
			<?php echo wp_kses_post( wpautop( $long_desc ) ); ?>
		</div>
	<?php endif; ?>
	
	<div class="mwm-single-product__actions">
		<div class="mwm-single-product__add-to-cart-wrap">
			<?php woocommerce_template_single_add_to_cart(); ?>
		</div>
	
		<div class="mwm-single-product__secondary-actions">
			<?php if ( !empty($downloads) ) : ?>
				<?php foreach ( $downloads as $download ) : ?>
					<a download class="mwm-single-product__btn mwm-single-product__btn--outline" href="<?php echo esc_url( $download['data']['file'] ); ?>" target="_blank" rel="noopener noreferrer">
						<?= $download['data']['name'] ?>
					</a>
				<?php endforeach; ?>
			<?php endif; ?>
	
			<button
				type="button"
				class="mwm-single-product__btn mwm-single-product__btn--outline"
				data-mwm-share="<?php echo esc_attr( get_permalink( $product_id ) ); ?>"
			>
				<?php esc_html_e( 'Compartir', 'mwm-author-mowomo' ); ?>
			</button>
		</div>
	</div>
	
	<?php if ( $highlight_1 || $highlight_2 ) : ?>
		<div class="mwm-single-product__features">
			<?php if ( $highlight_1 ) : ?>
				<div class="mwm-single-product__feature">
					<span class="mwm-single-product__feature-icon" aria-hidden="true">
						<?php get_template_part( 'assets/images/icons/submit' ); ?>
					</span>
					<span><?php echo esc_html( $highlight_1 ); ?></span>
				</div>
			<?php endif; ?>
			<?php if ( $highlight_2 ) : ?>
				<div class="mwm-single-product__feature">
					<span class="mwm-single-product__feature-icon" aria-hidden="true">
						<?php get_template_part( 'assets/images/icons/hours' ); ?>
					</span>
					<span><?php echo esc_html( $highlight_2 ); ?></span>
				</div>
			<?php endif; ?>
		</div>
	<?php endif; ?>

	<?php if ( $results !== '' ) : ?>
		<div class="mwm-single-product__results">
			<span class="mwm-single-product__results-icon">
				<?php get_template_part( 'assets/images/icons/result' ); ?>
			</span>
			<span class="mwm-single-product__results-text"><?php echo esc_html( $results ); ?></span>
		</div>
	<?php endif; ?>

	<?php if ( ! empty( $benefits ) || ! empty( $modalities ) ) : ?>
		<div class="mwm-single-product__highlights">
			<?php if ( ! empty( $benefits ) ) : ?>
				<div class="mwm-single-product__highlight">
					<span class="mwm-single-product__highlight-title is-style-h3"><?php esc_html_e( 'Beneficios', 'mwm-author-mowomo' ); ?></span>
					<ul class="mwm-single-product__highlight-list">
						<?php foreach ( $benefits as $benefit ) : ?>
							<li class="mwm-single-product__highlight-item"><?php echo esc_html( $benefit ); ?></li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endif; ?>

			<?php if ( ! empty( $modalities ) ) : ?>
				<div class="mwm-single-product__highlight">
					<span class="mwm-single-product__highlight-title is-style-h3"><?php esc_html_e( 'Modalidad', 'mwm-author-mowomo' ); ?></span>
					<ul class="mwm-single-product__highlight-list">
						<?php foreach ( $modalities as $modality ) : ?>
							<li class="mwm-single-product__highlight-item"><?php echo esc_html( $modality ); ?></li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endif; ?>
		</div>
	<?php endif; ?>
</div>

<script>
(() => {
	const root = document.querySelector('#product-<?php echo esc_js( (string) $product_id ); ?>');
	if (!root) return;
	const shareBtn = root.querySelector('[data-mwm-share]');
	if (!shareBtn) return;
	shareBtn.addEventListener('click', async () => {
		const url = shareBtn.getAttribute('data-mwm-share') || window.location.href;
		try {
			if (navigator.share) {
				await navigator.share({ url });
				return;
			}
		} catch (e) {}
		try {
			await navigator.clipboard.writeText(url);
			shareBtn.classList.add('is-copied');
			setTimeout(() => shareBtn.classList.remove('is-copied'), 1200);
		} catch (e) {
			window.prompt('<?php echo esc_js( __( 'Copia este enlace:', 'mwm-author-mowomo' ) ); ?>', url);
		}
	});
})();
</script>
