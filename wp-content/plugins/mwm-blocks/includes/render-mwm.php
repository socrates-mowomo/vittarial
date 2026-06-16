<?php
/**
 * Render callbacks para los bloques mwm.
 *
 * Añadir una función por cada bloque nuevo.
 * Naming: mwm_render_{slug_con_underscores}( $attributes )
 */

if (!defined('ABSPATH')) {
	exit;
}

// ----------------------------------------------------------------
// Te Atendemos — 4 tarjetas oscuras de canales de contacto
// ----------------------------------------------------------------

function mwm_default_contacto_vias()
{
	return array(
		array(
			'cardTitle' => 'Teléfono',
			'cardDesc' => 'Atendemos de lunes a viernes de 10:00 h a 18:00 h. Si no respondemos, te devolvemos la llamada lo antes posible.',
			'ctaText' => 'Llamar ahora',
			'ctaUrl' => 'tel:+34682817185',
		),
		array(
			'cardTitle' => 'Email',
			'cardDesc' => 'Escríbenos y te responderemos en menos de 24 horas.',
			'ctaText' => 'Enviar E-mail',
			'ctaUrl' => 'mailto:info@drfontanals.com',
		),
		array(
			'cardTitle' => 'Formulario online',
			'cardDesc' => 'Si lo prefieres, deja tu mensaje directamente en esta página. Nos pondremos en contacto contigo.',
			'ctaText' => 'Abrir formulario',
			'ctaUrl' => '#formulario',
		),
		array(
			'cardTitle' => 'Consulta presencial u online',
			'cardDesc' => 'Podemos atenderte en nuestra clínica o por videollamada, según lo que te resulte más cómodo.',
			'ctaText' => 'Solicitar cita',
			'ctaUrl' => '#',
		),
	);
}

function mwm_render_te_atendemos($attributes)
{
	$cards = (is_array($attributes['cards']) && count($attributes['cards'])) ? $attributes['cards'] : mwm_default_contacto_vias();
	$title = esc_html($attributes['title'] ?? '');

	// Iconos SVG teal para cada tarjeta (teléfono, email, formulario, consulta)
	$icons = array(
		// Teléfono
		'<svg width="85" height="85" viewBox="0 0 85 85" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path fill-rule="evenodd" clip-rule="evenodd" d="M17 11.8C17.2 6.5 18.5 3.4 24 2.6L29.8 1.7c2-.2 4.4 1 4.9 3.4l1.8 9.2c1.1 5.7-2.3 5.6-5.2 7.3C24.2 26 39 52.5 45.7 48.7c2.9-1.7 4.5-4.7 8.8-1l7 6.2c1.9 1.7 1.7 4.4.6 6.1l-3.7 4.7c-3.6 4.5-6.9 4.1-11.6 1.6C37 61.1 28 52.6 22.6 43.3 17.1 33.8 14.2 22 17 11.8Z" fill="#25DBBF"/></svg>',
		// Email (sobre)
		'<svg width="85" height="85" viewBox="0 0 85 85" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M13 20c0-3.3 2.7-6 6-6h47c3.3 0 6 2.7 6 6v5.5L42 43 13 25.5V20Z" fill="#25DBBF"/><path d="M13 32l29 16.5L71 32v33c0 3.3-2.7 6-6 6H19c-3.3 0-6-2.7-6-6V32Z" fill="#25DBBF"/></svg>',
		// Formulario (clipboard)
		'<svg width="85" height="85" viewBox="0 0 85 85" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M55 10H30c-2.2 0-4 1.8-4 4v57c0 2.2 1.8 4 4 4h25c2.2 0 4-1.8 4-4V14c0-2.2-1.8-4-4-4Zm-1.3 44.5-3.1-3.1-1.5 1.4-2.4 2.2-1.5-1.4-3.1-3.1-3.1 3.1-1.5 1.4-1.5-1.4L33 50.9l3.1-3.1-3.1-3.1 1.5-1.4 3.1-3 3.1 3 1.5 1.4 1.5-1.4 3-3 1.5 1.4 1.5 1.4-1.5 1.5 3 3 1.5-1.4-1.5 1.4ZM54 37H31v-4h23v4Zm0-9H31v-4h23v4Z" fill="#25DBBF"/></svg>',
		// Consulta presencial (pulse + chat)
		'<svg width="85" height="85" viewBox="0 0 85 85" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path fill-rule="evenodd" clip-rule="evenodd" d="M14 16c0-3.7 3-6.7 6.7-6.7H64c3.7 0 6.7 3 6.7 6.7v28.4c0 3.7-3 6.7-6.7 6.7H46.5L41 59l-4.7-7.9H20.7c-3.7 0-6.7-3-6.7-6.7V16Zm19.3 12.6-4.5-11.2-3.8 8.4h-4.6v3.7h5.8l2.3-5.1 4.4 11 4.5-16.4 2.8 7.6h6v-3.7h-3.5L34.7 10l-1.4 18.6Z" fill="#25DBBF"/></svg>',
	);

	ob_start();
	?>
	<section class="wp-block-mwm-te-atendemos">
		<div class="mwm-max-1">
			<?php if ($title): ?>
				<h2 class="mwm-te-atendemos__title is-style-h2"><?php echo $title; ?></h2>
			<?php endif; ?>
			<div class="mwm-te-atendemos__inner">

				<?php foreach ($cards as $idx => $card):
					$card_title = esc_html($card['cardTitle'] ?? '');
					$card_desc = wp_kses_post($card['cardDesc'] ?? '');
					$cta_text = esc_html($card['ctaText'] ?? '');
					$cta_url = esc_url($card['ctaUrl'] ?? '#');
					$icon_id = isset($card['iconId']) ? absint($card['iconId']) : 0;
					$icon_url = esc_url($card['iconUrl'] ?? '');
					$icon = $icons[$idx % count($icons)];

					$icon_html = '';
					if ($icon_id) {
						$icon_html = wp_get_attachment_image(
							$icon_id,
							'full',
							false,
							array(
								'class' => 'mwm-te-atendemos__icon-img',
								'loading' => 'lazy',
								'decoding' => 'async',
							)
						);
					} elseif ($icon_url) {
						$icon_html = '<img class="mwm-te-atendemos__icon-img" src="' . esc_url($icon_url) . '" alt="" loading="lazy" decoding="async" />';
					}
					?>
					<div class="mwm-te-atendemos__card">
						<div class="mwm-te-atendemos__card-body">
							<div class="mwm-te-atendemos__icon"><?php echo $icon_html ? $icon_html : $icon; ?></div>
							<h3 class="mwm-te-atendemos__card-title is-style-h3"><?php echo $card_title; ?></h3>
							<p class="mwm-te-atendemos__card-desc"><?php echo $card_desc; ?></p>
						</div>
						<?php if ($cta_text): ?>
							<a href="<?php echo $cta_url; ?>" class="mwm-te-atendemos__cta"><?php echo $cta_text; ?></a>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php
	return ob_get_clean();
}

// ----------------------------------------------------------------
// Contacto CF7 — título + subtítulo + panel CF7
// ----------------------------------------------------------------

function mwm_render_contacto_cf7($attributes)
{
	$title = esc_html($attributes['title'] ?? 'Cuéntanos qué necesitas');
	$subtitle = esc_html($attributes['subtitle'] ?? '');
	$form_title = esc_html($attributes['formTitle'] ?? 'Danos más detalles');
	$form_id = sanitize_text_field($attributes['formId'] ?? '');
	$legal_text = esc_html($attributes['legalText'] ?? '');

	ob_start();
	?>
	<section class="wp-block-mwm-contacto-cf7">
		<div class="mwm-contacto-cf7__inner">

			<div class="mwm-contacto-cf7__header">
				<h2 class="mwm-contacto-cf7__title"><?php echo $title; ?></h2>
				<?php if ($subtitle): ?>
					<p class="mwm-contacto-cf7__subtitle"><?php echo $subtitle; ?></p>
				<?php endif; ?>
			</div>

			<div class="mwm-contacto-cf7__panel">
				<?php if ($form_title): ?>
					<h3 class="mwm-contacto-cf7__form-title"><?php echo $form_title; ?></h3>
				<?php endif; ?>

				<?php if ($form_id && shortcode_exists('contact-form-7')): ?>
					<div class="mwm-contacto-cf7__cf7">
						<?php echo do_shortcode('[contact-form-7 id="' . esc_attr($form_id) . '"]'); ?>
					</div>
				<?php else: ?>
					<div class="mwm-contacto-cf7__placeholder">
						<p><?php esc_html_e('Configura el ID del formulario Contact Form 7 en los ajustes del bloque.', 'mwm-blocks'); ?>
						</p>
					</div>
				<?php endif; ?>

				<?php if ($legal_text): ?>
					<p class="mwm-contacto-cf7__legal"><?php echo $legal_text; ?></p>
				<?php endif; ?>
			</div>

		</div>
	</section>
	<?php
	return ob_get_clean();
}

// ----------------------------------------------------------------
// Prefooter CTA — hero de cierre con imagen, título y dos CTAs
// ----------------------------------------------------------------

function mwm_render_prefooter($attributes)
{
	$image_url = esc_url($attributes['imageUrl'] ?? '');
	$title = esc_html($attributes['title'] ?? 'Da el primer paso hacia tu recuperación');
	$allowed_inline_formatting = array(
		'br' => array(),
		'strong' => array(),
		'b' => array(),
	);
	$description = wp_kses_post($attributes['description'] ?? '');
	$feature_text = nl2br(wp_kses($attributes['featureText'] ?? '', $allowed_inline_formatting));
	$cta1_text = esc_html($attributes['cta1Text'] ?? 'Empieza a sentirte mejor');
	$cta1_url = esc_url($attributes['cta1Url'] ?? '#');
	$cta2_text = esc_html($attributes['cta2Text'] ?? 'Cuéntanos tu caso');
	$cta2_url = esc_url($attributes['cta2Url'] ?? '#');

	// Icono copo de nieve teal para el feature chip
	$flake_svg = '
	<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
		<path d="M15.8738 13.3133C14.3623 11.8721 12.9504 8.85502 14.7724 5.80279L15.6571 4.32646C16.3425 3.17821 15.9676 1.69603 14.8252 1.0106L13.3195 0.108398L12.3645 1.70189C10.0211 5.62117 10.2437 8.69099 12.1185 11.3097C13.9112 12.0537 15.8738 13.3133 15.8738 13.3133Z" fill="#1CDBBF"/>
		<path d="M2.68607 15.8742C4.12728 14.3627 7.14447 12.9508 10.1968 14.7728L11.6732 15.6574C12.8215 16.3428 14.3037 15.9679 14.9891 14.8255L15.8914 13.3199L14.2978 12.365C10.3784 10.0216 7.30851 10.2442 4.68971 12.1189C3.94567 13.9057 2.68607 15.8742 2.68607 15.8742Z" fill="#1CDBBF"/>
		<path d="M0.126166 2.68066C1.63769 4.12184 3.04961 7.13892 1.22759 10.1912L0.342931 11.6675C-0.342526 12.8157 0.0324295 14.2979 1.17486 14.9834L2.68052 15.8855L3.63547 14.2921C5.97892 10.3728 5.75629 7.30296 3.88153 4.68424C2.09466 3.94022 0.126166 2.68066 0.126166 2.68066Z" fill="#1CDBBF"/>
		<path d="M13.3195 0.12616C11.8782 1.63763 8.86106 3.04951 5.80873 1.22754L4.33236 0.342922C3.18408 -0.342514 1.70184 0.0324251 1.01639 1.17482L0.114166 2.68043L1.7077 3.63536C5.62711 5.97872 8.69702 5.7561 11.3158 3.88141C12.0599 2.09459 13.3195 0.12616 13.3195 0.12616Z" fill="#1CDBBF"/>
	</svg>
	';

	ob_start();
	?>
	<section class="wp-block-mwm-prefooter">

		<div class="mwm-prefooter__media">
			<?php if ($image_url): ?>
				<img src="<?php echo $image_url; ?>" alt="" class="mwm-prefooter__bg-image" />
			<?php else: ?>
				<div class="mwm-prefooter__bg-placeholder"></div>
			<?php endif; ?>
			<div class="mwm-prefooter__overlay" aria-hidden="true"></div>
		</div>

		<div class="mwm-prefooter__content">
			<h2 class="mwm-prefooter__title is-style-h2"><?php echo $title; ?></h2>

			<?php if ($description): ?>
				<p class="mwm-prefooter__description"><?php echo $description; ?></p>
			<?php endif; ?>

			<?php if ($feature_text): ?>
				<div class="mwm-prefooter__feature">
					<span class="mwm-prefooter__feature-icon"><?php echo $flake_svg; ?></span>
					<span class="mwm-prefooter__feature-text"><?php echo $feature_text; ?></span>
				</div>
			<?php endif; ?>

			<div class="mwm-prefooter__ctas">
				<a href="<?php echo $cta1_url; ?>" class="mwm-prefooter__cta mwm-prefooter__cta--primary">
					<?php echo $cta1_text; ?>
				</a>
				<a href="<?php echo $cta2_url; ?>" class="mwm-prefooter__cta mwm-prefooter__cta--secondary">
					<?php echo $cta2_text; ?>
				</a>
			</div>
		</div>

	</section>
	<?php
	return ob_get_clean();
}

// ----------------------------------------------------------------
// CTA 2 — título (H2), descripción y botón (con mwm-max-1)
// ----------------------------------------------------------------

function mwm_render_cta_2($attributes)
{
	$image_url = esc_url($attributes['imageUrl'] ?? '');
	$title = esc_html($attributes['title'] ?? '');
	$description = wp_kses_post($attributes['description'] ?? '');
	$cta_text = esc_html($attributes['ctaText'] ?? '');
	$cta_url = esc_url($attributes['ctaUrl'] ?? '#');
	$cta2_text = esc_html($attributes['cta2Text'] ?? '');
	$cta2_url = esc_url($attributes['cta2Url'] ?? '#');
	$section_class = 'wp-block-mwm-cta-2' . ($image_url ? ' has-bg' : '');

	ob_start();
	?>
	<section class="<?php echo esc_attr($section_class); ?>">
		<div class="mwm-cta-2__wrap">
			<?php if ($image_url): ?>
				<div class="mwm-cta-2__bg" aria-hidden="true">
					<img class="mwm-cta-2__bg-image" src="<?php echo $image_url; ?>" alt="" />
					<div class="mwm-cta-2__bg-overlay"></div>
				</div>
			<?php endif; ?>

			<div class="mwm-cta-2__inner mwm-max-1">
				<div class="mwm-cta-2__card">
					<?php if ($title): ?>
						<h2 class="mwm-cta-2__title is-style-h2"><?php echo $title; ?></h2>
					<?php endif; ?>

					<?php if ($description): ?>
						<p class="mwm-cta-2__description"><?php echo $description; ?></p>
					<?php endif; ?>

					<?php if ($cta_text || $cta2_text): ?>
						<div class="mwm-cta-2__ctas">
							<?php if ($cta_text): ?>
								<a class="mwm-cta-2__button mwm-cta-2__button--primary" href="<?php echo $cta_url; ?>">
									<?php echo $cta_text; ?>
								</a>
							<?php endif; ?>
							<?php if ($cta2_text): ?>
								<a class="mwm-cta-2__button mwm-cta-2__button--secondary" href="<?php echo $cta2_url; ?>">
									<?php echo $cta2_text; ?>
								</a>
							<?php endif; ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</section>
	<?php
	return ob_get_clean();
}

// ----------------------------------------------------------------
// Información Comunidad CTA — título, descripción, 1-2 CTAs y fondo opcional
// ----------------------------------------------------------------

function mwm_render_informacion_comunidad_cta($attributes)
{
	$image_url = esc_url($attributes['imageUrl'] ?? '');
	$title = esc_html($attributes['title'] ?? '');
	$description = wp_kses_post($attributes['description'] ?? '');
	$cta_text = esc_html($attributes['ctaText'] ?? '');
	$cta_url = esc_url($attributes['ctaUrl'] ?? '#');

	$info_title = esc_html($attributes['infoTitle'] ?? '');
	$info_title_highlight = esc_html($attributes['infoTitleHighlight'] ?? '');
	$info_title_suffix = esc_html($attributes['infoTitleSuffix'] ?? '');
	$info_intro = esc_html($attributes['infoIntro'] ?? '');

	$items = (isset($attributes['items']) && is_array($attributes['items']) && count($attributes['items']))
		? $attributes['items']
		: array(
			array(
				'text' => 'La comunidad no sustituye una consulta médica ni nutricional: no interpretamos analíticas ni resultados clínicos individuales; no damos pautas terapéuticas o suplementos personalizados y no ofrecemos diagnósticos ni modificaciones de tratamiento, ni recomendaciones clínicas individualizadas.',
			),
			array(
				'text' => 'Las dudas generales sobre hábitos, bienestar o contenidos educativos sí pueden resolverse dentro de este espacio (pero cualquier caso clínico requiere una valoración médica individual).',
			),
			array(
				'text' => 'Aquí aprenderás a entender tu cuerpo, a mejorar tus hábitos y a aplicar conocimientos útiles en tu día a día con el acompañamiento de profesionales que te orientan de forma general.',
			),
		);

	$has_cta = trim($cta_text) !== '' && trim($cta_url) !== '';
	$section_class = 'wp-block-mwm-informacion-comunidad-cta' . ($image_url ? ' has-bg' : '');

	$bullet_icon_svg = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true"><g transform="translate(10.66 0.109) scale(0.89 0.94321)"><path d="M5.21418 13.2049C3.70266 11.7637 2.29073 8.74662 4.11276 5.69439L4.9974 4.21806C5.68286 3.06981 5.30791 1.58763 4.16548 0.902197L2.65982 0L1.70487 1.59349C-0.638574 5.51278 -0.415951 8.58259 1.4588 11.2013C3.25154 11.9453 5.21418 13.2049 5.21418 13.2049Z" fill="#1CDBBF"/></g><g transform="translate(2.686 10.66) scale(0.94321 0.89)"><path d="M0 5.21401C1.44122 3.70254 4.4584 2.29066 7.51074 4.11263L8.98711 4.99725C10.1354 5.68268 11.6176 5.30774 12.3031 4.16535L13.2053 2.65974L11.6118 1.70481C7.69236 -0.638556 4.62245 -0.415936 2.00365 1.45876C1.2596 3.24558 0 5.21401 0 5.21401Z" fill="#1CDBBF"/></g><g transform="translate(0 2.68) scale(0.89 0.94321)"><path d="M0.126166 0C1.63769 1.44117 3.04961 4.45826 1.22759 7.5105L0.342931 8.98682C-0.342526 10.1351 0.0324295 11.6173 1.17486 12.3027L2.68052 13.2049L3.63547 11.6114C5.97892 7.69211 5.75629 4.6223 3.88153 2.00358C2.09466 1.25956 0.126166 0 0.126166 0Z" fill="#1CDBBF"/></g><g transform="translate(0.114 0) scale(0.94321 0.89)"><path d="M13.2053 0.12616C11.7641 1.63763 8.7469 3.04951 5.69456 1.22754L4.2182 0.342922C3.06991 -0.342514 1.58768 0.0324251 0.90222 1.17482L0 2.68043L1.59354 3.63536C5.51295 5.97872 8.58286 5.7561 11.2017 3.88141C11.9457 2.09459 13.2053 0.12616 13.2053 0.12616Z" fill="#1CDBBF"/></g></svg>';

	ob_start();
	?>
	<section class="<?php echo esc_attr($section_class); ?>">
		<div class="mwm-informacion-comunidad-cta__hero">
			<div class="mwm-max-1">
				<div class="mwm-informacion-comunidad-cta__wrap">
					<?php if ($image_url): ?>
						<div class="mwm-informacion-comunidad-cta__bg" aria-hidden="true">
							<img class="mwm-informacion-comunidad-cta__bg-image" src="<?php echo $image_url; ?>" alt="" />
							<div class="mwm-informacion-comunidad-cta__bg-overlay"></div>
						</div>
					<?php endif; ?>

					<div class="mwm-informacion-comunidad-cta__inner mwm-max-1">
						<div class="mwm-informacion-comunidad-cta__card">
							<?php if ($title): ?>
								<h2 class="mwm-informacion-comunidad-cta__title is-style-h2"><?php echo $title; ?></h2>
							<?php endif; ?>

							<?php if ($description): ?>
								<p class="mwm-informacion-comunidad-cta__description"><?php echo $description; ?></p>
							<?php endif; ?>

							<?php if ($has_cta): ?>
								<a class="mwm-informacion-comunidad-cta__cta" href="<?php echo $cta_url; ?>">
									<?php echo $cta_text; ?>
								</a>
							<?php endif; ?>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="mwm-informacion-comunidad-cta__info">
			<div class="mwm-max-1">
				<div class="mwm-informacion-comunidad-cta__info-inner">
					<div class="mwm-informacion-comunidad-cta__info-left">
						<?php if ($info_title || $info_title_highlight || $info_title_suffix): ?>
							<h2 class="mwm-informacion-comunidad-cta__info-title is-style-h2">
								<?php echo $info_title; ?>
								<?php if ($info_title_highlight): ?>
									<span
										class="mwm-informacion-comunidad-cta__info-title-highlight"><?php echo $info_title_highlight; ?></span>
								<?php endif; ?>
								<?php echo $info_title_suffix; ?>
							</h2>
						<?php endif; ?>

						<?php if ($info_intro): ?>
							<p class="mwm-informacion-comunidad-cta__info-intro"><?php echo $info_intro; ?></p>
						<?php endif; ?>
					</div>

					<?php if (!empty($items)): ?>
						<div class="mwm-informacion-comunidad-cta__info-right">
							<ul class="mwm-informacion-comunidad-cta__items">
								<?php foreach ($items as $item):
									$text = isset($item['text']) ? trim((string) $item['text']) : '';
									if (!$text)
										continue;
									?>
									<li class="mwm-informacion-comunidad-cta__item">
										<span class="mwm-informacion-comunidad-cta__item-icon"
											aria-hidden="true"><?php echo $bullet_icon_svg; ?></span>
										<span class="mwm-informacion-comunidad-cta__item-text"><?php echo esc_html($text); ?></span>
									</li>
								<?php endforeach; ?>
							</ul>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</section>
	<?php
	return ob_get_clean();
}

// ----------------------------------------------------------------
// Preguntas Frecuentes — acordeón con <details> nativo
// ----------------------------------------------------------------

function mwm_default_faq_items()
{
	return array(
		array(
			'question' => '¿En qué se diferencia la medicina integrativa de la convencional?',
			'answer' => 'En Vittarial, combinamos herramientas de la medicina convencional (análisis clínicos, diagnóstico y seguimiento médico, etc.) con medicina funcional y nutrición clínica avanzada para no solo aliviar los síntomas, sino entender qué los causa y abordar el problema desde la raíz. Aplicamos lo mejor de cada enfoque según lo que tu cuerpo necesita.',
		),
		array(
			'question' => '¿Necesito tener un diagnóstico previo para pedir una consulta?',
			'answer' => '',
		),
		array(
			'question' => '¿Cuánto tiempo necesito estar en un proceso de acompañamiento o tratamiento?',
			'answer' => '',
		),
		array(
			'question' => '¿Trabajáis con seguros médicos?',
			'answer' => '',
		),
		array(
			'question' => '¿Solo tratáis problemas digestivos?',
			'answer' => '',
		),
	);
}

function mwm_render_faq($attributes)
{
	$title = esc_html($attributes['title'] ?? 'Preguntas frecuentes');
	$subtitle = esc_html($attributes['subtitle'] ?? '');
	$more_text = esc_html($attributes['moreText'] ?? '¿Tienes más preguntas?');
	$cta_text = esc_html($attributes['ctaText'] ?? 'Habla con nuestro equipo');
	$cta_url = esc_url($attributes['ctaUrl'] ?? '#');
	$items = (is_array($attributes['items']) && count($attributes['items'])) ? $attributes['items'] : mwm_default_faq_items();

	// Flecha (se rota con CSS al expandir)
	$arrow_svg = '<svg class="mwm-faq__arrow-icon" width="14" height="24" viewBox="0 0 14 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M14 16C13.258 16 12.15 16.733 11.22 17.475C10.02 18.429 8.973 19.569 8.174 20.876C7.575 21.856 7 23.044 7 24M7 24C7 23.044 6.425 21.855 5.826 20.876C5.026 19.569 3.979 18.429 2.781 17.475C1.85 16.733 0.74 16 0 16M7 24L7 0" stroke="#102E3E" stroke-width="1"/></svg>';

	// Flecha CTA secundario
	$cta_arrow = '<svg class="mwm-faq__cta-arrow" width="12" height="12" viewBox="0 0 12 7" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M8 0C8 0.371 8.3665 0.925 8.7375 1.39C9.2145 1.99 9.7845 2.5135 10.438 2.913C10.928 3.2125 11.522 3.5 12 3.5M12 3.5C11.522 3.5 10.9275 3.7875 10.438 4.087C9.7845 4.487 9.2145 5.0105 8.7375 5.6095C8.3665 6.075 8 6.63 8 7M12 3.5H0" stroke="#415C6B" stroke-width="1"/></svg>';

	ob_start();
	?>
	<section class="wp-block-mwm-faq">
		<div class="mwm-faq__inner">

			<div class="mwm-faq__header">
				<h2 class="mwm-faq__title"><?php echo $title; ?></h2>
				<p class="mwm-faq__subtitle"><?php echo $subtitle; ?></p>
			</div>

			<?php if ($items): ?>
				<div class="mwm-faq__list">
					<?php foreach ($items as $idx => $item):
						$question = esc_html($item['question'] ?? '');
						$answer = esc_html($item['answer'] ?? '');
						if (!$question)
							continue;
						$open_attr = ($idx === 0 && $answer) ? ' open' : '';
						?>
						<details class="mwm-faq__item" <?php echo $open_attr; ?>>
							<summary class="mwm-faq__question">
								<span class="mwm-faq__question-text"><?php echo $question; ?></span>
								<span class="mwm-faq__arrow"><?php echo $arrow_svg; ?></span>
							</summary>
							<?php if ($answer): ?>
								<div class="mwm-faq__answer">
									<p><?php echo $answer; ?></p>
								</div>
							<?php endif; ?>
						</details>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<div class="mwm-faq__footer">
				<span class="mwm-faq__more-text"><?php echo $more_text; ?></span>
				<a href="<?php echo $cta_url; ?>" class="mwm-faq__cta">
					<?php echo $cta_text; ?>
					<?php echo $cta_arrow; ?>
				</a>
			</div>

		</div>
	</section>
	<?php
	return ob_get_clean();
}

