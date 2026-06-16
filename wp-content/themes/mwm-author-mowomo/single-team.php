<?php
/**
 * Template: Single team member
 *
 * @package mwm-author-mowomo
 */
if (!defined('ABSPATH')) {
	exit;
}

if (!function_exists('mwm_author_mowomo_print_theme_mod_post_by_id')) {
	/**
	 * Imprime el contenido de un post (bloque reutilizable, plantilla, etc.) a partir del ID guardado en el Customizer.
	 *
	 * @param string $theme_mod Clave de theme_mod (p. ej. vittarial_equipo_cta_id).
	 */
	function mwm_author_mowomo_print_theme_mod_post_by_id($theme_mod)
	{
		$id = absint(get_theme_mod($theme_mod, 0));
		if ($id <= 0) {
			return;
		}
		$post = get_post($id);
		if (!$post || $post->post_status !== 'publish') {
			return;
		}
		$content = (string) get_post_field('post_content', $post);
		if ($content === '') {
			return;
		}
		echo apply_filters('the_content', $content);
	}
}

get_header();

$profession = '';
$profession_description = '';
$phone = '';
$email = '';
$license_number = '';

if (function_exists('get_field')) {
	$profession = (string) get_field('profession');
	$profession_description = (string) get_field('profession_description');
	$license_number = (string) get_field('license_number');
	$phone = (string) get_field('phone');
	$email = (string) get_field('email');
}

$phone = trim($phone);
$email = trim($email);
$license_number = trim($license_number);

$mwm_team_has_contact = ('' !== $phone || '' !== $email);
$mwm_team_has_license = ('' !== $license_number);
$mwm_team_show_hero_asides = $mwm_team_has_contact || $mwm_team_has_license;

$mwm_hero_profession_line = array_values(
	array_filter(
		array( trim( $profession ), trim( $profession_description ) ),
		function ( $chunk ) {
			return $chunk !== '';
		}
	)
);
$mwm_hero_profession_line = implode( ' / ', $mwm_hero_profession_line );
?>

