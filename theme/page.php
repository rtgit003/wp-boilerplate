<?php
/**
 * Default page. Styles: src/scss/pages/_page.scss.
 *
 * @package Boilerplate
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'container page-default' ); ?>>
		<?php boilerplate_component( 'breadcrumb' ); ?>
		<h1 class="page-title"><?php the_title(); ?></h1>
		<div class="entry-content">
			<?php the_content(); ?>
		</div>
	</article>
	<?php
endwhile;

get_footer();
