<?php
/**
 * Component: card. Pass either 'post' (a WP_Post) or title/text/image/url.
 * Styles: src/scss/components/_card.scss.
 *
 * @package Boilerplate
 *
 * @var array{post?:WP_Post,title?:string,text?:string,image?:int|null,url?:string} $args
 */

defined( 'ABSPATH' ) || exit;

$post_obj = $args['post'] ?? null;

if ( $post_obj instanceof WP_Post ) {
	$title = get_the_title( $post_obj );
	$text  = wp_trim_words( get_the_excerpt( $post_obj ), 20 );
	$image = get_post_thumbnail_id( $post_obj );
	$url   = get_permalink( $post_obj );
} else {
	$title = (string) ( $args['title'] ?? '' );
	$text  = (string) ( $args['text'] ?? '' );
	$image = $args['image'] ?? null;
	$url   = (string) ( $args['url'] ?? '' );
}
?>
<article class="card h-100">
	<?php if ( $image ) : ?>
		<?php echo boilerplate_image( $image, 'card', array( 'class' => 'card-img-top', 'alt' => '', 'sizes' => '(min-width: 992px) 416px, (min-width: 768px) 50vw, 100vw' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
	<?php endif; ?>
	<div class="card-body">
		<h3 class="card-title h5">
			<?php if ( $url ) : ?>
				<a class="stretched-link" href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $title ); ?></a>
			<?php else : ?>
				<?php echo esc_html( $title ); ?>
			<?php endif; ?>
		</h3>
		<?php if ( $text ) : ?>
			<p class="card-text"><?php echo esc_html( $text ); ?></p>
		<?php endif; ?>
	</div>
</article>
