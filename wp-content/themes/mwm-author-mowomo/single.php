<?php
/**
 * Template: Single post
 *
 * @package mwm-author-mowomo
 */
?>

<?php get_header(); ?>

<main id="primary" class="mwm-single-main">
	<?php while (have_posts()):
		the_post(); ?>

		<div id="post-<?php the_ID(); ?>" <?php post_class('mwm-single'); ?>>
			<section class="mwm-single__header">
				<div class="mwm-max-1">
					<h1 class="mwm-single__title is-style-h1">
						<?php the_title(); ?>
					</h1>

					<?php if (has_excerpt()): ?>
						<div class="mwm-single__excerpt">
							<?php the_excerpt(); ?>
						</div>
					<?php endif; ?>

					<div class="mwm-single__meta">
						<span class="mwm-single__post-date">
							<?php echo esc_html(get_the_date()); ?>
						</span>
						<span class="mwm-single__author-name">
							<?php esc_html_e('Escrito por:', 'mwm-author-mowomo'); ?>
							<?php the_author(); ?>
						</span>
					</div>
				</div>
			</section>

			<?php if (has_post_thumbnail()): ?>
				<figure class="mwm-single__featured-image">
					<?php the_post_thumbnail('full', array('class' => 'mwm-single__img')); ?>
				</figure>
			<?php endif; ?>

			<section class="mwm-single__container">
				<div class="mwm-single__layout">

					<?php
					/**
					 * TOC (índice) basado en headings del contenido (h2/h3).
					 */
					$mwm_build_toc_and_content = static function (string $html): array {
						if (trim($html) === '') {
							return array('toc_html' => '', 'content_html' => $html);
						}

						if (!class_exists('DOMDocument')) {
							return array('toc_html' => '', 'content_html' => $html);
						}

						$doc = new DOMDocument();
						libxml_use_internal_errors(true);
						$doc->loadHTML(
							'<!doctype html><html><head><meta charset="utf-8"></head><body>' . $html . '</body></html>',
							LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
						);
						libxml_clear_errors();

						$body = $doc->getElementsByTagName('body')->item(0);
						if (!$body) {
							return array('toc_html' => '', 'content_html' => $html);
						}

						$items = array();
						$used_ids = array();
						$counter = 0;

						foreach ($body->childNodes as $node) {
							if (!($node instanceof DOMElement)) {
								continue;
							}

							$tag = strtolower($node->tagName);
							if ($tag !== 'h2' && $tag !== 'h3') {
								continue;
							}

							$text = trim($node->textContent ?? '');
							if ($text === '') {
								continue;
							}

							$id = $node->getAttribute('id');
							if ($id === '') {
								$base = sanitize_title($text);
								if ($base === '') {
									$base = 'section';
								}
								$id = $base;
								while (isset($used_ids[$id])) {
									$counter++;
									$id = $base . '-' . $counter;
								}
								$node->setAttribute('id', $id);
							}
							$used_ids[$id] = true;

							$items[] = array(
								'level' => $tag,
								'id' => $id,
								'text' => $text,
							);
						}

						if (empty($items)) {
							return array('toc_html' => '', 'content_html' => $html);
						}

						$toc = '<div style="width: 100%; height: 100%; flex-direction: column; justify-content: flex-start; align-items: flex-start; gap: 8px; display: inline-flex">';
						foreach ($items as $it) {
							$link = '<a href="#' . esc_attr($it['id']) . '" style="text-decoration: none; color: inherit;">' . esc_html($it['text']) . '</a>';

							if ($it['level'] === 'h3') {
								$toc .= '<div style="align-self: stretch; padding-left: 8px; padding-right: 8px; justify-content: center; align-items: center; gap: 8px; display: inline-flex">';
								$toc .= '<div style="flex: 1 1 0; color: var(--vit-slate); font-size: 14px; font-family: Urbanist; font-weight: 400; line-height: 16.80px; word-wrap: break-word">' . $link . '</div>';
								$toc .= '</div>';
								continue;
							}

							$toc .= '<div style="align-self: stretch; color: var(--vit-slate); font-size: 14px; font-family: Urbanist; font-weight: 400; line-height: 16.80px; word-wrap: break-word">';
							$toc .= $link;
							$toc .= '</div>';
						}
						$toc .= '</div>';

						$content_out = '';
						foreach ($body->childNodes as $child) {
							$content_out .= $doc->saveHTML($child);
						}

						return array('toc_html' => $toc, 'content_html' => $content_out);
					};

					$mwm_content_raw = get_the_content();
					$mwm_content_filtered = apply_filters('the_content', $mwm_content_raw);
					$mwm_toc_data = $mwm_build_toc_and_content($mwm_content_filtered);
					$mwm_toc_html = $mwm_toc_data['toc_html'] ?? '';
					$mwm_content_html = $mwm_toc_data['content_html'] ?? $mwm_content_filtered;

					$sidebar_title_1 = get_theme_mod('vittarial_entry_sidebar_title_1', '');
					$sidebar_title_2 = get_theme_mod('vittarial_entry_sidebar_title_2', '');
					$sidebar_desc = get_theme_mod('vittarial_entry_sidebar_description', '');
					$sidebar_btn_text = get_theme_mod('vittarial_entry_sidebar_button_text', '');
					$sidebar_btn_url = get_theme_mod('vittarial_entry_sidebar_button_url', '');
					$sidebar_shortcode = get_theme_mod('vittarial_entry_sidebar_shortcode', '');

					$has_sidebar =
						!empty($sidebar_title_1) ||
						!empty($sidebar_title_2) ||
						!empty($sidebar_desc) ||
						(!empty($sidebar_btn_text) && !empty($sidebar_btn_url)) ||
						!empty($sidebar_shortcode);
					?>

					<?php if ($has_sidebar): ?>
						<aside class="mwm-single__sidebar"
							aria-label="<?php esc_attr_e('Sidebar del artículo', 'mwm-author-mowomo'); ?>">
							<?php if (!empty($sidebar_title_1)): ?>
								<p class="mwm-single__sidebar-title mwm-single__sidebar-title--1">
									<?php echo esc_html($sidebar_title_1); ?>
								</p>

								<div class="mwm-single__sidebar-toc">
									<?php if (!empty($mwm_toc_html)): ?>
										<?php echo $mwm_toc_html; ?>
									<?php endif; ?>
								</div>
							<?php endif; ?>
							<div class="mwm-single__sidebar-card">

								<?php if (!empty($sidebar_title_2)): ?>
									<p class="mwm-single__sidebar-title mwm-single__sidebar-title--2">
										<?php echo esc_html($sidebar_title_2); ?>
									</p>
								<?php endif; ?>

								<?php if (!empty($sidebar_desc)): ?>
									<div class="mwm-single__sidebar-desc">
										<?php echo wp_kses_post(wpautop($sidebar_desc)); ?>
									</div>
								<?php endif; ?>

								<?php if (!empty($sidebar_btn_text) && !empty($sidebar_btn_url)): ?>
									<a class="mwm-single__sidebar-cta" href="<?php echo esc_url($sidebar_btn_url); ?>">
										<?php echo esc_html($sidebar_btn_text); ?>
									</a>
								<?php endif; ?>
							</div>
						</aside>
					<?php endif; ?>

					<div class="mwm-single__main">
						<div class="mwm-single__content">
							<?php echo $mwm_content_html; ?>
						</div>
					</div>
				</div>

				<div class="mwm-single__footer">
					<div class="mwm-single__footer-articles">
						<h2 class="mwm-single__footer-articles-title is-style-h2">
							<?php esc_html_e('Artículos relacionados', 'mwm-author-mowomo'); ?>
						</h2>

						<?php
						$mwm_related_cat_ids = wp_get_post_categories(get_the_ID());

						if (!empty($mwm_related_cat_ids)) {
							$mwm_related_query = new WP_Query(array(
								'post_type' => 'post',
								'posts_per_page' => 2,
								'post__not_in' => array(get_the_ID()),
								'ignore_sticky_posts' => true,
								'category__in' => $mwm_related_cat_ids,
							));

							if ($mwm_related_query->have_posts()) {
								echo '<div class="mwm-related-grid">';
								while ($mwm_related_query->have_posts()) {
									$mwm_related_query->the_post();
									get_template_part('template-parts/mwm-card-blog');
								}
								echo '</div>';
								wp_reset_postdata();
							}
						}
						?>
					</div>

					<?php if (!empty($sidebar_shortcode)): ?>
						<div class="mwm-single__footer-shortcode">
							<?php
							$sidebar_pattern_id = absint($sidebar_shortcode);
							if ($sidebar_pattern_id > 0) {
								echo do_blocks('<!-- wp:block {"ref":' . $sidebar_pattern_id . '} /-->');
							} else {
								echo do_shortcode($sidebar_shortcode);
							}
							?>

						</div>
					<?php endif; ?>
				</div>
			</section>
		</div>

	<?php endwhile; ?>
</main>

<?php get_footer(); ?>