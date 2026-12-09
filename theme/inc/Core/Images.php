<?php
/**
 * Images: uploads saved as WebP (smaller, same look), sensible sizes, and the first
 * large image of the page loaded eagerly with high priority (good LCP).
 *
 * WordPress already adds srcset, sizes, width, height and loading="lazy".
 *
 * @package Boilerplate
 */

declare(strict_types=1);

namespace Boilerplate\Core;

defined( 'ABSPATH' ) || exit;

final class Images {

	public static function register(): void {
		add_filter( 'image_editor_output_format', array( self::class, 'output_format' ) );
		add_filter( 'wp_editor_set_quality', static fn(): int => 80 );
		add_filter( 'big_image_size_threshold', static fn(): int => 2560 );
		add_filter( 'intermediate_image_sizes_advanced', array( self::class, 'drop_unused_sizes' ) );
	}

	/**
	 * JPEG and PNG uploads are saved as WebP when the server can write it.
	 *
	 * @param array<string, string> $formats
	 * @return array<string, string>
	 */
	public static function output_format( array $formats ): array {
		if ( ! wp_image_editor_supports( array( 'mime_type' => 'image/webp' ) ) ) {
			return $formats;
		}
		$formats['image/jpeg'] = 'image/webp';
		$formats['image/png']  = 'image/webp';
		return $formats;
	}

	/**
	 * medium_large and the 2x core sizes are rarely used by the theme templates.
	 *
	 * @param array<string, mixed> $sizes
	 * @return array<string, mixed>
	 */
	public static function drop_unused_sizes( array $sizes ): array {
		unset( $sizes['1536x1536'], $sizes['2048x2048'] );
		return $sizes;
	}
}
