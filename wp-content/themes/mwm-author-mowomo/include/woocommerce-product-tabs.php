<?php
/**
 * WooCommerce — pestañas personalizadas de producto (admin + front).
 */
defined( 'ABSPATH' ) || exit;

/**
 * Meta keys para las pestañas de producto.
 */
function mwm_vittarial_product_tab_meta_keys(): array {
	return array(
		'informacion'   => 'mwm_product_tab_informacion',
		'como_funciona' => 'mwm_product_tab_como_funciona',
		'toma_muestra'  => 'mwm_product_tab_toma_muestra',
		'beneficios'    => 'mwm_product_tab_beneficios',
		'faqs'          => 'mwm_product_tab_faqs',
	);
}

/**
 * Define pestañas (admin + front).
 */
function mwm_vittarial_product_tab_definitions(): array {
	return array(
		'informacion'   => array(
			'title'    => __( 'Información', 'mwm-author-mowomo' ),
			'priority' => 10,
		),
		'como_funciona' => array(
			'title'    => __( 'Cómo funciona', 'mwm-author-mowomo' ),
			'priority' => 20,
		),
		'toma_muestra'  => array(
			'title'    => __( 'Toma de muestra', 'mwm-author-mowomo' ),
			'priority' => 30,
		),
		'beneficios'    => array(
			'title'    => __( 'Beneficios', 'mwm-author-mowomo' ),
			'priority' => 40,
		),
		'faqs'          => array(
			'title'    => __( 'FAQs', 'mwm-author-mowomo' ),
			'priority' => 50,
		),
	);
}

// ---------------------------------------------------------------------
// Admin — pestaña dentro de “Datos del producto”
// ---------------------------------------------------------------------

add_filter( 'woocommerce_product_data_tabs', function( $tabs ) {
	if ( ! is_array( $tabs ) ) {
		$tabs = array();
	}

	$tabs['mwm_product_tabs'] = array(
		'label'    => __( 'Pestañas', 'mwm-author-mowomo' ),
		'target'   => 'mwm_product_tabs_panel',
		'class'    => array(),
		'priority' => 75,
	);

	return $tabs;
}, 20 );

add_action( 'woocommerce_product_data_panels', function() {
	global $post;
	if ( ! $post ) {
		return;
	}

	$product_id = (int) $post->ID;
	$defs       = mwm_vittarial_product_tab_definitions();
	$meta_keys  = mwm_vittarial_product_tab_meta_keys();

	echo '<div id="mwm_product_tabs_panel" class="panel woocommerce_options_panel hidden">';

	foreach ( $defs as $slug => $def ) {
		$meta_key = $meta_keys[ $slug ] ?? '';
		if ( ! $meta_key ) {
			continue;
		}

		$value = (string) get_post_meta( $product_id, $meta_key, true );

		echo '<div class="options_group">';
		echo '<p class="form-field">';
		echo '<label style="display:block;margin:0 0 6px;">' . esc_html( wp_strip_all_tags( $def['title'] ?? '' ) ) . '</label>';

		wp_editor(
			$value,
			'mwm_product_tab_' . sanitize_key( $slug ),
			array(
				'textarea_name' => 'mwm_product_tabs[' . sanitize_key( $slug ) . ']',
				'textarea_rows' => 8,
				'media_buttons' => true,
				'teeny'         => true,
				'quicktags'     => true,
			)
		);

		echo '</p>';
		echo '</div>';
	}

	echo '</div>';
} );

// ---------------------------------------------------------------------
// Guardado de metas
// ---------------------------------------------------------------------

add_action( 'woocommerce_admin_process_product_object', function( $product ) {
	if ( ! $product instanceof WC_Product ) {
		return;
	}

	$defs      = mwm_vittarial_product_tab_definitions();
	$meta_keys = mwm_vittarial_product_tab_meta_keys();

	$incoming = isset( $_POST['mwm_product_tabs'] ) && is_array( $_POST['mwm_product_tabs'] ) ? wp_unslash( $_POST['mwm_product_tabs'] ) : array(); // phpcs:ignore WordPress.Security.NonceVerification.Missing

	foreach ( $defs as $slug => $def ) {
		$meta_key = $meta_keys[ $slug ] ?? '';
		if ( ! $meta_key ) {
			continue;
		}

		$raw = $incoming[ $slug ] ?? '';
		$val = is_string( $raw ) ? wp_kses_post( $raw ) : '';

		$product->update_meta_data( $meta_key, $val );
	}
}, 20 );

// ---------------------------------------------------------------------
// Front — pestañas en la ficha del producto
// ---------------------------------------------------------------------

add_filter( 'woocommerce_product_tabs', function( $tabs ) {
	if ( ! is_array( $tabs ) ) {
		$tabs = array();
	}

	// No usamos la pestaña nativa "Descripción" en este layout (evita el heading <h2> interno).
	if ( isset( $tabs['description'] ) ) {
		unset( $tabs['description'] );
	}

	// No usamos "Información adicional" en este layout.
	if ( isset( $tabs['additional_information'] ) ) {
		unset( $tabs['additional_information'] );
	}

	// Reseñas siempre al final del set de pestañas.
	if ( isset( $tabs['reviews'] ) && is_array( $tabs['reviews'] ) ) {
		$tabs['reviews']['priority'] = 60;
	}

	$product_id = get_the_ID();
	if ( ! $product_id ) {
		return $tabs;
	}

	$defs      = mwm_vittarial_product_tab_definitions();
	$meta_keys = mwm_vittarial_product_tab_meta_keys();

	foreach ( $defs as $slug => $def ) {
		$meta_key = $meta_keys[ $slug ] ?? '';
		if ( ! $meta_key ) {
			continue;
		}

		$content = (string) get_post_meta( (int) $product_id, $meta_key, true );
		// Nota: no usamos wp_strip_all_tags() porque podría dejar vacío contenido válido
		// (por ejemplo solo una imagen, un iframe o un shortcode).
		if ( trim( $content ) === '' ) {
			continue;
		}

		$key = 'mwm_' . sanitize_key( $slug );
		$tabs[ $key ] = array(
			'title'    => $def['title'] ?? '',
			'priority' => (int) ( $def['priority'] ?? 50 ),
			'callback' => 'mwm_vittarial_render_product_tab',
			'meta_key' => $meta_key,
		);
	}

	return $tabs;
}, 20 );

/**
 * Callback genérico de pestaña (lee meta_key desde args).
 */
function mwm_vittarial_render_product_tab( $key, $tab ) {
	$product_id = get_the_ID();
	if ( ! $product_id ) {
		return;
	}

	$meta_key = is_array( $tab ) ? (string) ( $tab['meta_key'] ?? '' ) : '';
	if ( ! $meta_key ) {
		return;
	}

	$content = (string) get_post_meta( (int) $product_id, $meta_key, true );
	if ( $content === '' ) {
		return;
	}

	echo wp_kses_post( wpautop( $content ) );
}