// ----------------------------------------------------------------
// Comunidad y Recursos — suscripción: tarjetas + precio + perks + CTA
// ----------------------------------------------------------------

function mwm_default_comunidad_cards()
{
	return array(
		array(
			'cardTitle' => 'Acompañamiento experto mensual',
			'cardDescription' => 'Webinarios y consultorios en directo con el Dr. Fontanals y especialistas invitados. Descubre todo sobre la medicina integrativa y la nutrición.',
		),
		array(
			'cardTitle' => 'Comunidad activa y privada',
			'cardDescription' => 'Foros temáticos, retos mensuales y un espacio seguro donde compartir experiencias y resolver dudas junto a personas con objetivos similares.',
		),
		array(
			'cardTitle' => 'Recursos descargables exclusivos',
			'cardDescription' => 'Guías prácticas, recetas saludables, menús personalizados, infografías y herramientas que puedes aplicar desde el primer día.',
		),
	);
}

function mwm_default_comunidad_perks()
{
	return array(
		array('label' => 'Guía de bienvenida descargable'),
		array('label' => 'Acceso inmediato a +50 recursos'),
		array('label' => 'Soporte directo del equipo'),
	);
}

/**
 * Markup de una caja de precio (plan mensual o anual). Strings ya escapados para echo.
 *
 * @param array  $plan {
 *     @type string $price
 *     @type string $billing_label
 *     @type string $billing_note
 *     @type array   $perks
 *     @type string $cta_text
 *     @type string $cta_url
 *     @type string $alt_text
 *     @type string $alt_url
 * }
 * @param string $modifier_class BEM: mwm-comunidad__pricing--monthly | mwm-comunidad__pricing--annual
 * @param string $arrow_svg      SVG inline (sin escapar; contenido fijo del bloque)
 */
function mwm_comunidad_pricing_panel_html(array $plan, $modifier_class, $arrow_svg)
{
	$price = $plan['price'] ?? '';
	$billing_label = $plan['billing_label'] ?? '';
	$billing_note = $plan['billing_note'] ?? '';
	$perks = isset($plan['perks']) && is_array($plan['perks']) ? $plan['perks'] : array();
	$cta_text = $plan['cta_text'] ?? '';
	$cta_url = $plan['cta_url'] ?? '#';
	$alt_text = $plan['alt_text'] ?? '';
	$alt_url = $plan['alt_url'] ?? '#';

	ob_start();
	?>
	<div class="mwm-comunidad__pricing <?php echo esc_attr($modifier_class); ?>">
		<div class="mwm-comunidad__pricing-head">
			<div class="mwm-comunidad__price-amount"><?php echo $price; ?></div>
			<div class="mwm-comunidad__price-billing"><?php echo $billing_label; ?></div>
			<div class="mwm-comunidad__price-note"><?php echo $billing_note; ?></div>
		</div>

		<?php if ($perks): ?>
			<ul class="mwm-comunidad__perks">
				<?php foreach ($perks as $perk):
					$label = esc_html($perk['label'] ?? '');
					if (!$label)
						continue;
					?>
					<li class="mwm-comunidad__perk">
						<span
							class="mwm-comunidad__perk-icon"><?php get_template_part('assets/images/icons/icons-list-white'); ?></span>
						<span class="mwm-comunidad__perk-label"><?php echo $label; ?></span>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>

		<div class="mwm-comunidad__ctas">
			<a href="<?php echo $cta_url; ?>" class="mwm-comunidad__cta mwm-comunidad__cta--primary">
				<?php echo $cta_text; ?>
			</a>
			<a href="<?php echo $alt_url; ?>" class="mwm-comunidad__cta mwm-comunidad__cta--alt">
				<?php echo $alt_text; ?>
				<span class="mwm-comunidad__cta-arrow"><?php echo $arrow_svg; ?></span>
			</a>
		</div>
	</div>
	<?php
	return ob_get_clean();
}

function mwm_render_comunidad($attributes)
{
	$title = esc_html($attributes['title'] ?? 'Únete a nuestra comunidad de bienestar');
	$subtitle = esc_html($attributes['subtitle'] ?? '');
	$price = esc_html($attributes['price'] ?? '10€/mes');
	$billing_label = esc_html($attributes['billingLabel'] ?? 'Facturación mensual');
	$billing_note = esc_html($attributes['billingNote'] ?? '');
	$cta_text = esc_html($attributes['ctaText'] ?? 'Unirme a la comunidad');
	$cta_url = esc_url($attributes['ctaUrl'] ?? '#');
	$alt_text = esc_html($attributes['altCtaText'] ?? 'Descubre todo lo que incluye tu suscripción');
	$alt_url = esc_url($attributes['altCtaUrl'] ?? '#');
	$cards = (is_array($attributes['cards']) && count($attributes['cards'])) ? $attributes['cards'] : mwm_default_comunidad_cards();
	$perks = (is_array($attributes['perks']) && count($attributes['perks'])) ? $attributes['perks'] : mwm_default_comunidad_perks();

	$annual_price = esc_html($attributes['annualPrice'] ?? '96€/año');
	$annual_billing_label = esc_html($attributes['annualBillingLabel'] ?? 'Facturación anual');
	$annual_billing_note = esc_html($attributes['annualBillingNote'] ?? 'Ahorra frente al plan mensual · Renovación automática cada 12 meses');
	$annual_cta_text = esc_html($attributes['annualCtaText'] ?? 'Unirme a la comunidad');
	$annual_cta_url = esc_url($attributes['annualCtaUrl'] ?? '#');
	$annual_alt_text = esc_html($attributes['annualAltCtaText'] ?? 'Descubre todo lo que incluye tu suscripción');
	$annual_alt_url = esc_url($attributes['annualAltCtaUrl'] ?? '#');
	$annual_perks = (is_array($attributes['annualPerks'] ?? null) && count($attributes['annualPerks'])) ? $attributes['annualPerks'] : mwm_default_comunidad_perks();

	// Iconos SVG decorativos para las tarjetas (pétalo, triple-pétalo, multi-pétalo)
	$card_icons = array(
		'<svg width="86" height="85" viewBox="0 0 86 85" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><circle cx="43" cy="25.5" r="25" fill="#25DBBF" stroke="#25DBBF"/><path d="M35.2 44.7C36.76 55.1 44.6 61.9 44.6 61.9C44.6 61.9 52.2 55.4 54.0 44.7C55.1 38.3 50.7 32.7 44.7 32.6C38.7 32.5 34.1 37.3 35.2 44.7Z" fill="#102E3E"/></svg>',
		'<svg width="86" height="85" viewBox="0 0 86 85" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M25.2 54.4C26.7 64.8 34.6 71.6 34.6 71.6C34.6 71.6 42.1 65.1 43.9 54.4C45.1 47.9 40.6 42.3 34.7 42.2C28.7 42.1 24.1 46.9 25.2 54.4Z" fill="#25DBBF"/><path d="M60.4 54.4C58.9 64.8 51.0 71.6 51.0 71.6C51.0 71.6 43.5 65.1 41.7 54.4C40.6 47.9 45.0 42.3 50.9 42.2C56.9 42.1 61.5 46.9 60.4 54.4Z" fill="#25DBBF"/><path d="M42.9 54.4C41.3 64.8 33.5 71.6 33.5 71.6C33.5 71.6 26.0 65.1 24.2 54.4C23.1 47.9 27.5 42.3 33.4 42.2C39.4 42.1 44.0 46.9 42.9 54.4Z" fill="#25DBBF"/></svg>',
		'<svg width="86" height="85" viewBox="0 0 86 85" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M54.2 55.9C43.8 54.4 37.0 46.6 37.0 46.6C37.0 46.6 43.5 39.0 54.2 37.2C60.7 36.1 66.3 40.5 66.4 46.4C66.5 52.5 61.7 57.0 54.2 55.9Z" fill="#25DBBF"/><path d="M31.8 55.9C42.2 54.4 49.0 46.6 49.0 46.6C49.0 46.6 42.5 39.0 31.8 37.2C25.3 36.1 19.7 40.5 19.6 46.4C19.5 52.5 24.3 57.0 31.8 55.9Z" fill="#25DBBF"/><path d="M43.0 46.6C41.4 36.2 33.6 29.4 33.6 29.4C33.6 29.4 26.1 35.9 24.3 46.6C23.2 53.0 27.5 58.7 33.5 58.8C39.5 58.9 44.1 54.1 43.0 46.6Z" fill="#25DBBF"/></svg>',
	);

	// Flecha para el CTA secundario
	$arrow_svg = '<svg width="12" height="12" viewBox="0 0 12 7" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M8 0C8 0.371 8.3665 0.925 8.7375 1.39C9.2145 1.99 9.7845 2.5135 10.438 2.913C10.928 3.2125 11.522 3.5 12 3.5M12 3.5C11.522 3.5 10.9275 3.7875 10.438 4.087C9.7845 4.487 9.2145 5.0105 8.7375 5.6095C8.3665 6.075 8 6.63 8 7M12 3.5H0" stroke="#102E3E" stroke-width="1"/></svg>';

	$plan_toggle_id = wp_unique_id('mwm-comunidad-plan-');
	$plan_monthly_html = mwm_comunidad_pricing_panel_html(
		array(
			'price' => $price,
			'billing_label' => $billing_label,
			'billing_note' => $billing_note,
			'perks' => $perks,
			'cta_text' => $cta_text,
			'cta_url' => $cta_url,
			'alt_text' => $alt_text,
			'alt_url' => $alt_url,
		),
		'mwm-comunidad__pricing--monthly',
		$arrow_svg
	);
	$plan_annual_html = mwm_comunidad_pricing_panel_html(
		array(
			'price' => $annual_price,
			'billing_label' => $annual_billing_label,
			'billing_note' => $annual_billing_note,
			'perks' => $annual_perks,
			'cta_text' => $annual_cta_text,
			'cta_url' => $annual_cta_url,
			'alt_text' => $annual_alt_text,
			'alt_url' => $annual_alt_url,
		),
		'mwm-comunidad__pricing--annual',
		$arrow_svg
	);

	ob_start();
	?>
	<section class="wp-block-mwm-comunidad">
		<div class="mwm-comunidad__inner">

			<h2 class="mwm-comunidad__title is-style-h2"><?php echo $title; ?></h2>
			<p class="mwm-comunidad__subtitle"><?php echo $subtitle; ?></p>

			<?php if ($cards): ?>
				<div class="mwm-comunidad__cards">
					<?php foreach ($cards as $idx => $card):
						$card_title = esc_html($card['cardTitle'] ?? '');
						$card_desc = wp_kses_post($card['cardDescription'] ?? '');
						$icon_raw = isset($card['cardIconUrl']) ? trim((string) $card['cardIconUrl']) : '';
						$icon_url = $icon_raw !== '' ? esc_url($icon_raw) : '';
						$icon_alt = isset($card['cardIconAlt']) ? esc_attr((string) $card['cardIconAlt']) : '';
						$icon = $card_icons[$idx % count($card_icons)];
						?>
						<div class="mwm-comunidad__card">
							<div class="mwm-comunidad__card-icon">
								<?php if ($icon_url): ?>
									<img src="<?php echo $icon_url; ?>" alt="<?php echo $icon_alt; ?>"
										class="mwm-comunidad__card-icon-img" width="86" height="85" loading="lazy" decoding="async" />
								<?php else: ?>
									<?php echo $icon; ?>
								<?php endif; ?>
							</div>
							<h3 class="mwm-comunidad__card-title is-style-h3"><?php echo $card_title; ?></h3>
							<p class="mwm-comunidad__card-desc"><?php echo $card_desc; ?></p>
						</div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<input type="checkbox" id="<?php echo esc_attr($plan_toggle_id); ?>" class="mwm-comunidad__plan-toggle-input"
				aria-label="<?php echo esc_attr__('Alternar entre facturación mensual y anual', 'mwm-blocks'); ?>" />
			<div class="mwm-comunidad__plan-switch" role="presentation">
				<label class="mwm-comunidad__plan-switch-label"
					for="<?php echo esc_attr($plan_toggle_id); ?>"><?php echo esc_html__('Mensual', 'mwm-blocks'); ?></label>
				<label class="mwm-comunidad__plan-switch-track" for="<?php echo esc_attr($plan_toggle_id); ?>"
					aria-hidden="true">
					<span class="mwm-comunidad__plan-switch-knob"></span>
				</label>
				<label class="mwm-comunidad__plan-switch-label"
					for="<?php echo esc_attr($plan_toggle_id); ?>"><?php echo esc_html__('Anual', 'mwm-blocks'); ?></label>
			</div>
			<div class="mwm-comunidad__plan-panels">
				<?php echo $plan_monthly_html; ?>
				<?php echo $plan_annual_html; ?>
			</div>

		</div>
	</section>
	<?php
	return ob_get_clean();
}

// ----------------------------------------------------------------
// Refuerzo Sueroterapias — medios+texto: imagen + features + dos CTAs
// ----------------------------------------------------------------

function mwm_default_refuerzo_features()
{
	return array(
		array('label' => 'Análisis previo de tu historial y objetivos de salud'),
		array('label' => 'Protocolo 100% personalizado, sin soluciones genéricas'),
		array('label' => 'Seguimiento continuo para ajustar el tratamiento'),
	);
}

function mwm_render_refuerzo_suero($attributes)
{
	$image_url = esc_url($attributes['imageUrl'] ?? '');
	$title = esc_html($attributes['title'] ?? '¿No sabes qué sueroterapia elegir?');
	$description = wp_kses_post($attributes['description'] ?? '');
	$features = is_array($attributes['features']) && count($attributes['features']) ? $attributes['features'] : mwm_default_refuerzo_features();
	$cta1_text = esc_html($attributes['cta1Text'] ?? 'Consultar mi caso sin compromiso');
	$cta1_url = esc_url($attributes['cta1Url'] ?? '#');
	$cta2_text = esc_html($attributes['cta2Text'] ?? 'Ver todas las sueroterapias');
	$cta2_url = esc_url($attributes['cta2Url'] ?? '#');

	// SVGs decorativos (curvas esquina inferior derecha)

	ob_start();
	?>
	<section class="wp-block-mwm-refuerzo-suero">
		<div class="mwm-refuerzo-suero__inner mwm-max-1">

			<div class="mwm-refuerzo-suero__media">
				<?php if ($image_url): ?>
					<img src="<?php echo $image_url; ?>" alt="<?php echo $title; ?>" class="mwm-refuerzo-suero__image" />
				<?php else: ?>
					<div class="mwm-refuerzo-suero__image-placeholder"></div>
				<?php endif; ?>
			</div>

			<div class="mwm-refuerzo-suero__content">
				<h2 class="mwm-refuerzo-suero__title is-style-h2"><?php echo $title; ?></h2>
				<p class="mwm-refuerzo-suero__description"><?php echo $description; ?></p>

				<?php if ($features): ?>
					<ul class="mwm-refuerzo-suero__features">
						<?php foreach ($features as $feat):
							$label = esc_html($feat['label'] ?? '');
							if (!$label)
								continue;
							?>
							<li class="mwm-refuerzo-suero__feature">
								<span
									class="mwm-refuerzo-suero__feature-icon"><?php get_template_part('assets/images/icons/icon-list-log'); ?></span>
								<span class="mwm-refuerzo-suero__feature-label"><?php echo $label; ?></span>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>

				<div class="mwm-refuerzo-suero__ctas">
					<a href="<?php echo $cta1_url; ?>" class="mwm-refuerzo-suero__cta mwm-refuerzo-suero__cta--primary">
						<?php echo $cta1_text; ?>
					</a>
					<a href="<?php echo $cta2_url; ?>" class="mwm-refuerzo-suero__cta mwm-refuerzo-suero__cta--secondary">
						<?php echo $cta2_text; ?>
					</a>
				</div>

			</div>
		</div>
		<div class="mwm-refuerzo-suero__deco">
			<?php get_template_part('assets/images/vector/deco'); ?>
		</div>
	</section>
	<?php
	return ob_get_clean();
}

// ----------------------------------------------------------------
// Carousel de Servicios — sueroterapias con imagen, precio, duración y CTA
// ----------------------------------------------------------------

function mwm_default_servicios()
{
	return array(
		array(
			'name' => 'Detoxificación de metales pesados',
			'description' => 'Protocolo especializado con quelantes y antioxidantes para eliminar metales tóxicos acumulados',
			'price' => 'Desde 85€',
			'imageUrl' => '',
			'duration' => 'x horas',
			'sessions' => 'x sesiones',
			'btnText' => 'Reservar sesión',
			'btnUrl' => '#',
			'tags' => 'Detox profundo, Fatiga crónica',
		),
		array(
			'name' => 'Cóctel Myers - Revitalización celular',
			'description' => 'Mezcla personalizada de vitaminas y minerales para mejorar los niveles de energía e hidratación y para el rejuvenecimiento de piel y cabello',
			'price' => 'Desde 85€',
			'imageUrl' => '',
			'duration' => 'x horas',
			'sessions' => 'x sesiones',
			'btnText' => 'Reservar sesión',
			'btnUrl' => '#',
			'tags' => 'Antiaging, Cabello y uñas',
		),
		array(
			'name' => 'Vitamina C intravenosa - Dosis estándar',
			'description' => 'Alta concentración de vitamina C con efecto antioxidante y antiinflamatorio para fortalecer las defensas y combatir la fatiga',
			'price' => 'Desde 85€',
			'imageUrl' => '',
			'duration' => 'x horas',
			'sessions' => 'x sesiones',
			'btnText' => 'Reserva una sesión',
			'btnUrl' => '#',
			'tags' => 'Fatiga crónica, Inmunidad',
		),
	);
}

function mwm_render_servicios($attributes)
{
	$title = isset($attributes['title']) ? $attributes['title'] : 'Sueroterapias y tratamientos avanzados';
	$subtitle = isset($attributes['subtitle']) ? $attributes['subtitle'] : '';
	$items = (isset($attributes['items']) && is_array($attributes['items']) && count($attributes['items'])) ? $attributes['items'] : mwm_default_servicios();

	$carousel_id = wp_unique_id('mwm-servicios-carousel-');

	// SVG 5 estrellas
	$star_svg = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true"><g transform="translate(1.429 1.118) scale(0.93864 0.96515)"><path d="M6.09503 0.34536C6.2447 -0.115296 6.89641 -0.115294 7.04608 0.345361L8.25441 4.06421C8.32135 4.27022 8.51333 4.4097 8.72994 4.4097H12.6402C13.1245 4.4097 13.3259 5.02951 12.9341 5.31421L9.77062 7.61258C9.59538 7.7399 9.52205 7.96559 9.58898 8.1716L10.7973 11.8904C10.947 12.3511 10.4197 12.7342 10.0279 12.4495L6.86445 10.1511C6.68921 10.0238 6.45191 10.0238 6.27666 10.1511L3.11322 12.4495C2.72137 12.7342 2.19413 12.3511 2.3438 11.8904L3.55213 8.1716C3.61907 7.96559 3.54574 7.7399 3.37049 7.61258L0.207052 5.31421C-0.184805 5.02951 0.0165845 4.4097 0.500946 4.4097H4.41117C4.62779 4.4097 4.81976 4.27022 4.8867 4.06421L6.09503 0.34536Z" fill="#25DBBF"/></g></svg>';

	ob_start();
	?>
	<section class="wp-block-mwm-servicios">
		<div class="mwm-servicios__inner">
			<h2 class="mwm-servicios__title"><?php echo esc_html($title); ?></h2>
			<?php if ($subtitle): ?>
				<p class="mwm-servicios__subtitle"><?php echo esc_html($subtitle); ?></p>
			<?php endif; ?>

			<div class="mwm-servicios__carousel" id="<?php echo esc_attr($carousel_id); ?>">
				<?php foreach ($items as $item):
					$name = isset($item['name']) ? $item['name'] : '';
					$description = isset($item['description']) ? $item['description'] : '';
					$price = isset($item['price']) ? $item['price'] : '';
					$image_url = isset($item['imageUrl']) ? $item['imageUrl'] : '';
					$duration = isset($item['duration']) ? $item['duration'] : '';
					$sessions = isset($item['sessions']) ? $item['sessions'] : '';
					$btn_text = isset($item['btnText']) ? $item['btnText'] : 'Reservar sesión';
					$btn_url = isset($item['btnUrl']) ? $item['btnUrl'] : '#';
					$tags_raw = isset($item['tags']) ? $item['tags'] : '';
					$tags = array_filter(array_map('trim', explode(',', $tags_raw)));
					?>
					<div class="mwm-servicios__card">
						<?php if ($image_url): ?>
							<img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($name); ?>"
								class="mwm-servicios__card-img">
						<?php else: ?>
							<div class="mwm-servicios__card-img mwm-servicios__card-img--placeholder"></div>
						<?php endif; ?>

						<div class="mwm-servicios__card-body">
							<h3 class="mwm-servicios__card-name"><?php echo esc_html($name); ?></h3>
							<p class="mwm-servicios__card-desc"><?php echo wp_kses_post($description); ?></p>

							<div class="mwm-servicios__card-meta">
								<span class="mwm-servicios__card-price"><?php echo esc_html($price); ?></span>
								<span class="mwm-servicios__card-stars">
									<?php for ($s = 0; $s < 5; $s++): ?>
										<?php echo $star_svg; // phpcs:ignore WordPress.Security.EscapeOutput ?>
									<?php endfor; ?>
								</span>
							</div>

							<?php if ($duration || $sessions): ?>
								<div class="mwm-servicios__card-timing">
									<?php if ($duration): ?>
										<span class="mwm-servicios__card-timing-item"><strong>Duración:</strong>
											<?php echo esc_html($duration); ?></span>
									<?php endif; ?>
									<?php if ($sessions): ?>
										<span class="mwm-servicios__card-timing-item"><strong>Sesiones:</strong>
											<?php echo esc_html($sessions); ?></span>
									<?php endif; ?>
								</div>
							<?php endif; ?>

							<?php if (!empty($tags)): ?>
								<div class="mwm-servicios__card-tags">
									<?php foreach ($tags as $tag): ?>
										<span class="mwm-servicios__card-tag"><?php echo esc_html($tag); ?></span>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>

							<a href="<?php echo esc_url($btn_url); ?>" class="mwm-servicios__card-btn">
								<?php echo esc_html($btn_text); ?>
							</a>
						</div>
					</div>
				<?php endforeach; ?>
			</div>

			<div class="mwm-servicios__nav">
				<div class="mwm-servicios__progress">
					<div class="mwm-servicios__progress-track"></div>
					<div class="mwm-servicios__progress-bar"></div>
				</div>
				<button class="mwm-servicios__arrow" aria-label="Siguiente"
					onclick="(function(btn){var c=document.getElementById('<?php echo esc_js($carousel_id); ?>');if(c){c.scrollBy({left:498,behavior:'smooth'})}})(this)">
					<svg width="20" height="12" viewBox="0 0 20 12" fill="none" xmlns="http://www.w3.org/2000/svg"
						aria-hidden="true">
						<path
							d="M13.333 0C13.333 0.618 13.944 1.542 14.563 2.317C15.358 3.317 16.308 4.189 17.397 4.855C18.213 5.354 19.203 5.833 20 5.833M20 5.833C19.203 5.833 18.213 6.313 17.397 6.812C16.308 7.478 15.358 8.351 14.563 9.349C13.944 10.125 13.333 11.05 13.333 11.667M20 5.833L0 5.833"
							stroke="#102E3E" />
					</svg>
				</button>
			</div>
		</div>
	</section>
	<?php
	return ob_get_clean();
}

