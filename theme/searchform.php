<?php
/**
 * Search form.
 *
 * @package Boilerplate
 */

defined( 'ABSPATH' ) || exit;

$field_id = wp_unique_id( 'search-' );
?>
<form role="search" method="get" class="search-form d-flex gap-2" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="visually-hidden" for="<?php echo esc_attr( $field_id ); ?>"><?php esc_html_e( 'Caută', 'boilerplate' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $field_id ); ?>" class="form-control" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Caută pe site…', 'boilerplate' ); ?>">
	<button type="submit" class="btn btn-primary"><?php esc_html_e( 'Caută', 'boilerplate' ); ?></button>
</form>
