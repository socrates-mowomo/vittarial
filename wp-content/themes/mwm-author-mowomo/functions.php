<?php
/**
 * functions.php — Tema mwm Author mowomo (Vittarial)
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// ----------------------------------------------------------------
// Soporte del tema
// ----------------------------------------------------------------
add_action( 'after_setup_theme', function() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	// Habilita el loader de plantillas de WooCommerce (single-product.php, archive-product.php, etc.).
	add_theme_support( 'woocommerce' );

	$editor_styles = array();

	if ( file_exists( get_theme_file_path( 'assets/css/blocks-mwm.css' ) ) ) {
		$editor_styles[] = 'assets/css/blocks-mwm.css';
	}

	if ( file_exists( get_theme_file_path( 'assets/css/layout-header.css' ) ) ) {
		$editor_styles[] = 'assets/css/layout-header.css';
	}

	if ( file_exists( get_theme_file_path( 'assets/fonts/font.css' ) ) ) {
		$editor_styles[] = 'assets/fonts/font.css';
	}

	if ( file_exists( get_theme_file_path( 'assets/css/editor-overrides.css' ) ) ) {
		$editor_styles[] = 'assets/css/editor-overrides.css';
	}

	if ( ! empty( $editor_styles ) ) {
		add_editor_style( $editor_styles );
	}

	// Logo del sitio
	add_theme_support( 'custom-logo', array(
		'height'      => 40,
		'width'       => 178,
		'flex-height' => true,
		'flex-width'  => true,
	) );
} );

// ----------------------------------------------------------------
// Estilos front-end
// ----------------------------------------------------------------
add_action( 'wp_enqueue_scripts', function() {
	wp_enqueue_style(
		'mwm-blocks-front',
		get_template_directory_uri() . '/assets/css/blocks-mwm.css',
		array(),
		filemtime( get_template_directory() . '/assets/css/blocks-mwm.css' )
	);

	$layout_header_path = get_template_directory() . '/assets/css/layout-header.css';
	if ( file_exists( $layout_header_path ) ) {
		wp_enqueue_style(
			'mwm-layout-header',
			get_template_directory_uri() . '/assets/css/layout-header.css',
			array( 'mwm-blocks-front' ),
			filemtime( $layout_header_path )
		);
	}

	wp_enqueue_style(
		'mwm-fonts',
		get_template_directory_uri() . '/assets/fonts/font.css',
		array(),
		@filemtime( get_template_directory() . '/assets/fonts/font.css' ) ?: null
	);

	// Swiper (theme vendored)
	$swiper_css_path = get_template_directory() . '/assets/js/swiper/swiper-bundle.min.css';
	if ( file_exists( $swiper_css_path ) ) {
		wp_enqueue_style(
			'mwm-swiper',
			get_template_directory_uri() . '/assets/js/swiper/swiper-bundle.min.css',
			array(),
			filemtime( $swiper_css_path )
		);
	}

	$swiper_js_path = get_template_directory() . '/assets/js/swiper/swiper-bundle.min.js';
	if ( file_exists( $swiper_js_path ) ) {
		wp_enqueue_script(
			'mwm-swiper',
			get_template_directory_uri() . '/assets/js/swiper/swiper-bundle.min.js',
			array(),
			filemtime( $swiper_js_path ),
			true
		);
	}

	$nav_js_path = get_template_directory() . '/assets/js/site-navigation.js';
	if ( file_exists( $nav_js_path ) ) {
		wp_enqueue_script(
			'mwm-site-navigation',
			get_template_directory_uri() . '/assets/js/site-navigation.js',
			array(),
			filemtime( $nav_js_path ),
			true
		);
	}

	$theme_script_path = get_template_directory() . '/assets/js/script.js';
	if ( file_exists( $theme_script_path ) ) {
		wp_enqueue_script(
			'mwm-theme-script',
			get_template_directory_uri() . '/assets/js/script.js',
			array( 'jquery', 'mwm-swiper' ),
			filemtime( $theme_script_path ),
			true
		);
	}
} );

// ----------------------------------------------------------------
// Assets específicos por categoría de producto
// ----------------------------------------------------------------
add_action( 'wp_enqueue_scripts', function() {
	if ( is_tax( 'product_cat', 'prueba' ) ) {
		$cat_prueba_css = get_template_directory() . '/assets/css/categories/cat-prueba.css';
		if ( file_exists( $cat_prueba_css ) ) {
			wp_enqueue_style(
				'mwm-cat-prueba',
				get_template_directory_uri() . '/assets/css/categories/cat-prueba.css',
				array( 'mwm-blocks-front' ),
				filemtime( $cat_prueba_css )
			);
		}

		$card_product_css = get_template_directory() . '/assets/css/components/card-product.css';
		if ( file_exists( $card_product_css ) ) {
			wp_enqueue_style(
				'mwm-card-product',
				get_template_directory_uri() . '/assets/css/components/card-product.css',
				array( 'mwm-blocks-front' ),
				filemtime( $card_product_css )
			);
		}

		$cat_prueba_js = get_template_directory() . '/assets/js/cat-prueba.js';
		if ( file_exists( $cat_prueba_js ) ) {
			wp_enqueue_script(
				'mwm-cat-prueba',
				get_template_directory_uri() . '/assets/js/cat-prueba.js',
				array(),
				filemtime( $cat_prueba_js ),
				true
			);
			wp_localize_script(
				'mwm-cat-prueba',
				'vitDestacados',
				array(
					'ajaxUrl'             => admin_url( 'admin-ajax.php' ),
					'nonce'               => wp_create_nonce( 'mwm_prueba_filters' ),
					'labelCaracteristicas' => __( 'Características', 'mwm-author-mowomo' ),
				)
			);
		}
	}
} );

// ----------------------------------------------------------------
// Estilos en el editor de bloques (respaldo)
// ----------------------------------------------------------------
add_action( 'enqueue_block_editor_assets', function() {
	$blocks_css_rel = '/assets/css/blocks-mwm.css';
	$blocks_css     = get_template_directory() . $blocks_css_rel;
	if ( file_exists( $blocks_css ) ) {
		wp_enqueue_style(
			'mwm-editor-blocks',
			get_template_directory_uri() . $blocks_css_rel,
			array(),
			filemtime( $blocks_css )
		);
	}

	$layout_header_rel = '/assets/css/layout-header.css';
	$layout_header     = get_template_directory() . $layout_header_rel;
	if ( file_exists( $layout_header ) ) {
		wp_enqueue_style(
			'mwm-editor-layout-header',
			get_template_directory_uri() . $layout_header_rel,
			array( 'mwm-editor-blocks' ),
			filemtime( $layout_header )
		);
	}

	$fonts_rel = '/assets/fonts/font.css';
	$fonts     = get_template_directory() . $fonts_rel;
	if ( file_exists( $fonts ) ) {
		wp_enqueue_style(
			'mwm-editor-fonts',
			get_template_directory_uri() . $fonts_rel,
			array(),
			@filemtime( $fonts ) ?: null
		);
	}

	$editor_overrides_rel = '/assets/css/editor-overrides.css';
	$editor_overrides     = get_template_directory() . $editor_overrides_rel;
	if ( file_exists( $editor_overrides ) ) {
		wp_enqueue_style(
			'mwm-editor-overrides',
			get_template_directory_uri() . $editor_overrides_rel,
			array( 'mwm-editor-blocks' ),
			filemtime( $editor_overrides )
		);
	}
} );

// ----------------------------------------------------------------
// Menús de navegación
// ----------------------------------------------------------------
add_action( 'after_setup_theme', function() {
	register_nav_menus( array(
		'primary'            => __( 'Menú principal',        'mwm-author-mowomo' ),
		'footer-informacion' => __( 'Footer — Información',  'mwm-author-mowomo' ),
		'footer-servicios'   => __( 'Footer — Servicios',    'mwm-author-mowomo' ),
		'footer-cuenta'      => __( 'Footer — Mi cuenta',    'mwm-author-mowomo' ),
		'footer-legal'       => __( 'Footer — Legal',        'mwm-author-mowomo' ),
	) );
} );

// ----------------------------------------------------------------
// Customizer
// ----------------------------------------------------------------
$mwm_customizer_info = get_theme_file_path( 'include/customizer-info.php' );
if ( file_exists( $mwm_customizer_info ) ) {
	require_once $mwm_customizer_info;
}

// ----------------------------------------------------------------
// CPTs + ACF local
// ----------------------------------------------------------------
$mwm_cpt_equipo = get_theme_file_path( 'include/cpt-equipo.php' );
if ( file_exists( $mwm_cpt_equipo ) ) {
	require_once $mwm_cpt_equipo;
}

$mwm_acf_product_fields = get_theme_file_path( 'include/acf-product-fields.php' );
if ( file_exists( $mwm_acf_product_fields ) ) {
	require_once $mwm_acf_product_fields;
}

// ----------------------------------------------------------------
// WooCommerce — pestañas personalizadas de producto + single layout
// ----------------------------------------------------------------
$mwm_wc_product_tabs = get_theme_file_path( 'include/woocommerce-product-tabs.php' );
if ( file_exists( $mwm_wc_product_tabs ) ) {
	require_once $mwm_wc_product_tabs;
}

$mwm_wc = get_theme_file_path( 'include/woocommerce.php' );
if ( file_exists( $mwm_wc ) && class_exists( 'WooCommerce' ) ) {
	require_once $mwm_wc;
}

// ----------------------------------------------------------------
// WooCommerce — layout single product (legacy, desactivado)
// ----------------------------------------------------------------
// $mwm_wc_single_layout = get_theme_file_path( 'include/setup/woocommerce/single-product-layout.php' );
// if ( file_exists( $mwm_wc_single_layout ) && class_exists( 'WooCommerce' ) ) {
// 	require_once $mwm_wc_single_layout;
// }

// ----------------------------------------------------------------
// Campos extra para Categorías (term meta)
// ----------------------------------------------------------------

/**
 * Meta keys para categorías (taxonomía: category)
 */
