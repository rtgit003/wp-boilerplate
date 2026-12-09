<?php
/**
 * Section: hero. Styles: src/scss/sections/_hero.scss · JS: src/js/sections/hero.js.
 *
 * The photo is the page's main image (LCP): it loads first, with high priority.
 * - Phones get a portrait image: image_mobile if set, otherwise an automatic centre crop
 *   (size hero-mobile). Set image_mobile when the subject is not in the middle.
 * - Optional background video (video / video_small URLs) starts at the visitor's first
 *   interaction, so it never becomes the LCP (src/js/sections/hero.js).
 *
 * @package Boilerplate
 *
 * @var array{title?:string,text?:string,image?:int|array|null,image_mobile?:int|array|null,button?:array|null,video?:string,video_small?:string} $args
 */

defined( 'ABSPATH' ) || exit;

$title  = (string) ( $args['title'] ?? '' );
$text   = (string) ( $args['text'] ?? '' );
$image  = $args['image'] ?? null;
$mobile = $args['image_mobile'] ?? null;
$button = $args['button'] ?? null;
$video  = (string) ( $args['video'] ?? '' );
$small  = (string) ( $args['video_small'] ?? '' );

if ( ! $title ) {
	return;
}

$id_of = static fn( $img ): int => is_array( $img ) ? (int) ( $img['ID'] ?? $img['id'] ?? 0 ) : (int) $img;
?>
<section class="section-hero<?php echo $image ? ' section-hero--image' : ''; ?>"<?php echo $video ? ' data-module="hero"' : ''; ?>>
	<?php if ( $image ) : ?>
		<?php $mobile_srcset = (string) wp_get_attachment_image_srcset( $id_of( $mobile ) ?: $id_of( $image ), 'hero-mobile' ); ?>
		<picture>
			<?php if ( $mobile_srcset ) : ?>
				<source media="(max-width: 767px)" srcset="<?php echo esc_attr( $mobile_srcset ); ?>" sizes="100vw">
			<?php endif; ?>
			<?php echo boilerplate_image( $image, 'hero', array( 'class' => 'section-hero__image', 'alt' => '', 'sizes' => '100vw' ), true ); // phpcs:ignore WordPress.Security.EscapeOutput -- LCP image: loads first. ?>
		</picture>
	<?php endif; ?>
	<?php if ( $video ) : ?>
		<video class="section-hero__video" muted loop playsinline preload="none" aria-hidden="true" tabindex="-1"
			data-src="<?php echo esc_url( $video ); ?>"<?php echo $small ? ' data-src-small="' . esc_url( $small ) . '"' : ''; ?>></video>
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