// ----------------------------------------------------------------
// Plan Estrella — plan con tarjetas, imagen, precio y CTAs
// ----------------------------------------------------------------

function mwm_render_plan_estrella($attributes)
{
	$badge = isset($attributes['badge']) ? $attributes['badge'] : 'Plan premium';
	$title = isset($attributes['title']) ? $attributes['title'] : 'Un programa integral para recuperar tu energía y bienestar';
	$includes_title = isset($attributes['includesTitle']) ? $attributes['includesTitle'] : 'Lo que incluye';
	$includes_text = isset($attributes['includesText']) ? $attributes['includesText'] : '';
	$ideal_title = isset($attributes['idealTitle']) ? $attributes['idealTitle'] : 'Este plan es ideal si experimentas';
	$ideal_text = isset($attributes['idealText']) ? $attributes['idealText'] : '';
	$image_url = isset($attributes['imageUrl']) ? $attributes['imageUrl'] : '';
	$price = isset($attributes['price']) ? $attributes['price'] : 'Desde 45€/mes';
	$cta_text = isset($attributes['ctaText']) ? $attributes['ctaText'] : 'Quiero recuperar mi vitalidad';
	$cta_url = isset($attributes['ctaUrl']) ? $attributes['ctaUrl'] : '#';
	$alt_cta_label = isset($attributes['altCtaLabel']) ? $attributes['altCtaLabel'] : '¿Necesitas algo más específico?';
	$alt_cta_text = isset($attributes['altCtaText']) ? $attributes['altCtaText'] : 'Consulta otras opciones';
	$alt_cta_url = isset($attributes['altCtaUrl']) ? $attributes['altCtaUrl'] : '#';

	// Estilo de la sección imagen
	$image_style = 'background: linear-gradient(-135deg, rgba(16,46,62,0) 0%, rgba(16,46,62,0.4) 100%), var(--vit-dark);';
	if ($image_url) {
		$image_style = 'background-image: linear-gradient(-135deg, rgba(16,46,62,0) 0%, rgba(16,46,62,0.4) 100%), url(' . esc_attr($image_url) . '); background-size: cover; background-position: center;';
	}

	// Flecha SVG
	$arrow_svg = '<svg width="16" height="10" viewBox="0 0 12 7" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M8 0C8 0.371 8.3665 0.925 8.7375 1.39C9.2145 1.99 9.7845 2.5135 10.438 2.913C10.928 3.2125 11.522 3.5 12 3.5M12 3.5C11.522 3.5 10.9275 3.7875 10.438 4.087C9.7845 4.487 9.2145 5.0105 8.7375 5.6095C8.3665 6.075 8 6.63 8 7M12 3.5L0 3.5" stroke="#25DBBF"/></svg>';

	ob_start();
	?>
	<section class="wp-block-mwm-plan-estrella">
		<div class="mwm-plan-estrella__inner">

			<?php if ($badge): ?>
				<div class="mwm-plan-estrella__badge-wrap">
					<span class="mwm-plan-estrella__badge"><?php echo esc_html($badge); ?></span>
				</div>
			<?php endif; ?>

			<h2 class="mwm-plan-estrella__title"><?php echo esc_html($title); ?></h2>

			<div class="mwm-plan-estrella__cards">
				<div class="mwm-plan-estrella__card mwm-plan-estrella__card--teal">
					<h3 class="mwm-plan-estrella__card-title"><?php echo esc_html($includes_title); ?></h3>
					<p class="mwm-plan-estrella__card-text"><?php echo nl2br(esc_html($includes_text)); ?></p>
				</div>
				<div class="mwm-plan-estrella__card mwm-plan-estrella__card--dark">
					<h3 class="mwm-plan-estrella__card-title mwm-plan-estrella__card-title--light">
						<?php echo esc_html($ideal_title); ?>
					</h3>
					<p class="mwm-plan-estrella__card-text mwm-plan-estrella__card-text--light">
						<?php echo nl2br(esc_html($ideal_text)); ?>
					</p>
				</div>
			</div>

			<div class="mwm-plan-estrella__image-section" style="<?php echo esc_attr($image_style); ?>">
				<div class="mwm-plan-estrella__glass">
					<p class="mwm-plan-estrella__price"><?php echo esc_html($price); ?></p>
					<?php if ($cta_text): ?>
						<a href="<?php echo esc_url($cta_url); ?>" class="mwm-plan-estrella__cta-btn">
							<?php echo esc_html($cta_text); ?>
						</a>
					<?php endif; ?>
					<?php if ($alt_cta_text): ?>
						<div class="mwm-plan-estrella__alt-cta">
							<?php if ($alt_cta_label): ?>
								<p class="mwm-plan-estrella__alt-label"><?php echo esc_html($alt_cta_label); ?></p>
							<?php endif; ?>
							<a href="<?php echo esc_url($alt_cta_url); ?>" class="mwm-plan-estrella__alt-link">
								<span><?php echo esc_html($alt_cta_text); ?></span>
								<?php echo $arrow_svg; // phpcs:ignore WordPress.Security.EscapeOutput ?>
							</a>
						</div>
					<?php endif; ?>
				</div>
			</div>

		</div>
	</section>
	<?php
	return ob_get_clean();
}

// ----------------------------------------------------------------
// Testimonio — card glassmorphism sobre imagen con imágenes laterales
// ----------------------------------------------------------------

function mwm_render_testimonio($attributes)
{
	$title = isset($attributes['title']) ? $attributes['title'] : 'Historias de recuperación real';
	$subtitle = isset($attributes['subtitle']) ? $attributes['subtitle'] : 'Cada historia es un ejemplo real de que un enfoque integrativo se centra en la causa, no en los meros síntomas.';
	$cards = (isset($attributes['cards']) && is_array($attributes['cards'])) ? $attributes['cards'] : array();
	$use_block_cards = !array_key_exists('useBlockCards', $attributes) ? true : (bool) $attributes['useBlockCards'];
	$shortcode_content = isset($attributes['shortcodeContent']) ? $attributes['shortcodeContent'] : '';

	// SVG icono verificada (4 pétalos) — mismo estilo que el bloque original
	$badge_svg = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true"><g transform="translate(10.66 0.109) scale(0.89 0.94321)"><path d="M5.21418 13.2049C3.70266 11.7637 2.29073 8.74662 4.11276 5.69439L4.9974 4.21806C5.68286 3.06981 5.30791 1.58763 4.16548 0.902197L2.65982 0L1.70487 1.59349C-0.638574 5.51278 -0.415951 8.58259 1.4588 11.2013C3.25154 11.9453 5.21418 13.2049 5.21418 13.2049Z" fill="#1CDBBF"/></g><g transform="translate(2.686 10.66) scale(0.94321 0.89)"><path d="M0 5.21401C1.44122 3.70254 4.4584 2.29066 7.51074 4.11263L8.98711 4.99725C10.1354 5.68268 11.6176 5.30774 12.3031 4.16535L13.2053 2.65974L11.6118 1.70481C7.69236 -0.638556 4.62245 -0.415936 2.00365 1.45876C1.2596 3.24558 0 5.21401 0 5.21401Z" fill="#1CDBBF"/></g><g transform="translate(0 2.68) scale(0.89 0.94321)"><path d="M0.126166 0C1.63769 1.44117 3.04961 4.45826 1.22759 7.5105L0.342931 8.98682C-0.342526 10.1351 0.0324295 11.6173 1.17486 12.3027L2.68052 13.2049L3.63547 11.6114C5.97892 7.69211 5.75629 4.6223 3.88153 2.00358C2.09466 1.25956 0.126166 0 0.126166 0Z" fill="#1CDBBF"/></g><g transform="translate(0.114 0) scale(0.94321 0.89)"><path d="M13.2053 0.12616C11.7641 1.63763 8.7469 3.04951 5.69456 1.22754L4.2182 0.342922C3.06991 -0.342514 1.58768 0.0324251 0.90222 1.17482L0 2.68043L1.59354 3.63536C5.51295 5.97872 8.58286 5.7561 11.2017 3.88141C11.9457 2.09459 13.2053 0.12616 13.2053 0.12616Z" fill="#1CDBBF"/></g></svg>';

	ob_start();
	?>
	<section class="wp-block-mwm-testimonio">
		<div class="mwm-testimonio__inner mwm-max-1">
			<h2 class="mwm-testimonio__title is-style-h2"><?php echo esc_html($title); ?></h2>
			<?php if ($subtitle): ?>
				<p class="mwm-testimonio__subtitle"><?php echo esc_html($subtitle); ?></p>
			<?php endif; ?>

			<?php if ($use_block_cards && !empty($cards)): ?>
				<div class="mwm-testimonio__carousel swiper">
					<div class="swiper-wrapper">
						<?php foreach ($cards as $card):
							$raw_id = isset($card['imageId']) ? $card['imageId'] : 0;
							$image_id = is_numeric($raw_id) ? absint($raw_id) : absint((string) $raw_id);
							$name = isset($card['name']) ? $card['name'] : '';
							$emphasis = isset($card['emphasis']) ? $card['emphasis'] : '';
							$sections = (isset($card['sections']) && is_array($card['sections'])) ? $card['sections'] : array();
							$image_url_fallback = isset($card['imageUrl']) ? $card['imageUrl'] : '';

							$image_url = '';
							if ($image_id) {
								$image_url = wp_get_attachment_image_url($image_id, 'full');
								if (!$image_url) {
									$image_url = wp_get_attachment_url($image_id);
								}
							}
							if (!$image_url && $image_url_fallback) {
								$image_url = $image_url_fallback;
							}
							?>
							<div class="swiper-slide mwm-testimonio__slide">
								<div class="mwm-testimonio__card">
									<?php if ($image_url): ?>
										<img class="mwm-testimonio__card-bg" src="<?php echo esc_url($image_url); ?>" alt=""
											loading="lazy" decoding="async" width="400" height="589">
									<?php endif; ?>
									<div class="mwm-testimonio__card-scrim" aria-hidden="true"></div>
									<div class="mwm-testimonio__glass">
										<?php if ($name): ?>
											<div class="mwm-testimonio__patient-name"><?php echo esc_html($name); ?></div>
										<?php endif; ?>

										<?php foreach ($sections as $si => $sec):
											$sec_title = isset($sec['sectionTitle']) ? $sec['sectionTitle'] : '';
											$sec_text = isset($sec['sectionText']) ? $sec['sectionText'] : '';
											$title_class = 'mwm-testimonio__section-title' . (($si % 2 === 1) ? ' mwm-testimonio__section-title--accent' : '');
											?>
											<div class="mwm-testimonio__section">
												<?php if ($sec_title): ?>
													<div class="<?php echo esc_attr($title_class); ?>"><?php echo esc_html($sec_title); ?>
													</div>
												<?php endif; ?>
												<?php if ($sec_text): ?>
													<div class="mwm-testimonio__section-text"><?php echo wp_kses_post($sec_text); ?></div>
												<?php endif; ?>
											</div>
										<?php endforeach; ?>

										<?php if ($emphasis): ?>
											<div class="mwm-testimonio__badge-row">
												<div class="mwm-testimonio__badge-icon" aria-hidden="true">
													<?php echo $badge_svg; // phpcs:ignore WordPress.Security.EscapeOutput ?>
												</div>
												<div class="mwm-testimonio__badge-text"><?php echo esc_html($emphasis); ?></div>
											</div>
										<?php endif; ?>
									</div>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
					<div class="swiper-pagination"></div>
				</div>
			<?php elseif (!$use_block_cards && '' !== trim((string) $shortcode_content)): ?>
				<div class="mwm-testimonio__shortcode">
					<?php echo do_shortcode(wp_unslash((string) $shortcode_content)); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- shortcode/HTML output ?>
				</div>
			<?php endif; ?>
		</div>
	</section>
	<?php
	return ob_get_clean();
}

// ----------------------------------------------------------------
// Proceso de trabajo — pasos numerados con icono y CTA final
// ----------------------------------------------------------------

function mwm_default_proceso_steps()
{
	return array(
		array(
			'stepTitle' => 'Primera consulta',
			'stepDescription' => 'Analizamos tu historia completa: síntomas, pruebas previas, hábitos y objetivos. Te escuchamos de verdad y avanzamos juntos.',
		),
		array(
			'stepTitle' => 'Diagnóstico funcional',
			'stepDescription' => 'Recomendamos los tests funcionales y analíticas específicos que necesitas. Nada de pruebas innecesarias; solo las que aportarán respuestas e información útil para el diagnóstico.',
		),
		array(
			'stepTitle' => 'Plan personalizado',
			'stepDescription' => 'Diseñamos tu tratamiento integrativo: nutrición clínica, suplementación y ajustes de estilo de vida, todo ello con un seguimiento médico constante.',
		),
		array(
			'stepTitle' => 'Acompañamiento continuo',
			'stepDescription' => 'Revisiones periódicas para ajustar el plan según tu evolución. No estás solo en este camino.',
		),
	);
}

function mwm_proceso_step_svg($active_petals = 1, $inactive_opacity = 0.5)
{
	$active_petals = (int) $active_petals;
	if ($active_petals < 0) {
		$active_petals = 0;
	}
	if ($active_petals > 8) {
		$active_petals = 8;
	}

	$inactive_opacity = (float) $inactive_opacity;
	if ($inactive_opacity < 0) {
		$inactive_opacity = 0;
	}
	if ($inactive_opacity > 1) {
		$inactive_opacity = 1;
	}

	$petals = array(
		array(
			'transform' => 'translate(33.33 55.719) scale(0.95985 0.97603)',
			'd' => 'M0.166889 17.1728C1.73012 6.79499 9.59565 0 9.59565 0C9.59565 0 17.1635 6.46543 19.0245 17.1728C20.141 23.5971 15.6982 29.2043 9.71974 29.2802C3.68189 29.3568 -0.949703 24.5855 0.166889 17.1728Z',
		),
		array(
			'transform' => 'translate(33.605 0.053) scale(0.9599 0.97603)',
			'd' => 'M19.0188 12.1608C17.3972 22.5297 9.49361 29.2807 9.49361 29.2807C9.49361 29.2807 1.96225 22.7732 0.161538 12.0556C-0.918878 5.62512 3.5554 0.0427856 9.53422 0.000259089C15.5724 -0.0426896 20.1771 4.75442 19.0188 12.1608Z',
		),
		array(
			'transform' => 'translate(0.235 32.706) scale(0.97993 0.95615)',
			'd' => 'M12.3918 0.223724C22.7712 2.03698 29.3977 10.0356 29.3977 10.0356C29.3977 10.0356 22.7197 17.4094 11.9247 18.9968C5.44776 19.9493 -0.0711807 15.3875 0.000720188 9.43391C0.0733366 3.42121 4.97793 -1.07146 12.3918 0.223724Z',
		),
		array(
			'transform' => 'translate(56.318 33.405) scale(0.97983 0.95625)',
			'd' => 'M16.9505 18.8871C6.58148 17.016 8.69776e-06 8.98055 8.69776e-06 8.98055C8.69776e-06 8.98055 6.71936 1.6441 17.5231 0.116903C24.0054 -0.799404 29.4985 3.7931 29.3932 9.74618C29.2867 15.7584 24.3569 20.2236 16.9505 18.8871Z',
		),
		array(
			'transform' => 'translate(9.823 51.62) scale(0.98171 0.98454)',
			'd' => 'M4.73115 5.77355C13.1195 -0.57813 23.5153 0.0148727 23.5153 0.0148727C23.5153 0.0148727 24.4108 9.90435 18.2456 18.8703C14.5466 24.2499 7.43561 25.1828 3.09792 21.085C-1.28284 16.9466 -1.26052 10.3105 4.73115 5.77355Z',
		),
		array(
			'transform' => 'translate(52.624 9.936) scale(0.98471 0.98146)',
			'd' => 'M18.8542 17.8824C10.4302 24.1872 0.0379669 23.5362 0.0379669 23.5362C0.0379669 23.5362 -0.801936 13.6419 5.41357 4.71045C9.14283 -0.648378 16.2589 -1.54158 20.5735 2.5803C24.9309 6.74311 24.8713 13.379 18.8542 17.8824Z',
		),
		array(
			'transform' => 'translate(10.607 9.534) scale(0.97512 0.99096)',
			'd' => 'M18.047 4.92236C24.2156 13.4304 23.3628 23.7649 23.3628 23.7649C23.3628 23.7649 13.4127 24.4115 4.5646 18.0519C-0.744225 14.2362 -1.50461 7.13398 2.71649 2.91722C6.9795 -1.34142 13.6408 -1.15484 18.047 4.92236Z',
		),
		array(
			'transform' => 'translate(51.88 51.79) scale(0.97208 0.994)',
			'd' => 'M5.25759 18.8861C-0.863036 10.3437 0.0478653 0.0141498 0.0478653 0.0141498C0.0478653 0.0141498 10.0014 -0.576932 18.8136 5.83194C24.1009 9.67722 24.8213 16.7836 20.5766 20.9767C16.2897 25.2115 9.62947 24.9878 5.25759 18.8861Z',
		),
	);

	// Orden de activación secuencial (adyacente) empezando por el lado izquierdo y siguiendo alrededor:
	// 0: abajo, 1: arriba, 2: izquierda, 3: derecha, 4: abajo-izq, 5: arriba-der, 6: arriba-izq, 7: abajo-der
	// Secuencia visual: izquierda -> arriba-izq -> arriba -> arriba-der -> derecha -> abajo-der -> abajo -> abajo-izq
	$activation_order = array(2, 6, 1, 5, 3, 7, 0, 4);
	$active_set = array();
	for ($i = 0; $i < $active_petals; $i++) {
		if (!isset($activation_order[$i])) {
			break;
		}
		$active_set[$activation_order[$i]] = true;
	}

	$out = '<svg xmlns="http://www.w3.org/2000/svg" width="86" height="85" viewBox="0 0 86 85" fill="none" aria-hidden="true">';
	foreach ($petals as $i => $p) {
		$opacity = isset($active_set[$i]) ? 1 : $inactive_opacity;
		$out .= '<g opacity="' . esc_attr($opacity) . '" transform="' . esc_attr($p['transform']) . '">';
		$out .= '<path d="' . esc_attr($p['d']) . '" fill="#25DBBF"/></g>';
	}
	$out .= '</svg>';

	return $out;
}

function mwm_render_proceso($attributes)
{
	$title = isset($attributes['title']) ? $attributes['title'] : 'Cómo trabajamos contigo';
	$steps = (isset($attributes['steps']) && is_array($attributes['steps']) && count($attributes['steps'])) ? $attributes['steps'] : mwm_default_proceso_steps();
	$cta_text = isset($attributes['ctaText']) ? $attributes['ctaText'] : 'Habla con nuestro equipo';
	$cta_url = isset($attributes['ctaUrl']) ? $attributes['ctaUrl'] : '#';

	// Flecha SVG para el CTA
	$arrow_svg = '<svg width="16" height="16" viewBox="0 0 16 10" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M10.667 0C10.667 0.495 11.155 1.233 11.65 1.853C12.286 2.654 13.046 2.351 13.917 2.951C14.571 3.283 15.363 3.667 16 3.667M16 3.667C15.363 3.667 14.57 4.05 13.917 4.383C13.046 4.983 12.286 5.68 11.65 6.479C11.155 7.1 10.667 7.84 10.667 8.333M16 3.667L0 3.667" stroke="#25DBBF" stroke-width="1.2"/></svg>';

	$last_step_index = count($steps) - 1;

	ob_start();
	?>
	<section class="wp-block-mwm-proceso">
		<div class="mwm-max-1">
			<div class="mwm-proceso__inner">
				<h2 class="mwm-proceso__title is-style-h2"><?php echo esc_html($title); ?></h2>
				<div class="mwm-proceso__steps">
					<?php foreach ($steps as $idx => $step):
						$step_title = isset($step['stepTitle']) ? $step['stepTitle'] : '';
						$step_desc = isset($step['stepDescription']) ? $step['stepDescription'] : '';
						$is_last = ($idx === $last_step_index);
						$active_petals = min(($idx + 1) * 2, 8);
						?>
						<div class="mwm-proceso__step">
							<div class="mwm-proceso__step-icon">
								<?php echo mwm_proceso_step_svg($active_petals, 0.5); // phpcs:ignore WordPress.Security.EscapeOutput ?>
							</div>
							<div class="mwm-proceso__step-content">
								<h3 class="mwm-proceso__step-title is-style-h3"><?php echo esc_html($step_title); ?></h3>
								<p class="mwm-proceso__step-desc"><?php echo wp_kses_post($step_desc); ?></p>
								<?php if ($is_last && $cta_text): ?>
									<a href="<?php echo esc_url($cta_url); ?>" class="mwm-proceso__cta">
										<span class="mwm-proceso__cta-text"><?php echo esc_html($cta_text); ?></span>
										<span class="mwm-proceso__cta-arrow">
											<?php echo $arrow_svg; // phpcs:ignore WordPress.Security.EscapeOutput ?>
										</span>
									</a>
								<?php endif; ?>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</section>
	<?php
	return ob_get_clean();
}

function mwm_render_trabajamos_contigo($attributes)
{
	$eyebrow = isset($attributes['eyebrow']) ? $attributes['eyebrow'] : 'Tu proceso paso a paso';
	$title = isset($attributes['title']) ? $attributes['title'] : 'Cómo trabajamos contigo';
	$steps = (isset($attributes['steps']) && is_array($attributes['steps']) && count($attributes['steps'])) ? $attributes['steps'] : array();

	$arrow_svg = '<svg width="16" height="16" viewBox="0 0 16 10" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M10.667 0C10.667 0.495 11.155 1.233 11.65 1.853C12.286 2.654 13.046 2.351 13.917 2.951C14.571 3.283 15.363 3.667 16 3.667M16 3.667C15.363 3.667 14.57 4.05 13.917 4.383C13.046 4.983 12.286 5.68 11.65 6.479C11.155 7.1 10.667 7.84 10.667 8.333M16 3.667L0 3.667" stroke="currentColor" stroke-width="1.2"/></svg>';

	ob_start();
	?>
	<section class="wp-block-mwm-trabajamos-contigo">
		<div class="mwm-max-1">
			<div class="mwm-trabajamos-contigo__inner">
				<?php if ($eyebrow): ?>
					<div class="mwm-trabajamos-contigo__eyebrow"><?php echo esc_html($eyebrow); ?></div>
				<?php endif; ?>
				<h2 class="mwm-trabajamos-contigo__title is-style-h2"><?php echo esc_html($title); ?></h2>

				<?php if (!empty($steps)): ?>
					<div class="mwm-trabajamos-contigo__steps">
						<?php foreach ($steps as $idx => $step):
							$step_title = isset($step['stepTitle']) ? $step['stepTitle'] : '';
							$step_meta = isset($step['stepMeta']) ? $step['stepMeta'] : '';
							$step_desc = isset($step['stepDescription']) ? $step['stepDescription'] : '';

							$cta_primary_text = isset($step['ctaPrimaryText']) ? $step['ctaPrimaryText'] : '';
							$cta_primary_url = isset($step['ctaPrimaryUrl']) ? $step['ctaPrimaryUrl'] : '';
							$cta_secondary_text = isset($step['ctaSecondaryText']) ? $step['ctaSecondaryText'] : '';
							$cta_secondary_url = isset($step['ctaSecondaryUrl']) ? $step['ctaSecondaryUrl'] : '';

							$active_petals = min(($idx + 1) * 2, 8);
							?>
							<div class="mwm-trabajamos-contigo__step">
								<div class="mwm-trabajamos-contigo__step-icon">
									<?php echo mwm_proceso_step_svg($active_petals, 0.4); // phpcs:ignore WordPress.Security.EscapeOutput ?>
								</div>
								<div class="mwm-trabajamos-contigo__step-content">
									<h3 class="mwm-trabajamos-contigo__step-title is-style-h3"><?php echo esc_html($step_title); ?>
									</h3>
									<?php if ($step_meta): ?>
										<div class="mwm-trabajamos-contigo__step-meta"><?php echo esc_html($step_meta); ?></div>
									<?php endif; ?>
									<p class="mwm-trabajamos-contigo__step-desc"><?php echo wp_kses_post($step_desc); ?></p>

									<?php if ($cta_primary_text || $cta_secondary_text): ?>
										<div class="mwm-trabajamos-contigo__step-ctas">
											<?php if ($cta_primary_text && $cta_primary_url): ?>
												<a class="mwm-trabajamos-contigo__cta mwm-trabajamos-contigo__cta--primary"
													href="<?php echo esc_url($cta_primary_url); ?>">
													<span
														class="mwm-trabajamos-contigo__cta-text"><?php echo esc_html($cta_primary_text); ?></span>
													<span
														class="mwm-trabajamos-contigo__cta-arrow"><?php echo $arrow_svg; // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
												</a>
											<?php endif; ?>
											<?php if ($cta_secondary_text && $cta_secondary_url): ?>
												<a class="mwm-trabajamos-contigo__cta mwm-trabajamos-contigo__cta--secondary"
													href="<?php echo esc_url($cta_secondary_url); ?>">
													<span
														class="mwm-trabajamos-contigo__cta-text"><?php echo esc_html($cta_secondary_text); ?></span>
													<span
														class="mwm-trabajamos-contigo__cta-arrow"><?php echo $arrow_svg; // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
												</a>
											<?php endif; ?>
										</div>
									<?php endif; ?>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</section>
	<?php
	return ob_get_clean();
}