function mwm_vittarial_category_meta_keys(): array {
	return array(
		'image_id'   => 'vittarial_cat_hero_image_id',
		'title'      => 'vittarial_cat_title_wysiwyg',
		'emphasis'   => 'vittarial_cat_title_emphasis',
		'desc'       => 'vittarial_cat_desc_wysiwyg',
		'quote'      => 'vittarial_cat_quote',
		'shortcode'  => 'vittarial_cat_shortcode',
	);
}

function mwm_vittarial_category_allowed_inline_html(): array {
	return array(
		'a'      => array(
			'href'   => true,
			'target' => true,
			'rel'    => true,
			'class'  => true,
		),
		'br'     => array(),
		'em'     => array(),
		'strong' => array(),
		'span'   => array( 'class' => true ),
		'b'      => array(),
		'i'      => array(),
		'u'      => array(),
	);
}

/**
 * Enqueue de JS/CSS para media uploader en edición de categorías.
 */
add_action( 'admin_enqueue_scripts', function( $hook_suffix ) {
	if ( ! in_array( $hook_suffix, array( 'term.php', 'edit-tags.php' ), true ) ) {
		return;
	}

	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || ( $screen->taxonomy ?? '' ) !== 'category' ) {
		return;
	}

	wp_enqueue_media();

	$js_rel  = '/assets/js/admin-category-fields.js';
	$js_path = get_template_directory() . $js_rel;
	if ( file_exists( $js_path ) ) {
		wp_enqueue_script(
			'mwm-admin-category-fields',
			get_template_directory_uri() . $js_rel,
			array( 'jquery' ),
			filemtime( $js_path ),
			true
		);
	}
} );

