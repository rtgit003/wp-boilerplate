<?php
/**
 * Section: services grid. Styles: src/scss/sections/_services.scss.
 *
 * @package Boilerplate
 *
 * @var array{title?:string,items?:list<array{title?:string,text?:string,image?:int,link?:array}>} $args
 */

defined( 'ABSPATH' ) || exit;

$title = (string) ( $args['title'] ?? '' );
$items = (array) ( $args['items'] ?? array() );

if ( ! $items ) {
	return;
}
?>
<section class="section-services">
	<div class="container">
		<?php if ( $title ) : ?>
			<h2 class="section-title"><?php echo esc_html( $title ); ?></h2>
		<?php endif; ?>
		<div class="row g-4">
			<?php foreach ( $items as $item ) : ?>
				<div class="col-md-6 col-lg-4">
					<?php
					boilerplate_component(
						'card',
						array(
							'title' => $item['title'] ?? '',
							'text'  => $item['text'] ?? '',
							'image' => $item['image'] ?? null,
							'url'   => $item['link']['url'] ?? '',
						)
					);
					?>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
