<?php
/**
 * Template: Category (todas las categorías)
 *
 * @package mwm-author-mowomo
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$term    = get_queried_object();
$term_id = isset( $term->term_id ) ? (int) $term->term_id : 0;

$keys = function_exists( 'mwm_vittarial_category_meta_keys' ) ? mwm_vittarial_category_meta_keys() : array();

$hero_image_id   = $term_id > 0 && isset( $keys['image_id'] ) ? (int) get_term_meta( $term_id, (string) $keys['image_id'], true ) : 0;
$title           = $term_id > 0 && isset( $keys['title'] ) ? (string) get_term_meta( $term_id, (string) $keys['title'], true ) : '';

$content_wysiwyg = $term_id > 0 && isset( $keys['desc'] ) ? (string) get_term_meta( $term_id, (string) $keys['desc'], true ) : '';
$blockquote      = $term_id > 0 && isset( $keys['quote'] ) ? (string) get_term_meta( $term_id, (string) $keys['quote'], true ) : '';
$shortcode       = $term_id > 0 && isset( $keys['shortcode'] ) ? (string) get_term_meta( $term_id, (string) $keys['shortcode'], true ) : '';

$allowed_inline = function_exists( 'mwm_vittarial_category_allowed_inline_html' )
	? mwm_vittarial_category_allowed_inline_html()
	: array(
		'span'   => array(
			'style' => true,
			'class' => true,
		),
		'br'     => array(),
		'em'     => array(),
		'strong' => array(),
	);

$paged = max( 1, (int) get_query_var( 'paged' ) );

$category_query = new WP_Query(
	array(
		'post_type'           => 'post',
		'posts_per_page'      => 2,
		'paged'               => $paged,
		'ignore_sticky_posts' => true,
		'cat'                 => $term_id > 0 ? $term_id : 0,
	)
);
?>

<main id="primary" class="mwm-category-main">
	<section class="wp-block-mwm-hero-category">
		<div class="mwm-max-1 mwm-hero-category__inner">
			<div class="mwm-hero-category__header">
				<div class="mwm-hero-category__content">
					<h1 class="mwm-hero-category__title is-style-h1">
						<?php if ( ! empty( $title ) ) : ?>
							<?php echo wp_kses( $title, $allowed_inline ); ?>
						<?php else : ?>
							<?php single_cat_title(); ?>
						<?php endif; ?>
					</h1>
	
					<?php if ( ! empty( $content_wysiwyg ) ) : ?>
						<div class="mwm-hero-category__description">
							<?php
								// Asegura saltos de línea preservados y visibles con <br>
								echo nl2br( esc_html( $content_wysiwyg ) );
							?>
						</div>
					<?php else : ?>
						<?php
						$term_description = term_description( $term_id, 'category' );
						if ( ! empty( $term_description ) ) :
							?>
							<div class="mwm-hero-category__description">
								<?php echo wp_kses_post( wpautop( $term_description ) ); ?>
							</div>
						<?php endif; ?>
					<?php endif; ?>
				</div>
				<figure class="mwm-hero-category__image-wrap">
					<?php if ( $hero_image_id > 0 ) : ?>
						<?php
						echo wp_get_attachment_image(
							$hero_image_id,
							'full',
							false,
							array(
								'class'    => 'mwm-hero-blog__image',
								'loading'  => 'eager',
								'decoding' => 'async',
							)
						);
						?>
					<?php else : ?>
						<div class="mwm-hero-category__image mwm-hero-category__image--placeholder" aria-hidden="true"></div>
					<?php endif; ?>
					<div class="mwm-hero-category__overlay" aria-hidden="true"></div>
				</figure>
			</div>

		</div>
	</section>

	<?php get_search_form(); ?>

	<section class="mwm-category-loop">
		<div class="mwm-max-1">

			<?php if ( $category_query->have_posts() ) : ?>
				<div class="mwm-blog-grid">
					<?php
					while ( $category_query->have_posts() ) :
						$category_query->the_post();
						get_template_part( 'template-parts/mwm-card-blog' );
					endwhile;
					?>
				</div>

				<?php
				$total_pages  = (int) ( $category_query->max_num_pages ?? 1 );
				$current_page = $paged;

				if ( $total_pages > 1 ) :
					$add_args = array();
					$current_search = get_search_query();
					if ( ! empty( $current_search ) ) {
						$add_args['s'] = $current_search;
					}
					if ( $term_id > 0 ) {
						$add_args['cat'] = $term_id;
					}

					$links = paginate_links(
						array(
							'total'     => $total_pages,
							'current'   => $current_page,
							'add_args'  => $add_args,
							'mid_size'  => 1,
							'end_size'  => 1,
							'prev_text' => __( 'Anterior', 'mwm-author-mowomo' ),
							'next_text' => __( 'Siguiente', 'mwm-author-mowomo' ),
							'type'      => 'array',
						)
					);
					?>
					<nav class="mwm-blog-pagination" aria-label="<?php esc_attr_e( 'Paginación', 'mwm-author-mowomo' ); ?>">
						<?php if ( is_array( $links ) ) : ?>
							<ul class="mwm-blog-pagination__list">
								<?php foreach ( $links as $link_html ) : ?>
									<li class="mwm-blog-pagination__item">
										<?php echo wp_kses_post( $link_html ); ?>
									</li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>
					</nav>
				<?php endif; ?>

			<?php else : ?>
				<p class="mwm-category-empty">
					<?php esc_html_e( 'No hay entradas para mostrar.', 'mwm-author-mowomo' ); ?>
				</p>
			<?php endif; ?>

			<?php wp_reset_postdata(); ?>
		</div>
	</section>

	<?php if ( ! empty( $blockquote ) ) : ?>
		<div class="mwm-max-1 mwm-category-quote-top">
			<blockquote class="mwm-category-quote-top__inner">
				<?php echo wp_kses_post( wpautop( $blockquote ) ); ?>
			</blockquote>
		</div>
	<?php endif; ?>

	<?php if ( ! empty( $shortcode ) ) : ?>
		<section class="mwm-category-block">
			<div class="mwm-max-1">
				<div class="mwm-category-block__inner">
					<?php
					$category_pattern_id = absint( $shortcode );
					if ( $category_pattern_id > 0 ) {
						echo do_blocks( '<!-- wp:block {"ref":' . $category_pattern_id . '} /-->' );
					} else {
						echo do_shortcode( $shortcode );
					}
					?>
				</div>
			</div>
		</section>
	<?php endif; ?>
</main>

<?php get_footer(); ?>