// ----------------------------------------------------------------
// WooCommerce — fix WYSIWYG en panel "Pestañas" del producto
// ----------------------------------------------------------------
add_action( 'admin_enqueue_scripts', function( $hook_suffix ) {
	if ( ! in_array( $hook_suffix, array( 'post.php', 'post-new.php' ), true ) ) {
		return;
	}

	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || ( $screen->post_type ?? '' ) !== 'product' ) {
		return;
	}

	$js_rel  = '/assets/js/admin-product-tabs-wysiwyg.js';
	$js_path = get_template_directory() . $js_rel;
	if ( ! file_exists( $js_path ) ) {
		return;
	}

	wp_enqueue_script(
		'mwm-admin-product-tabs-wysiwyg',
		get_template_directory_uri() . $js_rel,
		array( 'jquery' ),
		filemtime( $js_path ),
		true
	);
}, 20 );

/**
 * Render fields: Add category screen.
 */
add_action( 'category_add_form_fields', function() {
	$keys = mwm_vittarial_category_meta_keys();
	?>
	<?php wp_nonce_field( 'mwm_vittarial_category_meta', 'mwm_vittarial_category_meta_nonce' ); ?>
	<div class="form-field term-group">
		<label for="<?php echo esc_attr( $keys['image_id'] ); ?>"><?php esc_html_e( 'Imagen', 'mwm-author-mowomo' ); ?></label>
		<div class="mwm-term-image-field" data-input-id="<?php echo esc_attr( $keys['image_id'] ); ?>">
			<input type="hidden" id="<?php echo esc_attr( $keys['image_id'] ); ?>" name="<?php echo esc_attr( $keys['image_id'] ); ?>" value="" />
			<div class="mwm-term-image-preview" style="margin: 8px 0;"></div>
			<button type="button" class="button mwm-term-image-upload"><?php esc_html_e( 'Seleccionar imagen', 'mwm-author-mowomo' ); ?></button>
			<button type="button" class="button mwm-term-image-remove" style="display:none;"><?php esc_html_e( 'Eliminar', 'mwm-author-mowomo' ); ?></button>
		</div>
	</div>

	<div class="form-field term-group">
		<label for="<?php echo esc_attr( $keys['title'] ); ?>"><?php esc_html_e( 'Título (WYSIWYG)', 'mwm-author-mowomo' ); ?></label>
		<?php
		wp_editor(
			'',
			$keys['title'],
			array(
				'textarea_name' => $keys['title'],
				'textarea_rows' => 5,
				'media_buttons' => false,
				'tinymce'       => true,
				'quicktags'     => true,
			)
		);
		?>
	</div>

	<div class="form-field term-group">
		<label for="<?php echo esc_attr( $keys['emphasis'] ); ?>"><?php esc_html_e( 'Título en énfasis', 'mwm-author-mowomo' ); ?></label>
		<input type="text" id="<?php echo esc_attr( $keys['emphasis'] ); ?>" name="<?php echo esc_attr( $keys['emphasis'] ); ?>" value="" />
	</div>

	<div class="form-field term-group">
		<label for="<?php echo esc_attr( $keys['desc'] ); ?>"><?php esc_html_e( 'Descripción (WYSIWYG)', 'mwm-author-mowomo' ); ?></label>
		<?php
		wp_editor(
			'',
			$keys['desc'],
			array(
				'textarea_name' => $keys['desc'],
				'textarea_rows' => 7,
				'media_buttons' => true,
				'tinymce'       => true,
				'quicktags'     => true,
			)
		);
		?>
	</div>

	<div class="form-field term-group">
		<label for="<?php echo esc_attr( $keys['quote'] ); ?>"><?php esc_html_e( 'Cita (textarea)', 'mwm-author-mowomo' ); ?></label>
		<textarea id="<?php echo esc_attr( $keys['quote'] ); ?>" name="<?php echo esc_attr( $keys['quote'] ); ?>" rows="4" cols="40"></textarea>
	</div>

	<div class="form-field term-group">
		<label for="<?php echo esc_attr( $keys['shortcode'] ); ?>"><?php esc_html_e( 'Shortcode', 'mwm-author-mowomo' ); ?></label>
		<input type="text" id="<?php echo esc_attr( $keys['shortcode'] ); ?>" name="<?php echo esc_attr( $keys['shortcode'] ); ?>" value="" />
		<p class="description"><?php esc_html_e( 'Ejemplo: [contact-form-7 id="123" title="Formulario"]', 'mwm-author-mowomo' ); ?></p>
	</div>
	<?php
} );

/**
 * Render fields: Edit category screen.
 */
