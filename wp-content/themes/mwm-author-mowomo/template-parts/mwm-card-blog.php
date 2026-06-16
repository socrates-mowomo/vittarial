<?php
/**
 * Template part: Card blog (loop item)
 *
 * Requiere estar dentro del Loop.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$post_id = get_the_ID();
if ( ! $post_id ) {
	return;
}

$permalink = get_permalink( $post_id );

$thumb_url = get_the_post_thumbnail_url( $post_id, 'large' );
if ( ! $thumb_url ) {
	$thumb_url = 'https://placehold.co/612x350';
}

$categories = get_the_category( $post_id );
$category   = ( ! empty( $categories ) && ! is_wp_error( $categories ) ) ? $categories[0] : null;
$cat_name   = $category ? $category->name : '';

$title   = get_the_title( $post_id );
$excerpt = get_the_excerpt( $post_id );

// Formato similar a "11 de Diciembre de 2025" (i18n).
$date_text = get_the_date( 'j \\d\\e F \\d\\e Y', $post_id );

$author_text = get_the_author_meta( 'display_name', (int) get_post_field( 'post_author', $post_id ) );
?>

<div style="width: 100%; padding: 16px; border-radius: 16px; outline: 1px #DCDCDC solid; outline-offset: -1px; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 24px; display: inline-flex">
	<div style="align-self: stretch; height: 350px; position: relative; overflow: hidden; border-radius: 8px; background-image: url(<?php echo esc_url( $thumb_url ); ?>); background-size: cover; background-position: center;">
		<a href="<?php echo esc_url( $permalink ); ?>" style="display:block; width: 100%; height: 100%;" aria-label="<?php echo esc_attr( $title ); ?>">
			<img style="width: 100%; height: 100%; left: 0; top: 0; position: absolute; object-fit: cover;" src="<?php echo esc_url( $thumb_url ); ?>" alt="<?php echo esc_attr( $title ); ?>" loading="lazy" />
		</a>
	</div>
	<div style="align-self: stretch; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 16px; display: flex">
		<div style="align-self: stretch; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 8px; display: flex">
			<div style="align-self: stretch; justify-content: flex-start; align-items: center; gap: 16px; display: inline-flex">
				<?php if ( $cat_name ) : ?>
					<div style="padding: 8px; background: #C9EBE6; overflow: hidden; border-radius: 4px; justify-content: flex-start; align-items: center; display: flex">
						<div style="color: #415C6B; font-size: 14px; font-family: Urbanist; font-weight: 400; line-height: 14px; word-wrap: break-word">
							<?php echo esc_html( $cat_name ); ?>
						</div>
					</div>
				<?php endif; ?>
			</div>
			<div style="align-self: stretch; color: #102E3E; font-size: 24px; font-family: Outfit; font-weight: 400; line-height: 24px; word-wrap: break-word">
				<a href="<?php echo esc_url( $permalink ); ?>" style="color: inherit; text-decoration: none;" aria-label="<?php echo esc_attr( $title ); ?>">
					<?php echo esc_html( $title ); ?>
				</a>
			</div>
		</div>
		<?php if ( $excerpt ) : ?>
			<div style="align-self: stretch; color: #415C6B; font-size: 14px; font-family: Urbanist; font-weight: 400; line-height: 16.80px; word-wrap: break-word">
				<?php echo esc_html( $excerpt ); ?>
			</div>
		<?php endif; ?>
		<div style="justify-content: flex-start; align-items: flex-start; gap: 24px; display: inline-flex">
			<?php if ( $date_text ) : ?>
				<div style="text-align: center; color: #25DBBF; font-size: 14px; font-family: Urbanist; font-weight: 700; line-height: 16.80px; word-wrap: break-word">
					<?php echo esc_html( $date_text ); ?>
				</div>
			<?php endif; ?>
			<?php if ( $author_text ) : ?>
				<div style="text-align: center; color: #25DBBF; font-size: 14px; font-family: Urbanist; font-weight: 700; line-height: 16.80px; word-wrap: break-word">
					<?php echo esc_html( sprintf( 'Escrito por %s', $author_text ) ); ?>
				</div>
			<?php endif; ?>
		</div>
		<div style="justify-content: flex-start; align-items: center; gap: 8px; display: inline-flex">
			<a href="<?php echo esc_url( $permalink ); ?>" style="display: inline-flex; justify-content: flex-start; align-items: center; gap: 8px; color: inherit; text-decoration: none;" aria-label="<?php echo esc_attr( sprintf( 'Leer más: %s', $title ) ); ?>">
				<div style="color: var(--vit-dark); font-size: 16px; font-family: Urbanist; font-weight: 600; word-wrap: break-word">Leer más</div>
				<?php include get_template_directory() . '/assets/images/icons/arrow-rigth.php'; ?>
			</a>
		</div>
	</div>
</div>

