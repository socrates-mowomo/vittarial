<?php
/**
 * Plugin Name: mwm Blocks
 * Description: Bloques Gutenberg dinámicos para el proyecto mwm.
 * Version:     1.0.0
 * Author:      mowomo
 * Text Domain: mwm-blocks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MWM_BLOCKS_PATH', plugin_dir_path( __FILE__ ) );
define( 'MWM_BLOCKS_URL',  plugin_dir_url( __FILE__ ) );

// ----------------------------------------------------------------
// 1. Categoría de bloques
// ----------------------------------------------------------------
add_filter( 'block_categories_all', function( $categories ) {
	return array_merge(
		array(
			array(
				'slug'  => 'mwm',
				'title' => 'Vittarial Home',
				'icon'  => null,
			),
			array(
				'slug'  => 'vittarial-categorias',
				'title' => 'Vittarial - Categorías',
				'icon'  => null,
			),
			array(
				'slug'  => 'vittarial-contacto',
				'title' => 'Vittarial Contacto',
				'icon'  => null,
			),
			array(
				'slug'  => 'vittarial-quienes-somos',
				'title' => 'Vittarial Quiénes somos',
				'icon'  => null,
			),
			array(
				'slug'  => 'vittarial-blog',
				'title' => 'Vittarial - Blog',
				'icon'  => null,
			),
			array(
				'slug'  => 'vittarial-comunidad',
				'title' => 'Vittarial - Comunidad',
				'icon'  => null,
			),
		),
		$categories
	);
} );

// ----------------------------------------------------------------
// 2. Render callbacks — añadir entrada por cada bloque nuevo
// ----------------------------------------------------------------
$render_callbacks = array(
	'mwm/hero'            => 'mwm_render_hero',
	'mwm/breadcrumbs'     => 'mwm_render_breadcrumbs',
	'mwm/propuesta-valor' => 'mwm_render_propuesta_valor',
	'mwm/logros'          => 'mwm_render_logros',
	'mwm/tests'           => 'mwm_render_tests',
	'mwm/confianza'       => 'mwm_render_confianza',
	'mwm/proceso'         => 'mwm_render_proceso',
	'mwm/trabajamos-contigo' => 'mwm_render_trabajamos_contigo',
	'mwm/testimonio'      => 'mwm_render_testimonio',
	'mwm/plan-estrella'   => 'mwm_render_plan_estrella',
	'mwm/servicios'        => 'mwm_render_servicios',
	'mwm/refuerzo-suero'   => 'mwm_render_refuerzo_suero',
	'mwm/comunidad'        => 'mwm_render_comunidad',
	'mwm/faq'              => 'mwm_render_faq',
	'mwm/prefooter'        => 'mwm_render_prefooter',
	'mwm/cta-2'            => 'mwm_render_cta_2',
	'mwm/informacion-comunidad-cta' => 'mwm_render_informacion_comunidad_cta',
	'mwm/contacto-cf7'     => 'mwm_render_contacto_cf7',
	'mwm/te-atendemos'          => 'mwm_render_te_atendemos',
	'mwm/hero-informacion'      => 'mwm_render_hero_informacion',
	'mwm/nuestra-mision'        => 'mwm_render_nuestra_mision',
	'mwm/equipo'                => 'mwm_render_equipo',
	'mwm/origen'                => 'mwm_render_origen',
	'mwm/servicios-destacados'  => 'mwm_render_servicios_destacados',
	'mwm/faq-qs'                => 'mwm_render_faq_qs',
	'mwm/faqs-categorias'        => 'mwm_render_faqs_categorias',
	'mwm/indicaciones-beneficios' => 'mwm_render_indicaciones_beneficios',
	'mwm/imagen-texto'          => 'mwm_render_imagen_texto',
	'mwm/ayudanos-a-mejorar'    => 'mwm_render_ayudanos_a_mejorar',
	'mwm/hero-blog'             => 'mwm_render_hero_blog',
	'mwm/categorias-blog'       => 'mwm_render_categorias_blog',
	'mwm/comunidad-director'    => 'mwm_render_comunidad_director',
	'mwm/comunidad-propuesta'      => 'mwm_render_comunidad_propuesta',
	'mwm/comunidad-plan-mensual'      => 'mwm_render_comunidad_plan_mensual',
	'mwm/refuerzo-sueroterapias'      => 'mwm_render_refuerzo_sueroterapias',
	'mwm/post-featured'               => 'mwm_render_post_featured',
	'mwm/beneficios-categorias'       => 'mwm_render_beneficios_categorias',
	'mwm/hero-comunidad'              => 'mwm_render_hero_comunidad',
	'mwm/cards-comunidad'             => 'mwm_render_cards_comunidad',
	'mwm/planes'                      => 'mwm_render_planes',
);

// ----------------------------------------------------------------
// 3. Registro de bloques
// ----------------------------------------------------------------
$block_folders = array(
	'mwm-hero',
	'mwm-breadcrumbs',
	'mwm-propuesta-valor',
	'mwm-logros',
	'mwm-tests',
	'mwm-confianza',
	'mwm-proceso',
	'mwm-trabajamos-contigo',
	'mwm-testimonio',
	'mwm-plan-estrella',
	'mwm-servicios',
	'mwm-refuerzo-suero',
	'mwm-comunidad',
	'mwm-faq',
	'mwm-prefooter',
	'mwm-cta-2',
	'mwm-informacion-comunidad-cta',
	'mwm-contacto-cf7',
	'mwm-te-atendemos',
	'mwm-hero-informacion',
	'mwm-nuestra-mision',
	'mwm-equipo',
	'mwm-origen',
	'mwm-servicios-destacados',
	'mwm-faq-qs',
	'mwm-faqs-categorias',
	'mwm-indicaciones-beneficios',
	'mwm-imagen-texto',
	'mwm-ayudanos-a-mejorar',
	'mwm-hero-blog',
	'mwm-categorias-blog',
	'mwm-comunidad-director',
	'mwm-comunidad-propuesta',
	'mwm-comunidad-plan-mensual',
	'mwm-refuerzo-sueroterapias',
	'mwm-post-featured',
	'mwm-beneficios-categorias',
	'mwm-hero-comunidad',
	'mwm-cards-comunidad',
	'mwm-planes',
);

require_once MWM_BLOCKS_PATH . 'includes/render-mwm.php';

add_action( 'init', function() use ( $block_folders, $render_callbacks ) {
	foreach ( $block_folders as $folder ) {
		$block_json = MWM_BLOCKS_PATH . 'blocks/' . $folder . '/block.json';
		if ( ! file_exists( $block_json ) ) {
			continue;
		}
		$args = array();
		$block_data = json_decode( file_get_contents( $block_json ), true );
		if ( isset( $block_data['name'] ) && isset( $render_callbacks[ $block_data['name'] ] ) ) {
			$args['render_callback'] = $render_callbacks[ $block_data['name'] ];
		}
		register_block_type( dirname( $block_json ), $args );
	}
} );

add_filter( 'register_block_type_args', function( $args, $block_type ) {
	if ( ! isset( $block_type ) || strpos( (string) $block_type, 'mwm/' ) !== 0 ) {
		return $args;
	}

	if ( ! isset( $args['attributes'] ) || ! is_array( $args['attributes'] ) ) {
		$args['attributes'] = array();
	}

	if ( ! isset( $args['attributes']['titleHighlight'] ) ) {
		$args['attributes']['titleHighlight'] = array(
			'type'    => 'string',
			'default' => '',
		);
	}

	return $args;
}, 10, 2 );

add_filter( 'render_block', function( $block_content, $block ) {
	$block_name = isset( $block['blockName'] ) ? (string) $block['blockName'] : '';
	if ( '' === $block_content || strpos( $block_name, 'mwm/' ) !== 0 || 'mwm/cards-comunidad' === $block_name ) {
		return $block_content;
	}

	$attrs = isset( $block['attrs'] ) && is_array( $block['attrs'] ) ? $block['attrs'] : array();
	$title_highlight = isset( $attrs['titleHighlight'] ) ? trim( wp_strip_all_tags( (string) $attrs['titleHighlight'] ) ) : '';
	if ( '' === $title_highlight || false !== strpos( $block_content, 'mwm-title-highlight' ) ) {
		return $block_content;
	}

	$highlight_html = ' <span class="mwm-title-highlight mwm-text-emphasis">' . esc_html( $title_highlight ) . '</span>';

	return preg_replace_callback(
		'/(<h[1-6]\b[^>]*>)(.*?)(<\/h[1-6]>)/is',
		function( $matches ) use ( $highlight_html ) {
			return $matches[1] . $matches[2] . $highlight_html . $matches[3];
		},
		$block_content,
		1
	);
}, 10, 2 );

// ----------------------------------------------------------------
// 4. Assets del editor
// ----------------------------------------------------------------
add_action( 'enqueue_block_editor_assets', function() {
	wp_enqueue_script(
		'mwm-blocks-extend-blocks',
		MWM_BLOCKS_URL . 'assets/js/extend-blocks.js',
		array( 'wp-blocks', 'wp-hooks', 'wp-compose', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-rich-text' ),
		filemtime( MWM_BLOCKS_PATH . 'assets/js/extend-blocks.js' ),
		true
	);

	wp_enqueue_script(
		'mwm-blocks-editor',
		MWM_BLOCKS_URL . 'assets/js/editor.js',
		array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-data', 'wp-api-fetch', 'wp-server-side-render', 'mwm-blocks-extend-blocks' ),
		filemtime( MWM_BLOCKS_PATH . 'assets/js/editor.js' ),
		true
	);

	// Datos para el editor (p. ej. URLs de assets del plugin).
	wp_localize_script(
		'mwm-blocks-editor',
		'MWM_BLOCKS',
		array(
			'iconUrl' => MWM_BLOCKS_URL . 'assets/img/Icon-mwm-block.png',
		)
	);

} );

// ----------------------------------------------------------------
// 5. Assets frontend (animación acordeón FAQ)
// ----------------------------------------------------------------
add_action( 'wp_enqueue_scripts', function() {
	wp_enqueue_script(
		'mwm-faq-accordion',
		MWM_BLOCKS_URL . 'assets/js/faq-accordion.js',
		array(),
		filemtime( MWM_BLOCKS_PATH . 'assets/js/faq-accordion.js' ),
		true
	);
}, 20 );
