<?php
/**
 * Tarjeta de especialidad (single equipo): misma maqueta que mwm-card-featured, datos del término.
 *
 * set_query_var( 'mwm_team_specialty_card', array(
 *   'title'     => string,
 *   'excerpt'   => string,
 *   'image_url' => string (opcional; sin imagen solo degradado sobre color de bloque),
 *   'link_url'  => string (opcional; si vacío, tarjeta estática sin CTA),
 * ) );
 *
 * @package mwm-author-mowomo
 */
if (!defined('ABSPATH')) {
	exit;
}

$card = get_query_var('mwm_team_specialty_card');
if (!is_array($card)) {
	return;
}

$title = isset($card['title']) ? trim((string) $card['title']) : '';
$excerpt = isset($card['excerpt']) ? trim((string) $card['excerpt']) : '';
$thumb_url = isset($card['image_url']) ? trim((string) $card['image_url']) : '';
$link_url = isset($card['link_url']) ? trim((string) $card['link_url']) : '';

if ('' === $title) {
	return;
}

if ('' !== $thumb_url) {
	$style = 'background-image: linear-gradient(0deg, rgba(16, 46, 62, 0.4) 0%, rgba(16, 46, 62, 0.4) 100%), url(' . esc_url($thumb_url) . ');';
} else {
	$style = 'background-image: linear-gradient(0deg, rgba(16, 46, 62, 0.85) 0%, rgba(16, 46, 62, 0.55) 100%);';
}

$has_link = '' !== $link_url;
?>
<?php if ($has_link) : ?>
<a class="mwm-post-featured__card" href="<?php echo esc_url($link_url); ?>" style="<?php echo esc_attr($style); ?>">
<?php else : ?>
<div class="mwm-post-featured__card" role="article" style="<?php echo esc_attr($style); ?>">
<?php endif; ?>
	<span class="mwm-post-featured__card-inner">
		<span class="mwm-post-featured__card-title"><?php echo esc_html($title); ?></span>
		<?php if ('' !== $excerpt) : ?>
			<span class="mwm-post-featured__card-excerpt"><?php echo esc_html($excerpt); ?></span>
		<?php endif; ?>
		<?php if ($has_link) : ?>
			<span class="mwm-post-featured__card-cta">
				<span class="mwm-post-featured__card-cta-text"><?php echo esc_html__('Ver más', 'mwm-author-mowomo'); ?></span>
				<span class="mwm-post-featured__card-cta-icon" aria-hidden="true">
					<?php include get_template_directory() . '/assets/images/icons/arrow-rigth.php'; ?>
				</span>
			</span>
		<?php endif; ?>
	</span>
<?php if ($has_link) : ?>
</a>
<?php else : ?>
</div>
<?php endif; ?>
