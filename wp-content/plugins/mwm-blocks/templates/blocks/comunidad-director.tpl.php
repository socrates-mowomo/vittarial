<?php
/**
 * Template: Comunidad Director block
 *
 * Expected variables:
 * - string $bg_style
 * - string $person_name
 * - string $person_bio
 * - string $title
 * - string $description
 */
?>

<section class="wp-block-mwm-comunidad-director">
	<div class="mwm-max-1">
		<div class="mwm-comunidad-director__inner">
			<div class="mwm-comunidad-director__photo-col">
				<div class="mwm-comunidad-director__photo-card" <?php echo $bg_style; ?>>
					<div class="mwm-comunidad-director__bio-card">
						<span class="mwm-comunidad-director__name"><?php echo esc_html( $person_name ); ?></span>
						<?php if ( $person_bio ) : ?>
							<p class="mwm-comunidad-director__bio"><?php echo esc_html( $person_bio ); ?></p>
						<?php endif; ?>
					</div>
				</div>
			</div>
			<div class="mwm-comunidad-director__text-col">
				<h2 class="mwm-comunidad-director__title"><?php echo esc_html( $title ); ?></h2>
				<?php if ( $description ) : ?>
					<p class="mwm-comunidad-director__desc"><?php echo wp_kses_post( $description ); ?></p>
				<?php endif; ?>
			</div>
		</div>
	</div>

	<div class="mwm-comunidad-director__deco">
		<?php get_template_part( 'assets/images/vector/deco' ); ?>
	</div>
</section>

