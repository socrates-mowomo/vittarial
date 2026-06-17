<?php
/**
 * Productos destacados — categoría prueba.
 *
 * Filtros (AJAX): tipo de prueba, modalidad, rango de precios,
 *   características (multi), tipo de muestra, tiempo de resultado,
 *   ordenar por.
 * Buscador: redirige al buscador nativo de WordPress.
 * Grid: máx. 2 productos; se reemplaza por AJAX al cambiar filtros.
 *
 * @package mwm vittarial
 */
defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'WooCommerce' ) ) {
	return;
}

/* ── Definición de filtros ──────────────────────────────────────────────── */

$select_filters = array(
	array(
		'key'         => 'tipo_prueba',
		'label'       => __( 'Tipo de prueba', 'mwm-author-mowomo' ),
		'dynamic_key' => 'mwm_prueba_tipo',
	),
	array(
		'key'         => 'modalidad',
		'label'       => __( 'Modalidad', 'mwm-author-mowomo' ),
		'dynamic_key' => 'mwm_prueba_modalidad',
	),
	array(
		'key'     => 'precio',
		'label'   => __( 'Rango de precios', 'mwm-author-mowomo' ),
		'choices' => array(
			'menos_50'  => __( 'Menos de 50€', 'mwm-author-mowomo' ),
			'50_100'    => __( '50€ - 100€', 'mwm-author-mowomo' ),
			'100_200'   => __( '100€ - 200€', 'mwm-author-mowomo' ),
			'mas_200'   => __( 'Más de 200€', 'mwm-author-mowomo' ),
		),
	),
	array(
		'key'         => 'tipo_muestra',
		'label'       => __( 'Tipo de muestra', 'mwm-author-mowomo' ),
		'dynamic_key' => 'mwm_prueba_tipo_muestra',
	),
	array(
		'key'         => 'tiempo_resultado',
		'label'       => __( 'Tiempo de resultado', 'mwm-author-mowomo' ),
		'dynamic_key' => 'mwm_prueba_tiempo_resultado',
	),
	array(
		'key'     => 'ordenar',
		'label'   => __( 'Ordenar por', 'mwm-author-mowomo' ),
		'choices' => array(
			'precio_asc'  => __( 'Precio: menor a mayor', 'mwm-author-mowomo' ),
			'precio_desc' => __( 'Precio: mayor a menor', 'mwm-author-mowomo' ),
			'nombre_az'   => __( 'Nombre: A-Z', 'mwm-author-mowomo' ),
			'nombre_za'   => __( 'Nombre: Z-A', 'mwm-author-mowomo' ),
		),
	),
);

$caracteristicas_choices = function_exists( 'mwm_prueba_caracteristicas_options' )
	? mwm_prueba_caracteristicas_options()
	: array();

/* ── Carga inicial de productos (sin filtros) ───────────────────────────── */

$products_query = new WP_Query( array(
	'post_type'      => 'product',
	'posts_per_page' => 2,
	'post_status'    => 'publish',
	'orderby'        => 'menu_order',
	'order'          => 'ASC',
	'tax_query'      => array(
		array(
			'taxonomy' => 'product_cat',
			'field'    => 'slug',
			'terms'    => 'prueba',
		),
	),
) );
?>

