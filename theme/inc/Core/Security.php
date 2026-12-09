<?php
/**
 * Basic hardening that never gets in the way of editors: no XML-RPC, no user
 * enumeration, no WordPress version in public, safe response headers.
 *
 * @package Boilerplate
 */

declare(strict_types=1);

namespace Boilerplate\Core;

defined( 'ABSPATH' ) || exit;

final class Security {

	public static function register(): void {
		add_filter( 'xmlrpc_enabled', '__return_false' );
		add_filter( 'wp_headers', array( self::class, 'headers' ) );
		add_filter( 'the_generator', '__return_empty_string' );
		add_filter( 'login_errors', static fn(): string => __( 'Datele de autentificare nu sunt corecte.', 'boilerplate' ) );
		add_filter( 'rest_endpoints', array( self::class, 'hide_users_endpoint' ) );
		add_action( 'template_redirect', array( self::class, 'block_author_scan' ), 1 );
	}

	/**
	 * @param array<string, string> $headers
	 * @return array<string, string>
	 */
	public static function headers( array $headers ): array {
		unset( $headers['X-Pingback'] );
		return array_merge(
			$headers,
			array(
				'X-Content-Type-Options' => 'nosniff',
				'Referrer-Policy'        => 'strict-origin-when-cross-origin',
				'X-Frame-Options'        => 'SAMEORIGIN',
			)
		);
	}

	/**
	 * /wp-json/wp/v2/users lists every author login to anyone; keep it for logged-in users.
	 *
	 * @param array<string, mixed> $endpoints
	 * @return array<string, mixed>
	 */
	public static function hide_users_endpoint( array $endpoints ): array {
		if ( ! is_user_logged_in() ) {
			unset( $endpoints['/wp/v2/users'], $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
		}
		return $endpoints;
	}

	/** ?author=1 redirects to /author/admin/ and reveals the login name. */
	public static function block_author_scan(): void {
		if ( ! is_admin() && isset( $_GET['author'] ) && ! is_user_logged_in() ) { // phpcs:ignore WordPress.Security.NonceVerification
			wp_safe_redirect( home_url( '/' ), 301 );
			exit;
		}
	}
}
