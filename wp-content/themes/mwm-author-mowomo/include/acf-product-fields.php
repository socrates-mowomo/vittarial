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

