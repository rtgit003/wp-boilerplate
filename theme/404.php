<?php
/**
 * Page not found. Styles: src/scss/pages/_404.scss.
 *
 * @package Boilerplate
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<div class="container page-404">
	<h1 class="page-title"><?php esc_html_e( 'Pagina nu a fost găsită', 'boilerplate' ); ?></h1>
	<p><?php esc_html_e( 'Linkul poate fi greșit sau pagina a fost mutată.', 'boilerplate' ); ?></p>
	<?php get_search_form(); ?>
	<p class="mt-4"><a class="btn btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Înapoi acasă', 'boilerplate' ); ?></a></p>
</div>
<?php
get_footer();
