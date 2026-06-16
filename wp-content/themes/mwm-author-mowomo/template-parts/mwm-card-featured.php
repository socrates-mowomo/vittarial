<?php
/**
 * Template part: tarjeta destacada (post + nombre de categoría)
 *
 * Datos: set_query_var( 'mwm_post_featured_card', array( 'post_id', 'category_name' ) ) antes de get_template_part.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$card = get_query_var( 'mwm_post_featured_card' );
if ( ! is_array( $card ) ) {
	return;
}

$post_id       = isset( $card['post_id'] ) ? (int) $card['post_id'] : 0;
$category_name = isset( $card['category_name'] ) ? (string) $card['category_name'] : '';

if ( $post_id <= 0 || '' === $category_name ) {
	return;
}

$permalink = get_permalink( $post_id );
if ( ! $permalink ) {
	return;
}

$thumb_url = get_the_post_thumbnail_url( $post_id, 'large' );
if ( ! $thumb_url ) {
	$thumb_url = 'https://placehold.co/644x400';
}

$excerpt = get_the_excerpt( $post_id );
$excerpt = is_string( $excerpt ) ? trim( wp_strip_all_tags( $excerpt ) ) : '';

$style = 'background-image: linear-gradient(0deg, rgba(16, 46, 62, 0.4) 0%, rgba(16, 46, 62, 0.4) 100%), url(' . esc_url( $thumb_url ) . ');';
?>

<a class="mwm-post-featured__card" href="<?php echo esc_url( $permalink ); ?>" style="<?php echo esc_attr( $style ); ?>">
	<span class="mwm-post-featured__card-inner">
		<span class="mwm-post-featured__card-title"><?php echo esc_html( $category_name ); ?></span>
		<?php if ( '' !== $excerpt ) : ?>
			<span class="mwm-post-featured__card-excerpt"><?php echo esc_html( $excerpt ); ?></span>
		<?php endif; ?>
		<span class="mwm-post-featured__card-cta">
			<span class="mwm-post-featured__card-cta-text"><?php echo esc_html__( 'Ver más', 'mwm-author-mowomo' ); ?></span>
			<span class="mwm-post-featured__card-cta-icon" aria-hidden="true">
				<?php include get_template_directory() . '/assets/images/icons/arrow-rigth.php'; ?>
			</span>
		</span>
	</span>
</a>

