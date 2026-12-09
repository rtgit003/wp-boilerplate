<?php
/**
 * Single post. Styles: src/scss/pages/_single.scss.
 *
 * @package Boilerplate
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'container page-single' ); ?>>
		<?php boilerplate_component( 'breadcrumb' ); ?>

		<header class="entry-header">
			<h1 class="page-title"><?php the_title(); ?></h1>
			<p class="entry-meta">
				<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
			</p>
		</header>

		<?php if ( has_post_thumbnail() ) : ?>
			<figure class="entry-thumbnail">
				<?php echo boilerplate_image( get_post_thumbnail_id(), 'hero', array( 'class' => 'img-fluid', 'sizes' => '(min-width: 1320px) 1296px, 100vw' ), true ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			</figure>
		<?php endif; ?>

		<div class="entry-content">
			<?php the_content(); ?>
		</div>

		<?php
		if ( comments_open() || get_comments_number() ) {
			comments_template();
		}
		?>
	</article>
	<?php
endwhile;

get_footer();
