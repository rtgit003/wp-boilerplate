<?php
/**
 * Small speed wins: no jQuery Migrate, fewer heartbeat requests, no dns-prefetch to
 * hosts the theme never calls.
 *
 * @package Boilerplate
 */

declare(strict_types=1);

namespace Boilerplate\Core;

defined( 'ABSPATH' ) || exit;

final class Performance {

	public static function register(): void {
		add_action( 'wp_default_scripts', array( self::class, 'no_jquery_migrate' ) );
		add_filter( 'heartbeat_settings', static fn( array $s ): array => array( 'interval' => 60 ) + $s );
		add_filter( 'wp_resource_hints', array( self::class, 'resource_hints' ), 10, 2 );
	}

	public static function no_jquery_migrate( \WP_Scripts $scripts ): void {
		if ( is_admin() || empty( $scripts->registered['jquery'] ) ) {
			return;
		}
		$scripts->registered['jquery']->deps = array_diff( $scripts->registered['jquery']->deps, array( 'jquery-migrate' ) );
	}

	/**
	 * @param array<int, string|array<string,string>> $urls
	 * @return array<int, string|array<string,string>>
	 */
	public static function resource_hints( array $urls, string $type ): array {
		if ( 'dns-prefetch' !== $type ) {
			return $urls;
		}
		return array_values(
			array_filter(
				$urls,
				static fn( $url ): bool => ! is_string( $url ) || ! str_contains( $url, 's.w.org' )
			)
		);
	}
}
