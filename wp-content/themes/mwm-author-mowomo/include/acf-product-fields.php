<?php
/**
 * ACF — product fields (WooCommerce).
 *
 * @package mwm-author-mowomo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'acf/init', function() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group( array(
		'key'                   => 'group_mwm_product_fields',
		'title'                 => __( 'Campos del producto', 'mwm-author-mowomo' ),
		'fields'                => array(
			array(
				'key'               => 'field_mwm_product_subtitle',
				'label'             => __( 'Subtítulo', 'mwm-author-mowomo' ),
				'name'              => 'mwm_product_subtitle',
				'type'              => 'text',
				'instructions'      => '',
				'required'          => 0,
				'wrapper'           => array(
					'width' => '',
					'class' => '',
					'id'    => '',
				),
				'default_value'     => '',
				'placeholder'       => '',
				'prepend'           => '',
				'append'            => '',
				'maxlength'         => '',
			),
			array(
				'key'               => 'field_mwm_product_shipping',
				'label'             => __( 'Envíos', 'mwm-author-mowomo' ),
				'name'              => 'mwm_product_highlight_1',
				'type'              => 'text',
				'instructions'      => '',
				'required'          => 0,
				'wrapper'           => array(
					'width' => '',
					'class' => '',
					'id'    => '',
				),
				'default_value'     => '',
				'placeholder'       => '',
				'prepend'           => '',
				'append'            => '',
				'maxlength'         => '',
			),
			array(
				'key'               => 'field_mwm_product_results',
				'label'             => __( 'Resultados', 'mwm-author-mowomo' ),
				'name'              => 'mwm_product_results',
				'type'              => 'text',
				'instructions'      => '',
				'required'          => 0,
				'wrapper'           => array(
					'width' => '',
					'class' => '',
					'id'    => '',
				),
				'default_value'     => '',
				'placeholder'       => '',
				'prepend'           => '',
				'append'            => '',
				'maxlength'         => '',
			),
			array(
				'key'               => 'field_mwm_product_duration',
				'label'             => __( 'Duración', 'mwm-author-mowomo' ),
				'name'              => 'mwm_product_highlight_2',
				'type'              => 'text',
				'instructions'      => '',
				'required'          => 0,
				'wrapper'           => array(
					'width' => '',
					'class' => '',
					'id'    => '',
				),
				'default_value'     => '',
				'placeholder'       => '',
				'prepend'           => '',
				'append'            => '',
				'maxlength'         => '',
			),
			array(
				'key'               => 'field_mwm_product_benefits',
				'label'             => __( 'Beneficios (destacado)', 'mwm-author-mowomo' ),
				'name'              => 'mwm_product_benefits',
				'type'              => 'repeater',
				'instructions'      => '',
				'required'          => 0,
				'wrapper'           => array(
					'width' => '',
					'class' => '',
					'id'    => '',
				),
				'layout'            => 'block',
				'button_label'      => __( 'Añadir beneficio', 'mwm-author-mowomo' ),
				'sub_fields'        => array(
					array(
						'key'           => 'field_mwm_product_benefits_text',
						'label'         => __( 'Beneficio', 'mwm-author-mowomo' ),
						'name'          => 'benefit_text',
						'type'          => 'text',
						'instructions'  => '',
						'required'      => 0,
						'wrapper'       => array(
							'width' => '',
							'class' => '',
							'id'    => '',
						),
						'default_value' => '',
						'placeholder'   => '',
						'prepend'       => '',
						'append'        => '',
						'maxlength'     => '',
					),
				),
			),
			array(
				'key'               => 'field_mwm_product_modality',
				'label'             => __( 'Modalidad (destacado)', 'mwm-author-mowomo' ),
				'name'              => 'mwm_product_modality',
				'type'              => 'repeater',
				'instructions'      => '',
				'required'          => 0,
				'wrapper'           => array(
					'width' => '',
					'class' => '',
					'id'    => '',
				),
				'layout'            => 'block',
				'button_label'      => __( 'Añadir modalidad', 'mwm-author-mowomo' ),
				'sub_fields'        => array(
					array(
						'key'           => 'field_mwm_product_modality_text',
						'label'         => __( 'Modalidad', 'mwm-author-mowomo' ),
						'name'          => 'modality_text',
						'type'          => 'text',
						'instructions'  => '',
						'required'      => 0,
						'wrapper'       => array(
							'width' => '',
							'class' => '',
							'id'    => '',
						),
						'default_value' => '',
						'placeholder'   => '',
						'prepend'       => '',
						'append'        => '',
						'maxlength'     => '',
					),
				),
			),
		),
		'location'              => array(
			array(
				array(
					'param'    => 'post_type',
					'operator' => '==',
					'value'    => 'product',
				),
			),
		),
		'menu_order'            => 0,
		'position'              => 'normal',
		'style'                 => 'default',
		'label_placement'       => 'top',
		'instruction_placement' => 'label',
		'hide_on_screen'        => '',
		'active'                => true,
		'description'           => '',
	) );
}, 20 );

/**
 * Campos de filtrado para productos de la categoría "prueba".
 * Aparecen en el editor solo cuando el producto está asignado a product_cat:prueba.
 */