// ----------------------------------------------------------------
// Por qué confiar — tarjetas de valores + bloque de features
// ----------------------------------------------------------------

function mwm_default_confianza_cards()
{
	return array(
		array(
			'cardTitle' => 'Enfoque personalizado',
			'cardDescription' => 'No existen dos casos iguales. Cada tratamiento se diseña específicamente para ti, según tu historia clínica, síntomas y objetivos de salud.',
		),
		array(
			'cardTitle' => 'Experiencia y formación continua',
			'cardDescription' => 'Nuestro equipo lo componen profesionales especializados en medicina integrativa y nutrición funcional, en formación y mejora continua.',
		),
		array(
			'cardTitle' => 'Resultados que se notan',
			'cardDescription' => 'Seguimos tu evolución con biomarcadores y métricas clínicas y ajustamos cada paso del tratamiento para que veas mejoras palpables y duraderas en tu bienestar.',
		),
	);
}

function mwm_default_confianza_features()
{
	return array(
		array('label' => 'Sin prisas en consulta'),
		array('label' => 'Contacto entre consultas'),
		array('label' => 'Seguimiento permanente'),
	);
}

function mwm_render_confianza($attributes)
{
	$title = isset($attributes['title']) ? $attributes['title'] : 'Por qué confiar en Vittarial';
	$subtitle = isset($attributes['subtitle']) ? $attributes['subtitle'] : 'Más que una clínica, somos un equipo comprometido con tu bienestar a largo plazo';
	$cards = (isset($attributes['cards']) && is_array($attributes['cards']) && count($attributes['cards'])) ? $attributes['cards'] : mwm_default_confianza_cards();
	$bottom_title = isset($attributes['bottomTitle']) ? $attributes['bottomTitle'] : 'Tu salud merece un enfoque que te ponga en el centro';
	$bottom_sub = isset($attributes['bottomSubtitle']) ? $attributes['bottomSubtitle'] : 'En Vittarial, no trabajamos con protocolos estándar, sino que ofrecemos soluciones únicas para cada persona';
	$features = (isset($attributes['features']) && is_array($attributes['features']) && count($attributes['features'])) ? $attributes['features'] : mwm_default_confianza_features();

	// SVGs decorativos distintos por posición de tarjeta (ciclan si hay más de 3)
	$card_svgs = array(
		'<svg xmlns="http://www.w3.org/2000/svg" width="86" height="85" viewBox="0 0 86 85" fill="none" aria-hidden="true"><g transform="translate(33.473 42.719) scale(0.95985 0.97603)"><path d="M19.0301 17.1728C17.4668 6.79499 9.60131 0 9.60131 0C9.60131 0 2.03346 6.46543 0.172493 17.1728C-0.944077 23.5971 3.49873 29.2043 9.47722 29.2802C15.5151 29.3568 20.1467 24.5855 19.0301 17.1728Z" fill="#25DBBF"/></g><g transform="translate(33.224 13.053) scale(0.95985 0.97603)"><path d="M0.167 12.1082C1.73072 22.486 9.59657 29.281 9.59657 29.281C9.59657 29.281 17.1641 22.8156 19.0246 12.1082C20.1408 5.68387 15.6978 0.0766678 9.71929 0.00079155C3.68143 -0.0758381 -0.949939 4.69551 0.167 12.1082Z" fill="#25DBBF"/></g><g transform="translate(42 33.004) scale(0.98013 0.95585)"><path d="M17.2447 0.165859C6.82345 1.72041 0 9.55172 0 9.55172C0 9.55172 6.49251 17.0893 17.2447 18.9448C23.696 20.058 29.3267 15.6349 29.4029 9.68138C29.4798 3.66873 24.6885 -0.944534 17.2447 0.165859Z" fill="#25DBBF"/></g><g transform="translate(14 33.002) scale(0.98013 0.95585)"><path d="M12.1591 18.9513C22.5803 17.3972 29.4037 9.56619 29.4037 9.56619C29.4037 9.56619 22.9112 2.02825 12.1591 0.172317C5.7078 -0.941233 0.0771176 3.48162 0.000924754 9.43515C-0.0760253 15.4478 4.7153 20.0613 12.1591 18.9513Z" fill="#25DBBF"/></g></svg>',
		'<svg xmlns="http://www.w3.org/2000/svg" width="86" height="85" viewBox="0 0 86 85" fill="none" aria-hidden="true"><g transform="translate(14 27) scale(0.9848 0.98077)"><path d="M6.87183 0.607422C1.0994 2.29176 -1.91131 8.22274 1.3269 15.0166C4.30443 21.2633 9.41695 25.2346 12.5759 27.2246C13.0392 27.6792 13.5208 28.0932 13.9998 28.4043C15.9165 29.6492 19.4998 30.4043 19.4998 30.4043L37.9998 30.4043C37.9998 30.4043 41.5831 29.6492 43.4998 28.4043C43.5202 28.391 43.5398 28.376 43.5603 28.3623C45.9429 27.1071 53.0406 22.8537 56.7761 15.0166C60.0143 8.22281 57.0035 2.29183 51.2312 0.607422C45.5155 -1.06036 39.6397 3.03151 38.8181 9.52637C38.7059 10.4135 38.6382 11.2843 38.6091 12.1357L38.4695 11.9678C39.4729 4.63355 34.8883 -0.0752632 28.9275 0.000976563C23.2072 0.0741863 18.9006 5.2755 19.5593 11.4053L19.4998 11.4043L19.4607 11.4492C19.4241 10.8179 19.3671 10.1764 19.2849 9.52637C18.4634 3.03164 12.5874 -1.06009 6.87183 0.607422Z" fill="#25DBBF"/></g></svg>',
		'<svg xmlns="http://www.w3.org/2000/svg" width="86" height="85" viewBox="0 0 86 85" fill="none" aria-hidden="true"><g transform="translate(14 13) scale(0.98972 0.9848)"><path d="M56.7968 6.87183C55.1125 1.0994 49.1815 -1.91131 42.3876 1.3269C33.5244 5.5516 29.2444 14.0758 28.7021 15.2175C28.173 14.0951 24.07 5.89862 15.0068 1.33081C9.16071 -1.61538 2.4847 0.973788 0.67572 6.64624C-1.15099 12.375 2.08743 18.1848 9.53119 19.2937C10.1946 19.3925 10.8515 19.4627 11.4999 19.5076V19.574C4.43391 18.8247 -0.0735168 23.3415 0.000915527 29.1746C0.0749817 34.962 5.39782 39.3026 11.621 38.5173L11.8632 38.572C11.0972 38.6142 10.3188 38.691 9.53119 38.8083C2.08727 39.9173 -1.15126 45.7279 0.67572 51.4568C2.48478 57.1292 9.16072 59.7175 15.0068 56.7712C24.0709 52.203 28.1737 44.0056 28.7021 42.8845C29.2437 44.025 33.5234 52.551 42.3876 56.7761C49.1814 60.0143 55.1124 57.0035 56.7968 51.2312C58.4646 45.5155 54.3727 39.6397 47.8779 38.8181C47.0581 38.7144 46.2523 38.6483 45.4628 38.616L45.8642 38.5212C52.9533 39.2921 57.478 34.7717 57.4033 28.9275C57.3271 22.9741 51.6962 18.5508 45.2451 19.6638C45.1671 19.6773 45.0892 19.6918 45.0117 19.7058L45.0009 19.4998C45.9371 19.4764 46.8976 19.4089 47.8779 19.2849C54.3726 18.4634 58.4643 12.5874 56.7968 6.87183Z" fill="#25DBBF"/></g></svg>',
	);

	// SVG decorativo para features (mismo para todos)
	$feature_svg = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true"><g transform="translate(10.66 0.109) scale(0.89 0.94321)"><path d="M5.21418 13.2049C3.70266 11.7637 2.29073 8.74662 4.11276 5.69439L4.9974 4.21806C5.68286 3.06981 5.30791 1.58763 4.16548 0.902197L2.65982 0L1.70487 1.59349C-0.638574 5.51278 -0.415951 8.58259 1.4588 11.2013C3.25154 11.9453 5.21418 13.2049 5.21418 13.2049Z" fill="#1CDBBF"/></g><g transform="translate(2.686 10.66) scale(0.94321 0.89)"><path d="M0 5.21401C1.44122 3.70254 4.4584 2.29066 7.51074 4.11263L8.98711 4.99725C10.1354 5.68268 11.6176 5.30774 12.3031 4.16535L13.2053 2.65974L11.6118 1.70481C7.69236 -0.638556 4.62245 -0.415936 2.00365 1.45876C1.2596 3.24558 0 5.21401 0 5.21401Z" fill="#1CDBBF"/></g><g transform="translate(0 2.68) scale(0.89 0.94321)"><path d="M0.126166 0C1.63769 1.44117 3.04961 4.45826 1.22759 7.5105L0.342931 8.98682C-0.342526 10.1351 0.0324295 11.6173 1.17486 12.3027L2.68052 13.2049L3.63547 11.6114C5.97892 7.69211 5.75629 4.6223 3.88153 2.00358C2.09466 1.25956 0.126166 0 0.126166 0Z" fill="#1CDBBF"/></g><g transform="translate(0.114 0) scale(0.94321 0.89)"><path d="M13.2053 0.12616C11.7641 1.63763 8.7469 3.04951 5.69456 1.22754L4.2182 0.342922C3.06991 -0.342514 1.58768 0.0324251 0.90222 1.17482L0 2.68043L1.59354 3.63536C5.51295 5.97872 8.58286 5.7561 11.2017 3.88141C11.9457 2.09459 13.2053 0.12616 13.2053 0.12616Z" fill="#1CDBBF"/></g></svg>';

	ob_start();
	?>
	<section class="wp-block-mwm-confianza">

		<div class="mwm-confianza__wrapper">
			<div class="mwm-confianza__inner">
				<h2 class="mwm-confianza__title is-style-h2">
					<?php echo esc_html($title); ?>
				</h2>
				<?php if ($subtitle): ?>
					<p class="mwm-confianza__subtitle"><?php echo esc_html($subtitle); ?></p>
				<?php endif; ?>

				<div class="mwm-confianza__cards">
					<?php foreach ($cards as $idx => $card):
						$svg_key = $idx % count($card_svgs);
						$card_title = isset($card['cardTitle']) ? $card['cardTitle'] : '';
						$card_desc = isset($card['cardDescription']) ? $card['cardDescription'] : '';
						?>
						<div class="mwm-confianza__card">
							<div class="mwm-confianza__card-icon">
								<?php echo $card_svgs[$svg_key]; // phpcs:ignore WordPress.Security.EscapeOutput ?>
							</div>
							<h3 class="mwm-confianza__card-title"><?php echo esc_html($card_title); ?></h3>
							<p class="mwm-confianza__card-desc"><?php echo wp_kses_post($card_desc); ?></p>
						</div>
					<?php endforeach; ?>
				</div>

				<div class="mwm-confianza__bottom">
					<p class="mwm-confianza__bottom-title"><?php echo esc_html($bottom_title); ?></p>
					<p class="mwm-confianza__bottom-subtitle"><?php echo wp_kses_post($bottom_sub); ?></p>
					<?php if (!empty($features)): ?>
						<div class="mwm-confianza__features">
							<?php foreach ($features as $feature):
								$label = isset($feature['label']) ? $feature['label'] : '';
								?>
								<div class="mwm-confianza__feature">
									<span class="mwm-confianza__feature-icon">
										<?php echo $feature_svg; // phpcs:ignore WordPress.Security.EscapeOutput ?>
									</span>
									<span class="mwm-confianza__feature-label"><?php echo esc_html($label); ?></span>
								</div>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>

			</div>
		</div>
	</section>
	<?php
	return ob_get_clean();
}

// ----------------------------------------------------------------
// Test Destacados — carousel de tarjetas con imagen, precio y CTA
// ----------------------------------------------------------------
function mwm_default_tests()
{
	return array(
		array(
			'category' => 'Test digestivos',
			'name' => 'Test de microbiota intestinal completo',
			'description' => 'Identifica disbiosis, SIBO y desequilibrios que afectan tu digestión, energía y bienestar',
			'price' => 'Desde 189€',
			'imageUrl' => '',
			'btnText' => 'Más información',
			'btnUrl' => '#',
			'tags' => 'Fatiga crónica, Hinchazón',
			'stars' => 5,
		),
		array(
			'category' => 'Análisis hormonal',
			'name' => 'Perfil hormonal completo',
			'description' => 'Evalúa tu equilibrio hormonal y comprende cómo impacta en tu peso, energía y estado de ánimo',
			'price' => 'Desde 175€',
			'imageUrl' => '',
			'btnText' => 'Más información',
			'btnUrl' => '#',
			'tags' => 'Energía, Peso',
			'stars' => 5,
		),
		array(
			'category' => 'Sueroterapia',
			'name' => 'Vitamina C intravenosa - Dosis estándar',
			'description' => 'Alta concentración de vitamina C con efecto antioxidante y antiinflamatorio para fortalecer las defensas y combatir la fatiga',
			'price' => 'Desde 85€',
			'imageUrl' => '',
			'btnText' => 'Reserva una sesión',
			'btnUrl' => '#',
			'tags' => 'Fatiga crónica, Inmunidad',
			'stars' => 5,
		),
	);
}

function mwm_render_tests($attributes)
{
	$title = isset($attributes['title']) ? $attributes['title'] : 'Test funcionales avanzados que dan con el origen de tu problema';
	$subtitle = isset($attributes['subtitle']) ? $attributes['subtitle'] : '';
	$items = isset($attributes['items']) && is_array($attributes['items']) ? $attributes['items'] : array();
	$help_text = isset($attributes['helpText']) ? $attributes['helpText'] : '¿No sabes por dónde empezar?';
	$help_cta = isset($attributes['helpCtaText']) ? $attributes['helpCtaText'] : 'Te ayudamos a descubrir el test ideal para tu caso';
	$help_url = isset($attributes['helpCtaUrl']) ? esc_url($attributes['helpCtaUrl']) : '#';

	if (empty($items)) {
		$items = mwm_default_tests();
	}

	$carousel_id = wp_unique_id('mwm-tests-carousel-');

	// SVG estrella reutilizable
	$star_svg = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M6.09503 0.345604C6.2447-0.115052 6.89641-0.11505 7.04608 0.345605L8.25441 4.06445C8.32135 4.27046 8.51333 4.40994 8.72994 4.40994H12.6402C13.1245 4.40994 13.3259 5.02975 12.9341 5.31445L9.77062 7.61283C9.59538 7.74015 9.52205 7.96583 9.58898 8.17184L10.7973 11.8907C10.947 12.3513 10.4197 12.7344 10.0279 12.4497L6.86445 10.1513C6.68921 10.024 6.45191 10.024 6.27666 10.1513L3.11322 12.4497C2.72137 12.7344 2.19413 12.3513 2.3438 11.8907L3.55213 8.17184C3.61907 7.96583 3.54574 7.74015 3.37049 7.61283L0.207052 5.31445C-0.184805 5.02975 0.0165845 4.40994 0.500946 4.40994H4.41117C4.62779 4.40994 4.81976 4.27046 4.8867 4.06445L6.09503 0.345604Z" fill="#25DBBF"/></svg>';

	ob_start();
	?>
	<section class="wp-block-mwm-tests">
		<div class="mwm-tests__header">
			<div class="mwm-max-1">
				<h2 class="mwm-tests__title is-style-h2"><?php echo esc_html($title); ?></h2>
				<?php if ($subtitle): ?>
					<p class="mwm-tests__subtitle"><?php echo esc_html($subtitle); ?></p>
				<?php endif; ?>
			</div>
		</div>

		<!-- CAROUSEL -->
		<div class="mwm-tests__carousel-container">
			<div class="mwm-tests__carousel-wrap">
				<div class="mwm-tests__carousel swiper" id="<?php echo esc_attr($carousel_id); ?>">
					<div class="swiper-wrapper">
						<?php foreach ($items as $item):
							$cat = isset($item['category']) ? $item['category'] : '';
							$name = isset($item['name']) ? $item['name'] : '';
							$desc = isset($item['description']) ? $item['description'] : '';
							$price = isset($item['price']) ? $item['price'] : '';
							$img_url = isset($item['imageUrl']) ? esc_url($item['imageUrl']) : '';
							$btn_text = isset($item['btnText']) ? $item['btnText'] : 'Más información';
							$btn_url = isset($item['btnUrl']) ? esc_url($item['btnUrl']) : '#';
							$tags_raw = isset($item['tags']) ? $item['tags'] : '';
							$tags = array_filter(array_map('trim', explode(',', $tags_raw)));
							$stars_raw = isset($item['stars']) ? (int) $item['stars'] : 5;
							$stars = max(1, min(5, $stars_raw));
							?>
							<div class="swiper-slide">
								<article class="mwm-tests__card">
									<?php if ($img_url): ?>
										<img src="<?php echo $img_url; ?>" alt="<?php echo esc_attr($name); ?>"
											class="mwm-tests__card-image" />
									<?php else: ?>
										<div class="mwm-tests__card-image mwm-tests__card-image--placeholder"></div>
									<?php endif; ?>

									<div class="mwm-tests__card-body">
										<?php if ($cat): ?>
											<span class="mwm-tests__card-category"><?php echo esc_html($cat); ?></span>
										<?php endif; ?>

										<h3 class="mwm-tests__card-name"><?php echo esc_html($name); ?></h3>
										<p class="mwm-tests__card-desc"><?php echo wp_kses_post($desc); ?></p>

										<div class="mwm-tests__card-meta">
											<?php if ($price): ?>
												<span class="mwm-tests__card-price"><?php echo esc_html($price); ?></span>
											<?php endif; ?>
											<div class="mwm-tests__card-stars"
												aria-label="<?php echo esc_attr($stars); ?> estrellas">
												<?php
												for ($i = 0; $i < $stars; $i++) {
													echo $star_svg; // phpcs:ignore WordPress.Security.EscapeOutput
												}
												?>
											</div>
										</div>

										<?php if (!empty($tags)): ?>
											<div class="mwm-tests__card-tags">
												<?php foreach ($tags as $tag): ?>
													<span class="mwm-tests__card-tag"><?php echo esc_html($tag); ?></span>
												<?php endforeach; ?>
											</div>
										<?php endif; ?>

										<a href="<?php echo $btn_url; ?>" class="mwm-tests__card-btn">
											<?php echo esc_html($btn_text); ?>
										</a>
									</div>
								</article>
							</div>
						<?php endforeach; ?>
					</div>
				</div>

			</div>
			<!-- FLECHAS -->
			<div class="mwm-tests__arrows">
				<button class="mwm-tests__arrow mwm-tests__arrow--prev" aria-label="Anterior" type="button">
					<svg width="20" height="12" viewBox="0 0 20 12" fill="none" xmlns="http://www.w3.org/2000/svg"
						aria-hidden="true">
						<path
							d="M6.66667 0C6.66667 0.618333 6.05583 1.54167 5.4375 2.31667C4.6425 3.31667 3.6925 4.18917 2.60333 4.855C1.78667 5.35417 0.796667 5.83333 0 5.83333M0 5.83333C0.796667 5.83333 1.7875 6.3125 2.60333 6.81167C3.6925 7.47833 4.6425 8.35083 5.4375 9.34917C6.05583 10.125 6.66667 11.05 6.66667 11.6667M0 5.83333L20 5.83333"
							stroke="#102E3E" stroke-width="1" />
					</svg>
				</button>
				<button class="mwm-tests__arrow mwm-tests__arrow--next" aria-label="Siguiente" type="button">
					<svg width="20" height="12" viewBox="0 0 20 12" fill="none" xmlns="http://www.w3.org/2000/svg"
						aria-hidden="true">
						<path
							d="M13.3333 0C13.3333 0.618333 13.9442 1.54167 14.5625 2.31667C15.3575 3.31667 16.3075 4.18917 17.3967 4.855C18.2133 5.35417 19.2033 5.83333 20 5.83333M20 5.83333C19.2033 5.83333 18.2125 6.3125 17.3967 6.81167C16.3075 7.47833 15.3575 8.35083 14.5625 9.34917C13.9442 10.125 13.3333 11.05 13.3333 11.6667M20 5.83333L0 5.83333"
							stroke="#102E3E" stroke-width="1" />
					</svg>
				</button>
			</div>
		</div>


		<div class="mwm-tests__nav">
			<div class="mwm-tests__progress">
				<div class="mwm-tests__progress-track">
					<div class="mwm-tests__progress-bar"></div>
				</div>
			</div>
		</div>

		<div class="mwm-tests__help">
			<?php if ($help_text): ?>
				<p class="mwm-tests__help-text"><?php echo esc_html($help_text); ?></p>
			<?php endif; ?>
			<?php if ($help_cta && $help_url): ?>
				<a href="<?php echo $help_url; ?>" class="mwm-tests__help-cta">
					<?php echo esc_html($help_cta); ?>
					<svg width="12" height="7" viewBox="0 0 12 7" fill="none" xmlns="http://www.w3.org/2000/svg"
						aria-hidden="true">
						<path
							d="M8 0C8 0.371 8.3665 0.925 8.7375 1.39C9.2145 1.99 9.7845 2.5135 10.438 2.913C10.928 3.2125 11.522 3.5 12 3.5M12 3.5C11.522 3.5 10.9275 3.7875 10.438 4.087C9.7845 4.487 9.2145 5.0105 8.7375 5.6095C8.3665 6.075 8 6.63 8 7M12 3.5L0 3.5"
							stroke="#25DBBF" stroke-width="1" />
					</svg>
				</a>
			<?php endif; ?>
		</div>
	</section>
	<?php
	return ob_get_clean();
}

// ----------------------------------------------------------------
// Logros Credibilidad — título, descripción, imagen ancha y stats
// ----------------------------------------------------------------
function mwm_default_logros()
{
	return array(
		array('number' => '12', 'label' => 'Años de experiencia'),
		array('number' => '+204', 'label' => 'Pacientes que han confiado en Vittarial'),
		array('number' => '100%', 'label' => 'Laboratorios certificados'),
	);
}

function mwm_render_logros($attributes)
{
	$title = isset($attributes['title']) ? $attributes['title'] : 'Resultados que avalan nuestra experiencia clínica';
	$description = isset($attributes['description']) ? $attributes['description'] : '';
	$image_url = isset($attributes['imageUrl']) ? esc_url($attributes['imageUrl']) : '';
	$stats = isset($attributes['stats']) && is_array($attributes['stats']) ? $attributes['stats'] : array();
	if (empty($stats)) {
		$stats = mwm_default_logros();
	}

	ob_start();
	?>
	<section class="wp-block-mwm-logros">
		<div class="mwm-max-1">
			<div class="mwm-logros__inner">
				<div class="mwm-logros__header">
					<h2 class="mwm-logros__title is-style-h2"><?php echo wp_kses_post($title); ?></h2>
					<?php if ($description): ?>
						<p class="mwm-logros__description"><?php echo wp_kses_post($description); ?></p>
					<?php endif; ?>
				</div>

				<?php if ($image_url): ?>
					<div class="mwm-logros__media">
						<img src="<?php echo $image_url; ?>" alt="" class="mwm-logros__image" />
					</div>
				<?php endif; ?>

				<div class="mwm-logros__stats">
					<?php foreach ($stats as $stat):
						$number = isset($stat['number']) ? $stat['number'] : '';
						$label = isset($stat['label']) ? $stat['label'] : '';
						?>
						<div class="mwm-logros__stat">
							<span class="mwm-logros__stat-number"><?php echo esc_html($number); ?></span>
							<span class="mwm-logros__stat-label"><?php echo esc_html($label); ?></span>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</section>
	<?php
	return ob_get_clean();
}

// ----------------------------------------------------------------
// Propuesta de Valor — título + CTA + 3 tarjetas con imagen de fondo
// ----------------------------------------------------------------
function mwm_default_propuesta_valor()
{
	return array(
		array(
			'title' => 'Diagnóstico avanzado y preciso',
			'desc' => 'Análisis clínicos y tests funcionales avanzados <strong>para entender qué está afectando a tu bienestar y cómo reequilibrarlo.</strong>',
			'imageUrl' => '',
		),
		array(
			'title' => 'Tratamiento integrativo personalizado',
			'desc' => 'Combinamos medicina integrativa y nutrición clínica <strong>para restaurar el equilibrio de tu cuerpo.</strong>',
			'imageUrl' => '',
		),
		array(
			'title' => 'Acompañamiento constante',
			'desc' => 'Te acompañamos paso a paso <strong>para lograr mejoras sostenibles y medibles en tu salud.</strong>',
			'imageUrl' => '',
		),
	);
}

