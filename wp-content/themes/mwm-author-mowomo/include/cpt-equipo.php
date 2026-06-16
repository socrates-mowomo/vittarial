<?php
/**
 * CPT Equipo (team) + ACF fields.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register Custom Post Type: Equipo (slug: team).
 */
add_action( 'init', function() {
	$labels = array(
		'name'                  => __( 'Equipo', 'mwm-author-mowomo' ),
		'singular_name'         => __( 'Miembro del equipo', 'mwm-author-mowomo' ),
		'menu_name'             => __( 'Equipo', 'mwm-author-mowomo' ),
		'name_admin_bar'        => __( 'Equipo', 'mwm-author-mowomo' ),
		'add_new'               => __( 'Añadir nuevo', 'mwm-author-mowomo' ),
		'add_new_item'          => __( 'Añadir miembro', 'mwm-author-mowomo' ),
		'new_item'              => __( 'Nuevo miembro', 'mwm-author-mowomo' ),
		'edit_item'             => __( 'Editar miembro', 'mwm-author-mowomo' ),
		'view_item'             => __( 'Ver miembro', 'mwm-author-mowomo' ),
		'all_items'             => __( 'Equipo', 'mwm-author-mowomo' ),
		'search_items'          => __( 'Buscar en Equipo', 'mwm-author-mowomo' ),
		'parent_item_colon'     => __( 'Miembro superior:', 'mwm-author-mowomo' ),
		'not_found'             => __( 'No se han encontrado miembros.', 'mwm-author-mowomo' ),
		'not_found_in_trash'    => __( 'No se han encontrado miembros en la papelera.', 'mwm-author-mowomo' ),
		'featured_image'        => __( 'Imagen destacada', 'mwm-author-mowomo' ),
		'set_featured_image'    => __( 'Establecer imagen destacada', 'mwm-author-mowomo' ),
		'remove_featured_image' => __( 'Eliminar imagen destacada', 'mwm-author-mowomo' ),
		'use_featured_image'    => __( 'Usar como imagen destacada', 'mwm-author-mowomo' ),
		'archives'              => __( 'Archivo del Equipo', 'mwm-author-mowomo' ),
		'insert_into_item'      => __( 'Insertar en miembro', 'mwm-author-mowomo' ),
		'uploaded_to_this_item' => __( 'Subido a este miembro', 'mwm-author-mowomo' ),
		'filter_items_list'     => __( 'Filtrar lista de miembros', 'mwm-author-mowomo' ),
		'items_list_navigation' => __( 'Navegación de lista de miembros', 'mwm-author-mowomo' ),
		'items_list'            => __( 'Lista de miembros', 'mwm-author-mowomo' ),
	);

	$args = array(
		'labels'             => $labels,
		'public'             => true,
		'has_archive'        => true,
		'show_in_rest'       => true,
		'menu_icon'          => 'dashicons-groups',
		'supports'           => array( 'title', 'editor', 'excerpt', 'thumbnail' ),
		'rewrite'            => array(
			'slug'       => 'team',
			'with_front' => false,
		),
		'show_in_menu'       => true,
		'show_in_nav_menus'  => true,
		'publicly_queryable' => true,
		'capability_type'    => 'post',
	);

	register_post_type( 'team', $args );
}, 20 );

/**
 * Taxonomía Especialidades (solo Equipo, sin URLs públicas).
 */