add_action( 'acf/init', function() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group( array(
		'key'         => 'group_mwm_prueba_filters',
		'title'       => __( 'Filtros — Categoría Prueba', 'mwm-author-mowomo' ),
		'description' => __( 'Valores usados para filtrar este producto en la página de la categoría Prueba. El front los leerá y construirá los selectores automáticamente.', 'mwm-author-mowomo' ),
		'fields'      => array(

			/* ── Tipo de prueba ─────────────────────────────────────────────── */
			array(
				'key'           => 'field_mwm_prueba_tipo',
				'label'         => __( 'Tipo de prueba', 'mwm-author-mowomo' ),
				'name'          => 'mwm_prueba_tipo',
				'type'          => 'text',
				'instructions'  => __( 'Ej. Microbioma, Hormonal, Genético…', 'mwm-author-mowomo' ),
				'required'      => 0,
				'wrapper'       => array( 'width' => '50', 'class' => '', 'id' => '' ),
				'default_value' => '',
				'placeholder'   => '',
				'prepend'       => '',
				'append'        => '',
				'maxlength'     => '',
			),

			/* ── Modalidad ──────────────────────────────────────────────────── */
			array(
				'key'           => 'field_mwm_prueba_modalidad',
				'label'         => __( 'Modalidad', 'mwm-author-mowomo' ),
				'name'          => 'mwm_prueba_modalidad',
				'type'          => 'text',
				'instructions'  => __( 'Ej. A domicilio, En clínica, Kit automuestra…', 'mwm-author-mowomo' ),
				'required'      => 0,
				'wrapper'       => array( 'width' => '50', 'class' => '', 'id' => '' ),
				'default_value' => '',
				'placeholder'   => '',
				'prepend'       => '',
				'append'        => '',
				'maxlength'     => '',
			),

			/* ── Tipo de muestra ────────────────────────────────────────────── */
			array(
				'key'           => 'field_mwm_prueba_tipo_muestra',
				'label'         => __( 'Tipo de muestra', 'mwm-author-mowomo' ),
				'name'          => 'mwm_prueba_tipo_muestra',
				'type'          => 'text',
				'instructions'  => __( 'Ej. Sangre, Orina, Saliva…', 'mwm-author-mowomo' ),
				'required'      => 0,
				'wrapper'       => array( 'width' => '50', 'class' => '', 'id' => '' ),
				'default_value' => '',
				'placeholder'   => '',
				'prepend'       => '',
				'append'        => '',
				'maxlength'     => '',
			),

			/* ── Tiempo de resultado ────────────────────────────────────────── */
			array(
				'key'           => 'field_mwm_prueba_tiempo_resultado',
				'label'         => __( 'Tiempo de resultado', 'mwm-author-mowomo' ),
				'name'          => 'mwm_prueba_tiempo_resultado',
				'type'          => 'text',
				'instructions'  => __( 'Ej. 1-3 días, 1 semana, 2 semanas…', 'mwm-author-mowomo' ),
				'required'      => 0,
				'wrapper'       => array( 'width' => '50', 'class' => '', 'id' => '' ),
				'default_value' => '',
				'placeholder'   => '',
				'prepend'       => '',
				'append'        => '',
				'maxlength'     => '',
			),

			/* ── Características ────────────────────────────────────────────── */
			array(
				'key'          => 'field_mwm_prueba_caracteristicas',
				'label'        => __( 'Características', 'mwm-author-mowomo' ),
				'name'         => 'mwm_prueba_caracteristicas',
				'type'         => 'textarea',
				'instructions' => __( 'Una característica por línea. Ej: Fatiga crónica / Digestión / Energía', 'mwm-author-mowomo' ),
				'required'     => 0,
				'wrapper'      => array( 'width' => '', 'class' => '', 'id' => '' ),
				'default_value' => '',
				'placeholder'   => '',
				'maxlength'     => '',
				'rows'          => 4,
				'new_lines'     => '',
			),

		),
		'location' => array(
			array(
				array(
					'param'    => 'post_type',
					'operator' => '==',
					'value'    => 'product',
				),
				array(
					'param'    => 'post_taxonomy',
					'operator' => '==',
					'value'    => 'product_cat:prueba',
				),
			),
		),
		'menu_order'            => 10,
		'position'              => 'normal',
		'style'                 => 'default',
		'label_placement'       => 'top',
		'instruction_placement' => 'label',
		'hide_on_screen'        => '',
		'active'                => true,
		'description'           => '',
	) );
}, 21 );