function mwm_render_propuesta_valor($attributes)
{
	$title = isset($attributes['title']) ? $attributes['title'] : 'Tres pilares para tu transformación';
	$cta_text = isset($attributes['ctaText']) ? $attributes['ctaText'] : 'Solicita tu plan integrativo personalizado';
	$cta_url = isset($attributes['ctaUrl']) ? esc_url($attributes['ctaUrl']) : '#';
	$items = isset($attributes['items']) && is_array($attributes['items']) ? $attributes['items'] : array();
	if (empty($items)) {
		$items = mwm_default_propuesta_valor();
	}

	ob_start();
	?>
	<section class="wp-block-mwm-propuesta-valor">
		<div class="mwm-max-1">
			<div class="mwm-propuesta-valor__inner">
				<div class="mwm-propuesta-valor__sidebar">
					<h2 class="mwm-propuesta-valor__title is-style-h2">
						<?php echo wp_kses_post($title); ?>
					</h2>
					<a href="<?php echo $cta_url; ?>" class="mwm-propuesta-valor__cta">
						<?php echo esc_html($cta_text); ?>
					</a>
				</div>

				<div class="mwm-propuesta-valor__cards">
					<?php foreach ($items as $item):
						$card_title = isset($item['title']) ? $item['title'] : '';
						$card_desc = isset($item['desc']) ? $item['desc'] : '';
						$card_img = isset($item['imageUrl']) ? esc_url($item['imageUrl']) : '';
						$bg_style = $card_img
							? ' style="background-image: linear-gradient(0deg, rgba(16,46,62,0.4), rgba(16,46,62,0.4)), url(' . esc_attr($card_img) . ');"'
							: '';
						?>
						<article class="mwm-propuesta-valor__card" <?php echo $bg_style; ?>>
							<h3 class="mwm-propuesta-valor__card-title"><?php echo esc_html($card_title); ?></h3>
							<p class="mwm-propuesta-valor__card-desc"><?php echo wp_kses_post($card_desc); ?></p>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
		</div>
	</section>
	<?php
	return ob_get_clean();
}

// ----------------------------------------------------------------
// Hero — sección principal con imagen, título, descripción y CTAs
// ----------------------------------------------------------------

function mwm_render_hero($attributes)
{
	$title = isset($attributes['title']) ? $attributes['title'] : '';
	$subtitle = isset($attributes['subtitle']) ? $attributes['subtitle'] : '';
	$description = isset($attributes['description']) ? $attributes['description'] : '';
	$cta1_text = isset($attributes['cta1Text']) ? $attributes['cta1Text'] : '';
	$cta1_url_raw = isset($attributes['cta1Url']) ? $attributes['cta1Url'] : '';
	$cta2_text = isset($attributes['cta2Text']) ? $attributes['cta2Text'] : '';
	$cta2_url_raw = isset($attributes['cta2Url']) ? $attributes['cta2Url'] : '';
	$image_url = isset($attributes['imageUrl']) ? esc_url($attributes['imageUrl']) : '';

	$title_is_empty = trim(wp_strip_all_tags($title)) === '';
	$subtitle_is_empty = trim(wp_strip_all_tags($subtitle)) === '';
	$has_cta1 = trim($cta1_text) !== '' && trim($cta1_url_raw) !== '';
	$has_cta2 = trim($cta2_text) !== '' && trim($cta2_url_raw) !== '';
	$cta1_url = $has_cta1 ? esc_url($cta1_url_raw) : '';
	$cta2_url = $has_cta2 ? esc_url($cta2_url_raw) : '';

	ob_start();
	?>
	<section class="wp-block-mwm-hero">
		<div class="mwm-max-1">
			<div class="mwm-hero__inner">
				<div class="mwm-hero__content">
					<?php if (!$title_is_empty): ?>
						<h1 class="mwm-hero__title is-style-h1"><?php echo wp_kses_post($title); ?></h1>
					<?php endif; ?>
					<?php if (!$subtitle_is_empty): ?>
						<h2 class="mwm-hero__subtitle is-style-h2"><?php echo wp_kses_post($subtitle); ?></h2>
					<?php endif; ?>
					<?php if (trim($description) !== ''): ?>
						<p class="mwm-hero__description">
							<?php echo wp_kses_post($description); ?>
						</p>
					<?php endif; ?>
					<?php if ($has_cta1 || $has_cta2): ?>
						<div class="mwm-hero__ctas">
							<?php if ($has_cta1): ?>
								<a href="<?php echo $cta1_url; ?>" class="mwm-hero__cta mwm-hero__cta--primary" target="_blank"
									title="<?php echo esc_html($cta1_text); ?>">
									<?php echo esc_html($cta1_text); ?>
								</a>
							<?php endif; ?>
							<?php if ($has_cta2): ?>
								<a href="<?php echo $cta2_url; ?>" class="mwm-hero__cta mwm-hero__cta--secondary" target="_blank"
									title="<?php echo esc_html($cta2_text); ?>">
									<?php echo esc_html($cta2_text); ?>
								</a>
							<?php endif; ?>
						</div>
					<?php endif; ?>
				</div>
				<?php if ($image_url): ?>
					<div class="mwm-hero__media">
						<img src="<?php echo $image_url; ?>" alt="" class="mwm-hero__image" />
					</div>
				<?php endif; ?>
			</div>
		</div>
	</section>
	<?php
	return ob_get_clean();
}

// ----------------------------------------------------------------
// Hero información — título centrado + descripción + CTA + imagen panorámica
// ----------------------------------------------------------------

function mwm_render_hero_informacion($attributes)
{
	$title = isset($attributes['title']) ? $attributes['title'] : 'Bienestar que se siente';
	$description = isset($attributes['description']) ? $attributes['description'] : '';
	$cta_text = isset($attributes['ctaText']) ? $attributes['ctaText'] : 'Descubre nuestra comunidad';
	$cta_url = isset($attributes['ctaUrl']) ? esc_url($attributes['ctaUrl']) : '#';
	$image_url = isset($attributes['imageUrl']) ? esc_url($attributes['imageUrl']) : '';

	ob_start();
	?>
	<section class="wp-block-mwm-hero-informacion">
		<div class="mwm-hero-informacion__inner">
			<h1 class="mwm-hero-informacion__title"><?php echo esc_html($title); ?></h1>
			<?php if ($description): ?>
				<p class="mwm-hero-informacion__desc"><?php echo wp_kses_post($description); ?></p>
			<?php endif; ?>
			<?php if ($cta_text): ?>
				<a href="<?php echo $cta_url; ?>" class="mwm-hero-informacion__cta"><?php echo esc_html($cta_text); ?></a>
			<?php endif; ?>
		</div>
		<?php if ($image_url): ?>
			<div class="mwm-hero-informacion__media">
				<img src="<?php echo $image_url; ?>" alt="" class="mwm-hero-informacion__image" />
			</div>
		<?php else: ?>
			<div class="mwm-hero-informacion__media mwm-hero-informacion__media--placeholder"></div>
		<?php endif; ?>
	</section>
	<?php
	return ob_get_clean();
}

// ----------------------------------------------------------------
// Hero Comunidad — hero centrado + imagen
// ----------------------------------------------------------------

function mwm_render_hero_comunidad($attributes)
{
	$title = isset($attributes['title']) ? $attributes['title'] : 'Bienestar que se siente';
	$description = isset($attributes['description']) ? $attributes['description'] : '';
	$cta_text = isset($attributes['ctaText']) ? $attributes['ctaText'] : 'Descubre nuestra comunidad';
	$cta_url_raw = isset($attributes['ctaUrl']) ? $attributes['ctaUrl'] : '#';
	$has_cta = trim($cta_text) !== '' && trim($cta_url_raw) !== '';
	$cta_url = $has_cta ? esc_url($cta_url_raw) : '';
	$image_url = isset($attributes['imageUrl']) ? esc_url($attributes['imageUrl']) : '';

	ob_start();
	?>
	<section class="wp-block-mwm-hero-comunidad">
		<div class="mwm-max-1">
			<div class="mwm-hero-comunidad__main">
				<div class="mwm-hero-comunidad__main-inner">
					<h1 class="mwm-hero-comunidad__title is-style-h1"><?php echo esc_html($title); ?></h1>
					<?php if ($description): ?>
						<p class="mwm-hero-comunidad__desc"><?php echo wp_kses_post($description); ?></p>
					<?php endif; ?>
					<?php if ($has_cta): ?>
						<a href="<?php echo $cta_url; ?>" class="mwm-hero-comunidad__cta"><?php echo esc_html($cta_text); ?></a>
					<?php endif; ?>
				</div>
			</div>
			<?php if ($image_url): ?>
				<div class="mwm-hero-comunidad__media">
					<img src="<?php echo $image_url; ?>" alt="" class="mwm-hero-comunidad__image" />
				</div>
			<?php else: ?>
				<div class="mwm-hero-comunidad__media mwm-hero-comunidad__media--placeholder"></div>
			<?php endif; ?>
		</div>
	</section>
	<?php
	return ob_get_clean();
}

// ----------------------------------------------------------------
// Cards Comunidad — título + subtítulo + 4 tarjetas
// ----------------------------------------------------------------

function mwm_cards_comunidad_icon($icon_key)
{
	$icon_key = is_string($icon_key) ? $icon_key : '';

	// Iconos decorativos (teal). Mantenerlos sencillos y consistentes.
	$icons = array(
		'acompanamiento' => '<svg width="86" height="86" viewBox="0 0 86 86" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><circle cx="43" cy="43" r="20.5" fill="#25DBBF"/><path d="M38 44.2l3.3 3.3L49 39.8" stroke="#102E3E" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>',
		'comunidad' => '<svg width="86" height="86" viewBox="0 0 86 86" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M30.5 45.5c4.1 0 7.5-3.4 7.5-7.5s-3.4-7.5-7.5-7.5S23 33.9 23 38s3.4 7.5 7.5 7.5Z" fill="#25DBBF"/><path d="M55.5 45.5c4.1 0 7.5-3.4 7.5-7.5s-3.4-7.5-7.5-7.5S48 33.9 48 38s3.4 7.5 7.5 7.5Z" fill="#25DBBF"/><path d="M17.5 60.5c1.9-7.7 7.6-12 13-12s11.1 4.3 13 12" stroke="#25DBBF" stroke-width="3" stroke-linecap="round"/><path d="M42.5 60.5c1.9-7.7 7.6-12 13-12s11.1 4.3 13 12" stroke="#25DBBF" stroke-width="3" stroke-linecap="round"/></svg>',
		'recursos' => '<svg width="86" height="86" viewBox="0 0 86 86" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M30 24h20l6 6v32a6 6 0 0 1-6 6H30a6 6 0 0 1-6-6V30a6 6 0 0 1 6-6Z" stroke="#25DBBF" stroke-width="3" stroke-linejoin="round"/><path d="M50 24v8h8" stroke="#25DBBF" stroke-width="3" stroke-linejoin="round"/><path d="M32 40h22M32 48h22M32 56h16" stroke="#25DBBF" stroke-width="3" stroke-linecap="round"/></svg>',
		'bienestar' => '<svg width="86" height="86" viewBox="0 0 86 86" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M43 65s-18-10.6-18-26.3C25 30.4 30.9 25 38.1 25c2.7 0 5.2 1.1 6.9 3 1.7-1.9 4.2-3 6.9-3C59.1 25 65 30.4 65 38.7 65 54.4 43 65 43 65Z" fill="#25DBBF"/></svg>',
	);

	if (isset($icons[$icon_key])) {
		return $icons[$icon_key];
	}

	return $icons['acompanamiento'];
}

function mwm_default_cards_comunidad()
{
	return array(
		array(
			'imageId' => 0,
			'imageUrl' => '',
			'title' => 'Acompañamiento experto',
			'description' => 'Contenidos validados por profesionales en nutrición y medicina integrativa, con orientación clara y práctica',
			'iconKey' => 'acompanamiento',
		),
		array(
			'imageId' => 0,
			'imageUrl' => '',
			'title' => 'Comunidad activa',
			'description' => 'Un espacio donde compartir experiencias, resolver dudas y avanzar junto a otras personas con intereses similares',
			'iconKey' => 'comunidad',
		),
		array(
			'imageId' => 0,
			'imageUrl' => '',
			'title' => 'Recursos útiles y aplicables',
			'description' => 'Material descargable, vídeos, recetas y guías, todo ello diseñado para ayudarte a incorporar hábitos sostenibles',
			'iconKey' => 'recursos',
		),
		array(
			'imageId' => 0,
			'imageUrl' => '',
			'title' => 'Bienestar real y alcanzable',
			'description' => 'Sin modas ni extremos; solo pasos concretos hacia una vida más equilibrada y consciente',
			'iconKey' => 'bienestar',
		),
	);
}

function mwm_render_cards_comunidad($attributes)
{
	$title = isset($attributes['title']) ? trim((string) $attributes['title']) : 'Lo que encontrarás en la comunidad';
	$title_highlight = isset($attributes['titleHighlight']) ? trim((string) $attributes['titleHighlight']) : 'Vittarial';
	$description = isset($attributes['description']) ? trim((string) $attributes['description']) : '';
	$cards = (isset($attributes['cards']) && is_array($attributes['cards']) && count($attributes['cards']))
		? $attributes['cards']
		: mwm_default_cards_comunidad();

	$has_content = ('' !== $title) || ('' !== $title_highlight) || ('' !== $description) || (!empty($cards));
	if (!$has_content) {
		return '';
	}

	ob_start();
	?>
	<section class="wp-block-mwm-cards-comunidad">
		<div class="mwm-max-1">
			<header class="mwm-cards-comunidad__header">
				<h2 class="mwm-cards-comunidad__title is-style-h2">
					<?php if ('' !== $title): ?>
						<span class="mwm-cards-comunidad__title-text"><?php echo esc_html($title); ?> </span>
					<?php endif; ?>
					<?php if ('' !== $title_highlight): ?>
						<span class="mwm-cards-comunidad__title-highlight"><?php echo esc_html($title_highlight); ?></span>
					<?php endif; ?>
				</h2>
				<?php if ('' !== $description): ?>
					<p class="mwm-cards-comunidad__subtitle"><?php echo wp_kses_post($description); ?></p>
				<?php endif; ?>
			</header>

			<div class="mwm-cards-comunidad__grid">
				<?php foreach ($cards as $card):
					$card_title = isset($card['title']) ? trim((string) $card['title']) : '';
					$card_desc = isset($card['description']) ? trim((string) $card['description']) : '';
					$icon_key = isset($card['iconKey']) ? (string) $card['iconKey'] : '';
					$image_id = isset($card['imageId']) ? (int) $card['imageId'] : 0;
					$image_url = isset($card['imageUrl']) ? (string) $card['imageUrl'] : '';
					$card_image_url = '';

					if ($image_id > 0) {
						$resolved = wp_get_attachment_image_url($image_id, 'medium');
						if (is_string($resolved) && '' !== $resolved) {
							$card_image_url = $resolved;
						}
					}

					if ('' === $card_image_url && '' !== $image_url) {
						$card_image_url = esc_url($image_url);
					}

					if ('' === $card_title && '' === $card_desc && '' === $card_image_url) {
						continue;
					}
					?>
					<article class="mwm-cards-comunidad__card">
						<?php if ('' !== $card_image_url): ?>
							<div class="mwm-cards-comunidad__image-wrap">
								<img src="<?php echo esc_url($card_image_url); ?>" alt="<?php echo esc_attr($card_title); ?>"
									class="mwm-cards-comunidad__image" loading="lazy" decoding="async" />
							</div>
						<?php else: ?>
							<div class="mwm-cards-comunidad__icon" aria-hidden="true">
								<?php echo mwm_cards_comunidad_icon($icon_key); ?>
							</div>
						<?php endif; ?>
						<?php if ('' !== $card_title): ?>
							<h3 class="mwm-cards-comunidad__card-title is-style-h3"><?php echo esc_html($card_title); ?></h3>
						<?php endif; ?>
						<?php if ('' !== $card_desc): ?>
							<p class="mwm-cards-comunidad__card-desc"><?php echo wp_kses_post($card_desc); ?></p>
						<?php endif; ?>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php
	return ob_get_clean();
}

// ----------------------------------------------------------------
// Nuestra misión — acordeón de valores + imagen
// ----------------------------------------------------------------

function mwm_default_mision_items()
{
	return array(
		array(
			'itemTitle' => 'Atención personalizada',
			'itemDesc' => 'Cada paciente es único y merece un tratamiento individualizado',
		),
		array(
			'itemTitle' => 'Enfoque integrativo',
			'itemDesc' => 'Combinamos medicina convencional, funcional y nutrición clínica para tratar la causa raíz.',
		),
		array(
			'itemTitle' => 'Excelencia profesional',
			'itemDesc' => 'Un equipo de especialistas comprometidos con los más altos estándares clínicos.',
		),
		array(
			'itemTitle' => 'Confianza y transparencia',
			'itemDesc' => 'Te explicamos cada paso del proceso y compartimos contigo toda la información relevante.',
		),
	);
}

function mwm_mision_icon($index)
{
	$icons = array(
		'<svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40" fill="none"><g transform="translate(15.569 20.104) scale(0.99211 0.98421)"><path d="M8.85109 8.08131C8.124 3.19764 4.46562 0 4.46562 0C4.46562 0 0.945687 3.04256 0.080121 8.08131C-0.439214 11.1045 1.62721 13.7432 4.4079 13.7789C7.21621 13.815 9.37043 11.5696 8.85109 8.08131Z" fill="#25DBBF"/></g><g transform="translate(15.453 6.143) scale(0.99211 0.98421)"><path d="M0.0777369 5.69799C0.805046 10.5817 4.46358 13.7793 4.46358 13.7793C4.46358 13.7793 7.98337 10.7367 8.8487 5.69799C9.3679 2.67476 7.30135 0.0360794 4.52066 0.000372887C1.71235 -0.0356874 -0.44177 2.20965 0.0777369 5.69799Z" fill="#25DBBF"/></g><g transform="translate(19.535 15.531) scale(0.97686 0.99956)"><path d="M8.0208 0.0779363C3.1737 0.809489 0 4.49481 0 4.49481C0 4.49481 3.01977 8.04193 8.0208 8.91507C11.0214 9.43895 13.6403 7.35749 13.6758 4.55583C13.7115 1.72635 11.483 -0.444601 8.0208 0.0779363Z" fill="#25DBBF"/></g><g transform="translate(6.511 15.531) scale(0.97686 0.99956)"><path d="M5.65548 8.91827C10.5026 8.18694 13.6763 4.50177 13.6763 4.50177C13.6763 4.50177 10.6565 0.954502 5.65548 0.0811203C2.6549 -0.442904 0.0359761 1.63844 0.000537595 4.4401C-0.0352528 7.26959 2.19327 9.44064 5.65548 8.91827Z" fill="#25DBBF"/></g></svg>',
		'<svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40" fill="none"><g transform="translate(6.511 12.706) scale(0.96514 0.9538)"><path d="M3.19629 0.283691C0.511439 1.07632 -0.888961 3.86783 0.617187 7.06494C1.99903 9.99789 4.37082 11.8628 5.84082 12.8013C6.05914 13.0189 6.28572 13.2182 6.51172 13.3667C7.40323 13.9525 9.07031 14.3071 9.07031 14.3071L17.6738 14.3071C17.6738 14.3071 19.3409 13.9525 20.2324 13.3667C20.2447 13.3586 20.2562 13.3487 20.2686 13.3403C21.3845 12.7443 24.6739 10.7439 26.4072 7.06494C27.9134 3.86783 26.513 1.07632 23.8281 0.283691C21.1698 -0.500874 18.4368 1.42469 18.0547 4.48096C18.0023 4.89995 17.9724 5.31132 17.959 5.71338L17.8906 5.63037C18.357 2.17934 16.2264 -0.0354087 13.4541 0.000488281C10.7937 0.0351885 8.79122 2.48221 9.09766 5.3667H9.07031L9.05078 5.38916C9.03375 5.09099 9.00811 4.78799 8.96973 4.48096C8.58762 1.42464 5.85467 -0.500971 3.19629 0.283691Z" fill="#25DBBF"/></g></svg>',
		'<svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40" fill="none"><g transform="translate(6.512 6.118) scale(0.98885 0.9765)"><path d="M26.4175 3.23376C25.6341 0.517362 22.8752 -0.899385 19.7153 0.62439C15.5948 2.61148 13.6039 6.62005 13.3501 7.16052C13.1036 6.63148 11.1947 2.77562 6.97998 0.626343C4.26085 -0.76021 1.15536 0.457885 0.313965 3.12732C-0.535767 5.82325 0.970831 8.55763 4.43311 9.07947C4.74174 9.12597 5.04742 9.15796 5.34912 9.17908V9.21033C2.06236 8.85751 -0.0341606 10.9838 0.000488281 13.7289C0.0349331 16.4521 2.50974 18.4933 5.40381 18.1244L5.5249 18.1527C5.1663 18.1725 4.80185 18.2075 4.43311 18.2631C0.970816 18.7849 -0.535793 21.5193 0.313965 24.2152C1.15553 26.8844 4.26097 28.1027 6.97998 26.7162C11.1982 24.5652 13.1061 20.7042 13.3501 20.1801C13.6014 20.7155 15.5916 24.7295 19.7153 26.7181C22.875 28.2417 25.634 26.8249 26.4175 24.1088C27.1932 21.4191 25.2898 18.6537 22.269 18.267C21.8863 18.218 21.5097 18.1884 21.1411 18.1732L21.3315 18.1273C24.6291 18.4903 26.7335 16.363 26.6987 13.6127C26.6632 10.8111 24.044 8.72942 21.0435 9.2533L20.9312 9.17615C21.3665 9.16515 21.8133 9.13389 22.269 9.07556C25.2898 8.68887 27.1931 5.92341 26.4175 3.23376Z" fill="#25DBBF"/></g></svg>',
		'<svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40" fill="none"><g transform="translate(9.017 20.186) scale(0.99245 0.92783)"><path d="M8.35702 8.86646C11.256 4.89301 10.9039 0.0146299 10.9039 0.0146299C10.9039 0.0146299 6.28857 -0.352207 2.15502 2.59148C-0.325094 4.35768 -0.708048 7.70188 1.23324 9.71651C3.19381 11.7511 6.28631 11.7046 8.35702 8.86646Z" fill="#25DBBF"/></g><g transform="translate(19.95 8.868) scale(0.99245 0.92792)"><path d="M2.56019 2.26804C-0.338644 6.24165 0.0135495 11.1201 0.0135495 11.1201C0.0135495 11.1201 4.62881 11.4869 8.7622 8.54301C11.2422 6.77672 11.6251 3.43243 9.68379 1.4178C7.72322 -0.616834 4.63079 -0.570253 2.56019 2.26804Z" fill="#25DBBF"/></g><g transform="translate(19.608 19.777) scale(0.91908 0.92275)"><path d="M8.771 2.62656C4.83231 -0.323892 0.0125548 0.0114791 0.0125548 0.0114791C0.0125548 0.0114791 -0.331168 4.68009 2.59486 8.87536C4.35047 11.3925 7.65703 11.7943 9.64012 9.83861C11.6429 7.86347 11.5843 4.73403 8.771 2.62656Z" fill="#25DBBF"/></g><g transform="translate(9.063 9.198) scale(0.919 0.92283)"><path d="M2.25735 8.44679C6.19587 11.3974 11.0155 11.0621 11.0155 11.0621C11.0155 11.0621 11.3594 6.39341 8.43349 2.19798C6.67799 -0.319255 3.37152 -0.721169 1.38842 1.23455C-0.614371 3.20969 -0.555883 6.33921 2.25735 8.44679Z" fill="#25DBBF"/></g></svg>',
	);
	return isset($icons[$index]) ? $icons[$index] : $icons[0];
}

function mwm_render_nuestra_mision($attributes)
{
	$title = isset($attributes['title']) ? $attributes['title'] : 'Nuestra misión';
	$description = isset($attributes['description']) ? $attributes['description'] : '';
	$image_url = isset($attributes['imageUrl']) ? esc_url($attributes['imageUrl']) : '';
	$items = isset($attributes['items']) ? $attributes['items'] : array();
	if (empty($items)) {
		$items = mwm_default_mision_items();
	}

	ob_start();
	?>
	<section class="wp-block-mwm-nuestra-mision">
		<div class="mwm-nuestra-mision__inner mwm-max-1">
			<div class="mwm-nuestra-mision__left">
				<h2 class="mwm-nuestra-mision__title is-style-h2"><?php echo esc_html($title); ?></h2>
				<p class="mwm-nuestra-mision__desc"><?php echo wp_kses_post($description); ?></p>
				<div class="mwm-nuestra-mision__accordion">
					<?php foreach ($items as $i => $item):
						$item_title = isset($item['itemTitle']) ? $item['itemTitle'] : '';
						$item_desc = isset($item['itemDesc']) ? $item['itemDesc'] : '';
						$is_first = ($i === 0);
						?>
						<details class="mwm-nuestra-mision__item" <?php echo $is_first ? ' open' : ''; ?>>
							<summary class="mwm-nuestra-mision__summary">
								<span class="mwm-nuestra-mision__icon"><?php echo mwm_mision_icon($i); ?></span>
								<span
									class="mwm-nuestra-mision__item-title is-style-h3"><?php echo esc_html($item_title); ?></span>
								<span class="mwm-nuestra-mision__toggle" aria-hidden="true"></span>
							</summary>
							<?php if ($item_desc): ?>
								<p class="mwm-nuestra-mision__item-desc"><?php echo wp_kses_post($item_desc); ?></p>
							<?php endif; ?>
						</details>
					<?php endforeach; ?>
				</div>
			</div>
			<?php if ($image_url): ?>
				<div class="mwm-nuestra-mision__right">
					<img src="<?php echo $image_url; ?>" alt="" class="mwm-nuestra-mision__image" />
				</div>
			<?php endif; ?>
		</div>
	</section>
	<?php
	return ob_get_clean();
}

