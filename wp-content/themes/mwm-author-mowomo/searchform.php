<?php
/**
 * Search form template.
 *
 * @package mwm-author-mowomo
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$search_query = get_search_query();
$term         = get_queried_object();
$term_id      = isset( $term->term_id ) ? (int) $term->term_id : 0;

$posts_page_id = (int) get_option( 'page_for_posts' );
$blog_url      = $posts_page_id > 0 ? get_permalink( $posts_page_id ) : home_url( '/' );

$all_categories = get_categories(
	array(
		'taxonomy'   => 'category',
		'hide_empty' => false,
		'orderby'    => 'name',
		'order'      => 'ASC',
	)
);

$exclude_category_slugs = array( 'uncategorized', 'sin-categoria', 'sin-categoría' );
$exclude_category_names = array( 'uncategorized', 'sin categoría', 'sin categoria' );

$all_categories = array_values(
	array_filter(
		$all_categories,
		static function ( $cat ) use ( $exclude_category_slugs, $exclude_category_names ) {
			if ( ! is_object( $cat ) || ! isset( $cat->term_id ) ) {
				return true;
			}
			$slug = isset( $cat->slug ) ? (string) $cat->slug : '';
			if ( $slug !== '' && in_array( $slug, $exclude_category_slugs, true ) ) {
				return false;
			}
			$name = isset( $cat->name ) ? mb_strtolower( wp_strip_all_tags( (string) $cat->name ), 'UTF-8' ) : '';
			if ( $name !== '' && in_array( $name, $exclude_category_names, true ) ) {
				return false;
			}
			return true;
		}
	)
);

$is_blog_home = is_home() || is_front_page();
?>

<section class="mwm-category-tools">
	<div class="mwm-max-1 mwm-category-tools__inner">
		<p class="mwm-category-search__description">
			<?php esc_html_e( 'Busca por tema, síntoma o palabra clave', 'mwm-author-mowomo' ); ?>
		</p>

		<?php if ( ! empty( $all_categories ) && is_array( $all_categories ) ) : ?>
			<nav class="mwm-category-nav" aria-label="<?php esc_attr_e( 'Categorías', 'mwm-author-mowomo' ); ?>">
				<ul class="mwm-category-nav__list">
					<li class="mwm-category-nav__item">
						<a
							class="mwm-category-nav__link<?php echo ( $is_blog_home && ! is_category() ) ? ' is-active' : ''; ?>"
							href="<?php echo esc_url( $blog_url ); ?>"
						>
							<?php esc_html_e( 'Ver todo', 'mwm-author-mowomo' ); ?>
						</a>
					</li>

					<?php foreach ( $all_categories as $cat ) : ?>
						<?php
						$cat_id    = isset( $cat->term_id ) ? (int) $cat->term_id : 0;
						$is_active = is_category() && $term_id > 0 && $cat_id === $term_id;
						?>
						<li class="mwm-category-nav__item">
							<a
								class="mwm-category-nav__link<?php echo $is_active ? ' is-active' : ''; ?>"
								href="<?php echo esc_url( get_category_link( $cat_id ) ); ?>"
							>
								<?php echo esc_html( $cat->name ); ?>
							</a>
						</li>
					<?php endforeach; ?>

					<li class="mwm-category-nav__item mwm-category-nav__item--search">
						<form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
							<div style="width: 100%; height: 100%; padding-left: 16px; padding-right: 16px; padding-top: 10px; padding-bottom: 10px; background: #EBEBEB; border-radius: 72px; justify-content: center; align-items: center; gap: 8px; display: inline-flex">
								<button type="submit" style="all: unset; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; color: var(--vit-dark)">
									<?php include get_template_directory() . '/assets/images/icons/icon-search.php'; ?>
								</button>

								<label style="flex: 1 1 auto">
									<span class="screen-reader-text"><?php esc_html_e( 'Buscar', 'mwm-author-mowomo' ); ?></span>
									<input
										type="search"
										name="s"
										value="<?php echo esc_attr( $search_query ); ?>"
										placeholder="<?php echo esc_attr_x( 'Buscar tema específico', 'placeholder', 'mwm-author-mowomo' ); ?>"
										style="width: 100%; border: 0; outline: none; background: transparent; color: var(--vit-dark); font-size: 14px; font-family: Urbanist, sans-serif; font-weight: 400; line-height: 16.80px; word-wrap: break-word; padding: 0; margin: 0"
									/>
								</label>

								<input type="hidden" name="post_type" value="post" />
							</div>
						</form>
					</li>
				</ul>
			</nav>
		<?php endif; ?>
	</div>
</section>