/**
 * Campos de información educativa para la categoría prueba.
 * Aparecen en el editor de términos de product_cat (WooCommerce → Categorías).
 */
add_action( 'acf/init', function() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group( array(
		'key'         => 'group_mwm_prueba_info',
		'title'       => __( 'Información — Categoría Prueba', 'mwm-author-mowomo' ),
		'description' => __( 'Textos educativos que aparecen bajo la sección de productos destacados.', 'mwm-author-mowomo' ),
		'fields'      => array(

			array(
				'key'          => 'field_mwm_prueba_que_son',
				'label'        => __( '¿Qué son los test de laboratorio?', 'mwm-author-mowomo' ),
				'name'         => 'mwm_prueba_que_son',
				'type'         => 'textarea',
				'instructions' => __( '1-2 párrafos. Deja una línea en blanco entre párrafos.', 'mwm-author-mowomo' ),
				'required'     => 0,
				'wrapper'      => array( 'width' => '', 'class' => '', 'id' => '' ),
				'default_value' => '',
				'placeholder'   => '',
				'maxlength'     => '',
				'rows'          => 4,
				'new_lines'     => 'wpautop',
			),

			array(
				'key'          => 'field_mwm_prueba_como_funciona',
				'label'        => __( '¿Cómo funciona el proceso?', 'mwm-author-mowomo' ),
				'name'         => 'mwm_prueba_como_funciona',
				'type'         => 'textarea',
				'instructions' => __( 'Listado numérico. Una línea por paso. Ej: Extracción de muestra en casa', 'mwm-author-mowomo' ),
				'required'     => 0,
				'wrapper'      => array( 'width' => '', 'class' => '', 'id' => '' ),
				'default_value' => '',
				'placeholder'   => '',
				'maxlength'     => '',
				'rows'          => 5,
				'new_lines'     => '',
			),

			array(
				'key'          => 'field_mwm_prueba_beneficios',
				'label'        => __( 'Beneficios de realizar test de laboratorio', 'mwm-author-mowomo' ),
				'name'         => 'mwm_prueba_beneficios',
				'type'         => 'textarea',
				'instructions' => __( 'Listado checklist. Una línea por beneficio.', 'mwm-author-mowomo' ),
				'required'     => 0,
				'wrapper'      => array( 'width' => '', 'class' => '', 'id' => '' ),
				'default_value' => '',
				'placeholder'   => '',
				'maxlength'     => '',
				'rows'          => 5,
				'new_lines'     => '',
			),

			array(
				'key'          => 'field_mwm_prueba_cuando',
				'label'        => __( '¿Cuándo se recomiendan?', 'mwm-author-mowomo' ),
				'name'         => 'mwm_prueba_cuando',
				'type'         => 'textarea',
				'instructions' => __( '1-2 párrafos. Deja una línea en blanco entre párrafos.', 'mwm-author-mowomo' ),
				'required'     => 0,
				'wrapper'      => array( 'width' => '', 'class' => '', 'id' => '' ),
				'default_value' => '',
				'placeholder'   => '',
				'maxlength'     => '',
				'rows'          => 4,
				'new_lines'     => 'wpautop',
			),

			array(
				'key'          => 'field_mwm_prueba_resultados',
				'label'        => __( '¿Qué esperar de los resultados?', 'mwm-author-mowomo' ),
				'name'         => 'mwm_prueba_resultados',
				'type'         => 'textarea',
				'instructions' => __( 'Párrafo libre. Deja una línea en blanco para separar párrafos.', 'mwm-author-mowomo' ),
				'required'     => 0,
				'wrapper'      => array( 'width' => '', 'class' => '', 'id' => '' ),
				'default_value' => '',
				'placeholder'   => '',
				'maxlength'     => '',
				'rows'          => 4,
				'new_lines'     => 'wpautop',
			),

		),
		'location' => array(
			array(
				array(
					'param'    => 'taxonomy',
					'operator' => '==',
					'value'    => 'product_cat',
				),
			),
		),
		'menu_order'            => 5,
		'position'              => 'normal',
		'style'                 => 'default',
		'label_placement'       => 'top',
		'instruction_placement' => 'label',
		'hide_on_screen'        => '',
		'active'                => true,
		'description'           => '',
	) );
}, 22 );