add_action( 'init', function() {
	$labels = array(
		'name'              => __( 'Especialidades', 'mwm-author-mowomo' ),
		'singular_name'     => __( 'Especialidad', 'mwm-author-mowomo' ),
		'search_items'      => __( 'Buscar especialidades', 'mwm-author-mowomo' ),
		'all_items'         => __( 'Todas las especialidades', 'mwm-author-mowomo' ),
		'parent_item'       => __( 'Especialidad superior', 'mwm-author-mowomo' ),
		'parent_item_colon' => __( 'Especialidad superior:', 'mwm-author-mowomo' ),
		'edit_item'         => __( 'Editar especialidad', 'mwm-author-mowomo' ),
		'update_item'       => __( 'Actualizar especialidad', 'mwm-author-mowomo' ),
		'add_new_item'      => __( 'Añadir nueva especialidad', 'mwm-author-mowomo' ),
		'new_item_name'     => __( 'Nombre de la nueva especialidad', 'mwm-author-mowomo' ),
		'menu_name'         => __( 'Especialidades', 'mwm-author-mowomo' ),
	);

	register_taxonomy(
		'team_especialidad',
		array( 'team' ),
		array(
			'labels'            => $labels,
			'hierarchical'      => true,
			'public'            => false,
			'publicly_queryable'=> false,
			'show_ui'           => true,
			'show_in_menu'      => true,
			'show_in_nav_menus' => false,
			'show_tagcloud'     => false,
			'show_in_quick_edit'=> true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => false,
			'query_var'         => false,
		)
	);
}, 21 );

/**
 * ACF: Field group for Equipo.
 */
add_action( 'acf/init', function() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group( array(
		'key'                   => 'group_mwm_team',
		'title'                 => __( 'Equipo', 'mwm-author-mowomo' ),
		'fields'                => array(
			array(
				'key'               => 'field_mwm_team_profession',
				'label'             => __( 'Profesión', 'mwm-author-mowomo' ),
				'name'              => 'profession',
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
				'key'               => 'field_mwm_team_profession_description',
				'label'             => __( 'Descripción', 'mwm-author-mowomo' ),
				'name'              => 'profession_description',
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
				'key'               => 'field_mwm_team_license_number',
				'label'             => __( 'Número de colegiado', 'mwm-author-mowomo' ),
				'name'              => 'license_number',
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
				'key'               => 'field_mwm_team_phone',
				'label'             => __( 'Número telefónico', 'mwm-author-mowomo' ),
				'name'              => 'phone',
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
				'key'               => 'field_mwm_team_email',
				'label'             => __( 'Correo electrónico', 'mwm-author-mowomo' ),
				'name'              => 'email',
				'type'              => 'email',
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
			),
		),
		'location'              => array(
			array(
				array(
					'param'    => 'post_type',
					'operator' => '==',
					'value'    => 'team',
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
		'description'           => __( 'Las especialidades del miembro se eligen en la caja «Especialidades». En cada término de Especialidades puedes subir imagen, enlace y descripción para la tarjeta en la ficha del equipo. El título y texto intro del bloque se configuran en el personalizador (Equipo).', 'mwm-author-mowomo' ),
	) );

	acf_add_local_field_group(
		array(
			'key'                   => 'group_mwm_team_especialidad',
			'title'                 => __( 'Especialidad (ficha equipo)', 'mwm-author-mowomo' ),
			'fields'                => array(
				array(
					'key'               => 'field_mwm_team_especialidad_image',
					'label'             => __( 'Imagen de la tarjeta', 'mwm-author-mowomo' ),
					'name'              => 'specialty_card_image',
					'type'              => 'image',
					'instructions'      => __( 'Opcional. Aparece como fondo de la tarjeta en la ficha del miembro.', 'mwm-author-mowomo' ),
					'required'          => 0,
					'return_format'     => 'url',
					'preview_size'      => 'medium',
					'library'           => 'all',
				),
				array(
					'key'               => 'field_mwm_team_especialidad_link',
					'label'             => __( 'Enlace «Ver más»', 'mwm-author-mowomo' ),
					'name'              => 'specialty_card_link',
					'type'              => 'url',
					'instructions'      => __( 'Opcional. Si lo rellenas, la tarjeta enlaza y muestra el botón «Ver más».', 'mwm-author-mowomo' ),
					'required'          => 0,
					'default_value'     => '',
					'placeholder'       => 'https://',
				),
			),
			'location'              => array(
				array(
					array(
						'param'    => 'taxonomy',
						'operator' => '==',
						'value'    => 'team_especialidad',
					),
				),
			),
			'menu_order'            => 0,
			'position'              => 'acf_after_title',
			'style'                 => 'default',
			'label_placement'       => 'top',
			'instruction_placement' => 'label',
			'active'                => true,
		)
	);
}, 20 );

