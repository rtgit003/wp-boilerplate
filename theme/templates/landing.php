<?php
/**
 * Template Name: Landing
 * Editor: yes
 *
 * Full-width page without breadcrumb or title: the content is the whole page,
 * built in the block editor ("Editor: yes" keeps Gutenberg on this template).
 * Styles: src/scss/templates/_landing.scss.
 *
 * @package Boilerplate
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<div class="template-landing entry-content">
		<?php the_content(); ?>
	</div>
	<?php
endwhile;

get_footer();