/**
 * Preguntas frecuentes para la categoría prueba.
 * Aparece en WooCommerce → Categorías de producto → editar cualquier categoría.
 */
add_action( 'acf/init', function() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group( array(
		'key'    => 'group_mwm_prueba_faqs',
		'title'  => __( 'Preguntas frecuentes — Categoría Prueba', 'mwm-author-mowomo' ),
		'fields' => array(

			/* ── Repeater: pregunta + respuesta ─────────────────────────── */
			array(
				'key'          => 'field_mwm_prueba_faqs',
				'label'        => __( 'Preguntas frecuentes', 'mwm-author-mowomo' ),
				'name'         => 'mwm_prueba_faqs',
				'type'         => 'repeater',
				'instructions' => '',
				'required'     => 0,
				'wrapper'      => array( 'width' => '', 'class' => '', 'id' => '' ),
				'min'          => 0,
				'max'          => 0,
				'layout'       => 'block',
				'button_label' => __( 'Añadir pregunta', 'mwm-author-mowomo' ),
				'sub_fields'   => array(
					array(
						'key'           => 'field_mwm_faq_pregunta',
						'label'         => __( 'Pregunta', 'mwm-author-mowomo' ),
						'name'          => 'pregunta',
						'type'          => 'text',
						'required'      => 1,
						'wrapper'       => array( 'width' => '', 'class' => '', 'id' => '' ),
						'default_value' => '',
						'placeholder'   => '',
					),
					array(
						'key'          => 'field_mwm_faq_respuesta',
						'label'        => __( 'Respuesta', 'mwm-author-mowomo' ),
						'name'         => 'respuesta',
						'type'         => 'textarea',
						'instructions' => __( 'Deja una línea en blanco entre párrafos.', 'mwm-author-mowomo' ),
						'required'     => 1,
						'wrapper'      => array( 'width' => '', 'class' => '', 'id' => '' ),
						'rows'         => 3,
						'new_lines'    => 'wpautop',
						'default_value' => '',
						'placeholder'   => '',
						'maxlength'     => '',
					),
				),
			),

			/* ── Enlace de contacto ─────────────────────────────────────── */
			array(
				'key'          => 'field_mwm_prueba_faq_cta_url',
				'label'        => __( 'Enlace «Habla con nuestro equipo»', 'mwm-author-mowomo' ),
				'name'         => 'mwm_prueba_faq_cta_url',
				'type'         => 'url',
				'instructions' => __( 'URL de la página de contacto. Deja vacío para ocultar el footer.', 'mwm-author-mowomo' ),
				'required'     => 0,
				'wrapper'      => array( 'width' => '', 'class' => '', 'id' => '' ),
				'default_value' => '',
				'placeholder'   => 'https://',
			),

		),
		'location' => array(
			array(
				array(
					'param'    => 'taxonomy',
					'operator' => '==',
					'value'    => 'product_cat',
				),
			),
		),
		'menu_order'            => 10,
		'position'              => 'normal',
		'style'                 => 'default',
		'label_placement'       => 'top',
		'instruction_placement' => 'label',
		'hide_on_screen'        => '',
		'active'                => true,
		'description'           => '',
	) );
}, 23 );

/**
 * Banner CTA para la categoría prueba.
 */
