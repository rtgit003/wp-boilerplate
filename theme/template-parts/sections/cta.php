<?php
/**
 * Section: call to action. Styles: src/scss/sections/_cta.scss.
 *
 * @package Boilerplate
 *
 * @var array{title?:string,text?:string,button?:array|null} $args
 */

defined( 'ABSPATH' ) || exit;

$title  = (string) ( $args['title'] ?? '' );
$text   = (string) ( $args['text'] ?? '' );
$button = $args['button'] ?? null;

if ( ! $title ) {
	return;
}
?>
<section class="section-cta">
	<div class="container section-cta__inner">
		<div>
			<h2 class="section-cta__title"><?php echo esc_html( $title ); ?></h2>
			<?php if ( $text ) : ?>
				<p class="section-cta__text"><?php echo esc_html( $text ); ?></p>
			<?php endif; ?>
		</div>
		<?php if ( ! empty( $button['url'] ) ) : ?>
			<a class="btn btn-light btn-lg" href="<?php echo esc_url( $button['url'] ); ?>"><?php echo esc_html( $button['title'] ?: __( 'Contactează-ne', 'boilerplate' ) ); ?></a>
		<?php endif; ?>
	</div>
</section>
