<?php
// Customizer values
$tagline = esc_html(get_theme_mod('footer_tagline', 'Especialistas en Medicina integrativa, centrado en la microbiota y la salud digestiva.'));
$phone = esc_html(get_theme_mod('footer_phone', '+34 682 81 71 85'));
$phone_href = esc_attr('tel:' . preg_replace('/[^+0-9]/', '', get_theme_mod('footer_phone', '+34682817185')));
$email = esc_html(get_theme_mod('footer_email', 'info@drfontanals.com'));
$email_href = esc_attr('mailto:' . sanitize_email(get_theme_mod('footer_email', 'info@drfontanals.com')));
$address = esc_html(get_theme_mod('footer_address', 'Calle Sangüesa 17 bajo (31003) Pamplona, España'));
$social_desc = esc_html(get_theme_mod('footer_social_desc', 'Somos bastante activos en redes sociales donde compartimos información medica actual.'));
$instagram = esc_url(get_theme_mod('footer_instagram', '#'));
$tiktok = esc_url(get_theme_mod('footer_tiktok', '#'));
$whatsapp = esc_url(get_theme_mod('footer_whatsapp', '#'));
$copyright_text = get_theme_mod('footer_copyright');
$bg = get_theme_mod('footer_bg_image');
// $copy_year = date('Y');
// $site_name = esc_html(get_bloginfo('name'));
?>
<footer class="site-footer" role="contentinfo">

	<!-- Wordmark decorativa (fondo) -->
	<?php
	$wordmark_style = '';
	if (!empty($bg)) {
		$wordmark_style = sprintf(' style="background-image:url(%s);"', esc_url($bg));
	}
	?>
	<figure class="site-footer__wordmark" aria-hidden="true"<?php echo $wordmark_style; ?>></figure>

	<div class="site-footer__inner mwm-max-1">

		<!-- Grid principal -->
		<div class="site-footer__grid">

			<!-- Columna 1: Logo + tagline + contacto -->
			<div class="site-footer__col site-footer__col--brand">

				<div class="site-footer__logo">
					<?php if (has_custom_logo()):
						the_custom_logo();
					else: ?>
						<svg xmlns="http://www.w3.org/2000/svg" width="171" height="31" viewBox="0 0 171.321 31.167"
							fill="none" aria-label="<?php echo $site_name; ?>">
							<!-- logo small inline SVG — reemplazar por get_custom_logo() cuando esté cargado -->
							<text x="0" y="24" font-family="Outfit,sans-serif" font-size="20" font-weight="500"
								fill="#415C6B"><?php echo $site_name; ?></text>
						</svg>
					<?php endif; ?>
				</div>

				<p class="site-footer__tagline"><?php echo $tagline; ?></p>

				<address class="site-footer__contact">
					<?php if ($phone): ?>
						<a href="<?php echo $phone_href; ?>" class="site-footer__contact-line"><?php echo $phone; ?></a>
					<?php endif; ?>
					<?php if ($email): ?>
						<a href="<?php echo $email_href; ?>" class="site-footer__contact-line"><?php echo $email; ?></a>
					<?php endif; ?>
					<?php if ($address): ?>
						<span class="site-footer__contact-line"><?php echo $address; ?></span>
					<?php endif; ?>
				</address>

			</div>

			<!-- Columna 2: Información + Síguenos -->
			<div class="site-footer__col site-footer__col--info">

				<?php if (has_nav_menu('footer-informacion')): ?>
					<nav class="site-footer__nav-group"
						aria-label="<?php esc_attr_e('Información', 'mwm-author-mowomo'); ?>">
						<p class="site-footer__nav-title"><?php esc_html_e('Información', 'mwm-author-mowomo'); ?></p>
						<?php wp_nav_menu(array(
							'theme_location' => 'footer-informacion',
							'menu_class' => 'site-footer__nav-list',
							'container' => false,
							'depth' => 1,
						)); ?>
					</nav>
				<?php endif; ?>

				<div class="site-footer__social">
					<div class="site-footer__nav-title"><?php esc_html_e('Síguenos', 'mwm-author-mowomo'); ?></div>
					<p class="site-footer__social-desc"><?php echo $social_desc; ?></p>
					<div class="site-footer__social-links">
						<?php if ($instagram && $instagram !== '#'): ?>
							<a href="<?php echo $instagram; ?>" class="site-footer__social-link" target="_blank"
								rel="noopener noreferrer">Instagram</a>
						<?php else: ?>
							<span class="site-footer__social-link">Instagram</span>
						<?php endif; ?>
						<?php if ($tiktok && $tiktok !== '#'): ?>
							<a href="<?php echo $tiktok; ?>" class="site-footer__social-link" target="_blank"
								rel="noopener noreferrer">TikTok</a>
						<?php else: ?>
							<span class="site-footer__social-link">TikTok</span>
						<?php endif; ?>
						<?php if ($whatsapp && $whatsapp !== '#'): ?>
							<a href="<?php echo $whatsapp; ?>" class="site-footer__social-link" target="_blank"
								rel="noopener noreferrer">WhatsApp</a>
						<?php else: ?>
							<span class="site-footer__social-link">WhatsApp</span>
						<?php endif; ?>
					</div>
				</div>

			</div>

			<!-- Columna 3: Nuestros servicios -->
			<div class="site-footer__col site-footer__col--servicios">
				<?php if (has_nav_menu('footer-servicios')): ?>
					<nav class="site-footer__nav-group"
						aria-label="<?php esc_attr_e('Nuestros servicios', 'mwm-author-mowomo'); ?>">
						<div class="site-footer__nav-title"><?php esc_html_e('Nuestros servicios', 'mwm-author-mowomo'); ?>
						</div>
						<?php wp_nav_menu(array(
							'theme_location' => 'footer-servicios',
							'menu_class' => 'site-footer__nav-list',
							'container' => false,
							'depth' => 1,
						)); ?>

					</nav>
				<?php endif; ?>
			</div>

			<!-- Columna 4: Mi cuenta -->
			<div class="site-footer__col site-footer__col--cuenta">
				<?php if (has_nav_menu('footer-cuenta')): ?>
					<nav class="site-footer__nav-group"
						aria-label="<?php esc_attr_e('Mi cuenta', 'mwm-author-mowomo'); ?>">
						<div class="site-footer__nav-title"><?php esc_html_e('Mi cuenta', 'mwm-author-mowomo'); ?></div>
						<?php wp_nav_menu(array(
							'theme_location' => 'footer-cuenta',
							'menu_class' => 'site-footer__nav-list',
							'container' => false,
							'depth' => 1,
						)); ?>
					</nav>
				<?php endif; ?>
			</div>

		</div><!-- .site-footer__grid -->

		<!-- Divisor -->
		<hr class="site-footer__divider" />

		<!-- Barra legal -->
		<div class="site-footer__legal">
			<?php if (has_nav_menu('footer-legal')): ?>
				<?php wp_nav_menu(array(
					'theme_location' => 'footer-legal',
					'menu_class' => 'site-footer__legal-list',
					'container' => false,
					'depth' => 1,
				)); ?>
			<?php endif; ?>
			<span class="site-footer__copy">
				&copy; <?php echo $copyright_text; ?>
			</span>
		</div>

	</div><!-- .site-footer__inner -->

</footer>

<?php wp_footer(); ?>
</body>

</html>