<section class="vit-cat-prueba-destacados">
	<div class="vit-cat-prueba-destacados__inner">

		<h2 class="vit-cat-prueba-destacados__heading">
			<?php esc_html_e( 'Nuestros productos destacados', 'mwm-author-mowomo' ); ?>
		</h2>

		<!-- ── Barra de herramientas ── -->
		<div class="vit-cat-prueba-destacados__toolbar">

			<div class="vit-cat-prueba-destacados__filters">
				<p class="vit-cat-prueba-destacados__filters-label">
					<?php esc_html_e( 'Filtrar por:', 'mwm-author-mowomo' ); ?>
				</p>

				<div class="vit-cat-prueba-destacados__filters-list">

					<?php
					// ── Selects ──────────────────────────────────────────────
					foreach ( $select_filters as $filter ) :
						// Insertar el multiselect de características entre precio y tipo_muestra
						if ( 'tipo_muestra' === $filter['key'] ) :
					?>
					<!-- Características: selector múltiple custom -->
					<div
						class="vit-cat-prueba-destacados__filter-wrap vit-cat-prueba-destacados__filter-wrap--multi"
						data-filter="caracteristicas"
					>
						<button
							class="vit-cat-prueba-destacados__filter"
							type="button"
							aria-expanded="false"
							aria-haspopup="listbox"
						>
							<span class="vit-filter-label"><?php esc_html_e( 'Características', 'mwm-author-mowomo' ); ?></span>
							<svg width="10" height="6" viewBox="0 0 10 6" fill="none" aria-hidden="true">
								<path d="M1 1L5 5L9 1" stroke="#102E3E" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
							</svg>
						</button>
						<div class="vit-cat-prueba-destacados__filter-dropdown" role="listbox" aria-multiselectable="true" aria-label="<?php esc_attr_e( 'Características', 'mwm-author-mowomo' ); ?>" hidden>
							<?php foreach ( $caracteristicas_choices as $val ) : ?>
							<label class="vit-cat-prueba-destacados__filter-option">
								<input
									class="vit-car-check"
									type="checkbox"
									name="caracteristicas[]"
									value="<?= esc_attr( $val ); ?>"
								>
								<?= esc_html( $val ); ?>
							</label>
							<?php endforeach; ?>
						</div>
					</div>
					<?php endif; ?>

					<!-- Select nativo -->
					<div class="vit-cat-prueba-destacados__filter-wrap">
						<select
							class="vit-cat-prueba-destacados__filter"
							data-filter="<?= esc_attr( $filter['key'] ); ?>"
							aria-label="<?= esc_attr( $filter['label'] ); ?>"
						>
							<option value=""><?= esc_html( $filter['label'] ); ?></option>
							<?php if ( ! empty( $filter['dynamic_key'] ) ) :
								$options = function_exists( 'mwm_prueba_filter_options' )
									? mwm_prueba_filter_options( $filter['dynamic_key'] )
									: array();
								foreach ( $options as $val ) : ?>
							<option value="<?= esc_attr( $val ); ?>"><?= esc_html( $val ); ?></option>
								<?php endforeach;
							else :
								foreach ( $filter['choices'] as $val => $text ) : ?>
							<option value="<?= esc_attr( $val ); ?>"><?= esc_html( $text ); ?></option>
								<?php endforeach;
							endif; ?>
						</select>
					</div>

					<?php endforeach; ?>

				</div><!-- .filters-list -->
			</div><!-- .filters -->

			<!-- Buscador (redirige al buscador de WP) -->
			<form
				class="vit-cat-prueba-destacados__search"
				action="<?= esc_url( home_url( '/' ) ); ?>"
				method="get"
				role="search"
			>
				<label class="vit-cat-prueba-destacados__search-field" for="vit-destacados-search">
					<svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">
						<circle cx="6.5" cy="6.5" r="5" stroke="#102E3E" stroke-width="1.5"/>
						<path d="M10.5 10.5L14 14" stroke="#102E3E" stroke-width="1.5" stroke-linecap="round"/>
					</svg>
					<input
						type="search"
						id="vit-destacados-search"
						name="s"
						class="vit-cat-prueba-destacados__search-input"
						placeholder="<?= esc_attr__( 'Buscar tema específico', 'mwm-author-mowomo' ); ?>"
						autocomplete="off"
					>
				</label>
				<button type="submit" class="vit-cat-prueba-destacados__search-btn">
					<?php esc_html_e( 'Buscar', 'mwm-author-mowomo' ); ?>
				</button>
			</form>

		</div><!-- .toolbar -->

		<!-- ── Grid de productos (AJAX target) ── -->
		<div class="vit-cat-prueba-destacados__grid" id="vit-destacados-grid">

			<?php if ( $products_query->have_posts() ) : ?>
				<?php while ( $products_query->have_posts() ) : $products_query->the_post(); ?>
				<?php get_template_part(
					'template-parts/woocommerce/cat-prueba/card-producto',
					null,
					array( 'product_id' => get_the_ID() )
				); ?>
				<?php endwhile; wp_reset_postdata(); ?>
			<?php else : ?>
			<p class="vit-cat-prueba-destacados__empty">
				<?php esc_html_e( 'No hay productos disponibles.', 'mwm-author-mowomo' ); ?>
			</p>
			<?php endif; ?>

		</div><!-- #vit-destacados-grid -->

	</div><!-- .inner -->
</section>
