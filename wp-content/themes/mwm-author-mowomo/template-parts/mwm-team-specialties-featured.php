<?php
/**
 * Single Equipo: especialidades del miembro como tarjetas (misma maqueta que mwm/post-featured).
 * Datos por término: nombre, descripción nativa de la taxonomía, imagen y enlace (ACF en el término).
 * Sin imágenes externas de relleno ni enlaces automáticos.
 *
 * @package mwm-author-mowomo
 */
if (!defined('ABSPATH')) {
	exit;
}

$post_id_ctx = (int) get_the_ID();
if ($post_id_ctx <= 0 || !taxonomy_exists('team_especialidad')) {
	return;
}

$spec_terms = wp_get_post_terms(
	$post_id_ctx,
	'team_especialidad',
	array(
		'orderby' => 'term_order',
		'order' => 'ASC',
	)
);

if (is_wp_error($spec_terms) || empty($spec_terms)) {
	return;
}

$section_title = trim((string) get_theme_mod('vittarial_equipo_especialidades_titulo', ''));
$section_intro = trim((string) get_theme_mod('vittarial_equipo_especialidades_texto', ''));

$cards_html = '';

foreach ($spec_terms as $spec_term) {
	$term_id = (int) $spec_term->term_id;
	$acf_ctx = 'team_especialidad_' . $term_id;

	$raw_desc = term_description($term_id, 'team_especialidad');
	$excerpt = is_string($raw_desc) ? trim(wp_strip_all_tags($raw_desc)) : '';

	$thumb_url = '';
	if (function_exists('get_field')) {
		$acf_img = get_field('specialty_card_image', $acf_ctx);
		if (is_string($acf_img) && '' !== trim($acf_img)) {
			$thumb_url = trim($acf_img);
		} elseif (is_array($acf_img) && !empty($acf_img['url'])) {
			$thumb_url = trim((string) $acf_img['url']);
		} elseif (is_numeric($acf_img)) {
			$from_id = wp_get_attachment_image_url((int) $acf_img, 'large');
			if (is_string($from_id) && '' !== $from_id) {
				$thumb_url = $from_id;
			}
		}
	}

	$link_url = '';
	if (function_exists('get_field')) {
		$acf_link = get_field('specialty_card_link', $acf_ctx);
		if (is_string($acf_link)) {
			$link_url = trim($acf_link);
		}
	}
	if ('' !== $link_url) {
		$link_url = esc_url($link_url);
	}

	set_query_var(
		'mwm_team_specialty_card',
		array(
			'title' => $spec_term->name,
			'excerpt' => $excerpt,
			'image_url' => $thumb_url,
			'link_url' => $link_url,
		)
	);

	ob_start();
	get_template_part('template-parts/mwm-card-team-specialty');
	$cards_html .= ob_get_clean();

	set_query_var('mwm_team_specialty_card', null);
}

if ('' === trim($cards_html)) {
	return;
}

$heading = '' !== $section_title ? $section_title : __('Especialidades', 'mwm-author-mowomo');
?>
<section class="wp-block-mwm-post-featured mwm-team-single-specialties-featured"
	aria-label="<?php esc_attr_e('Especialidades', 'mwm-author-mowomo'); ?>">
	<div class="mwm-max-1">
		<div class="mwm-post-featured__header">
			<h2 class="mwm-post-featured__title is-style-h2"><?php echo esc_html($heading); ?></h2>
			<?php if ('' !== $section_intro) : ?>
				<p class="mwm-post-featured__intro"><?php echo nl2br(esc_html($section_intro)); ?></p>
			<?php endif; ?>
		</div>
		<div class="mwm-post-featured__grid" role="list">
			<?php
			// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- HTML generado por mwm-card-team-specialty, ya escapado.
			echo $cards_html;
			?>
		</div>
	</div>
</section>
