<?php
/**
 * WooCommerce pages (shop, product categories, single product) inside the theme layout.
 * Used only when WooCommerce is active (inc/Shop/WooCommerce.php).
 * Styles: src/scss/pages/_woocommerce.scss.
 *
 * @package Boilerplate
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<div class="container page-woocommerce">
	<?php boilerplate_component( 'breadcrumb' ); ?>
	<?php woocommerce_content(); ?>
</div>
<?php
get_footer();