add_action( 'category_edit_form_fields', function( $term ) {
	$term_id = (int) ( $term->term_id ?? 0 );
	$keys    = mwm_vittarial_category_meta_keys();

	$image_id  = (int) get_term_meta( $term_id, $keys['image_id'], true );
	$title     = (string) get_term_meta( $term_id, $keys['title'], true );
	$emphasis  = (string) get_term_meta( $term_id, $keys['emphasis'], true );
	$desc      = (string) get_term_meta( $term_id, $keys['desc'], true );
	$quote     = (string) get_term_meta( $term_id, $keys['quote'], true );
	$shortcode = (string) get_term_meta( $term_id, $keys['shortcode'], true );

	$image_html = '';
	if ( $image_id > 0 ) {
		$image_html = wp_get_attachment_image( $image_id, 'medium', false, array( 'style' => 'max-width: 220px; height: auto;' ) );
	}
	?>
	<?php wp_nonce_field( 'mwm_vittarial_category_meta', 'mwm_vittarial_category_meta_nonce' ); ?>
	<tr class="form-field term-group-wrap">
		<th scope="row"><label for="<?php echo esc_attr( $keys['image_id'] ); ?>"><?php esc_html_e( 'Imagen', 'mwm-author-mowomo' ); ?></label></th>
		<td>
			<div class="mwm-term-image-field" data-input-id="<?php echo esc_attr( $keys['image_id'] ); ?>">
				<input type="hidden" id="<?php echo esc_attr( $keys['image_id'] ); ?>" name="<?php echo esc_attr( $keys['image_id'] ); ?>" value="<?php echo esc_attr( (string) $image_id ); ?>" />
				<div class="mwm-term-image-preview" style="margin: 8px 0;">
					<?php echo wp_kses_post( $image_html ); ?>
				</div>
				<button type="button" class="button mwm-term-image-upload"><?php esc_html_e( 'Cambiar la imagen', 'mwm-author-mowomo' ); ?></button>
				<button type="button" class="button mwm-term-image-remove" <?php echo $image_id > 0 ? '' : 'style="display:none;"'; ?>><?php esc_html_e( 'Eliminar', 'mwm-author-mowomo' ); ?></button>
			</div>
		</td>
	</tr>

	<tr class="form-field term-group-wrap">
		<th scope="row"><label for="<?php echo esc_attr( $keys['title'] ); ?>"><?php esc_html_e( 'Título (WYSIWYG)', 'mwm-author-mowomo' ); ?></label></th>
		<td>
			<?php
			wp_editor(
				$title,
				$keys['title'],
				array(
					'textarea_name' => $keys['title'],
					'textarea_rows' => 5,
					'media_buttons' => false,
					'tinymce'       => true,
					'quicktags'     => true,
				)
			);
			?>
		</td>
	</tr>

	<tr class="form-field term-group-wrap">
		<th scope="row"><label for="<?php echo esc_attr( $keys['emphasis'] ); ?>"><?php esc_html_e( 'Título en énfasis', 'mwm-author-mowomo' ); ?></label></th>
		<td>
			<input
				type="text"
				id="<?php echo esc_attr( $keys['emphasis'] ); ?>"
				name="<?php echo esc_attr( $keys['emphasis'] ); ?>"
				value="<?php echo esc_attr( $emphasis ); ?>"
				class="regular-text"
			/>
		</td>
	</tr>

	<tr class="form-field term-group-wrap">
		<th scope="row"><label for="<?php echo esc_attr( $keys['desc'] ); ?>"><?php esc_html_e( 'Descripción (WYSIWYG)', 'mwm-author-mowomo' ); ?></label></th>
		<td>
			<?php
			wp_editor(
				$desc,
				$keys['desc'],
				array(
					'textarea_name' => $keys['desc'],
					'textarea_rows' => 7,
					'media_buttons' => true,
					'tinymce'       => true,
					'quicktags'     => true,
				)
			);
			?>
		</td>
	</tr>

	<tr class="form-field term-group-wrap">
		<th scope="row"><label for="<?php echo esc_attr( $keys['quote'] ); ?>"><?php esc_html_e( 'Cita', 'mwm-author-mowomo' ); ?></label></th>
		<td>
			<textarea id="<?php echo esc_attr( $keys['quote'] ); ?>" name="<?php echo esc_attr( $keys['quote'] ); ?>" rows="4" cols="50" class="large-text"><?php echo esc_textarea( $quote ); ?></textarea>
		</td>
	</tr>

	<tr class="form-field term-group-wrap">
		<th scope="row"><label for="<?php echo esc_attr( $keys['shortcode'] ); ?>"><?php esc_html_e( 'Shortcode', 'mwm-author-mowomo' ); ?></label></th>
		<td>
			<input type="text" id="<?php echo esc_attr( $keys['shortcode'] ); ?>" name="<?php echo esc_attr( $keys['shortcode'] ); ?>" value="<?php echo esc_attr( $shortcode ); ?>" class="regular-text" />
			<p class="description"><?php esc_html_e( 'Ejemplo: [contact-form-7 id="123" title="Formulario"]', 'mwm-author-mowomo' ); ?></p>
		</td>
	</tr>
	<?php
} );

/**
 * Save category meta.
 */
