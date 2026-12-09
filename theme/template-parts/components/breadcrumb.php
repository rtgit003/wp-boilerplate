<?php
/**
 * Component: breadcrumb. Data: inc/Nav/Breadcrumb.php (also used for JSON-LD).
 * Styles: src/scss/components/_breadcrumb.scss.
 *
 * @package Boilerplate
 */

defined( 'ABSPATH' ) || exit;

$items = \Boilerplate\Nav\Breadcrumb::items();
if ( count( $items ) < 2 ) {
	return;
}
?>
<nav class="breadcrumb-nav" aria-label="<?php esc_attr_e( 'Fir de navigare', 'boilerplate' ); ?>">
	<ol class="breadcrumb">
		<?php foreach ( $items as $item ) : ?>
			<?php if ( $item['url'] ) : ?>
				<li class="breadcrumb-item"><a href="<?php echo esc_url( $item['url'] ); ?>"><?php echo esc_html( $item['label'] ); ?></a></li>
			<?php else : ?>
				<li class="breadcrumb-item active" aria-current="page"><?php echo esc_html( $item['label'] ); ?></li>
			<?php endif; ?>
		<?php endforeach; ?>
	</ol>
</nav>