// ----------------------------------------------------------------
// Equipo — tarjetas desde CPT team (solo publicados)
// ----------------------------------------------------------------

/**
 * IDs de miembros publicados: orden del bloque si existe, si no por fecha;
 * los que no figuren en el orden guardado se añaden al final (fecha DESC).
 *
 * @param array $attributes Atributos del bloque.
 * @return int[]
 */
function mwm_equipo_resolve_ordered_ids($attributes)
{
	$all_ids = get_posts(array(
		'post_type' => 'team',
		'post_status' => 'publish',
		'posts_per_page' => -1,
		'orderby' => 'date',
		'order' => 'DESC',
		'fields' => 'ids',
		'ignore_sticky_posts' => true,
		'no_found_rows' => true,
		'update_post_meta_cache' => false,
		'update_post_term_cache' => false,
	));
	if (!is_array($all_ids)) {
		$all_ids = array();
	}

	$ordered = isset($attributes['orderedTeamMemberIds']) ? $attributes['orderedTeamMemberIds'] : array();
	$ordered = array_values(array_unique(array_filter(array_map('absint', (array) $ordered))));

	if (empty($ordered)) {
		return $all_ids;
	}

	$out = array();
	$seen = array();
	$all_flip = array_flip($all_ids);

	foreach ($ordered as $id) {
		if ($id && isset($all_flip[$id]) && !isset($seen[$id])) {
			$out[] = $id;
			$seen[$id] = true;
		}
	}
	foreach ($all_ids as $id) {
		if (!isset($seen[$id])) {
			$out[] = (int) $id;
			$seen[$id] = true;
		}
	}

	return $out;
}

function mwm_render_equipo($attributes)
{
	$section_title = esc_html__(
		'Un equipo especializado',
		'mwm-blocks'
	);
	$section_desc = esc_html__(
		'En Vittarial, ponemos a tu disposición un equipo multidisciplinar especializado en medicina integrativa, nutrición clínica y diagnóstico funcional. Creemos en la ciencia, la escucha activa y el acompañamiento cercano.',
		'mwm-blocks'
	);

	$post_ids = mwm_equipo_resolve_ordered_ids($attributes);

	ob_start();
	?>
	<section class="wp-block-mwm-equipo">
		<div class="mwm-equipo__header mwm-max-1">
			<h2 class="mwm-equipo__title is-style-h2"><?php echo $section_title; ?></h2>
			<p class="mwm-equipo__desc"><?php echo $section_desc; ?></p>
		</div>
		<div class="mwm-max-1">
			<div class="mwm-team-others__grid" role="list">
				<?php
				if (!empty($post_ids)) {
					$team_q = new WP_Query(array(
						'post_type' => 'team',
						'post_status' => 'publish',
						'post__in' => $post_ids,
						'orderby' => 'post__in',
						'posts_per_page' => count($post_ids),
						'ignore_sticky_posts' => true,
						'no_found_rows' => true,
					));

					if ($team_q->have_posts()):
						while ($team_q->have_posts()):
							$team_q->the_post();
							get_template_part('template-parts/mwm-card-team');
						endwhile;
						wp_reset_postdata();
					endif;
				}
				?>
			</div>
		</div>
	</section>
	<?php
	return ob_get_clean();
}

// ----------------------------------------------------------------
// Origen — historia de Vittarial con hero image + glassmorphism + columnas
// ----------------------------------------------------------------

function mwm_default_origen_bullets()
{
	return array(
		array('text' => 'Escuchar antes de prescribir'),
		array('text' => 'Analizar antes de etiquetar'),
		array('text' => 'Acompañar antes de tratar'),
	);
}

function mwm_origen_bullet_icon()
{
	return '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none"><g transform="translate(10.66 0.109) scale(0.89 0.94321)"><path d="M5.21418 13.2049C3.70266 11.7637 2.29073 8.74662 4.11276 5.69439L4.9974 4.21806C5.68286 3.06981 5.30791 1.58763 4.16548 0.902197L2.65982 0L1.70487 1.59349C-0.638574 5.51278 -0.415951 8.58259 1.4588 11.2013C3.25154 11.9453 5.21418 13.2049 5.21418 13.2049Z" fill="#1CDBBF"/></g><g transform="translate(2.686 10.66) scale(0.94321 0.89)"><path d="M0 5.21401C1.44122 3.70254 4.4584 2.29066 7.51074 4.11263L8.98711 4.99725C10.1354 5.68268 11.6176 5.30774 12.3031 4.16535L13.2053 2.65974L11.6118 1.70481C7.69236 -0.638556 4.62245 -0.415936 2.00365 1.45876C1.2596 3.24558 0 5.21401 0 5.21401Z" fill="#1CDBBF"/></g><g transform="translate(0 2.68) scale(0.89 0.94321)"><path d="M0.126166 0C1.63769 1.44117 3.04961 4.45826 1.22759 7.5105L0.342931 8.98682C-0.342526 10.1351 0.0324295 11.6173 1.17486 12.3027L2.68052 13.2049L3.63547 11.6114C5.97892 7.69211 5.75629 4.6223 3.88153 2.00358C2.09466 1.25956 0.126166 0 0.126166 0Z" fill="#1CDBBF"/></g><g transform="translate(0.114 0) scale(0.94321 0.89)"><path d="M13.2053 0.12616C11.7641 1.63763 8.7469 3.04951 5.69456 1.22754L4.2182 0.342922C3.06991 -0.342514 1.58768 0.0324251 0.90222 1.17482L0 2.68043L1.59354 3.63536C5.51295 5.97872 8.58286 5.7561 11.2017 3.88141C11.9457 2.09459 13.2053 0.12616 13.2053 0.12616Z" fill="#1CDBBF"/></g></svg>';
}

function mwm_render_origen($attributes)
{
	$section_title = isset($attributes['sectionTitle']) ? $attributes['sectionTitle'] : 'El origen de Vittarial';
	$hero_image = isset($attributes['heroImageUrl']) ? esc_url($attributes['heroImageUrl']) : '';
	$story_text = isset($attributes['storyText']) ? $attributes['storyText'] : '';
	$story_quote = isset($attributes['storyQuote']) ? $attributes['storyQuote'] : '';
	$image_url = isset($attributes['imageUrl']) ? esc_url($attributes['imageUrl']) : '';
	$text1 = isset($attributes['text1']) ? $attributes['text1'] : '';
	$text2 = isset($attributes['text2']) ? $attributes['text2'] : '';
	$bullets = isset($attributes['bullets']) ? $attributes['bullets'] : array();
	$link_text = isset($attributes['linkText']) ? $attributes['linkText'] : '';
	$link_url = isset($attributes['linkUrl']) ? esc_url($attributes['linkUrl']) : '#';
	if (empty($bullets)) {
		$bullets = mwm_default_origen_bullets();
	}

	$story_paragraphs = preg_split('/\n\n+/', trim($story_text));

	ob_start();
	?>
	<section class="wp-block-mwm-origen">
		<div class="mwm-origen__inner mwm-max-1">
			<h2 class="mwm-origen__title"><?php echo esc_html($section_title); ?></h2>

			<?php if ($hero_image): ?>
				<div class="mwm-origen__hero">
					<img src="<?php echo $hero_image; ?>" alt="" class="mwm-origen__hero-img" />
					<div class="mwm-origen__glass">
						<?php foreach ($story_paragraphs as $para):
							$para = trim($para);
							if (!$para)
								continue;
							if ($story_quote && false !== strpos($para, trim($story_quote, '"'))): ?>
								<p class="mwm-origen__glass-text"><em><?php echo esc_html($para); ?></em></p>
							<?php else: ?>
								<p class="mwm-origen__glass-text"><?php echo esc_html($para); ?></p>
							<?php endif; ?>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endif; ?>

			<div class="mwm-origen__cols">
				<?php if ($image_url): ?>
					<div class="mwm-origen__photo-col">
						<img src="<?php echo $image_url; ?>" alt="" class="mwm-origen__photo" />
					</div>
				<?php endif; ?>

				<div class="mwm-origen__text-col">
					<?php if ($text1):
						$text1_paras = preg_split('/\n\n+/', trim($text1));
						foreach ($text1_paras as $p):
							if (!trim($p))
								continue; ?>
							<p class="mwm-origen__text"><?php echo esc_html(trim($p)); ?></p>
						<?php endforeach; endif; ?>

					<?php if (!empty($bullets)): ?>
						<ul class="mwm-origen__bullets">
							<?php foreach ($bullets as $b):
								$bt = isset($b['text']) ? $b['text'] : '';
								?>
								<li class="mwm-origen__bullet">
									<span class="mwm-origen__bullet-icon"><?php echo mwm_origen_bullet_icon(); ?></span>
									<span><?php echo esc_html($bt); ?></span>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>

					<?php if ($text2): ?>
						<p class="mwm-origen__text"><?php echo esc_html($text2); ?></p>
					<?php endif; ?>

					<?php if ($link_text): ?>
						<div class="mwm-origen__link-panel">
							<a href="<?php echo $link_url; ?>" title="<?php echo esc_html($link_text); ?>"
								class="mwm-origen__link"><?php echo esc_html($link_text); ?></a>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>

		<div class="mwm-origen__deco">
			<?php get_template_part('assets/images/vector/deco'); ?>
		</div>
	</section>
	<?php
	return ob_get_clean();
}

// ----------------------------------------------------------------
// Servicios destacados — grid 2×2 sobre fondo oscuro
// ----------------------------------------------------------------

function mwm_default_servicios_destacados()
{
	return array(
		array(
			'imageUrl' => '',
			'title' => 'Planes de nutrición',
			'desc' => 'Planes nutricionales personalizados basados en tus análisis, objetivos y estilo de vida para optimizar tu salud.',
			'features' => array('Estudio nutricional completo', 'Plan alimentario personalizado', 'Recetas y menús adaptados', 'Seguimiento mensual'),
			'ctaText' => 'Más información',
			'ctaUrl' => '#',
		),
		array(
			'imageUrl' => '',
			'title' => 'Medicina integrativa',
			'desc' => 'Tratamientos personalizados que combinan medicina funcional, suplementación y cambios de estilo de vida.',
			'features' => array('Medicina funcional', 'Protocolos personalizados', 'Suplementación guiada', 'Seguimiento continuo'),
			'ctaText' => 'Más información',
			'ctaUrl' => '#',
		),
		array(
			'imageUrl' => '',
			'title' => 'Pruebas de laboratorio',
			'desc' => 'Análisis avanzados para identificar desequilibrios y deficiencias antes de que se conviertan en problemas mayores.',
			'features' => array('Analíticas completas', 'Análisis de microbiota', 'Perfiles hormonales', 'Tests de metales pesados'),
			'ctaText' => 'Más información',
			'ctaUrl' => '#',
		),
		array(
			'imageUrl' => '',
			'title' => 'Sueroterapias',
			'desc' => 'Tratamientos intravenosos con vitaminas, minerales y antioxidantes para impulsar tu recuperación y aportarte energía.',
			'features' => array('Refuerzo inmunológico', 'Antienvejecimiento', 'Detoxificación', 'Revitalización'),
			'ctaText' => 'Más información',
			'ctaUrl' => '#',
		),
	);
}

function mwm_render_servicios_destacados($attributes)
{
	$section_title = isset($attributes['sectionTitle']) ? $attributes['sectionTitle'] : 'Nuestros servicios';
	$section_desc = isset($attributes['sectionDesc']) ? $attributes['sectionDesc'] : '';
	$services = isset($attributes['services']) ? $attributes['services'] : array();
	if (empty($services)) {
		$services = mwm_default_servicios_destacados();
	}

	ob_start();
	?>
	<section class="wp-block-mwm-servicios-destacados">
		<div class="mwm-servicios-destacados__header mwm-max-1">
			<h2 class="mwm-servicios-destacados__title is-style-h2"><?php echo esc_html($section_title); ?></h2>
			<?php if ($section_desc): ?>
				<p class="mwm-servicios-destacados__desc"><?php echo wp_kses_post($section_desc); ?></p>
			<?php endif; ?>
		</div>

		<div class="mwm-max-1">
			<div class="mwm-servicios-destacados__grid">
				<?php foreach ($services as $service):
					$img = isset($service['imageUrl']) ? esc_url($service['imageUrl']) : '';
					$s_title = isset($service['title']) ? esc_html($service['title']) : '';
					$s_desc = isset($service['desc']) ? wp_kses_post($service['desc']) : '';
					$features = isset($service['features']) ? $service['features'] : array();
					$cta_text = isset($service['ctaText']) ? esc_html($service['ctaText']) : 'Más información';
					$cta_url = isset($service['ctaUrl']) ? esc_url($service['ctaUrl']) : '#';
					?>
					<div class="mwm-servicios-destacados__card">
						<?php if ($img): ?>
							<img src="<?php echo $img; ?>" alt="<?php echo $s_title; ?>" class="mwm-servicios-destacados__img" />
						<?php else: ?>
							<div class="mwm-servicios-destacados__img-placeholder"></div>
						<?php endif; ?>
						<div class="mwm-servicios-destacados__body">
							<div class="mwm-servicios-destacados__info">
								<h3 class="mwm-servicios-destacados__card-title is-style-h3"><?php echo $s_title; ?></h3>
								<?php if ($s_desc): ?>
									<p class="mwm-servicios-destacados__card-desc"><?php echo $s_desc; ?></p>
								<?php endif; ?>
								<?php if (!empty($features)): ?>
									<ul class="mwm-servicios-destacados__features">
										<?php foreach ($features as $feat): ?>
											<li class="mwm-servicios-destacados__feature">
												<span
													class="mwm-servicios-destacados__feat-icon"><?php echo mwm_origen_bullet_icon(); ?></span>
												<span><?php echo esc_html($feat); ?></span>
											</li>
										<?php endforeach; ?>
									</ul>
								<?php endif; ?>
							</div>
							<a href="<?php echo $cta_url; ?>" class="mwm-servicios-destacados__cta"><?php echo $cta_text; ?></a>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php
	return ob_get_clean();
}

// ----------------------------------------------------------------
// FAQ QS — acordeón preguntas frecuentes (Quiénes somos)
// ----------------------------------------------------------------

function mwm_default_faq_qs_items()
{
	return array(
		array(
			'question' => '¿Qué diferencia a Vittarial de otros centros médicos?',
			'answer' => 'En Vittarial, trabajamos desde un enfoque integrativo: combinamos la medicina convencional con la medicina funcional, la nutrición clínica y el análisis avanzado de biomarcadores. Nuestro objetivo no es solo aliviar síntomas, sino entender qué los provoca y acompañarte con un plan basado en ciencia, evidencia y acompañamiento por parte de nuestro equipo.',
		),
		array('question' => '¿Puedo combinar medicina y nutrición dentro del mismo plan?', 'answer' => ''),
		array('question' => '¿Atendéis tanto de forma online como presencial?', 'answer' => ''),
		array('question' => '¿Cómo puedo contactar con el equipo o reservar mi cita?', 'answer' => ''),
		array('question' => '¿Los tratamientos son personalizados o hay programas estándar?', 'answer' => ''),
	);
}

function mwm_render_faq_qs($attributes)
{
	$title = isset($attributes['title']) ? $attributes['title'] : 'Preguntas frecuentes';
	$subtitle = isset($attributes['subtitle']) ? $attributes['subtitle'] : '';
	$items = isset($attributes['items']) ? $attributes['items'] : array();
	$more_text = isset($attributes['moreText']) ? $attributes['moreText'] : '¿Tienes más preguntas?';
	$cta_text = isset($attributes['ctaText']) ? $attributes['ctaText'] : 'Habla con nuestro equipo';
	$cta_url = isset($attributes['ctaUrl']) ? esc_url($attributes['ctaUrl']) : '#';
	if (empty($items)) {
		$items = mwm_default_faq_qs_items();
	}

	$arrow_svg = '<svg class="mwm-faq__arrow-icon" width="14" height="24" viewBox="0 0 14 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M14 16C13.258 16 12.15 16.733 11.22 17.475C10.02 18.429 8.973 19.569 8.174 20.876C7.575 21.856 7 23.044 7 24M7 24C7 23.044 6.425 21.855 5.826 20.876C5.026 19.569 3.979 18.429 2.781 17.475C1.85 16.733 0.74 16 0 16M7 24L7 0" stroke="#102E3E" stroke-width="1"/></svg>';

	ob_start();
	?>
	<section class="wp-block-mwm-faq-qs" id="faq-qs">
		<div class="mwm-faq-qs__inner mwm-max-1">
			<div class="mwm-faq-qs__header">
				<h2 class="mwm-faq-qs__title is-style-h2"><?php echo esc_html($title); ?></h2>
				<?php if ($subtitle): ?>
					<p class="mwm-faq-qs__subtitle"><?php echo esc_html($subtitle); ?></p>
				<?php endif; ?>
			</div>

			<div class="mwm-faq-qs__list">
				<?php foreach ($items as $i => $item):
					$question = isset($item['question']) ? $item['question'] : '';
					$answer = isset($item['answer']) ? $item['answer'] : '';
					$is_first = ($i === 0);
					?>
					<details class="mwm-faq-qs__item" <?php echo ($is_first && $answer) ? ' open' : ''; ?>>
						<summary class="mwm-faq-qs__question">
							<h3 class="is-style-h3"><?php echo esc_html($question); ?></h3>
							<span class="mwm-faq-qs__icon" aria-hidden="true"><?php echo $arrow_svg; ?></span>
						</summary>
						<div class="mwm-faq-qs__panel">
							<div class="mwm-faq-qs__panel-inner">
								<?php if ($answer): ?>
									<div class="mwm-faq-qs__answer">
										<p><?php echo esc_html($answer); ?></p>
									</div>
								<?php endif; ?>
							</div>
						</div>
					</details>
				<?php endforeach; ?>
			</div>

			<?php if ($more_text || ($cta_text && $cta_url)): ?>
				<div class="mwm-faq-qs__footer">
					<p class="mwm-faq-qs__more-text"><?php echo esc_html($more_text); ?></p>

					<?php if ($cta_text && $cta_url): ?>
						<a href="<?php echo $cta_url; ?>" class="mwm-faq-qs__cta" title="<?php echo esc_html($cta_text); ?>">
								<?php echo esc_html($cta_text); ?>
								<span>
									<?php get_template_part('assets/images/vector/arrow-right'); ?>
								</span>
						</a>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
	</section>
	<?php
	return ob_get_clean();
}

// ----------------------------------------------------------------
// FAQs Categorías — reutiliza estilos/markup del FAQ QS
// ----------------------------------------------------------------

function mwm_render_faqs_categorias($attributes)
{
	$title = isset($attributes['title']) ? $attributes['title'] : 'Preguntas frecuentes';
	$items = isset($attributes['items']) ? $attributes['items'] : array();
	$more_text = isset($attributes['moreText']) ? $attributes['moreText'] : '¿Tienes más preguntas?';
	$cta_text = isset($attributes['ctaText']) ? $attributes['ctaText'] : 'Habla con nuestro equipo';
	$cta_url = isset($attributes['ctaUrl']) ? esc_url($attributes['ctaUrl']) : '#';

	if (empty($items)) {
		$items = mwm_default_faq_qs_items();
	}

	$arrow_svg = '<svg class="mwm-faq__arrow-icon" width="14" height="24" viewBox="0 0 14 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M14 16C13.258 16 12.15 16.733 11.22 17.475C10.02 18.429 8.973 19.569 8.174 20.876C7.575 21.856 7 23.044 7 24M7 24C7 23.044 6.425 21.855 5.826 20.876C5.026 19.569 3.979 18.429 2.781 17.475C1.85 16.733 0.74 16 0 16M7 24L7 0" stroke="#102E3E" stroke-width="1"/></svg>';

	ob_start();
	?>
	<section class="wp-block-mwm-faq-qs wp-block-mwm-faqs-categorias">
		<div class="mwm-faq-qs__inner mwm-max-1">
			<div class="mwm-faq-qs__header">
				<h2 class="mwm-faq-qs__title is-style-h2"><?php
				echo wp_kses(
					$title,
					array(
						'span' => array('class' => true, 'style' => true),
						'strong' => array(),
						'em' => array(),
						'br' => array(),
					)
				);
				?></h2>
			</div>

			<div class="mwm-faq-qs__list">
				<?php foreach ($items as $i => $item):
					$question = isset($item['question']) ? $item['question'] : '';
					$answer = isset($item['answer']) ? $item['answer'] : '';
					$is_first = ($i === 0);
					?>
					<details class="mwm-faq-qs__item" <?php echo ($is_first && $answer) ? ' open' : ''; ?>>
						<summary class="mwm-faq-qs__question">
							<h3 class="is-style-h3"><?php echo esc_html($question); ?></h3>
							<span class="mwm-faq-qs__icon" aria-hidden="true"><?php echo $arrow_svg; ?></span>
						</summary>
						<div class="mwm-faq-qs__panel">
							<div class="mwm-faq-qs__panel-inner">
								<?php if ($answer): ?>
									<div class="mwm-faq-qs__answer">
										<p><?php echo esc_html($answer); ?></p>
									</div>
								<?php endif; ?>
							</div>
						</div>
					</details>
				<?php endforeach; ?>
			</div>

			<?php if ($more_text || ($cta_text && $cta_url)): ?>
				<div class="mwm-faq-qs__footer">
					<p class="mwm-faq-qs__more-text"><?php echo esc_html($more_text); ?></p>

					<?php if ($cta_text && $cta_url): ?>
						<a href="<?php echo $cta_url; ?>" class="mwm-faq-qs__cta" title="<?php echo esc_html($cta_text); ?>">
								<?php echo esc_html($cta_text); ?>
								<span>
									<?php get_template_part('assets/images/vector/arrow-right'); ?>
								</span>
						</a>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
	</section>
	<?php
	return ob_get_clean();
}

// ----------------------------------------------------------------
// Categorías Blog — Grid de tarjetas de categoría con imagen de fondo
// ----------------------------------------------------------------

function mwm_default_categorias_blog()
{
	return array(
		array('label' => 'Medicina integrativa', 'url' => '#', 'imageUrl' => ''),
		array('label' => 'Nutrición y dietética', 'url' => '#', 'imageUrl' => ''),
	);
}

function mwm_render_categorias_blog($attributes)
{
	$title = isset($attributes['title']) ? $attributes['title'] : '¿Qué te gustaría descubrir hoy?';
	$items = (isset($attributes['items']) && is_array($attributes['items']) && count($attributes['items']))
		? $attributes['items']
		: mwm_default_categorias_blog();

	$arrow_svg = '<svg width="12" height="7" viewBox="0 0 12 7" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M8 -1.74846e-07C8 0.371 8.3665 0.925 8.7375 1.39C9.2145 1.99 9.7845 2.5135 10.438 2.913C10.928 3.2125 11.522 3.5 12 3.5M12 3.5C11.522 3.5 10.9275 3.7875 10.438 4.087C9.7845 4.487 9.2145 5.0105 8.7375 5.6095C8.3665 6.075 8 6.63 8 7M12 3.5L-1.5299e-07 3.5" stroke="#F8F7F6"/></svg>';

	ob_start();
	?>
	<section class="wp-block-mwm-categorias-blog">
		<div class="mwm-max-1">
			<div class="mwm-categorias-blog__inner">
				<h2 class="mwm-categorias-blog__title"><?php echo esc_html($title); ?></h2>
				<div class="mwm-categorias-blog__grid">
					<?php foreach ($items as $item):
						$label = isset($item['label']) ? $item['label'] : '';
						$url = isset($item['url']) ? esc_url($item['url']) : '#';
						$image_url = isset($item['imageUrl']) ? esc_url($item['imageUrl']) : '';
						$bg_style = $image_url
							? ' style="background-image: linear-gradient(0deg, rgba(16,46,62,0.4), rgba(16,46,62,0.4)), url(' . esc_attr($image_url) . ');"'
							: '';
						?>
						<a href="<?php echo $url; ?>" class="mwm-categorias-blog__card" <?php echo $bg_style; ?>>
							<span class="mwm-categorias-blog__label"><?php echo esc_html($label); ?></span>
							<span class="mwm-categorias-blog__link">
								Ver artículos
								<?php echo $arrow_svg; ?>
							</span>
						</a>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</section>
	<?php
	return ob_get_clean();
}