<main id="primary" class="mwm-team-single-main mwm-page">
	<?php
	while (have_posts()):
		the_post();
		?>

		<article id="post-<?php the_ID(); ?>" <?php post_class('mwm-team-single'); ?>>

			<section class="wp-block-mwm-hero-team">
				<div class="mwm-max-1 mwm-hero-team__inner">
					<div class="mwm-hero-team__grid">

						<figure class="mwm-hero-team__image-wrap">
							<?php if (has_post_thumbnail()): ?>
								<?php
								the_post_thumbnail(
									'full',
									array(
										'class' => 'mwm-hero-team__image',
										'loading' => 'eager',
										'decoding' => 'async',
									)
								);
								?>
							<?php else: ?>
								<div class="mwm-hero-team__image mwm-hero-team__image--placeholder" aria-hidden="true"></div>
							<?php endif; ?>
						</figure>

						<div class="mwm-hero-team__content">
							<?php if ($mwm_hero_profession_line !== ''): ?>
								<p class="mwm-hero-team__profession">
									<?php echo esc_html($mwm_hero_profession_line); ?>
								</p>
							<?php endif; ?>

							<h1 class="mwm-hero-team__title">
								<?php the_title(); ?>
							</h1>

							<?php if (has_excerpt()): ?>
								<div class="mwm-hero-team__excerpt">
									<?php the_excerpt(); ?>
								</div>
							<?php endif; ?>

							<?php if ($mwm_team_show_hero_asides): ?>
								<?php if ($mwm_team_has_license): ?>
									<aside class="mwm-hero-team__contact mwm-hero-team__contact--license"
										aria-label="<?php esc_attr_e('Número de colegiado', 'mwm-author-mowomo'); ?>">
										<p class="mwm-hero-team__contact-title">
											<?php esc_html_e('Número de colegiado', 'mwm-author-mowomo'); ?>
										</p>
										<p class="mwm-hero-team__contact-line">
											<?php echo esc_html($license_number); ?>
										</p>
									</aside>
								<?php endif; ?>

								<?php if ($mwm_team_has_contact): ?>
									<aside class="mwm-hero-team__contact"
										aria-label="<?php esc_attr_e('Información de contacto', 'mwm-author-mowomo'); ?>">
										<p class="mwm-hero-team__contact-title">
											<?php esc_html_e('Información de contacto', 'mwm-author-mowomo'); ?>
										</p>

										<?php if ('' !== $phone): ?>
											<a class="mwm-hero-team__contact-line"
												href="<?php echo esc_url('tel:' . preg_replace('/[^+0-9]/', '', $phone)); ?>">
												<?php echo esc_html($phone); ?>
											</a>
										<?php endif; ?>

										<?php if ('' !== $email): ?>
											<a class="mwm-hero-team__contact-line"
												href="<?php echo esc_url('mailto:' . sanitize_email($email)); ?>">
												<?php echo esc_html(antispambot($email)); ?>
											</a>
										<?php endif; ?>
									</aside>
								<?php endif; ?>
							<?php endif; ?>
						</div>

					</div>
				</div>
			</section>

			<?php
			$mwm_content_raw = (string) get_the_content();
			$mwm_content_filtered = (string) apply_filters('the_content', $mwm_content_raw);

			$mwm_content_html = $mwm_content_filtered;
			$mwm_first_img = '';

			if (trim($mwm_content_filtered) !== '' && class_exists('DOMDocument')) {
				$doc = new DOMDocument();
				libxml_use_internal_errors(true);
				$doc->loadHTML(
					'<!doctype html><html><head><meta charset="utf-8"></head><body>' . $mwm_content_filtered . '</body></html>',
					LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
				);
				libxml_clear_errors();

				$body = $doc->getElementsByTagName('body')->item(0);
				if ($body) {
					$imgs = $body->getElementsByTagName('img');
					if ($imgs->length > 0) {
						$img_node = $imgs->item(0);
						if ($img_node instanceof DOMElement) {
							$mwm_first_img = $doc->saveHTML($img_node);
							if ($img_node->parentNode) {
								$img_node->parentNode->removeChild($img_node);
							}
						}
					}

					$out = '';
					foreach ($body->childNodes as $child) {
						$out .= $doc->saveHTML($child);
					}
					$mwm_content_html = $out;
				}
			}
			?>

			<?php if (trim(wp_strip_all_tags($mwm_content_filtered)) !== ''): ?>
				<section class="mwm-team-single__content">
					<div class="mwm-max-1 mwm-team-single__content-grid">
						<div class="mwm-team-single__content-text">
							<h2 class="mwm-team-single__content-about-title is-style-h2">
								<?php esc_html_e('Sobre mí', 'mwm-author-mowomo'); ?>
							</h2>
							<?php echo $mwm_content_html; ?>
						</div>

						<?php if (!empty($mwm_first_img)): ?>
							<figure class="mwm-team-single__content-media">
								<?php echo wp_kses_post($mwm_first_img); ?>
							</figure>
						<?php endif; ?>
					</div>
				</section>
			<?php endif; ?>

		</article>

		<?php get_template_part('template-parts/mwm-team-specialties-featured'); ?>

		<?php
		$mwm_others = new WP_Query(array(
			'post_type' => 'team',
			'posts_per_page' => 4,
			'post__not_in' => array(get_the_ID()),
			'orderby' => 'date',
			'order' => 'DESC',
			'ignore_sticky_posts' => true,
			'no_found_rows' => true,
		));

		if ($mwm_others->have_posts()):
			?>
			<section class="mwm-team-others">
				<div class="mwm-max-1 mwm-team-others__inner">
					<h2 class="mwm-team-others__title is-style-h2">
						<?php esc_html_e('Otros miembros del equipo', 'mwm-author-mowomo'); ?>
					</h2>

					<div class="mwm-team-others__grid" role="list">
						<?php
						while ($mwm_others->have_posts()):
							$mwm_others->the_post();
							get_template_part('template-parts/mwm-card-team');
						endwhile;
						?>
					</div>
				</div>
			</section>
			<?php
			wp_reset_postdata();
		endif;
		?>

		<?php mwm_author_mowomo_print_theme_mod_post_by_id('vittarial_equipo_cta_id'); ?>
	<?php endwhile; ?>
</main>

<?php
get_footer();

