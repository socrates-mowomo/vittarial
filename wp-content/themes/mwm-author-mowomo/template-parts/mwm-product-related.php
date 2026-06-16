<?php
/**
 * Template part: Related products (Woo single)
 *
 * Expected vars:
 * - $product (WC_Product)
 */
defined( 'ABSPATH' ) || exit;

if ( ! isset( $product ) || ! $product instanceof WC_Product ) {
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

if ( empty( $related_ids ) ) {
	return;
}

$related_query = new WP_Query(
	array(
		'post_type'           => 'product',
		'post__in'            => $related_ids,
		'orderby'             => 'post__in',
		'posts_per_page'      => 4,
		'ignore_sticky_posts' => 1,
	)
);

if ( ! $related_query->have_posts() ) {
	return;
}
?>

<section class="mwm-wc-related" aria-label="<?php echo esc_attr_x( 'Productos relacionados', 'related products', 'mwm-author-mowomo' ); ?>">
	<div class="mwm-wc-related__inner mwm-max-1">
		<h2 class="mwm-wc-related__title"><?php esc_html_e( 'Productos relacionados', 'mwm-author-mowomo' ); ?></h2>

		<?php woocommerce_product_loop_start(); ?>

		<?php
		// Oculta las valoraciones por estrellas en estas cards relacionadas.
		remove_action( 'woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_rating', 5 );
		while ( $related_query->have_posts() ) {
			$related_query->the_post();
			wc_get_template_part( 'content', 'product' );
		}
		add_action( 'woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_rating', 5 );
		wp_reset_postdata();
		?>

		<?php woocommerce_product_loop_end(); ?>
	</div>
</section>