// ----------------------------------------------------------------
// Comunidad Plan Mensual — Imagen real + lista de recursos (fondo oscuro)
// ----------------------------------------------------------------

function mwm_default_comunidad_plan_mensual()
{
	return array(
		array('text' => 'Webinarios y consultorios en directo con profesionales especializados para resolver dudas y orientar tus decisiones de salud.'),
		array('text' => 'Vídeos educativos y guías prácticas para entender mejor tu cuerpo y tus hábitos.'),
		array('text' => 'Recetas y menús saludables adaptados a necesidades reales y que se pueden aplicar de forma duradera.'),
		array('text' => 'Tips, retos y materiales descargables que te motivan a incorporar cambios graduales en tu vida diaria.'),
	);
}

function mwm_render_comunidad_plan_mensual($attributes)
{
	$title = isset($attributes['title']) ? $attributes['title'] : 'Un plan mensual para cuidar tu bienestar';
	$description = isset($attributes['description']) ? $attributes['description'] : '';
	$bottom_text = isset($attributes['bottomText']) ? $attributes['bottomText'] : '';
	$cta_text = isset($attributes['ctaText']) ? $attributes['ctaText'] : 'Descubre cómo empezar';
	$cta_url = isset($attributes['ctaUrl']) ? esc_url($attributes['ctaUrl']) : '#';
	$image_url = isset($attributes['imageUrl']) ? esc_url($attributes['imageUrl']) : '';
	$features = (isset($attributes['features']) && is_array($attributes['features']) && count($attributes['features']))
		? $attributes['features']
		: mwm_default_comunidad_plan_mensual();

	$icon_svg = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true"><g transform="translate(10.66 0.109) scale(0.89 0.94321)"><path d="M5.21418 13.2049C3.70266 11.7637 2.29073 8.74662 4.11276 5.69439L4.9974 4.21806C5.68286 3.06981 5.30791 1.58763 4.16548 0.902197L2.65982 0L1.70487 1.59349C-0.638574 5.51278 -0.415951 8.58259 1.4588 11.2013C3.25154 11.9453 5.21418 13.2049 5.21418 13.2049Z" fill="#1CDBBF"/></g><g transform="translate(2.686 10.66) scale(0.94321 0.89)"><path d="M0 5.21401C1.44122 3.70254 4.4584 2.29066 7.51074 4.11263L8.98711 4.99725C10.1354 5.68268 11.6176 5.30774 12.3031 4.16535L13.2053 2.65974L11.6118 1.70481C7.69236 -0.638556 4.62245 -0.415936 2.00365 1.45876C1.2596 3.24558 0 5.21401 0 5.21401Z" fill="#1CDBBF"/></g><g transform="translate(0 2.68) scale(0.89 0.94321)"><path d="M0.126166 0C1.63769 1.44117 3.04961 4.45826 1.22759 7.5105L0.342931 8.98682C-0.342526 10.1351 0.0324295 11.6173 1.17486 12.3027L2.68052 13.2049L3.63547 11.6114C5.97892 7.69211 5.75629 4.6223 3.88153 2.00358C2.09466 1.25956 0.126166 0 0.126166 0Z" fill="#1CDBBF"/></g><g transform="translate(0.114 0) scale(0.94321 0.89)"><path d="M13.2053 0.12616C11.7641 1.63763 8.7469 3.04951 5.69456 1.22754L4.2182 0.342922C3.06991 -0.342514 1.58768 0.0324251 0.90222 1.17482L0 2.68043L1.59354 3.63536C5.51295 5.97872 8.58286 5.7561 11.2017 3.88141C11.9457 2.09459 13.2053 0.12616 13.2053 0.12616Z" fill="#1CDBBF"/></g></svg>';

	ob_start();
	?>
	<section class="wp-block-mwm-comunidad-plan-mensual">
		<div class="mwm-max-1">
			<div class="mwm-comunidad-plan-mensual__inner">
				<?php if ($image_url): ?>
					<div class="mwm-comunidad-plan-mensual__media">
						<img src="<?php echo $image_url; ?>" alt="" class="mwm-comunidad-plan-mensual__image">
					</div>
				<?php endif; ?>
				<div class="mwm-comunidad-plan-mensual__content">
					<h2 class="mwm-comunidad-plan-mensual__title"><?php echo esc_html($title); ?></h2>
					<?php if ($description): ?>
						<p class="mwm-comunidad-plan-mensual__desc"><?php echo wp_kses_post($description); ?></p>
					<?php endif; ?>
					<?php if (!empty($features)): ?>
						<ul class="mwm-comunidad-plan-mensual__features">
							<?php foreach ($features as $feature):
								$text = isset($feature['text']) ? $feature['text'] : '';
								if (!$text)
									continue;
								?>
								<li class="mwm-comunidad-plan-mensual__feature">
									<span class="mwm-comunidad-plan-mensual__feature-icon"><?php echo $icon_svg; ?></span>
									<span class="mwm-comunidad-plan-mensual__feature-text"><?php echo esc_html($text); ?></span>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
					<?php if ($bottom_text): ?>
						<p class="mwm-comunidad-plan-mensual__bottom-text"><?php echo esc_html($bottom_text); ?></p>
					<?php endif; ?>
					<a href="<?php echo $cta_url; ?>" class="mwm-comunidad-plan-mensual__cta">
						<?php echo esc_html($cta_text); ?>
					</a>
				</div>
			</div>
		</div>
	</section>
	<?php
	return ob_get_clean();
}

// ----------------------------------------------------------------
// Comunidad Propuesta de Valor — Texto izq + grid 2 cols de tarjetas
// ----------------------------------------------------------------

function mwm_default_comunidad_propuesta()
{
	return array(
		array('label' => 'Foros temáticos', 'imageUrl' => ''),
		array('label' => 'Vídeos educativos', 'imageUrl' => ''),
		array('label' => 'Recetas y menús', 'imageUrl' => ''),
		array('label' => 'Recursos educativos', 'imageUrl' => ''),
		array('label' => 'Retos mensuales', 'imageUrl' => ''),
		array('label' => 'Webinarios', 'imageUrl' => ''),
		array('label' => 'Infografías y guías prácticas', 'imageUrl' => ''),
		array('label' => 'Consejos semanales', 'imageUrl' => ''),
	);
}

function mwm_render_comunidad_propuesta($attributes)
{
	$title = isset($attributes['title']) ? $attributes['title'] : 'Un espacio pensado para cuidar la salud desde el conocimiento y la práctica';
	$description = isset($attributes['description']) ? $attributes['description'] : '';
	$items = (isset($attributes['items']) && is_array($attributes['items']) && count($attributes['items']))
		? $attributes['items']
		: mwm_default_comunidad_propuesta();

	ob_start();
	?>
	<section class="wp-block-mwm-comunidad-propuesta">
		<div class="mwm-max-1">
			<div class="mwm-comunidad-propuesta__inner">
				<div class="mwm-comunidad-propuesta__text-col">
					<h2 class="mwm-comunidad-propuesta__title"><?php echo esc_html($title); ?></h2>
					<?php if ($description): ?>
						<p class="mwm-comunidad-propuesta__desc"><?php echo wp_kses_post($description); ?></p>
					<?php endif; ?>
				</div>
				<div class="mwm-comunidad-propuesta__grid-col">
					<div class="mwm-comunidad-propuesta__grid">
						<?php foreach ($items as $item):
							$label = isset($item['label']) ? $item['label'] : '';
							$image_url = isset($item['imageUrl']) ? esc_url($item['imageUrl']) : '';
							$bg_style = $image_url
								? ' style="background-image: linear-gradient(0deg, rgba(16,46,62,0.4), rgba(16,46,62,0.4)), url(' . esc_attr($image_url) . ');"'
								: '';
							?>
							<div class="mwm-comunidad-propuesta__card" <?php echo $bg_style; ?>>
								<span class="mwm-comunidad-propuesta__label"><?php echo esc_html($label); ?></span>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
		</div>
	</section>
	<?php
	return ob_get_clean();
}

// ----------------------------------------------------------------
// Planes — Tarjetas de suscripción de la comunidad
// ----------------------------------------------------------------

function mwm_default_planes()
{
	return array(
		array(
			'title' => 'Suscripción mensual',
			'price' => '10€',
			'period' => 'mes',
			'description' => 'Cancelación flexible',
			'features' => "Guía de bienvenida descargable\nAcceso inmediato a +50 recursos\nSoporte directo del equipo",
			'ctaText' => 'Obtener plan',
			'ctaUrl' => '#',
			'variant' => 'teal',
		),
		array(
			'title' => 'Suscripción anual',
			'price' => '100€',
			'period' => '',
			'description' => 'Más contenidos a menor precio',
			'features' => "Guía de bienvenida descargable\nAcceso inmediato a +50 recursos\nSoporte directo del equipo",
			'ctaText' => 'Obtener plan',
			'ctaUrl' => '#',
			'variant' => 'dark',
		),
	);
}

function mwm_render_planes($attributes)
{
	$title = isset($attributes['title']) ? $attributes['title'] : 'Accede a todos los recursos desde el primer día';
	$description = isset($attributes['description']) ? $attributes['description'] : '';
	$plans = (isset($attributes['plans']) && is_array($attributes['plans']) && count($attributes['plans']))
		? $attributes['plans']
		: mwm_default_planes();

	$icon_svg = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M15.8738 13.3133C14.3623 11.8721 12.9504 8.85502 14.7724 5.80279L15.6571 4.32646C16.3425 3.17821 15.9676 1.69603 14.8252 1.0106L13.3195 0.108398L12.3645 1.70189C10.0211 5.62117 10.2437 8.69099 12.1185 11.3097C13.9112 12.0537 15.8738 13.3133 15.8738 13.3133Z" fill="currentColor"/><path d="M2.68607 15.8742C4.12728 14.3627 7.14447 12.9508 10.1968 14.7728L11.6732 15.6574C12.8215 16.3428 14.3037 15.9679 14.9891 14.8255L15.8914 13.3199L14.2978 12.365C10.3784 10.0216 7.30851 10.2442 4.68971 12.1189C3.94567 13.9057 2.68607 15.8742 2.68607 15.8742Z" fill="currentColor"/><path d="M0.126166 2.68066C1.63769 4.12184 3.04961 7.13892 1.22759 10.1912L0.342931 11.6675C-0.342526 12.8157 0.0324295 14.2979 1.17486 14.9834L2.68052 15.8855L3.63547 14.2921C5.97892 10.3728 5.75629 7.30296 3.88153 4.68424C2.09466 3.94022 0.126166 2.68066 0.126166 2.68066Z" fill="currentColor"/><path d="M13.3195 0.12616C11.8782 1.63763 8.86106 3.04951 5.80873 1.22754L4.33236 0.342922C3.18408 -0.342514 1.70184 0.0324251 1.01639 1.17482L0.114166 2.68043L1.7077 3.63536C5.62711 5.97872 8.69702 5.7561 11.3158 3.88141C12.0599 2.09459 13.3195 0.12616 13.3195 0.12616Z" fill="currentColor"/></svg>';

	ob_start();
	?>
	<section class="wp-block-mwm-planes">
		<div class="mwm-max-1">
			<div class="mwm-planes__header">
				<h2 class="mwm-planes__title"><?php echo esc_html($title); ?></h2>
				<?php if ($description): ?>
					<p class="mwm-planes__description"><?php echo wp_kses_post($description); ?></p>
				<?php endif; ?>
			</div>

			<div class="mwm-planes__grid">
				<?php foreach ($plans as $plan):
					$plan_title = isset($plan['title']) ? $plan['title'] : '';
					$price = isset($plan['price']) ? $plan['price'] : '';
					$period = isset($plan['period']) ? $plan['period'] : '';
					$plan_description = isset($plan['description']) ? $plan['description'] : '';
					$features_text = isset($plan['features']) ? (string) $plan['features'] : '';
					$cta_text = isset($plan['ctaText']) ? $plan['ctaText'] : 'Obtener plan';
					$cta_url = isset($plan['ctaUrl']) ? esc_url($plan['ctaUrl']) : '#';
					$variant = isset($plan['variant']) && 'dark' === $plan['variant'] ? 'dark' : 'teal';
					$feature_items = array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $features_text)));
					?>
					<article class="mwm-planes__card mwm-planes__card--<?php echo esc_attr($variant); ?>">
						<div class="mwm-planes__card-content">
							<div class="mwm-planes__card-heading">
								<h3 class="mwm-planes__card-title"><?php echo esc_html($plan_title); ?></h3>
								<?php if ($price): ?>
									<p class="mwm-planes__price">
										<strong><?php echo esc_html($price); ?></strong><?php echo $period ? '<span>/' . esc_html($period) . '</span>' : ''; ?>
									</p>
								<?php endif; ?>
							</div>
							<?php if ($plan_description): ?>
								<p class="mwm-planes__card-description"><?php echo wp_kses_post($plan_description); ?></p>
							<?php endif; ?>
						</div>

						<?php if (!empty($feature_items)): ?>
							<ul class="mwm-planes__features">
								<?php foreach ($feature_items as $feature): ?>
									<li class="mwm-planes__feature">
										<span class="mwm-planes__feature-icon"><?php echo $icon_svg; ?></span>
										<span class="mwm-planes__feature-text"><?php echo esc_html($feature); ?></span>
									</li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>

						<?php if ($cta_text): ?>
							<a class="mwm-planes__cta" href="<?php echo $cta_url; ?>"><?php echo esc_html($cta_text); ?></a>
						<?php endif; ?>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php
	return ob_get_clean();
}

// ----------------------------------------------------------------
// Comunidad Director — Foto del director + glassmorphism bio + texto
// ----------------------------------------------------------------

function mwm_render_comunidad_director($attributes)
{
	$title = isset($attributes['title']) ? sanitize_text_field($attributes['title']) : 'Conocimiento y experiencia a tu lado';
	$description = isset($attributes['description']) ? wp_kses_post($attributes['description']) : '';
	$image_url = isset($attributes['imageUrl']) ? esc_url($attributes['imageUrl']) : '';
	$person_name = isset($attributes['personName']) ? sanitize_text_field($attributes['personName']) : 'Jaume Fontanals';
	$person_bio = isset($attributes['personBio']) ? sanitize_textarea_field($attributes['personBio']) : '';

	$bg_style = $image_url
		? ' style="background-image: linear-gradient(180deg, rgba(15,46,63,0) 43%, rgba(15,46,63,0.6) 70%), url(' . esc_url_raw($image_url) . ');"'
		: '';

	ob_start();
	$template = trailingslashit(MWM_BLOCKS_PATH) . 'templates/blocks/comunidad-director.tpl.php';
	if (file_exists($template)) {
		include $template;
	}
	return ob_get_clean();
}

// ----------------------------------------------------------------
// Hero Blog — Título + descripción + imagen con overlay
// ----------------------------------------------------------------

function mwm_render_hero_blog($attributes)
{
	$title = isset($attributes['title']) ? $attributes['title'] : 'Tu espacio de información sobre salud funcional y nutrición';
	$description = isset($attributes['description']) ? $attributes['description'] : '';
	$image_url = isset($attributes['imageUrl']) ? esc_url($attributes['imageUrl']) : '';
	ob_start();
	?>
	<section class="wp-block-mwm-hero-blog">
		<div class="mwm-max-1">
			<div class="mwm-hero-blog__inner">
				<div class="mwm-hero-blog__header">
					<h1 class="mwm-hero-blog__title"><?php echo esc_html($title); ?></h1>
					<?php if ($description): ?>
						<p class="mwm-hero-blog__description"><?php echo wp_kses_post($description); ?></p>
					<?php endif; ?>
				</div>
				<?php if ($image_url): ?>
					<div class="mwm-hero-blog__image-wrap">
						<img src="<?php echo $image_url; ?>" alt="" class="mwm-hero-blog__image">
						<div class="mwm-hero-blog__overlay"></div>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</section>
	<?php
	return ob_get_clean();
}

// ----------------------------------------------------------------
// Refuerzo Sueroterapias — Texto izq + CTA + features + imagen der
// ----------------------------------------------------------------

function mwm_default_refuerzo_sueroterapias()
{
	return array(
		array('text' => 'Webinarios y consultorios en directo con profesionales especializados para resolver dudas y orientar tus decisiones de salud.'),
		array('text' => 'Vídeos educativos y guías prácticas para entender mejor tu cuerpo y tus hábitos.'),
		array('text' => 'Recetas y menús saludables adaptados a necesidades reales y que se pueden aplicar de forma duradera.'),
		array('text' => 'Tips, retos y materiales descargables que te motivan a incorporar cambios graduales en tu vida diaria.'),
	);
}

function mwm_render_refuerzo_sueroterapias($attributes)
{
	$title = isset($attributes['title']) ? $attributes['title'] : 'Un plan mensual para cuidar tu bienestar';
	$description = isset($attributes['description']) ? $attributes['description'] : '';
	$cta_text = isset($attributes['ctaText']) ? $attributes['ctaText'] : 'Descubre cómo empezar';
	$cta_url = isset($attributes['ctaUrl']) ? esc_url($attributes['ctaUrl']) : '#';
	$bottom_text = isset($attributes['bottomText']) ? $attributes['bottomText'] : '';
	$image_url = isset($attributes['imageUrl']) ? esc_url($attributes['imageUrl']) : '';
	$features = (isset($attributes['features']) && is_array($attributes['features']) && count($attributes['features']))
		? $attributes['features']
		: mwm_default_refuerzo_sueroterapias();

	$icon_svg = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true"><g transform="translate(10.66 0.109) scale(0.89 0.94321)"><path d="M5.21418 13.2049C3.70266 11.7637 2.29073 8.74662 4.11276 5.69439L4.9974 4.21806C5.68286 3.06981 5.30791 1.58763 4.16548 0.902197L2.65982 0L1.70487 1.59349C-0.638574 5.51278 -0.415951 8.58259 1.4588 11.2013C3.25154 11.9453 5.21418 13.2049 5.21418 13.2049Z" fill="#1CDBBF"/></g><g transform="translate(2.686 10.66) scale(0.94321 0.89)"><path d="M0 5.21401C1.44122 3.70254 4.4584 2.29066 7.51074 4.11263L8.98711 4.99725C10.1354 5.68268 11.6176 5.30774 12.3031 4.16535L13.2053 2.65974L11.6118 1.70481C7.69236 -0.638556 4.62245 -0.415936 2.00365 1.45876C1.2596 3.24558 0 5.21401 0 5.21401Z" fill="#1CDBBF"/></g><g transform="translate(0 2.68) scale(0.89 0.94321)"><path d="M0.126166 0C1.63769 1.44117 3.04961 4.45826 1.22759 7.5105L0.342931 8.98682C-0.342526 10.1351 0.0324295 11.6173 1.17486 12.3027L2.68052 13.2049L3.63547 11.6114C5.97892 7.69211 5.75629 4.6223 3.88153 2.00358C2.09466 1.25956 0.126166 0 0.126166 0Z" fill="#1CDBBF"/></g><g transform="translate(0.114 0) scale(0.94321 0.89)"><path d="M13.2053 0.12616C11.7641 1.63763 8.7469 3.04951 5.69456 1.22754L4.2182 0.342922C3.06991 -0.342514 1.58768 0.0324251 0.90222 1.17482L0 2.68043L1.59354 3.63536C5.51295 5.97872 8.58286 5.7561 11.2017 3.88141C11.9457 2.09459 13.2053 0.12616 13.2053 0.12616Z" fill="#1CDBBF"/></g></svg>';

	ob_start();
	?>
	<section class="wp-block-mwm-refuerzo-sueroterapias">
		<div class="mwm-max-1">
			<div class="mwm-refuerzo-sueroterapias__inner">
				<div class="mwm-refuerzo-sueroterapias__content">
					<h2 class="mwm-refuerzo-sueroterapias__title"><?php echo esc_html($title); ?></h2>
					<?php if ($description): ?>
						<p class="mwm-refuerzo-sueroterapias__desc"><?php echo wp_kses_post($description); ?></p>
					<?php endif; ?>
					<a href="<?php echo $cta_url; ?>" class="mwm-refuerzo-sueroterapias__cta">
						<?php echo esc_html($cta_text); ?>
					</a>
					<?php if (!empty($features)): ?>
						<ul class="mwm-refuerzo-sueroterapias__features">
							<?php foreach ($features as $feature):
								$text = isset($feature['text']) ? $feature['text'] : '';
								if (!$text)
									continue;
								?>
								<li class="mwm-refuerzo-sueroterapias__feature">
									<span class="mwm-refuerzo-sueroterapias__feature-icon"><?php echo $icon_svg; ?></span>
									<span class="mwm-refuerzo-sueroterapias__feature-text"><?php echo esc_html($text); ?></span>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
					<?php if ($bottom_text): ?>
						<p class="mwm-refuerzo-sueroterapias__bottom-text"><?php echo esc_html($bottom_text); ?></p>
					<?php endif; ?>
				</div>
				<?php if ($image_url): ?>
					<div class="mwm-refuerzo-sueroterapias__media">
						<img src="<?php echo $image_url; ?>" alt="" class="mwm-refuerzo-sueroterapias__image">
					</div>
				<?php endif; ?>
			</div>
		</div>
	</section>
	<?php
	return ob_get_clean();
}

// ----------------------------------------------------------------
// Post destacado — último post del blog por categorías fijas (especialidades del blog).
// ----------------------------------------------------------------

function mwm_render_post_featured($attributes)
{
	$title = isset($attributes['title']) ? trim((string) $attributes['title']) : '';
	$description = isset($attributes['description']) ? trim((string) $attributes['description']) : '';

	$category_slugs = array(
		'medicina-integrativa',
		'nutricion-y-dietetica',
	);

	$cards_html = '';
	foreach ($category_slugs as $slug) {
		$term = get_term_by('slug', $slug, 'category');
		if (!$term || is_wp_error($term)) {
			continue;
		}

		$q = new WP_Query(
			array(
				'posts_per_page' => 1,
				'tax_query' => array(
					array(
						'taxonomy' => 'category',
						'field' => 'slug',
						'terms' => $slug,
						'include_children' => true,
					),
				),
				'post_status' => 'publish',
				'ignore_sticky_posts' => true,
				'no_found_rows' => true,
				'orderby' => 'date',
				'order' => 'DESC',
			)
		);

		if (!$q->have_posts()) {
			continue;
		}

		$posts = $q->get_posts();
		$post_id = $posts[0]->ID;

		// get_template_part no inyecta $args en el scope del template (WP 6.x+); usar query_var.
		set_query_var(
			'mwm_post_featured_card',
			array(
				'post_id' => $post_id,
				'category_name' => $term->name,
			)
		);

		ob_start();
		get_template_part('template-parts/mwm-card-featured');
		$cards_html .= ob_get_clean();

		set_query_var('mwm_post_featured_card', null);
	}

	if ('' === $cards_html && '' === $title && '' === $description) {
		return '';
	}

	ob_start();
	?>
	<section class="wp-block-mwm-post-featured">
		<div class="mwm-max-1">
			<?php if ('' !== $title || '' !== $description): ?>
				<div class="mwm-post-featured__header">
					<?php if ('' !== $title): ?>
						<h2 class="mwm-post-featured__title is-style-h2"><?php echo esc_html($title); ?></h2>
					<?php endif; ?>
					<?php if ('' !== $description): ?>
						<p class="mwm-post-featured__intro"><?php echo wp_kses_post($description); ?></p>
					<?php endif; ?>
				</div>
			<?php endif; ?>
			<?php if ('' !== $cards_html): ?>
				<div class="mwm-post-featured__grid">
					<?php
					// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Salida del template part del tema, ya escapada.
					echo $cards_html;
					?>
				</div>
			<?php endif; ?>
		</div>
	</section>
	<?php
	return ob_get_clean();
}

// ----------------------------------------------------------------
// Beneficios categorías — intro categorías (título rich text + textos)
// ----------------------------------------------------------------

