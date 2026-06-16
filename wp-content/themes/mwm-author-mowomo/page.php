<?php get_header(); ?>

<main id="main" class="site-main mwm-page">
	<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
		<div id="page-<?php the_ID(); ?>" <?php post_class(); ?>>
			<div class="entry-content">
				<?php the_content(); ?>
			</div>
		</div>
	<?php endwhile; endif; ?>
</main>

<?php get_footer(); ?>
