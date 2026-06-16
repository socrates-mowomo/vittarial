<?php
/**
 * 404 template.
 *
 * @package mwm-author-mowomo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$error_eyebrow       = __( 'Error #404', 'mwm-author-mowomo' );
$error_title         = trim( (string) get_theme_mod( 'vittarial_404_title', '' ) );
$error_description   = trim( (string) get_theme_mod( 'vittarial_404_description', '' ) );
$button_text         = trim( (string) get_theme_mod( 'vittarial_404_button_text', '' ) );
$button_url          = trim( (string) get_theme_mod( 'vittarial_404_button_url', '' ) );
$image_url           = trim( (string) get_theme_mod( 'vittarial_404_image', '' ) );

// Back-compat: older keys used in this theme.
if ( '' === $error_title ) {
	$error_title = trim( (string) get_theme_mod( 'mwm_404_title', '' ) );
}
if ( '' === $error_description ) {
	$error_description = trim( (string) get_theme_mod( 'mwm_404_description', '' ) );
}
if ( '' === $button_text ) {
	$button_text = trim( (string) get_theme_mod( 'mwm_404_button_text', '' ) );
}
if ( '' === $button_url ) {
	$button_url = trim( (string) get_theme_mod( 'mwm_404_button_url', '' ) );
}

$background_image_id = (int) get_theme_mod( 'mwm_404_background_image_id', 0 );

if ( '' === $error_title ) {
	$error_title = __( 'Oh! oh!', 'mwm-author-mowomo' );
}

if ( '' === $error_description ) {
	$error_description = __( 'Lo sentimos, pero la pagina que busca no existe o ha cambiado de direccion.', 'mwm-author-mowomo' );
}

if ( '' === $button_text ) {
	$button_text = __( 'Volver al inicio', 'mwm-author-mowomo' );
}

if ( '' === $button_url ) {
	$button_url = home_url( '/' );
}
?>

<main class="mwm-404-page">
	<div class="mwm-404-page__inner mwm-max-1">
		<section class="mwm-404-page__hero" aria-labelledby="mwm-404-title">
			<h1 id="mwm-404-title" class="mwm-404-page__title"><?php echo esc_html( $error_title ); ?></h1>
		</section>

		<section class="mwm-404-page__content">
			<p class="mwm-404-page__description"><?php echo esc_html( $error_description ); ?></p>
			<a class="mwm-404-page__button mwm-button-01" href="<?php echo esc_url( $button_url ); ?>" title="<?php echo esc_attr( $button_text ); ?>">
				<?php echo esc_html( $button_text ); ?>
			</a>
		</section>
	</div>
	<?php if ( '' !== $image_url ) : ?>
		<section class="mwm-404-page__image-wrap" aria-hidden="true">
			<img class="mwm-404-page__image" src="<?php echo esc_url( $image_url ); ?>" alt="" loading="lazy" decoding="async">
		</section>
	<?php elseif ( $background_image_id ) : ?>
		<section class="mwm-404-page__image-wrap" aria-hidden="true">
			<?php echo wp_get_attachment_image( $background_image_id, 'full', false, array( 'class' => 'mwm-404-page__image' ) ); ?>
		</section>
	<?php endif; ?>
</main>

<?php
get_footer();
