<?php
/**
 * Component: pagination. Data: inc/Nav/Pagination.php.
 * Styles: src/scss/components/_pagination.scss.
 *
 * @package Boilerplate
 *
 * @var array{query?:WP_Query} $args
 */

defined( 'ABSPATH' ) || exit;

$links = \Boilerplate\Nav\Pagination::links( $args['query'] ?? null );
if ( ! $links ) {
	return;
}
?>
<nav class="pagination-nav" aria-label="<?php esc_attr_e( 'Paginare', 'boilerplate' ); ?>">
	<ul class="pagination justify-content-center">
		<?php foreach ( $links as $link ) : ?>
			<?php if ( $link['current'] ) : ?>
				<li class="page-item active"><span class="page-link" aria-current="page"><?php echo esc_html( $link['label'] ); ?></span></li>
			<?php elseif ( $link['url'] ) : ?>
				<li class="page-item"><a class="page-link" href="<?php echo esc_url( $link['url'] ); ?>"><?php echo esc_html( $link['label'] ); ?></a></li>
			<?php else : ?>
				<li class="page-item disabled"><span class="page-link"><?php echo esc_html( $link['label'] ); ?></span></li>
			<?php endif; ?>
		<?php endforeach; ?>
	</ul>
</nav>