function mwm_vittarial_save_category_meta( int $term_id ): void {
	if ( ! current_user_can( 'manage_categories' ) ) {
		return;
	}

	$nonce = isset( $_POST['mwm_vittarial_category_meta_nonce'] ) ? (string) wp_unslash( $_POST['mwm_vittarial_category_meta_nonce'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing
	if ( empty( $nonce ) || ! wp_verify_nonce( $nonce, 'mwm_vittarial_category_meta' ) ) {
		return;
	}

	$keys = mwm_vittarial_category_meta_keys();

	$image_id = isset( $_POST[ $keys['image_id'] ] ) ? absint( $_POST[ $keys['image_id'] ] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Missing
	update_term_meta( $term_id, $keys['image_id'], $image_id );

	$title_raw = isset( $_POST[ $keys['title'] ] ) ? (string) wp_unslash( $_POST[ $keys['title'] ] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing
	update_term_meta( $term_id, $keys['title'], wp_kses_post( $title_raw ) );

	$emphasis = isset( $_POST[ $keys['emphasis'] ] ) ? (string) wp_unslash( $_POST[ $keys['emphasis'] ] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing
	update_term_meta( $term_id, $keys['emphasis'], sanitize_text_field( $emphasis ) );

	$desc_raw = isset( $_POST[ $keys['desc'] ] ) ? (string) wp_unslash( $_POST[ $keys['desc'] ] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing
	update_term_meta( $term_id, $keys['desc'], wp_kses_post( $desc_raw ) );

	$quote_raw = isset( $_POST[ $keys['quote'] ] ) ? (string) wp_unslash( $_POST[ $keys['quote'] ] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing
	update_term_meta( $term_id, $keys['quote'], wp_kses_post( $quote_raw ) );

	$shortcode = isset( $_POST[ $keys['shortcode'] ] ) ? (string) wp_unslash( $_POST[ $keys['shortcode'] ] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing
	update_term_meta( $term_id, $keys['shortcode'], sanitize_text_field( $shortcode ) );
}

add_action( 'created_category', function( $term_id ) {
	mwm_vittarial_save_category_meta( (int) $term_id );
} );
add_action( 'edited_category', function( $term_id ) {
	mwm_vittarial_save_category_meta( (int) $term_id );
} );

// ----------------------------------------------------------------
// Prueba — Repeater de items para la sección "Nuestras pruebas"
// ----------------------------------------------------------------

/**
 * Carga wp_enqueue_media() en la pantalla de edición de product_cat
 * para que el selector de imágenes esté disponible.
 */
add_action( 'admin_enqueue_scripts', function( $hook_suffix ) {
	if ( ! in_array( $hook_suffix, array( 'term.php', 'edit-tags.php' ), true ) ) {
		return;
	}
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || ( $screen->taxonomy ?? '' ) !== 'product_cat' ) {
		return;
	}
	wp_enqueue_media();
} );

/**
 * UI del repeater en la pantalla de edición de la categoría "prueba" (product_cat).
 * Campos por fila: imagen (attachment ID), título, descripción, enlace.
 */
add_action( 'product_cat_edit_form_fields', function( $term ) {
	if ( 'prueba' !== $term->slug ) {
		return;
	}

	$items = get_term_meta( (int) $term->term_id, 'vittarial_cat_prueba_items', true );
	if ( ! is_array( $items ) ) {
		$items = array();
	}

	wp_nonce_field( 'mwm_prueba_items_save', 'mwm_prueba_items_nonce' );
	?>
	<tr class="form-field">
		<th scope="row">
			<label><?php esc_html_e( 'Sección «Nuestras pruebas» — Items', 'mwm-author-mowomo' ); ?></label>
		</th>
		<td>

			<div id="mwm-prueba-items">

				<?php foreach ( $items as $i => $item ) :
					$image_id   = absint( $item['image_id'] ?? 0 );
					$title      = esc_attr( $item['title'] ?? '' );
					$desc       = esc_textarea( $item['desc'] ?? '' );
					$link       = esc_attr( $item['link'] ?? '' );
					$img_html   = $image_id
						? wp_get_attachment_image( $image_id, array( 80, 80 ), false, array( 'style' => 'width:80px;height:80px;object-fit:cover;border-radius:4px;display:block;' ) )
						: '';
				?>
				<div class="mwm-prueba-item" style="border:1px solid #ddd;border-radius:4px;padding:16px;margin-bottom:12px;background:#fff;">
					<p style="margin:0 0 8px;">
						<label style="font-weight:600;display:block;margin-bottom:4px;"><?php esc_html_e( 'Imagen / Ícono', 'mwm-author-mowomo' ); ?></label>
						<input type="hidden" class="mwm-prueba-img-input" name="vittarial_prueba_items[<?= (int) $i; ?>][image_id]" value="<?= $image_id ?: ''; ?>">
						<div class="mwm-prueba-img-preview"><?= $img_html; ?></div>
						<button type="button" class="button mwm-prueba-img-upload" style="margin-top:6px;"><?php esc_html_e( 'Seleccionar imagen', 'mwm-author-mowomo' ); ?></button>
						<button type="button" class="button mwm-prueba-img-remove" style="margin-top:6px;<?php echo $image_id ? '' : 'display:none;'; ?>"><?php esc_html_e( 'Eliminar imagen', 'mwm-author-mowomo' ); ?></button>
					</p>
					<p style="margin:0 0 8px;">
						<label style="font-weight:600;display:block;margin-bottom:4px;"><?php esc_html_e( 'Título', 'mwm-author-mowomo' ); ?></label>
						<input type="text" name="vittarial_prueba_items[<?= (int) $i; ?>][title]" value="<?= $title; ?>" style="width:100%;">
					</p>
					<p style="margin:0 0 8px;">
						<label style="font-weight:600;display:block;margin-bottom:4px;"><?php esc_html_e( 'Descripción', 'mwm-author-mowomo' ); ?></label>
						<textarea name="vittarial_prueba_items[<?= (int) $i; ?>][desc]" rows="2" style="width:100%;"><?= $desc; ?></textarea>
					</p>
					<p style="margin:0 0 12px;">
						<label style="font-weight:600;display:block;margin-bottom:4px;"><?php esc_html_e( 'Enlace (URL)', 'mwm-author-mowomo' ); ?></label>
						<input type="url" name="vittarial_prueba_items[<?= (int) $i; ?>][link]" value="<?= $link; ?>" placeholder="https://" style="width:100%;">
					</p>
					<button type="button" class="button mwm-prueba-remove"><?php esc_html_e( '− Eliminar item', 'mwm-author-mowomo' ); ?></button>
				</div>
				<?php endforeach; ?>

			</div>

			<button type="button" class="button button-secondary" id="mwm-prueba-add">
				<?php esc_html_e( '+ Añadir item', 'mwm-author-mowomo' ); ?>
			</button>

			<script>
			( function() {
				var container = document.getElementById( 'mwm-prueba-items' );
				var addBtn    = document.getElementById( 'mwm-prueba-add' );
				var count     = <?= (int) count( $items ); ?>;

				var lImg    = <?= wp_json_encode( __( 'Imagen / Ícono', 'mwm-author-mowomo' ) ); ?>;
				var lSel    = <?= wp_json_encode( __( 'Seleccionar imagen', 'mwm-author-mowomo' ) ); ?>;
				var lDelImg = <?= wp_json_encode( __( 'Eliminar imagen', 'mwm-author-mowomo' ) ); ?>;
				var lTitle  = <?= wp_json_encode( __( 'Título', 'mwm-author-mowomo' ) ); ?>;
				var lDesc   = <?= wp_json_encode( __( 'Descripción', 'mwm-author-mowomo' ) ); ?>;
				var lLink   = <?= wp_json_encode( __( 'Enlace (URL)', 'mwm-author-mowomo' ) ); ?>;
				var lDel    = <?= wp_json_encode( __( '− Eliminar item', 'mwm-author-mowomo' ) ); ?>;

				function initImgField( wrap ) {
					var input   = wrap.querySelector( '.mwm-prueba-img-input' );
					var preview = wrap.querySelector( '.mwm-prueba-img-preview' );
					var upload  = wrap.querySelector( '.mwm-prueba-img-upload' );
					var remove  = wrap.querySelector( '.mwm-prueba-img-remove' );

					upload.addEventListener( 'click', function( e ) {
						e.preventDefault();
						var frame = wp.media( {
							title:    'Selecciona una imagen',
							button:   { text: 'Usar esta imagen' },
							library:  { type: 'image' },
							multiple: false
						} );
						frame.on( 'select', function() {
							var att = frame.state().get( 'selection' ).first().toJSON();
							input.value = att.id || '';
							var url = ( att.sizes && att.sizes.medium )
								? att.sizes.medium.url
								: ( att.url || '' );
							preview.innerHTML = url
								? '<img src="' + url + '" style="width:80px;height:80px;object-fit:cover;border-radius:4px;display:block;margin-top:6px;">'
								: '';
							remove.style.display = '';
						} );
						frame.open();
					} );

					remove.addEventListener( 'click', function( e ) {
						e.preventDefault();
						input.value         = '';
						preview.innerHTML   = '';
						remove.style.display = 'none';
					} );
				}

				function bindRemove( row ) {
					row.querySelector( '.mwm-prueba-remove' ).addEventListener( 'click', function() {
						container.removeChild( row );
						reindex();
					} );
				}

				function reindex() {
					Array.prototype.forEach.call(
						container.querySelectorAll( '.mwm-prueba-item' ),
						function( row, i ) {
							Array.prototype.forEach.call( row.querySelectorAll( '[name]' ), function( el ) {
								el.name = el.name.replace( /\[\d+\]/, '[' + i + ']' );
							} );
						}
					);
				}

				function makeRow( i ) {
					var div = document.createElement( 'div' );
					div.className = 'mwm-prueba-item';
					div.style.cssText = 'border:1px solid #ddd;border-radius:4px;padding:16px;margin-bottom:12px;background:#fff;';
					div.innerHTML =
						'<p style="margin:0 0 8px;">' +
							'<label style="font-weight:600;display:block;margin-bottom:4px;">' + lImg + '</label>' +
							'<input type="hidden" class="mwm-prueba-img-input" name="vittarial_prueba_items[' + i + '][image_id]" value="">' +
							'<div class="mwm-prueba-img-preview"></div>' +
							'<button type="button" class="button mwm-prueba-img-upload" style="margin-top:6px;">' + lSel + '</button>' +
							'<button type="button" class="button mwm-prueba-img-remove" style="margin-top:6px;display:none;">' + lDelImg + '</button>' +
						'</p>' +
						'<p style="margin:0 0 8px;">' +
							'<label style="font-weight:600;display:block;margin-bottom:4px;">' + lTitle + '</label>' +
							'<input type="text" name="vittarial_prueba_items[' + i + '][title]" style="width:100%;">' +
						'</p>' +
						'<p style="margin:0 0 8px;">' +
							'<label style="font-weight:600;display:block;margin-bottom:4px;">' + lDesc + '</label>' +
							'<textarea name="vittarial_prueba_items[' + i + '][desc]" rows="2" style="width:100%;"></textarea>' +
						'</p>' +
						'<p style="margin:0 0 12px;">' +
							'<label style="font-weight:600;display:block;margin-bottom:4px;">' + lLink + '</label>' +
							'<input type="url" name="vittarial_prueba_items[' + i + '][link]" placeholder="https://" style="width:100%;">' +
						'</p>' +
						'<button type="button" class="button mwm-prueba-remove">' + lDel + '</button>';
					return div;
				}

				// Inicializar filas existentes
				Array.prototype.forEach.call( container.querySelectorAll( '.mwm-prueba-item' ), function( row ) {
					initImgField( row );
					bindRemove( row );
				} );

				addBtn.addEventListener( 'click', function() {
					var row = makeRow( count++ );
					container.appendChild( row );
					initImgField( row );
					bindRemove( row );
				} );
			} )();
			</script>

		</td>
	</tr>
	<?php
} );

/**
 * Guardar el repeater al editar la categoría "prueba".
 * Campos: image_id (int), title, desc, link.
 */
add_action( 'edited_product_cat', function( $term_id ) {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$nonce = isset( $_POST['mwm_prueba_items_nonce'] ) // phpcs:ignore WordPress.Security.NonceVerification.Missing
		? (string) wp_unslash( $_POST['mwm_prueba_items_nonce'] )
		: '';
	if ( empty( $nonce ) || ! wp_verify_nonce( $nonce, 'mwm_prueba_items_save' ) ) {
		return;
	}

	$term = get_term( (int) $term_id, 'product_cat' );
	if ( ! $term || is_wp_error( $term ) || 'prueba' !== $term->slug ) {
		return;
	}

	if ( ! isset( $_POST['vittarial_prueba_items'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
		delete_term_meta( (int) $term_id, 'vittarial_cat_prueba_items' );
		return;
	}

	$raw   = (array) wp_unslash( $_POST['vittarial_prueba_items'] ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
	$items = array();

	foreach ( $raw as $entry ) {
		$image_id = absint( $entry['image_id'] ?? 0 );
		$title    = sanitize_text_field( (string) ( $entry['title'] ?? '' ) );
		$desc     = sanitize_textarea_field( (string) ( $entry['desc'] ?? '' ) );
		$link     = esc_url_raw( (string) ( $entry['link'] ?? '' ) );

		if ( $image_id || $title || $desc ) {
			$items[] = compact( 'image_id', 'title', 'desc', 'link' );
		}
	}

	if ( $items ) {
		update_term_meta( (int) $term_id, 'vittarial_cat_prueba_items', $items );
	} else {
		delete_term_meta( (int) $term_id, 'vittarial_cat_prueba_items' );
	}
} );

// ----------------------------------------------------------------
// Shortcode para patrones (wp_block) por ID
// ----------------------------------------------------------------

/**
 * Uso:
 * [pattern id="123"]
 *
 * Renderiza el contenido (bloques) de un patrón creado desde el panel
 * de administración (post_type: wp_block) por su ID.
 */
function mwm_vittarial_pattern_shortcode( $atts ): string {
	$atts = shortcode_atts(
		array(
			'id' => 0,
		),
		$atts,
		'pattern'
	);

	$id = absint( $atts['id'] ?? 0 );
	if ( $id <= 0 ) {
		return '';
	}

	$cache_key = 'mwm_pattern_shortcode_' . $id;
	$cached    = wp_cache_get( $cache_key, 'mwm' );
	if ( is_string( $cached ) ) {
		return $cached;
	}

	$post = get_post( $id );
	if ( ! $post || ( $post->post_type ?? '' ) !== 'wp_block' || ( $post->post_status ?? '' ) !== 'publish' ) {
		wp_cache_set( $cache_key, '', 'mwm', 60 );
		return '';
	}

	$content = (string) ( $post->post_content ?? '' );
	if ( $content === '' ) {
		wp_cache_set( $cache_key, '', 'mwm', 60 );
		return '';
	}

	// Render de bloques + permitir shortcodes dentro del patrón.
	$rendered = do_blocks( $content );
	$rendered = do_shortcode( $rendered );

	// Normalización similar a 'the_content' (sin aplicar todo el stack de filtros).
	$rendered = shortcode_unautop( $rendered );
	$rendered = wptexturize( $rendered );

	wp_cache_set( $cache_key, $rendered, 'mwm', 300 );
	return $rendered;
}

add_shortcode( 'pattern', 'mwm_vittarial_pattern_shortcode' );

// ── Helpers — opciones dinámicas para filtros de la categoría prueba ────────

function mwm_prueba_filter_options( $meta_key ) {
	global $wpdb;
	$cat = get_term_by( 'slug', 'prueba', 'product_cat' );
	if ( ! $cat ) {
		return array();
	}
	$ids = get_objects_in_term( $cat->term_id, 'product_cat' );
	if ( empty( $ids ) || is_wp_error( $ids ) ) {
		return array();
	}
	$int_ids = implode( ',', array_map( 'intval', $ids ) );
	$rows    = $wpdb->get_col(
		$wpdb->prepare(
			"SELECT DISTINCT meta_value FROM {$wpdb->postmeta}
			 WHERE meta_key = %s AND post_id IN ({$int_ids}) AND meta_value != ''",
			$meta_key
		)
	);
	return array_values( array_filter( array_map( 'trim', (array) $rows ) ) );
}

function mwm_prueba_caracteristicas_options() {
	global $wpdb;
	$cat = get_term_by( 'slug', 'prueba', 'product_cat' );
	if ( ! $cat ) {
		return array();
	}
	$ids = get_objects_in_term( $cat->term_id, 'product_cat' );
	if ( empty( $ids ) || is_wp_error( $ids ) ) {
		return array();
	}
	$int_ids = implode( ',', array_map( 'intval', $ids ) );
	$rows    = $wpdb->get_col(
		$wpdb->prepare(
			"SELECT meta_value FROM {$wpdb->postmeta}
			 WHERE meta_key = %s AND post_id IN ({$int_ids}) AND meta_value != ''",
			'mwm_prueba_caracteristicas'
		)
	);
	$all = array();
	foreach ( (array) $rows as $raw ) {
		if ( is_serialized( $raw ) ) {
			// Dato heredado del campo checkbox anterior
			$values = maybe_unserialize( $raw );
			foreach ( (array) $values as $val ) {
				if ( '' !== trim( $val ) ) {
					$all[] = trim( $val );
				}
			}
		} else {
			// Nuevo formato textarea: una característica por línea
			foreach ( array_filter( array_map( 'trim', explode( "\n", $raw ) ) ) as $val ) {
				$all[] = $val;
			}
		}
	}
	return array_values( array_unique( $all ) );
}

// ----------------------------------------------------------------
// AJAX — Filtrado de productos destacados (categoría prueba)
// ----------------------------------------------------------------
add_action( 'wp_ajax_mwm_filter_prueba',        'mwm_ajax_filter_prueba' );
add_action( 'wp_ajax_nopriv_mwm_filter_prueba', 'mwm_ajax_filter_prueba' );

function mwm_ajax_filter_prueba() {
	check_ajax_referer( 'mwm_prueba_filters', 'nonce' );

	// Sanitización de inputs
	$tipo_prueba      = sanitize_text_field( $_POST['tipo_prueba']      ?? '' );
	$modalidad        = sanitize_text_field( $_POST['modalidad']        ?? '' );
	$precio           = sanitize_text_field( $_POST['precio']           ?? '' );
	$tipo_muestra     = sanitize_text_field( $_POST['tipo_muestra']     ?? '' );
	$tiempo_resultado = sanitize_text_field( $_POST['tiempo_resultado'] ?? '' );
	$ordenar          = sanitize_text_field( $_POST['ordenar']          ?? '' );
	$caracteristicas  = array_filter(
		array_map( 'sanitize_text_field', (array) ( $_POST['caracteristicas'] ?? array() ) )
	);

	// ── Base de la query ──────────────────────────────────────────────────
	$query_args = array(
		'post_type'      => 'product',
		'posts_per_page' => 2,
		'post_status'    => 'publish',
		'tax_query'      => array(
			array(
				'taxonomy' => 'product_cat',
				'field'    => 'slug',
				'terms'    => 'prueba',
			),
		),
	);

	// ── Filtros de meta ───────────────────────────────────────────────────
	$meta_query = array( 'relation' => 'AND' );

	if ( $tipo_prueba ) {
		$meta_query[] = array(
			'key'     => 'mwm_prueba_tipo',
			'value'   => $tipo_prueba,
			'compare' => '=',
		);
	}

	if ( $modalidad ) {
		$meta_query[] = array(
			'key'     => 'mwm_prueba_modalidad',
			'value'   => $modalidad,
			'compare' => '=',
		);
	}

	if ( $tipo_muestra ) {
		$meta_query[] = array(
			'key'     => 'mwm_prueba_tipo_muestra',
			'value'   => $tipo_muestra,
			'compare' => '=',
		);
	}

	if ( $tiempo_resultado ) {
		$meta_query[] = array(
			'key'     => 'mwm_prueba_tiempo_resultado',
			'value'   => $tiempo_resultado,
			'compare' => '=',
		);
	}

	// Rango de precios (meta WooCommerce _price)
	if ( $precio ) {
		switch ( $precio ) {
			case 'menos_50':
				$meta_query[] = array( 'key' => '_price', 'value' => 50, 'compare' => '<', 'type' => 'NUMERIC' );
				break;
			case '50_100':
				$meta_query[] = array( 'key' => '_price', 'value' => array( 50, 100 ), 'compare' => 'BETWEEN', 'type' => 'NUMERIC' );
				break;
			case '100_200':
				$meta_query[] = array( 'key' => '_price', 'value' => array( 100, 200 ), 'compare' => 'BETWEEN', 'type' => 'NUMERIC' );
				break;
			case 'mas_200':
				$meta_query[] = array( 'key' => '_price', 'value' => 200, 'compare' => '>', 'type' => 'NUMERIC' );
				break;
		}
	}

	// Características: lógica OR (el producto tiene al menos una de las seleccionadas)
	if ( ! empty( $caracteristicas ) ) {
		$car_query = array( 'relation' => 'OR' );
		foreach ( $caracteristicas as $car ) {
			$car_query[] = array(
				'key'     => 'mwm_prueba_caracteristicas',
				'value'   => $car,
				'compare' => 'LIKE',
			);
		}
		$meta_query[] = $car_query;
	}

	if ( count( $meta_query ) > 1 ) {
		$query_args['meta_query'] = $meta_query;
	}

	// ── Ordenación ────────────────────────────────────────────────────────
	switch ( $ordenar ) {
		case 'precio_asc':
			$query_args['orderby']  = 'meta_value_num';
			$query_args['meta_key'] = '_price';
			$query_args['order']    = 'ASC';
			break;
		case 'precio_desc':
			$query_args['orderby']  = 'meta_value_num';
			$query_args['meta_key'] = '_price';
			$query_args['order']    = 'DESC';
			break;
		case 'nombre_az':
			$query_args['orderby'] = 'title';
			$query_args['order']   = 'ASC';
			break;
		case 'nombre_za':
			$query_args['orderby'] = 'title';
			$query_args['order']   = 'DESC';
			break;
		default:
			$query_args['orderby'] = 'menu_order';
			$query_args['order']   = 'ASC';
	}

	// ── Render ────────────────────────────────────────────────────────────
	$query = new WP_Query( $query_args );

	ob_start();

	if ( $query->have_posts() ) {
		while ( $query->have_posts() ) {
			$query->the_post();
			get_template_part(
				'template-parts/woocommerce/cat-prueba/card-producto',
				null,
				array( 'product_id' => get_the_ID() )
			);
		}
		wp_reset_postdata();
	} else {
		echo '<p class="vit-cat-prueba-destacados__empty">'
			. esc_html__( 'No hay productos con los filtros seleccionados.', 'mwm-author-mowomo' )
			. '</p>';
	}

	$html = ob_get_clean();

	wp_send_json_success( array( 'html' => $html ) );
}