function mwm_render_beneficios_categorias($attributes)
{
	$title_raw = isset($attributes['title']) ? (string) $attributes['title'] : '';
	$subtitle = isset($attributes['subtitle']) ? trim((string) $attributes['subtitle']) : '';
	$description = isset($attributes['description']) ? trim((string) $attributes['description']) : '';
	$highlight_text = isset($attributes['highlightText']) ? trim((string) $attributes['highlightText']) : '';
	$title_emphasis = isset($attributes['titleHighlight']) ? trim((string) $attributes['titleHighlight']) : '';

	$has_title = '' !== trim(wp_strip_all_tags($title_raw));
	$has_subtitle = '' !== $subtitle;
	$has_description = '' !== $description;
	$has_highlight = '' !== $highlight_text;
	$has_title_emphasis = '' !== trim(wp_strip_all_tags($title_emphasis));

	if (!$has_title && !$has_subtitle && !$has_description && !$has_highlight && !$has_title_emphasis) {
		return '';
	}


	ob_start();
	?>
	<section class="wp-block-mwm-beneficios-categorias">
		<div class="mwm-max-1">
			<div class="mwm-beneficios-categorias__inner">
				<div class="mwm-beneficios-categorias__top">
					<?php if ($has_title || $has_title_emphasis): ?>
						<h2 class="mwm-beneficios-categorias__title is-style-h2" role="heading" aria-level="2">
							<?php if ($has_title_emphasis): ?>
								<span
									class="mwm-title-highlight mwm-text-emphasis"><?php echo esc_html(wp_strip_all_tags($title_emphasis)); ?></span>
							<?php endif; ?>
							<?php if ($has_title): ?>
								<?php echo ($has_title_emphasis ? ' ' : '') . wp_kses_post($title_raw); ?>
							<?php endif; ?>
						</h2>
					<?php endif; ?>
					<?php if ($has_subtitle): ?>
						<h3 class="mwm-beneficios-categorias__subtitle is-style-h3"><?php echo esc_html($subtitle); ?></h3>
					<?php endif; ?>
				</div>
				<?php if ($has_title || $has_subtitle || $has_title_emphasis): ?>
					<hr class="mwm-beneficios-categorias__line" />
				<?php endif; ?>
				<?php if ($has_description): ?>
					<div class="mwm-beneficios-categorias__desc"><?php echo wp_kses_post($description); ?></div>
				<?php endif; ?>
				<?php if ($has_highlight): ?>
					<p class="mwm-beneficios-categorias__highlight"><?php echo esc_html($highlight_text); ?></p>
				<?php endif; ?>
			</div>
		</div>
		<div class="mwm-beneficios-categorias__deco">
			<?php get_template_part('assets/images/vector/deco'); ?>
		</div>
	</section>
	<?php
	return ob_get_clean();
}

// ----------------------------------------------------------------
// Indicaciones y beneficios — dos columnas + CTA (categorías)
// ----------------------------------------------------------------

function mwm_render_indicaciones_beneficios($attributes)
{
	$title = isset($attributes['title']) ? trim((string) $attributes['title']) : '';
	$indicada_title = isset($attributes['indicadaTitle']) ? trim((string) $attributes['indicadaTitle']) : '';
	$indicada_text = isset($attributes['indicadaText']) ? trim((string) $attributes['indicadaText']) : '';
	$beneficios_title = isset($attributes['beneficiosTitle']) ? trim((string) $attributes['beneficiosTitle']) : '';
	$beneficios_text = isset($attributes['beneficiosText']) ? trim((string) $attributes['beneficiosText']) : '';
	$cta_text = isset($attributes['ctaText']) ? trim((string) $attributes['ctaText']) : '';
	$cta_url = isset($attributes['ctaUrl']) ? trim((string) $attributes['ctaUrl']) : '';

	$has_content = ('' !== $title) || ('' !== $indicada_title) || ('' !== $indicada_text) || ('' !== $beneficios_title) || ('' !== $beneficios_text) || ('' !== $cta_text);
	if (!$has_content) {
		return '';
	}

	$cta_url = '' !== $cta_url ? $cta_url : '#';

	ob_start();
	?>
	<section class="wp-block-mwm-indicaciones-beneficios">
		<div class="mwm-max-1">
			<?php if ('' !== $title): ?>
				<h2 class="mwm-indicaciones-beneficios__title is-style-h2"><?php echo esc_html($title); ?></h2>
			<?php endif; ?>

			<div class="mwm-indicaciones-beneficios__cols">
				<div class="mwm-indicaciones-beneficios__col mwm-indicaciones-beneficios__col--indicada">
					<?php if ('' !== $indicada_title): ?>
						<h3 class="mwm-indicaciones-beneficios__col-title is-style-h3"><?php echo esc_html($indicada_title); ?>
						</h3>
					<?php endif; ?>
					<?php if ('' !== $indicada_text): ?>
						<div class="mwm-indicaciones-beneficios__text"><?php echo nl2br(esc_html($indicada_text)); ?></div>
					<?php endif; ?>
				</div>

				<div class="mwm-indicaciones-beneficios__col mwm-indicaciones-beneficios__col--beneficios">
					<?php if ('' !== $beneficios_title): ?>
						<h3 class="mwm-indicaciones-beneficios__col-title is-style-h3">
							<?php echo esc_html($beneficios_title); ?>
						</h3>
					<?php endif; ?>
					<?php if ('' !== $beneficios_text): ?>
						<div class="mwm-indicaciones-beneficios__text"><?php echo nl2br(esc_html($beneficios_text)); ?></div>
					<?php endif; ?>
				</div>
			</div>

			<?php if ('' !== $cta_text): ?>
				<p class="mwm-indicaciones-beneficios__cta-wrap">
					<a class="mwm-indicaciones-beneficios__cta"
						href="<?php echo esc_url($cta_url); ?>"><?php echo esc_html($cta_text); ?></a>
				</p>
			<?php endif; ?>
		</div>
	</section>
	<?php
	return ob_get_clean();
}

// ----------------------------------------------------------------
// Ayúdanos a mejorar — Intro + CTA + lista de áreas (categorías)
// ----------------------------------------------------------------

function mwm_default_ayudanos_a_mejorar_items()
{
	return array(
		array('label' => 'Trastornos digestivos (SIBO, intestino irritable, disbiosis…)'),
		array('label' => 'Desequilibrios hormonales (SOP, tiroides, menopausia…)'),
		array('label' => 'Pérdida de peso y metabolismo'),
		array('label' => 'Intolerancias y alergias alimentarias'),
		array('label' => 'Fatiga crónica y bajo rendimiento'),
		array('label' => 'Nutrición deportiva'),
		array('label' => 'Alimentación preventiva y bienestar general'),
	);
}

function mwm_render_ayudanos_a_mejorar($attributes)
{
	$title = isset($attributes['title']) ? trim((string) $attributes['title']) : 'Áreas en las que te ayudamos a mejorar';
	$intro_text = isset($attributes['introText']) ? trim((string) $attributes['introText']) : '';
	$cta_text = isset($attributes['ctaText']) ? trim((string) $attributes['ctaText']) : '';
	$cta_url = isset($attributes['ctaUrl']) ? trim((string) $attributes['ctaUrl']) : '#';

	$items = (isset($attributes['items']) && is_array($attributes['items']) && count($attributes['items']))
		? $attributes['items']
		: mwm_default_ayudanos_a_mejorar_items();

	$cta_url = '' !== $cta_url ? $cta_url : '#';

	$has_content = ('' !== $title) || ('' !== $intro_text) || ('' !== $cta_text) || (!empty($items));
	if (!$has_content) {
		return '';
	}

	$icon_svg = '<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M15.8743 13.3143C14.3628 11.8731 12.9509 8.856 14.7729 5.80376L15.6576 4.32744C16.343 3.17919 15.9681 1.69701 14.8256 1.01157L13.32 0.109375L12.365 1.70287C10.0216 5.62215 10.2442 8.69196 12.119 11.3107C13.9117 12.0547 15.8743 13.3143 15.8743 13.3143Z" fill="#1CDBBF"/>
<path d="M2.68555 15.8742C4.12676 14.3627 7.14395 12.9508 10.1963 14.7728L11.6727 15.6574C12.8209 16.3428 14.3032 15.9679 14.9886 14.8255L15.8909 13.3199L14.2973 12.365C10.3779 10.0216 7.30799 10.2442 4.68919 12.1189C3.94515 13.9057 2.68555 15.8742 2.68555 15.8742Z" fill="#1CDBBF"/>
<path d="M0.126166 2.67969C1.63769 4.12086 3.04961 7.13795 1.22759 10.1902L0.342931 11.6665C-0.342526 12.8148 0.0324295 14.2969 1.17486 14.9824L2.68052 15.8846L3.63547 14.2911C5.97892 10.3718 5.75629 7.30198 3.88153 4.68327C2.09466 3.93925 0.126166 2.67969 0.126166 2.67969Z" fill="#1CDBBF"/>
<path d="M13.3186 0.12616C11.8774 1.63763 8.86018 3.04951 5.80785 1.22754L4.33148 0.342922C3.18319 -0.342514 1.70096 0.0324251 1.0155 1.17482L0.113281 2.68043L1.70682 3.63536C5.62623 5.97872 8.69614 5.7561 11.3149 3.88141C12.059 2.09459 13.3186 0.12616 13.3186 0.12616Z" fill="#1CDBBF"/>
</svg>
';

	ob_start();
	?>
	<section class="wp-block-mwm-ayudanos-a-mejorar">
		<div class="mwm-max-1">
			<?php if ('' !== $title): ?>
				<h2 class="mwm-ayudanos-a-mejorar__title is-style-h2"><?php echo esc_html($title); ?></h2>
			<?php endif; ?>

			<div class="mwm-ayudanos-a-mejorar__inner">
				<div class="mwm-ayudanos-a-mejorar__left">
					<?php if ('' !== $intro_text): ?>
						<div class="mwm-ayudanos-a-mejorar__intro">
							<p class="mwm-ayudanos-a-mejorar__intro-text"><?php echo esc_html($intro_text); ?></p>
						</div>
					<?php endif; ?>

					<?php if ('' !== $cta_text): ?>
						<p class="mwm-ayudanos-a-mejorar__cta-wrap">
							<a class="mwm-ayudanos-a-mejorar__cta"
								href="<?php echo esc_url($cta_url); ?>"><?php echo esc_html($cta_text); ?></a>
						</p>
					<?php endif; ?>
				</div>

				<div class="mwm-ayudanos-a-mejorar__right">
					<?php if (!empty($items)): ?>
						<ul class="mwm-ayudanos-a-mejorar__list">
							<?php foreach ($items as $item):
								$label = isset($item['label']) ? trim((string) $item['label']) : '';
								if ('' === $label) {
									continue;
								}
								?>
								<li class="mwm-ayudanos-a-mejorar__item">
									<span class="mwm-ayudanos-a-mejorar__item-icon"
										aria-hidden="true"><?php echo $icon_svg; ?></span>
									<span class="mwm-ayudanos-a-mejorar__item-text"><?php echo esc_html($label); ?></span>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</section>
	<?php
	return ob_get_clean();
}

// ----------------------------------------------------------------
// Imagen + texto — dos columnas (categorías)
// Modo tarjeta+historia si hay cardTitle o cardImageUrl; si no, modo legado (imagen + texto).
// ----------------------------------------------------------------

function mwm_render_imagen_texto($attributes)
{
	$new_title = isset($attributes['title']) ? trim((string) $attributes['title']) : '';
	$emphasis = isset($attributes['emphasis']) ? trim((string) $attributes['emphasis']) : '';
	$description = isset($attributes['description']) ? (string) $attributes['description'] : '';
	$image_url_new = isset($attributes['imageUrl']) ? trim((string) $attributes['imageUrl']) : '';
	$image_alt_new = isset($attributes['imageAlt']) ? trim((string) $attributes['imageAlt']) : '';

	$eyebrow = isset($attributes['eyebrow']) ? trim((string) $attributes['eyebrow']) : '';
	$title = isset($attributes['title']) ? trim((string) $attributes['title']) : '';
	$text = isset($attributes['text']) ? trim((string) $attributes['text']) : '';
	$image_url = isset($attributes['imageUrl']) ? trim((string) $attributes['imageUrl']) : '';
	$image_alt = isset($attributes['imageAlt']) ? trim((string) $attributes['imageAlt']) : '';
	$cta_text = isset($attributes['ctaText']) ? trim((string) $attributes['ctaText']) : '';
	$cta_url = isset($attributes['ctaUrl']) ? trim((string) $attributes['ctaUrl']) : '';
	$reverse = !empty($attributes['reverse']);

	$section_title = isset($attributes['sectionTitle']) ? trim((string) $attributes['sectionTitle']) : '';
	$story_title = isset($attributes['storyTitle']) ? trim((string) $attributes['storyTitle']) : '';
	$story_text = isset($attributes['storyText']) ? trim((string) $attributes['storyText']) : '';

	$story_image_url = isset($attributes['storyImageUrl']) ? trim((string) $attributes['storyImageUrl']) : '';
	$story_image_alt = isset($attributes['storyImageAlt']) ? trim((string) $attributes['storyImageAlt']) : '';

	// Compatibilidad: campos nuevos vacíos → mapeo desde atributos legados.
	if ('' === $section_title && '' !== $title) {
		$section_title = $title;
	}
	if ('' === $story_title && '' !== $eyebrow) {
		$story_title = $eyebrow;
	}
	if ('' === $story_text && '' !== $text) {
		$story_text = $text;
	}
	if ('' === $story_image_url && '' !== $image_url) {
		$story_image_url = $image_url;
		if ('' === $story_image_alt) {
			$story_image_alt = $image_alt;
		}
	}

	$card_image_url = isset($attributes['cardImageUrl']) ? trim((string) $attributes['cardImageUrl']) : '';
	$card_image_alt = isset($attributes['cardImageAlt']) ? trim((string) $attributes['cardImageAlt']) : '';
	$card_title = isset($attributes['cardTitle']) ? trim((string) $attributes['cardTitle']) : '';
	$card_description = isset($attributes['cardDescription']) ? trim((string) $attributes['cardDescription']) : '';
	$card_price = isset($attributes['cardPrice']) ? trim((string) $attributes['cardPrice']) : '';
	$card_cta_text = isset($attributes['cardCtaText']) ? trim((string) $attributes['cardCtaText']) : '';
	$card_cta_url = isset($attributes['cardCtaUrl']) ? trim((string) $attributes['cardCtaUrl']) : '';
	$card_tags_raw = isset($attributes['cardTags']) ? $attributes['cardTags'] : '';
	$card_tags = array_filter(array_map('trim', explode(',', is_string($card_tags_raw) ? $card_tags_raw : '')));

	// Diseño centrado solo si hay énfasis o descripción rica (no usar title/imageUrl para no pisar referencia/legado).
	$has_center_content = ('' !== $emphasis) || ('' !== trim(wp_strip_all_tags($description)));
	if ($has_center_content) {
		ob_start();
		?>
		<section class="wp-block-mwm-imagen-texto is-center-layout">
			<div class="mwm-max-1">
				<div class="mwm-imagen-texto__center">
					<?php if ('' !== $new_title): ?>
						<h2 class="mwm-imagen-texto__center-title is-style-h2"><?php echo esc_html($new_title); ?></h2>
					<?php endif; ?>
					<?php if ($emphasis): ?>
						<p class="mwm-imagen-texto__center-emphasis"><?php echo esc_html($emphasis); ?></p>
					<?php endif; ?>
					<?php if ($description): ?>
						<div class="mwm-imagen-texto__center-desc"><?php echo wp_kses_post($description); ?></div>
					<?php endif; ?>
					<?php if ('' !== $image_url_new): ?>
						<img class="mwm-imagen-texto__center-img" src="<?php echo esc_url($image_url_new); ?>"
							alt="<?php echo esc_attr($image_alt_new); ?>" loading="lazy" decoding="async" />
					<?php endif; ?>
				</div>
			</div>
		</section>
		<?php
		return ob_get_clean();
	}

	$has_reference_content = ('' !== $section_title)
		|| ('' !== $story_title)
		|| ('' !== $story_text)
		|| ('' !== $story_image_url)
		|| ('' !== $card_image_url)
		|| ('' !== $card_title)
		|| ('' !== $card_description)
		|| ('' !== $card_price)
		|| ('' !== $card_cta_text)
		|| !empty($card_tags);

	// Si hay contenido del layout referencia, lo renderizamos (estructura pedida).
	// Si no, cae al modo legado.
	if ($has_reference_content) {
		$card_cta_url = '' !== $card_cta_url ? $card_cta_url : '#';

		$classes = 'wp-block-mwm-imagen-texto is-reference-layout';
		if ($reverse) {
			$classes .= ' is-reverse';
		}

		$has_card_content = ('' !== $card_image_url)
			|| ('' !== $card_title)
			|| ('' !== $card_description)
			|| ('' !== $card_price)
			|| ('' !== $card_cta_text)
			|| !empty($card_tags);

		ob_start();
		?>
		<section class="<?php echo esc_attr($classes); ?>">
			<div class="mwm-max-1">
				<?php if ('' !== $section_title): ?>
					<h2 class="mwm-imagen-texto__section-title is-style-h2">
						<?php echo nl2br(esc_html($section_title)); ?>
					</h2>
				<?php endif; ?>
				<div class="mwm-imagen-texto__reference">
					<div class="mwm-imagen-texto__reference-main">
						<?php if ('' !== $story_title): ?>
							<p class="mwm-imagen-texto__story-title"><?php echo esc_html($story_title); ?></p>
						<?php endif; ?>
						<?php if ('' !== $story_text): ?>
							<div class="mwm-imagen-texto__story-text"><?php echo nl2br(esc_html($story_text)); ?></div>
						<?php endif; ?>
						<?php if ('' !== $story_image_url): ?>
							<img class="mwm-imagen-texto__story-img" src="<?php echo esc_url($story_image_url); ?>"
								alt="<?php echo esc_attr($story_image_alt); ?>" loading="lazy" decoding="async" />
						<?php endif; ?>
					</div>

					<?php if ($has_card_content): ?>
						<div class="mwm-imagen-texto__featured">
							<?php if ('' !== $card_image_url): ?>
								<img class="mwm-imagen-texto__card-image" src="<?php echo esc_url($card_image_url); ?>"
									alt="<?php echo esc_attr('' !== $card_image_alt ? $card_image_alt : $card_title); ?>" loading="lazy"
									decoding="async" />
							<?php endif; ?>

							<?php if ('' !== $card_title): ?>
								<h3 class="mwm-imagen-texto__card-name"><?php echo esc_html($card_title); ?></h3>
							<?php endif; ?>
							<?php if ('' !== $card_description): ?>
								<p class="mwm-imagen-texto__card-desc"><?php echo wp_kses_post($card_description); ?></p>
							<?php endif; ?>
							<?php if ('' !== $card_price): ?>
								<p class="mwm-imagen-texto__card-price"><?php echo esc_html($card_price); ?></p>
							<?php endif; ?>

							<?php if ('' !== $card_cta_text): ?>
								<p class="mwm-imagen-texto__card-cta-wrap">
									<a class="mwm-imagen-texto__card-btn"
										href="<?php echo esc_url($card_cta_url); ?>"><?php echo esc_html($card_cta_text); ?></a>
								</p>
							<?php endif; ?>

							<?php if (!empty($card_tags)): ?>
								<div class="mwm-imagen-texto__card-tags">
									<?php foreach ($card_tags as $tag): ?>
										<span class="mwm-imagen-texto__card-tag"><?php echo esc_html($tag); ?></span>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</section>
		<?php
		return ob_get_clean();
	}

	$has_content = ('' !== $eyebrow) || ('' !== $title) || ('' !== $text) || ('' !== $cta_text) || ('' !== $image_url);
	if (!$has_content) {
		return '';
	}

	$cta_url = '' !== $cta_url ? $cta_url : '#';

	$classes = 'wp-block-mwm-imagen-texto';
	if ($reverse) {
		$classes .= ' is-reverse';
	}

	ob_start();
	?>
	<section class="<?php echo esc_attr($classes); ?>">
		<div class="mwm-max-1">
			<div class="mwm-imagen-texto__grid">
				<div class="mwm-imagen-texto__media">
					<?php if ('' !== $image_url): ?>
						<img class="mwm-imagen-texto__img" src="<?php echo esc_url($image_url); ?>"
							alt="<?php echo esc_attr($image_alt); ?>" loading="lazy" decoding="async" />
					<?php endif; ?>
				</div>
				<div class="mwm-imagen-texto__content">
					<?php if ('' !== $eyebrow): ?>
						<p class="mwm-imagen-texto__eyebrow"><?php echo esc_html($eyebrow); ?></p>
					<?php endif; ?>
					<?php if ('' !== $title): ?>
						<h2 class="mwm-imagen-texto__title is-style-h2"><?php echo esc_html($title); ?></h2>
					<?php endif; ?>
					<?php if ('' !== $text): ?>
						<div class="mwm-imagen-texto__text"><?php echo nl2br(esc_html($text)); ?></div>
					<?php endif; ?>
					<?php if ('' !== $cta_text): ?>
						<p class="mwm-imagen-texto__cta-wrap">
							<a class="mwm-imagen-texto__cta"
								href="<?php echo esc_url($cta_url); ?>"><?php echo esc_html($cta_text); ?></a>
						</p>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</section>
	<?php
	return ob_get_clean();
}

// ----------------------------------------------------------------
// Breadcrumbs — jerarquía del menú principal (solo si es subelemento)
// ----------------------------------------------------------------

function mwm_render_breadcrumbs($attributes)
{
	$is_rest_request = (defined('REST_REQUEST') && REST_REQUEST)
		|| (function_exists('wp_is_serving_rest_request') && wp_is_serving_rest_request());
	$is_editor_preview = $is_rest_request || is_admin();
	$post_id = (int) get_queried_object_id();
	$current_title = $post_id > 0 ? trim((string) get_the_title($post_id)) : '';
	$current_title = '' !== $current_title ? $current_title : __('Página actual', 'mwm-blocks');

	$render_markup = function ($crumbs) {
		if (!is_array($crumbs) || empty($crumbs)) {
			return '';
		}

		ob_start();
		?>
		<nav class="wp-block-mwm-breadcrumbs" aria-label="<?php echo esc_attr__('Breadcrumb', 'mwm-blocks'); ?>">
			<div class="mwm-max-1">
				<ol class="mwm-breadcrumbs">
					<?php foreach ($crumbs as $idx => $crumb):
						$is_last = ($idx === count($crumbs) - 1);
						$label = isset($crumb['title']) ? (string) $crumb['title'] : '';
						$url = isset($crumb['url']) ? (string) $crumb['url'] : '';
						?>
						<li class="mwm-breadcrumbs__item">
							<?php if (!$is_last && '' !== $url): ?>
								<a class="mwm-breadcrumbs__link" href="<?php echo esc_url($url); ?>"><?php echo esc_html($label); ?></a>
							<?php else: ?>
								<span class="mwm-breadcrumbs__current" aria-current="page"><?php echo esc_html($label); ?></span>
							<?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ol>
			</div>
		</nav>
		<?php
		return ob_get_clean();
	};

	$fallback_crumbs = array(
		array(
			'title' => __('Inicio', 'mwm-blocks'),
			'url' => home_url('/'),
		),
		array(
			'title' => $current_title,
			'url' => '',
		),
	);

	if (!is_page()) {
		return $is_editor_preview ? $render_markup($fallback_crumbs) : '';
	}

	if ($post_id <= 0) {
		return $is_editor_preview ? $render_markup($fallback_crumbs) : '';
	}

	$locations = function_exists('get_nav_menu_locations') ? get_nav_menu_locations() : array();
	$menu_id = isset($locations['primary']) ? (int) $locations['primary'] : 0;
	if ($menu_id <= 0) {
		return $is_editor_preview ? $render_markup($fallback_crumbs) : '';
	}

	$items = wp_get_nav_menu_items($menu_id);
	if (!is_array($items) || empty($items)) {
		return $is_editor_preview ? $render_markup($fallback_crumbs) : '';
	}

	$by_id = array();
	$current_item = null;

	foreach ($items as $it) {
		if (!is_object($it) || !isset($it->ID)) {
			continue;
		}
		$by_id[(int) $it->ID] = $it;

		if (null === $current_item) {
			$object = isset($it->object) ? (string) $it->object : '';
			$object_id = isset($it->object_id) ? (int) $it->object_id : 0;
			if ('page' === $object && $object_id === $post_id) {
				$current_item = $it;
			}
		}
	}

	if (!$current_item) {
		return $is_editor_preview ? $render_markup($fallback_crumbs) : '';
	}

	$current_parent_id = isset($current_item->menu_item_parent) ? (int) $current_item->menu_item_parent : 0;
	if ($current_parent_id <= 0) {
		// En nivel raíz: no se muestra (según requisito).
		return $is_editor_preview ? $render_markup($fallback_crumbs) : '';
	}

	$crumbs = array();

	// Subir desde el item actual hasta la raíz del menú.
	$node = $current_item;
	$guard = 0;
	while ($node && $guard < 50) {
		$guard++;

		$title = isset($node->title) ? (string) $node->title : '';
		$url = isset($node->url) ? (string) $node->url : '';
		if ('' !== $title) {
			$crumbs[] = array(
				'title' => $title,
				'url' => $url,
			);
		}

		$parent_id = isset($node->menu_item_parent) ? (int) $node->menu_item_parent : 0;
		$node = $parent_id > 0 && isset($by_id[$parent_id]) ? $by_id[$parent_id] : null;
	}

	if (empty($crumbs)) {
		return $is_editor_preview ? $render_markup($fallback_crumbs) : '';
	}

	$crumbs = array_reverse($crumbs);

	// Prepend Home.
	array_unshift(
		$crumbs,
		array(
			'title' => __('Inicio', 'mwm-blocks'),
			'url' => home_url('/'),
		)
	);

	return $render_markup($crumbs);
}