add_action( 'acf/init', function() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group( array(
		'key'    => 'group_mwm_prueba_cta',
		'title'  => __( 'Banner CTA — Categoría Prueba', 'mwm-author-mowomo' ),
		'fields' => array(

			array(
				'key'           => 'field_mwm_prueba_cta_bg',
				'label'         => __( 'Imagen de fondo', 'mwm-author-mowomo' ),
				'name'          => 'mwm_prueba_cta_bg',
				'type'          => 'image',
				'instructions'  => __( 'Recomendado: 1440×1166 px.', 'mwm-author-mowomo' ),
				'required'      => 0,
				'wrapper'       => array( 'width' => '', 'class' => '', 'id' => '' ),
				'return_format' => 'array',
				'preview_size'  => 'medium',
				'library'       => 'all',
			),

			array(
				'key'           => 'field_mwm_prueba_cta_title',
				'label'         => __( 'Título', 'mwm-author-mowomo' ),
				'name'          => 'mwm_prueba_cta_title',
				'type'          => 'text',
				'instructions'  => '',
				'required'      => 0,
				'wrapper'       => array( 'width' => '', 'class' => '', 'id' => '' ),
				'default_value' => '',
				'placeholder'   => __( '¿Necesitas ayuda para elegir?', 'mwm-author-mowomo' ),
			),

			array(
				'key'          => 'field_mwm_prueba_cta_text',
				'label'        => __( 'Texto descriptivo', 'mwm-author-mowomo' ),
				'name'         => 'mwm_prueba_cta_text',
				'type'         => 'textarea',
				'instructions' => '',
				'required'     => 0,
				'wrapper'      => array( 'width' => '', 'class' => '', 'id' => '' ),
				'rows'         => 3,
				'new_lines'    => 'wpautop',
				'default_value' => '',
				'placeholder'   => '',
				'maxlength'     => '',
			),

			array(
				'key'           => 'field_mwm_prueba_cta_btn1_label',
				'label'         => __( 'Botón principal — texto', 'mwm-author-mowomo' ),
				'name'          => 'mwm_prueba_cta_btn1_label',
				'type'          => 'text',
				'instructions'  => '',
				'required'      => 0,
				'wrapper'       => array( 'width' => '50', 'class' => '', 'id' => '' ),
				'default_value' => '',
				'placeholder'   => __( 'Solicitar llamada', 'mwm-author-mowomo' ),
			),

			array(
				'key'           => 'field_mwm_prueba_cta_btn1_url',
				'label'         => __( 'Botón principal — URL', 'mwm-author-mowomo' ),
				'name'          => 'mwm_prueba_cta_btn1_url',
				'type'          => 'url',
				'instructions'  => '',
				'required'      => 0,
				'wrapper'       => array( 'width' => '50', 'class' => '', 'id' => '' ),
				'default_value' => '',
				'placeholder'   => 'https://',
			),

			array(
				'key'           => 'field_mwm_prueba_cta_btn2_label',
				'label'         => __( 'Botón secundario — texto', 'mwm-author-mowomo' ),
				'name'          => 'mwm_prueba_cta_btn2_label',
				'type'          => 'text',
				'instructions'  => __( 'Deja vacío para ocultar el segundo botón.', 'mwm-author-mowomo' ),
				'required'      => 0,
				'wrapper'       => array( 'width' => '50', 'class' => '', 'id' => '' ),
				'default_value' => '',
				'placeholder'   => __( 'Ver todos los tests', 'mwm-author-mowomo' ),
			),

			array(
				'key'           => 'field_mwm_prueba_cta_btn2_url',
				'label'         => __( 'Botón secundario — URL', 'mwm-author-mowomo' ),
				'name'          => 'mwm_prueba_cta_btn2_url',
				'type'          => 'url',
				'instructions'  => '',
				'required'      => 0,
				'wrapper'       => array( 'width' => '50', 'class' => '', 'id' => '' ),
				'default_value' => '',
				'placeholder'   => 'https://',
			),

		),
		'location' => array(
			array(
				array(
					'param'    => 'taxonomy',
					'operator' => '==',
					'value'    => 'product_cat',
				),
			),
		),
		'menu_order'            => 15,
		'position'              => 'normal',
		'style'                 => 'default',
		'label_placement'       => 'top',
		'instruction_placement' => 'label',
		'hide_on_screen'        => '',
		'active'                => true,
		'description'           => '',
	) );
}, 24 );

