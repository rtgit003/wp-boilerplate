<?php
/**
 * Short helpers for templates. Everything else lives in classes under inc/.
 *
 * @package Boilerplate
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

/**
 * URL of a file from src/images or src/fonts.
 *
 * @param string $path e.g. 'images/logo.svg'
 */
function boilerplate_asset( string $path ): string {
	return \Boilerplate\Core\Assets::url( $path );
}

/**
 * A field of a post (current one by default). Works with or without SCF active.
 *
 * @param int|false $post_id
 */
function boilerplate_field( string $name, int|false $post_id = false ): mixed {
	if ( function_exists( 'get_field' ) ) {
		return get_field( $name, $post_id );
	}
	return get_post_meta( $post_id ?: (int) get_the_ID(), $name, true );
}

/** A field from the "Setări temă" options page. */
function boilerplate_option( string $name ): mixed {
	if ( function_exists( 'get_field' ) ) {
		return get_field( $name, 'option' );
	}
	return get_option( 'options_' . $name, '' );
}

/**
 * Responsive <img> for an attachment: srcset, sizes, width/height, lazy loading.
 * Pass $priority = true for the main image at the top of the page (LCP): it loads
 * right away with fetchpriority="high" instead of lazily.
 *
 * @param int|array<string,mixed>|null $image Attachment ID or an SCF image array.
 * @param string                       $size  Registered image size.
 * @param array<string,string>         $attr  Extra attributes (class, alt, sizes…).
 */
function boilerplate_image( int|array|null $image, string $size = 'large', array $attr = array(), bool $priority = false ): string {
	$id = is_array( $image ) ? (int) ( $image['ID'] ?? $image['id'] ?? 0 ) : (int) $image;
	if ( ! $id ) {
		return '';
	}
	if ( $priority ) {
		$attr['loading']       = 'eager';
		$attr['fetchpriority'] = 'high';
		$attr['decoding']      = 'async';
	}
	return wp_get_attachment_image( $id, $size, false, $attr );
}

/**
 * Loads template-parts/sections/{name}.php with its data.
 *
 * @param array<string,mixed> $args Available in the section as $args.
 */
function boilerplate_section( string $name, array $args = array() ): void {
	get_template_part( 'template-parts/sections/' . $name, null, $args );
}

/**
 * Loads template-parts/components/{name}.php with its data.
 *
 * @param array<string,mixed> $args Available in the component as $args.
 */
function boilerplate_component( string $name, array $args = array() ): void {
	get_template_part( 'template-parts/components/' . $name, null, $args );
}
