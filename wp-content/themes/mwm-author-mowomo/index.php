<?php
if (!defined('ABSPATH')) {
	exit;
}

get_header();

$blog_title = (string) get_theme_mod('vittarial_blog_title', '');
$blog_description = (string) get_theme_mod('vittarial_blog_description', '');
$blog_quote = (string) get_theme_mod('vittarial_blog_quote', '');
$blog_pattern_top = (string) get_theme_mod('vittarial_blog_categories', '');
$blog_block = (string) get_theme_mod('vittarial_blog_block', '');

$posts_page_id = (int) get_option('page_for_posts');
$hero_image_id = 0;
if ($posts_page_id > 0) {
	$hero_image_id = (int) get_post_thumbnail_id($posts_page_id);
}
?>

<main id="primary" class="mwm-blog-main">
	<section class="wp-block-mwm-hero-blog">
		<div class="mwm-max-1 mwm-hero-blog__inner">
			<div class="mwm-hero-blog__header">
				<h1 class="mwm-hero-blog__title">
					<?php echo esc_html($blog_title ?: __('Blog', 'mwm-author-mowomo')); ?>
				</h1>

				<?php if (!empty($blog_description)): ?>
					<p class="mwm-hero-blog__description">
						<?php echo esc_html($blog_description); ?>
					</p>
				<?php endif; ?>
			</div>

			<div class="mwm-hero-blog__image-wrap">
				<?php if ($hero_image_id > 0): ?>
					<?php
					echo wp_get_attachment_image(
						$hero_image_id,
						'full',
						false,
						array(
							'class' => 'mwm-hero-blog__image',
							'loading' => 'eager',
							'decoding' => 'async',
						)
					);
					?>
				<?php else: ?>
					<div class="mwm-hero-blog__image mwm-hero-blog__image--placeholder" aria-hidden="true"></div>
				<?php endif; ?>
				<div class="mwm-hero-blog__overlay" aria-hidden="true"></div>
			</div>
		</div>
	</section>


	

	<?php if (!empty($blog_pattern_top)): ?>
		<section class="mwm-blog-block mwm-blog-block--top">
			<div class="mwm-blog-block__inner">
				<?php
				$blog_pattern_top_id = absint($blog_pattern_top);
				if ($blog_pattern_top_id > 0) {
					echo do_blocks('<!-- wp:block {"ref":' . $blog_pattern_top_id . '} /-->');
				}
				?>
			</div>
		</section>
	<?php endif; ?>

	<section class="mwm-blog-loop">
		<div class="mwm-max-1">

			<?php get_search_form(); ?>

			<?php if (have_posts()): ?>
				<div class="mwm-blog-grid">
					<?php
					while (have_posts()):
						the_post();
						get_template_part('template-parts/mwm-card-blog');
					endwhile;
					?>
				</div>

				<?php
				global $wp_query;
				$total_pages = (int) ($wp_query->max_num_pages ?? 1);
				$current_page = max(1, (int) get_query_var('paged'));

				if ($total_pages > 1):
					$links = paginate_links(
						array(
							'total' => $total_pages,
							'current' => $current_page,
							'mid_size' => 1,
							'end_size' => 1,
							'prev_text' => __('Anterior', 'mwm-author-mowomo'),
							'next_text' => __('Siguiente', 'mwm-author-mowomo'),
							'type' => 'array',
						)
					);
					?>
					<nav class="mwm-blog-pagination" aria-label="<?php esc_attr_e('Paginación', 'mwm-author-mowomo'); ?>">
						<?php if (is_array($links)): ?>
							<ul class="mwm-blog-pagination__list">
								<?php foreach ($links as $link_html): ?>
									<li class="mwm-blog-pagination__item">
										<?php echo wp_kses_post($link_html); ?>
									</li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>
					</nav>
				<?php endif; ?>

			<?php else: ?>
				<p class="mwm-blog-empty">
					<?php esc_html_e('No hay entradas para mostrar.', 'mwm-author-mowomo'); ?>
				</p>
			<?php endif; ?>
		</div>
		<?php if (!empty($blog_quote)): ?>
			<div class="mwm-max-1 mwm-blog-quote-top">
				<blockquote class="mwm-blog-quote-top__inner">
					<?php echo wp_kses_post(wpautop($blog_quote)); ?>
				</blockquote>
			</div>
		<?php endif; ?>
	</section>


	<?php if (!empty($blog_block)): ?>
		<section class="mwm-blog-block">
			<div class="mwm-blog-block__inner">
				<?php
				$blog_pattern_id = absint($blog_block);
				if ($blog_pattern_id > 0) {
					echo do_blocks('<!-- wp:block {"ref":' . $blog_pattern_id . '} /-->');
				} else {
					echo do_shortcode($blog_block);
				}
				?>
			</div>
		</section>
	<?php endif; ?>
</main>

<?php get_footer(); ?>