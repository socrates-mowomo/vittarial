<?php
/**
 * Single product — details + tabs (WooCommerce product tabs filter).
 *
 * @package mwm-author-mowomo
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( ! $product instanceof WC_Product ) {
	return;
}

$product_id = (int) $product->get_id();

$sample_label = trim( wp_strip_all_tags( (string) get_post_meta( $product_id, 'mwm_product_sample_label', true ) ) );

$tabs = apply_filters( 'woocommerce_product_tabs', array() );
if ( ! is_array( $tabs ) ) {
	$tabs = array();
}

$tabs = array_filter(
	$tabs,
	static function ( $tab ) {
		return is_array( $tab ) && ! empty( $tab['callback'] );
	}
);

if ( empty( $tabs ) && $sample_label === '' ) {
	return;
}

$tabs = array_slice( $tabs, 0, 6, true );
?>

<div class="mwm-single-product__details" data-mwm-product-tabs>
	<?php if ( $sample_label !== '' ) : ?>
		<div class="mwm-single-product__spec-card">
			<strong><?php echo esc_html( $sample_label ); ?></strong>
		</div>
	<?php endif; ?>

	<?php if ( ! empty( $tabs ) ) : ?>
		<div class="mwm-single-product__tabs-nav" role="tablist" aria-label="<?php esc_attr_e( 'Contenido del producto', 'mwm-author-mowomo' ); ?>">
			<?php
			$is_first = true;
			foreach ( $tabs as $key => $tab ) :
				$tab_id = 'mwm-tab-' . sanitize_title( (string) $key );
				$title  = isset( $tab['title'] ) ? wp_strip_all_tags( (string) $tab['title'] ) : '';
				?>
				<button
					type="button"
					class="mwm-single-product__tab<?php echo $is_first ? ' mwm-single-product__tab--active' : ''; ?>"
					role="tab"
					aria-selected="<?php echo $is_first ? 'true' : 'false'; ?>"
					aria-controls="<?php echo esc_attr( $tab_id ); ?>"
					data-mwm-product-tab="<?php echo esc_attr( $tab_id ); ?>"
				>
					<?php echo esc_html( $title ); ?>
				</button>
				<?php
				$is_first = false;
			endforeach;
			?>
		</div>

		<?php
		$is_first = true;
		foreach ( $tabs as $key => $tab ) :
			$tab_id = 'mwm-tab-' . sanitize_title( (string) $key );
			$title  = isset( $tab['title'] ) ? wp_strip_all_tags( (string) $tab['title'] ) : '';
			?>
			<div
				id="<?php echo esc_attr( $tab_id ); ?>"
				class="mwm-single-product__tab-content<?php echo $is_first ? ' mwm-single-product__tab-content--active' : ''; ?>"
				role="tabpanel"
				<?php echo $is_first ? '' : ' hidden'; ?>
			>
				<?php if ( $title !== '' ) : ?>
					<h3 class="mwm-single-product__tab-title is-style-h3"><?php echo esc_html( $title ); ?></h3>
				<?php endif; ?>
				<div class="mwm-single-product__tab-text">
					<?php call_user_func( $tab['callback'], $key, $tab ); ?>
				</div>
			</div>
			<?php
			$is_first = false;
		endforeach;
		?>
	<?php endif; ?>
</div>

<script>
(() => {
	const root = document.querySelector('[data-mwm-product-tabs]');
	if (!root) return;
	const buttons = Array.from(root.querySelectorAll('[data-mwm-product-tab]'));
	const panels = Array.from(root.querySelectorAll('.mwm-single-product__tab-content'));
	const activate = (id) => {
		buttons.forEach((b) => {
			const active = b.getAttribute('data-mwm-product-tab') === id;
			b.classList.toggle('mwm-single-product__tab--active', active);
			b.setAttribute('aria-selected', active ? 'true' : 'false');
		});
		panels.forEach((p) => {
			const active = p.id === id;
			p.classList.toggle('mwm-single-product__tab-content--active', active);
			if (active) p.removeAttribute('hidden');
			else p.setAttribute('hidden', 'hidden');
		});
	};
	buttons.forEach((b) => b.addEventListener('click', () => activate(b.getAttribute('data-mwm-product-tab'))));
})();
</script>
