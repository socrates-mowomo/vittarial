<?php
/**
 * Customizer settings for mwm-author-mowomo theme.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Archivo section.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager instance.
 * @param string               $panel        Panel ID.
 * @param string               $section      Section ID.
 * @return void
 */
if ( ! function_exists( 'mwm_author_mowomo_customize_section_archive' ) ) {
	function mwm_author_mowomo_customize_section_archive( $wp_customize, $panel, $section ) {
		$wp_customize->add_section(
			$section,
			array(
				'title'       => __( 'Archivo', 'mwm-author-mowomo' ),
				'description' => __( 'Configura el contenido de archivo.', 'mwm-author-mowomo' ),
				'panel'       => $panel,
			)
		);

		$wp_customize->add_setting(
			'mwm_archivo_title',
			array(
				'default'           => '',
				'sanitize_callback' => 'sanitize_text_field',
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_control(
			'mwm_archivo_title',
			array(
				'type'    => 'text',
				'label'   => __( 'Titulo', 'mwm-author-mowomo' ),
				'section' => $section,
			)
		);

		$wp_customize->add_setting(
			'mwm_archivo_description',
			array(
				'default'           => '',
				'sanitize_callback' => 'sanitize_textarea_field',
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_control(
			'mwm_archivo_description',
			array(
				'type'    => 'textarea',
				'label'   => __( 'Descripcion', 'mwm-author-mowomo' ),
				'section' => $section,
			)
		);
	}
}

/**
 * 404 section.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager instance.
 * @param string               $panel        Panel ID.
 * @param string               $section      Section ID.
 * @return void
 */
if ( ! function_exists( 'mwm_author_mowomo_customize_section_404' ) ) {
	function mwm_author_mowomo_customize_section_404( $wp_customize, $panel, $section ) {
		$wp_customize->add_section(
			$section,
			array(
				'title'       => __( '404', 'mwm-author-mowomo' ),
				'description' => __( 'Configura el contenido de la pagina 404.', 'mwm-author-mowomo' ),
				'panel'       => $panel,
			)
		);

		$wp_customize->add_setting(
			'mwm_404_title',
			array(
				'default'           => '',
				'sanitize_callback' => 'sanitize_text_field',
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_control(
			'mwm_404_title',
			array(
				'type'    => 'text',
				'label'   => __( 'Titulo de la pagina', 'mwm-author-mowomo' ),
				'section' => $section,
			)
		);

		$wp_customize->add_setting(
			'mwm_404_description',
			array(
				'default'           => '',
				'sanitize_callback' => 'sanitize_textarea_field',
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_control(
			'mwm_404_description',
			array(
				'type'    => 'textarea',
				'label'   => __( 'Descripcion', 'mwm-author-mowomo' ),
				'section' => $section,
			)
		);

		$wp_customize->add_setting(
			'mwm_404_background_image_id',
			array(
				'default'           => 0,
				'sanitize_callback' => 'absint',
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_control(
			new WP_Customize_Media_Control(
				$wp_customize,
				'mwm_404_background_image_id',
				array(
					'label'     => __( 'Imagen de fondo', 'mwm-author-mowomo' ),
					'section'   => $section,
					'mime_type' => 'image',
					'settings'  => 'mwm_404_background_image_id',
				)
			)
		);

		$wp_customize->add_setting(
			'mwm_404_button_text',
			array(
				'default'           => '',
				'sanitize_callback' => 'sanitize_text_field',
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_control(
			'mwm_404_button_text',
			array(
				'type'    => 'text',
				'label'   => __( 'Texto del boton', 'mwm-author-mowomo' ),
				'section' => $section,
			)
		);

		$wp_customize->add_setting(
			'mwm_404_button_url',
			array(
				'default'           => '',
				'sanitize_callback' => 'esc_url_raw',
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_control(
			'mwm_404_button_url',
			array(
				'type'    => 'url',
				'label'   => __( 'URL del boton', 'mwm-author-mowomo' ),
				'section' => $section,
			)
		);
	}
}

/**
 * Redes sociales section.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager instance.
 * @param string               $panel        Panel ID.
 * @param string               $section      Section ID.
 * @return void
 */
if ( ! function_exists( 'mwm_author_mowomo_customize_section_rrss' ) ) {
	function mwm_author_mowomo_customize_section_rrss( $wp_customize, $panel, $section ) {
		$wp_customize->add_section(
			$section,
			array(
				'title'       => __( 'Redes sociales', 'mwm-author-mowomo' ),
				'description' => __( 'Configura los enlaces de tus redes sociales.', 'mwm-author-mowomo' ),
				'panel'       => $panel,
			)
		);

		$social_networks = array(
			'facebook'  => __( 'Facebook', 'mwm-author-mowomo' ),
			'instagram' => __( 'Instagram', 'mwm-author-mowomo' ),
			'linkedin'  => __( 'LinkedIn', 'mwm-author-mowomo' ),
			'youtube'   => __( 'YouTube', 'mwm-author-mowomo' ),
		);

		foreach ( $social_networks as $network => $label ) {
			$url_setting_id   = "mwm_social_{$network}_url";
			$image_setting_id = "mwm_social_{$network}_image_id";

			$wp_customize->add_setting(
				$url_setting_id,
				array(
					'default'           => '',
					'sanitize_callback' => 'esc_url_raw',
					'transport'         => 'refresh',
				)
			);

			$wp_customize->add_control(
				$url_setting_id,
				array(
					'type'    => 'url',
					'label'   => sprintf( __( '%s URL', 'mwm-author-mowomo' ), $label ),
					'section' => $section,
				)
			);

			$wp_customize->add_setting(
				$image_setting_id,
				array(
					'default'           => 0,
					'sanitize_callback' => 'absint',
					'transport'         => 'refresh',
				)
			);

			$wp_customize->add_control(
				new WP_Customize_Media_Control(
					$wp_customize,
					$image_setting_id,
					array(
						'label'     => sprintf( __( '%s Imagen', 'mwm-author-mowomo' ), $label ),
						'section'   => $section,
						'mime_type' => 'image',
						'settings'  => $image_setting_id,
					)
				)
			);
		}
	}
}

/**
 * Footer section.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager instance.
 * @param string               $panel        Panel ID.
 * @param string               $section      Section ID.
 * @return void
 */
if ( ! function_exists( 'mwm_author_mowomo_customize_section_footer' ) ) {
	function mwm_author_mowomo_customize_section_footer( $wp_customize, $panel, $section ) {
		$wp_customize->add_section(
			$section,
			array(
				'title'       => __( 'Footer', 'mwm-author-mowomo' ),
				'description' => __( 'Configura la informacion del footer.', 'mwm-author-mowomo' ),
				'panel'       => $panel,
			)
		);

		$wp_customize->add_setting(
			'mwm_footer_logo_id',
			array(
				'default'           => 0,
				'sanitize_callback' => 'absint',
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_control(
			new WP_Customize_Media_Control(
				$wp_customize,
				'mwm_footer_logo_id',
				array(
					'label'     => __( 'Logo del footer', 'mwm-author-mowomo' ),
					'section'   => $section,
					'mime_type' => 'image',
					'settings'  => 'mwm_footer_logo_id',
				)
			)
		);

		$wp_customize->add_setting(
			'mwm_footer_copyright_text',
			array(
				'default'           => '',
				'sanitize_callback' => 'sanitize_text_field',
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_control(
			'mwm_footer_copyright_text',
			array(
				'type'    => 'text',
				'label'   => __( 'Copyright', 'mwm-author-mowomo' ),
				'section' => $section,
			)
		);

		$wp_customize->add_setting(
			'mwm_footer_partner_logo_1_id',
			array(
				'default'           => 0,
				'sanitize_callback' => 'absint',
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_control(
			new WP_Customize_Media_Control(
				$wp_customize,
				'mwm_footer_partner_logo_1_id',
				array(
					'label'     => __( 'Logo empresa asociada 1', 'mwm-author-mowomo' ),
					'section'   => $section,
					'mime_type' => 'image',
					'settings'  => 'mwm_footer_partner_logo_1_id',
				)
			)
		);

		$wp_customize->add_setting(
			'mwm_footer_partner_logo_2_id',
			array(
				'default'           => 0,
				'sanitize_callback' => 'absint',
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_control(
			new WP_Customize_Media_Control(
				$wp_customize,
				'mwm_footer_partner_logo_2_id',
				array(
					'label'     => __( 'Logo empresa asociada 2', 'mwm-author-mowomo' ),
					'section'   => $section,
					'mime_type' => 'image',
					'settings'  => 'mwm_footer_partner_logo_2_id',
				)
			)
		);
	}
}

// ----------------------------------------------------------------
// Customizer — Control WYSIWYG
// ----------------------------------------------------------------
if ( class_exists( 'WP_Customize_Control' ) && ! class_exists( 'Vittarial_WP_Customize_Wysiwyg_Control' ) ) {
	class Vittarial_WP_Customize_Wysiwyg_Control extends WP_Customize_Control {
		public $type = 'vittarial_wysiwyg';

		public function __construct( $manager, $id, $args = array() ) {
			parent::__construct( $manager, $id, $args );
		}

		public function render_content() {
			if ( empty( $this->label ) ) {
				return;
			}

			$hidden_id = $this->id . '__hidden';
			$editor_id = $this->id . '__editor';
			?>
			<label>
				<span class="customize-control-title"><?php echo esc_html( $this->label ); ?></span>
				<?php if ( ! empty( $this->description ) ) : ?>
					<span class="description customize-control-description"><?php echo esc_html( $this->description ); ?></span>
				<?php endif; ?>
			</label>

			<input
				type="hidden"
				id="<?php echo esc_attr( $hidden_id ); ?>"
				<?php $this->link(); ?>
				value="<?php echo esc_attr( $this->value() ); ?>"
			/>

			<?php
			wp_editor(
				$this->value(),
				$editor_id,
				array(
					'textarea_name' => $editor_id,
					'textarea_rows' => 10,
					'media_buttons' => true,
					'teeny'         => false,
				)
			);
			?>

			<script>
				(function() {
					var hidden = document.getElementById(<?php echo wp_json_encode( $hidden_id ); ?>);
					var editorId = <?php echo wp_json_encode( $editor_id ); ?>;

					function setHidden(value) {
						if (!hidden) return;
						hidden.value = value || '';
						hidden.dispatchEvent(new Event('change'));
					}

					function readFromTextarea() {
						var textarea = document.getElementById(editorId);
						if (!textarea) return;
						setHidden(textarea.value);
					}

					function bindTinyMce() {
						if (typeof window.tinymce === 'undefined') return;
						var ed = window.tinymce.get(editorId);
						if (!ed) return;
						ed.on('change keyup', function() {
							setHidden(ed.getContent());
						});
					}

					readFromTextarea();
					bindTinyMce();

					if (typeof window.tinymce !== 'undefined') {
						window.tinymce.on('AddEditor', function(e) {
							if (e && e.editor && e.editor.id === editorId) {
								e.editor.on('change keyup', function() {
									setHidden(e.editor.getContent());
								});
							}
						});
					}

					var textarea = document.getElementById(editorId);
					if (textarea) {
						textarea.addEventListener('keyup', readFromTextarea);
						textarea.addEventListener('change', readFromTextarea);
					}
				})();
			</script>
			<?php
		}
	}
}

add_action( 'customize_controls_enqueue_scripts', function() {
	if ( function_exists( 'wp_enqueue_editor' ) ) {
		wp_enqueue_editor();
	}
} );

// ----------------------------------------------------------------
// Customizer — Botón CTA del header
// ----------------------------------------------------------------
add_action( 'customize_register', function( $wp_customize ) {

	// Sección
	$wp_customize->add_section( 'vittarial_header', array(
		'title'    => __( 'Header — Botón CTA', 'mwm-author-mowomo' ),
		'priority' => 30,
	) );

	// Campo: logo light (para header sobre fondos oscuros)
	$wp_customize->add_setting( 'vittarial_header_logo_light', array(
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control(
		new WP_Customize_Image_Control(
			$wp_customize,
			'vittarial_header_logo_light',
			array(
				'label'   => __( 'Logo Light', 'mwm-author-mowomo' ),
				'section' => 'vittarial_header',
			)
		)
	);

	// Campo: texto del botón
	$wp_customize->add_setting( 'vittarial_header_cta_text', array(
		'default'           => __( 'Reserva tu primera consulta', 'mwm-author-mowomo' ),
		'sanitize_callback' => 'sanitize_text_field',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( 'vittarial_header_cta_text', array(
		'label'   => __( 'Texto del botón', 'mwm-author-mowomo' ),
		'section' => 'vittarial_header',
		'type'    => 'text',
	) );

	// Campo: URL del botón
	$wp_customize->add_setting( 'vittarial_header_cta_url', array(
		'default'           => home_url( '/' ),
		'sanitize_callback' => 'esc_url_raw',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( 'vittarial_header_cta_url', array(
		'label'   => __( 'URL del botón', 'mwm-author-mowomo' ),
		'section' => 'vittarial_header',
		'type'    => 'url',
	) );

} );


// ----------------------------------------------------------------
// Customizer — Footer (contacto, RRSS, tagline)
// ----------------------------------------------------------------
add_action( 'customize_register', function( $wp_customize ) {

	$wp_customize->add_section( 'vittarial_footer', array(
		'title'    => __( 'Footer — Contacto y RRSS', 'mwm-author-mowomo' ),
		'priority' => 35,
	) );

	// Fondo del footer (imagen)
	$wp_customize->add_setting( 'footer_bg_image', array(
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control(
		new WP_Customize_Image_Control(
			$wp_customize,
			'footer_bg_image',
			array(
				'label'   => __( 'Imagen de fondo del footer', 'mwm-author-mowomo' ),
				'section' => 'vittarial_footer',
			)
		)
	);

	$footer_settings = array(
		'footer_tagline'     => array( 'label' => 'Descripción bajo el logo', 'default' => 'Especialistas en Medicina integrativa, centrado en la microbiota y la salud digestiva.', 'type' => 'text' ),
		'footer_phone'       => array( 'label' => 'Teléfono',   'default' => '+34 682 81 71 85',                               'type' => 'text' ),
		'footer_email'       => array( 'label' => 'Email',      'default' => 'info@drfontanals.com',                           'type' => 'text' ),
		'footer_address'     => array( 'label' => 'Dirección',  'default' => 'Calle Sangüesa 17 bajo (31003) Pamplona, España', 'type' => 'text' ),
		'footer_social_desc' => array( 'label' => 'Texto Síguenos', 'default' => 'Somos bastante activos en redes sociales donde compartimos información medica actual.', 'type' => 'text' ),
		'footer_copyright'   => array( 'label' => 'Texto copy_right', 'default' => '© ' . date( 'Y' ) . ' Vittarial. Todos los derechos reservados.', 'type' => 'text' ),
		'footer_instagram'   => array( 'label' => 'URL Instagram', 'default' => '#', 'type' => 'url' ),
		'footer_tiktok'      => array( 'label' => 'URL TikTok',    'default' => '#', 'type' => 'url' ),
		'footer_whatsapp'    => array( 'label' => 'URL WhatsApp',  'default' => '#', 'type' => 'url' ),
	);

	foreach ( $footer_settings as $key => $config ) {
		$sanitize = ( $config['type'] === 'url' ) ? 'esc_url_raw' : 'sanitize_text_field';
		$wp_customize->add_setting( $key, array(
			'default'           => $config['default'],
			'sanitize_callback' => $sanitize,
			'transport'         => 'refresh',
		) );
		$wp_customize->add_control( $key, array(
			'label'   => $config['label'],
			'section' => 'vittarial_footer',
			'type'    => $config['type'],
		) );
	}

}, 20 );

// ----------------------------------------------------------------
// Customizer — 404
// ----------------------------------------------------------------
add_action( 'customize_register', function( $wp_customize ) {

	// Sección
	$wp_customize->add_section( 'vittarial_404', array(
		'title'    => __( '404', 'mwm-author-mowomo' ),
		'priority' => 40,
	) );

	// Campo: título
	$wp_customize->add_setting( 'vittarial_404_title', array(
		'default'           => __( 'Página no encontrada', 'mwm-author-mowomo' ),
		'sanitize_callback' => 'sanitize_text_field',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( 'vittarial_404_title', array(
		'label'   => __( 'Título', 'mwm-author-mowomo' ),
		'section' => 'vittarial_404',
		'type'    => 'text',
	) );

	// Campo: descripción
	$wp_customize->add_setting( 'vittarial_404_description', array(
		'default'           => __( 'Lo sentimos, no encontramos la página que estás buscando.', 'mwm-author-mowomo' ),
		'sanitize_callback' => 'sanitize_textarea_field',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( 'vittarial_404_description', array(
		'label'   => __( 'Descripción', 'mwm-author-mowomo' ),
		'section' => 'vittarial_404',
		'type'    => 'textarea',
	) );

	// Campo: texto del botón
	$wp_customize->add_setting( 'vittarial_404_button_text', array(
		'default'           => __( 'Volver al inicio', 'mwm-author-mowomo' ),
		'sanitize_callback' => 'sanitize_text_field',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( 'vittarial_404_button_text', array(
		'label'   => __( 'Título del botón', 'mwm-author-mowomo' ),
		'section' => 'vittarial_404',
		'type'    => 'text',
	) );

	// Campo: URL del botón
	$wp_customize->add_setting( 'vittarial_404_button_url', array(
		'default'           => home_url( '/' ),
		'sanitize_callback' => 'esc_url_raw',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( 'vittarial_404_button_url', array(
		'label'   => __( 'Enlace del botón', 'mwm-author-mowomo' ),
		'section' => 'vittarial_404',
		'type'    => 'url',
	) );

	// Campo: imagen 404
	$wp_customize->add_setting( 'vittarial_404_image', array(
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control(
		new WP_Customize_Image_Control(
			$wp_customize,
			'vittarial_404_image',
			array(
				'label'   => __( 'Imagen de 404', 'mwm-author-mowomo' ),
				'section' => 'vittarial_404',
			)
		)
	);

}, 30 );

// ----------------------------------------------------------------
// Customizer — Páginas de entradas
// ----------------------------------------------------------------
add_action( 'customize_register', function( $wp_customize ) {

	$wp_customize->add_section( 'vittarial_entry_pages', array(
		'title'    => __( 'Páginas de entradas', 'mwm-author-mowomo' ),
		'priority' => 45,
	) );

	// Campo: primer título del sidebar
	$wp_customize->add_setting( 'vittarial_entry_sidebar_title_1', array(
		'default'           => '',
		'sanitize_callback' => 'sanitize_text_field',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( 'vittarial_entry_sidebar_title_1', array(
		'label'   => __( 'Primer título del sidebar', 'mwm-author-mowomo' ),
		'section' => 'vittarial_entry_pages',
		'type'    => 'text',
	) );

	// Campo: segundo título del sidebar
	$wp_customize->add_setting( 'vittarial_entry_sidebar_title_2', array(
		'default'           => '',
		'sanitize_callback' => 'sanitize_text_field',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( 'vittarial_entry_sidebar_title_2', array(
		'label'   => __( 'Segundo título del sidebar', 'mwm-author-mowomo' ),
		'section' => 'vittarial_entry_pages',
		'type'    => 'text',
	) );

	// Campo: descripción
	$wp_customize->add_setting( 'vittarial_entry_sidebar_description', array(
		'default'           => '',
		'sanitize_callback' => 'sanitize_textarea_field',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( 'vittarial_entry_sidebar_description', array(
		'label'   => __( 'Descripción', 'mwm-author-mowomo' ),
		'section' => 'vittarial_entry_pages',
		'type'    => 'textarea',
	) );

	// Campo: texto del botón
	$wp_customize->add_setting( 'vittarial_entry_sidebar_button_text', array(
		'default'           => '',
		'sanitize_callback' => 'sanitize_text_field',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( 'vittarial_entry_sidebar_button_text', array(
		'label'   => __( 'Texto del botón', 'mwm-author-mowomo' ),
		'section' => 'vittarial_entry_pages',
		'type'    => 'text',
	) );

	// Campo: link del botón (URL o texto)
	$wp_customize->add_setting( 'vittarial_entry_sidebar_button_url', array(
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( 'vittarial_entry_sidebar_button_url', array(
		'label'       => __( 'Link del botón', 'mwm-author-mowomo' ),
		'description' => __( 'Puedes usar una URL absoluta o relativa.', 'mwm-author-mowomo' ),
		'section'     => 'vittarial_entry_pages',
		'type'        => 'url',
	) );

	// Campo: ID del patrón / reusable block (wp_block)
	$wp_customize->add_setting( 'vittarial_entry_sidebar_shortcode', array(
		'default'           => '',
		'sanitize_callback' => 'absint',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( 'vittarial_entry_sidebar_shortcode', array(
		'label'       => __( 'ID del patrón', 'mwm-author-mowomo' ),
		'description' => __( 'Pega el ID numérico del patrón / reusable block (wp_block).', 'mwm-author-mowomo' ),
		'section'     => 'vittarial_entry_pages',
		'type'        => 'number',
	) );

}, 40 );

// ----------------------------------------------------------------
// Customizer — Blog
// ----------------------------------------------------------------
add_action( 'customize_register', function( $wp_customize ) {

	// Sección
	$wp_customize->add_section( 'vittarial_blog', array(
		'title'    => __( 'Blog', 'mwm-author-mowomo' ),
		'priority' => 50,
	) );

	// Campo: título
	$wp_customize->add_setting( 'vittarial_blog_title', array(
		'default'           => '',
		'sanitize_callback' => 'sanitize_text_field',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( 'vittarial_blog_title', array(
		'label'   => __( 'Título', 'mwm-author-mowomo' ),
		'section' => 'vittarial_blog',
		'type'    => 'text',
	) );

	// Campo: descripción
	$wp_customize->add_setting( 'vittarial_blog_description', array(
		'default'           => '',
		'sanitize_callback' => 'sanitize_text_field',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( 'vittarial_blog_description', array(
		'label'   => __( 'Descripción', 'mwm-author-mowomo' ),
		'section' => 'vittarial_blog',
		'type'    => 'text',
	) );

	// Campo: cita
	$wp_customize->add_setting( 'vittarial_blog_quote', array(
		'default'           => '',
		'sanitize_callback' => 'sanitize_textarea_field',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( 'vittarial_blog_quote', array(
		'label'   => __( 'Cita', 'mwm-author-mowomo' ),
		'section' => 'vittarial_blog',
		'type'    => 'textarea',
	) );

	// Campo: insertar un bloque
	$wp_customize->add_setting( 'vittarial_blog_categories', array(
		'default'           => 0,
		'sanitize_callback' => 'absint',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( 'vittarial_blog_categories', array(
		'label'       => __( 'ID del patrón', 'mwm-author-mowomo' ),
		'description' => __( 'Pega el ID numérico del patrón / reusable block (wp_block) a mostrar arriba del listado.', 'mwm-author-mowomo' ),
		'section' => 'vittarial_blog',	
		'type'    => 'number',
	) );

	// Campo: insertar un bloque
	$wp_customize->add_setting( 'vittarial_blog_block', array(
		'default'           => '',
		'sanitize_callback' => 'sanitize_text_field',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( 'vittarial_blog_block', array(
		'label'   => __( 'Insertar un bloque', 'mwm-author-mowomo' ),
		'section' => 'vittarial_blog',
		'type'    => 'text',
	) );

}, 50 );

// ----------------------------------------------------------------
// Customizer — Equipo
// ----------------------------------------------------------------
add_action( 'customize_register', function( $wp_customize ) {

	$wp_customize->add_section(
		'vittarial_equipo',
		array(
			'title'    => __( 'Equipo', 'mwm-author-mowomo' ),
			'priority' => 55,
		)
	);

	$wp_customize->add_setting(
		'vittarial_equipo_especialidades_titulo',
		array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'refresh',
		)
	);
	$wp_customize->add_control(
		'vittarial_equipo_especialidades_titulo',
		array(
			'label'       => __( 'Especialidades en ficha: título', 'mwm-author-mowomo' ),
			'description' => __( 'Cabecera centrada del bloque de tarjetas (misma maqueta que «post destacado»). Si lo dejas vacío, se mostrará «Especialidades».', 'mwm-author-mowomo' ),
			'section'     => 'vittarial_equipo',
			'type'        => 'text',
		)
	);

	$wp_customize->add_setting(
		'vittarial_equipo_especialidades_texto',
		array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_textarea_field',
			'transport'         => 'refresh',
		)
	);
	$wp_customize->add_control(
		'vittarial_equipo_especialidades_texto',
		array(
			'label'       => __( 'Especialidades en ficha: descripción', 'mwm-author-mowomo' ),
			'description' => __( 'Texto bajo el título del bloque de tarjetas de especialidades.', 'mwm-author-mowomo' ),
			'section'     => 'vittarial_equipo',
			'type'        => 'textarea',
		)
	);

	$wp_customize->add_setting(
		'vittarial_equipo_cta_id',
		array(
			'default'           => 0,
			'sanitize_callback' => 'absint',
			'transport'         => 'refresh',
		)
	);
	$wp_customize->add_control(
		'vittarial_equipo_cta_id',
		array(
			'label'       => __( 'Inserta CTA (ID)', 'mwm-author-mowomo' ),
			'description' => __( 'Pega el ID numérico del shortcode / bloque que genera el CTA.', 'mwm-author-mowomo' ),
			'section'     => 'vittarial_equipo',
			'type'        => 'number',
		)
	);

}, 55 );

