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

	/** WebP quality for most sizes. */
	public const QUALITY = 80;

	/**
	 * WebP quality for the hero sizes (the page's LCP image). 80 = full quality, same as
	 * the rest. On a heavy page that misses 100 in PageSpeed, a dark overlay or text over
	 * the photo hides 55-65 well and roughly halves the file.
	 * Regenerate after changing it: wp media regenerate.
	 */
	public const HERO_QUALITY = 80;

	/** Sizes that get HERO_QUALITY (inc/Core/Setup.php). */
	private const HERO_SIZES = array( array( 1920, 900 ), array( 1280, 600 ), array( 960, 450 ), array( 720, 1080 ), array( 480, 720 ) );

	public static function register(): void {
		add_filter( 'image_editor_output_format', array( self::class, 'output_format' ) );
		add_filter( 'wp_editor_set_quality', array( self::class, 'quality' ), 10, 3 );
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
	 * @param array{width?:int,height?:int}|null $size Size being saved.
	 */
	public static function quality( int $quality, string $mime_type = '', $size = null ): int {
		$dims = array( (int) ( $size['width'] ?? 0 ), (int) ( $size['height'] ?? 0 ) );
		return in_array( $dims, self::HERO_SIZES, true ) ? self::HERO_QUALITY : self::QUALITY;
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
