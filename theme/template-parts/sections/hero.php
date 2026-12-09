<?php
/**
 * Section: hero. Styles: src/scss/sections/_hero.scss.
 *
 * @package Boilerplate
 *
 * @var array{title?:string,text?:string,image?:int|array|null,button?:array|null} $args
 */

defined( 'ABSPATH' ) || exit;

$title  = (string) ( $args['title'] ?? '' );
$text   = (string) ( $args['text'] ?? '' );
$image  = $args['image'] ?? null;
$button = $args['button'] ?? null;

if ( ! $title ) {
	return;
}
?>
<section class="section-hero<?php echo $image ? ' section-hero--image' : ''; ?>">
	<?php if ( $image ) : ?>
		<?php echo boilerplate_image( $image, 'hero', array( 'class' => 'section-hero__image', 'alt' => '', 'sizes' => '100vw' ), true ); // phpcs:ignore WordPress.Security.EscapeOutput -- LCP image: loads first. ?>
	<?php endif; ?>
	<div class="container section-hero__inner">
		<h1 class="section-hero__title"><?php echo esc_html( $title ); ?></h1>
		<?php if ( $text ) : ?>
			<p class="section-hero__text"><?php echo esc_html( $text ); ?></p>
		<?php endif; ?>
		<?php if ( ! empty( $button['url'] ) ) : ?>
			<a class="btn btn-primary btn-lg" href="<?php echo esc_url( $button['url'] ); ?>"<?php echo ! empty( $button['target'] ) ? ' target="_blank" rel="noopener"' : ''; ?>><?php echo esc_html( $button['title'] ?: __( 'Află mai mult', 'boilerplate' ) ); ?></a>
		<?php endif; ?>
	</div>
</section>
