<?php
/**
 * Template part: Team card (CPT: team)
 *
 * Expects a global post context (loop / setup_postdata).
 *
 * @package mwm-author-mowomo
 */
if (!defined('ABSPATH')) {
	exit;
}

$mwm_profession = function_exists('get_field') ? (string) get_field('profession') : '';
$mwm_profession_desc = function_exists('get_field') ? (string) get_field('profession_description') : '';
?>

<article class="mwm-team-others__card">
	<a class="mwm-team-others__link" href="<?php the_permalink(); ?>">
		<figure class="mwm-team-others__image-wrap">
			<?php if (has_post_thumbnail()): ?>
				<?php
				the_post_thumbnail(
					'medium_large',
					array(
						'class' => 'mwm-team-others__image',
						'loading' => 'lazy',
						'decoding' => 'async',
					)
				);
				?>
			<?php else: ?>
				<div class="mwm-team-others__image mwm-team-others__image--placeholder" aria-hidden="true"></div>
			<?php endif; ?>
		</figure>

		<h3 class="mwm-team-others__name"><?php the_title(); ?></h3>

		<?php if (!empty($mwm_profession) || !empty($mwm_profession_desc)): ?>
			<div class="mwm-team-others__profession-wrap">
				<?php if (!empty($mwm_profession)): ?>
					<p class="mwm-team-others__profession"><?php echo esc_html($mwm_profession); ?></p>
				<?php endif; ?>
				<?php if (!empty($mwm_profession_desc)): ?>
					<p class="mwm-team-others__profession-desc"><?php echo esc_html($mwm_profession_desc); ?></p>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</a>
</article>

