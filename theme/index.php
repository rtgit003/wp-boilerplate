<?php
/**
 * Fallback for every listing without its own template (blog, archives).
 * Styles: src/scss/pages/_archive.scss.
 *
 * @package Boilerplate
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<div class="container page-archive">
	<?php boilerplate_component( 'breadcrumb' ); ?>

	<header class="page-header">
		<h1 class="page-title">
			<?php
			if ( is_home() && ! is_front_page() ) {
				single_post_title();
			} elseif ( is_archive() ) {
				echo wp_kses_post( get_the_archive_title() );
			} else {
				esc_html_e( 'Noutăți', 'boilerplate' );
			}
			?>
		</h1>
		<?php the_archive_description( '<div class="page-description">', '</div>' ); ?>
	</header>

	<?php if ( have_posts() ) : ?>
		<div class="row g-4">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<div class="col-sm-6 col-lg-4">
					<?php boilerplate_component( 'card', array( 'post' => get_post() ) ); ?>
				</div>
			<?php endwhile; ?>
		</div>
		<?php boilerplate_component( 'pagination' ); ?>
	<?php else : ?>
		<p><?php esc_html_e( 'Nu am găsit nimic aici.', 'boilerplate' ); ?></p>
	<?php endif; ?>
</div>
<?php
get_footer();
