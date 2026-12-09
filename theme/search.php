<?php
/**
 * Search results. Styles: src/scss/pages/_search.scss.
 *
 * @package Boilerplate
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<div class="container page-search">
	<?php boilerplate_component( 'breadcrumb' ); ?>
	<h1 class="page-title">
		<?php
		/* translators: %s: search query */
		printf( esc_html__( 'Rezultate pentru „%s"', 'boilerplate' ), '<span>' . esc_html( get_search_query() ) . '</span>' );
		?>
	</h1>
	<?php get_search_form(); ?>

	<?php if ( have_posts() ) : ?>
		<ul class="search-results list-unstyled">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<li class="search-results__item">
					<h2 class="h5"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
					<p class="mb-0"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 30 ) ); ?></p>
				</li>
			<?php endwhile; ?>
		</ul>
		<?php boilerplate_component( 'pagination' ); ?>
	<?php else : ?>
		<p><?php esc_html_e( 'Nu am găsit nimic. Încearcă alte cuvinte.', 'boilerplate' ); ?></p>
	<?php endif; ?>
</div>
<?php
get_footer();
