<?php
/**
 * Loads the Vite build.
 *
 * DEV:  `npm run dev` writes the file `.vite-hot` with the dev server URL. While it exists,
 *       assets come from the dev server with hot reload.
 * PROD: assets come from dist/, with hashed names read from dist/.vite/manifest.json.
 *
 * There is one entry (src/js/main.js). It imports the SCSS and loads the JS of a section
 * only when that section is on the page, so nothing has to be enqueued per template.
 *
 * @package Boilerplate
 */

declare(strict_types=1);

namespace Boilerplate\Core;

defined( 'ABSPATH' ) || exit;

final class Assets {

	private const ENTRY = 'src/js/main.js';
	private const HANDLE = 'boilerplate-main';

	public static function register(): void {
		add_action( 'wp_enqueue_scripts', array( self::class, 'enqueue' ) );
		add_action( 'wp_head', array( self::class, 'preload_css' ), 1 );
	}

	/** URL of the Vite dev server, or '' when it is not running. */
	public static function dev_server(): string {
		$hot = BOILERPLATE_DIR . '/.vite-hot';
		if ( 'production' === wp_get_environment_type() || ! is_readable( $hot ) ) {
			return '';
		}
		return untrailingslashit( trim( (string) file_get_contents( $hot ) ) );
	}

	/** @return array<string, mixed> */
	public static function manifest(): array {
		static $manifest = null;
		if ( null === $manifest ) {
			$file     = BOILERPLATE_DIR . '/dist/.vite/manifest.json';
			$manifest = is_readable( $file ) ? (array) json_decode( (string) file_get_contents( $file ), true ) : array();
		}
		return $manifest;
	}

	public static function enqueue(): void {
		$dev = self::dev_server();

		if ( $dev ) {
			wp_enqueue_script_module( 'vite-client', $dev . '/@vite/client', array(), null );
			wp_enqueue_script_module( self::HANDLE, $dev . '/' . self::ENTRY, array(), null );
			return;
		}

		$entry = self::manifest()[ self::ENTRY ] ?? null;
		if ( ! $entry ) {
			return; // Not built yet: run `npm run build`.
		}

		foreach ( (array) ( $entry['css'] ?? array() ) as $i => $css ) {
			wp_enqueue_style( self::HANDLE . ( $i ? "-$i" : '' ), BOILERPLATE_URI . '/dist/' . $css, array(), null );
		}
		wp_enqueue_script_module( self::HANDLE, BOILERPLATE_URI . '/dist/' . $entry['file'], array(), null );
	}

	/** Lets the browser fetch the stylesheet before it parses the rest of <head>. */
	public static function preload_css(): void {
		if ( self::dev_server() ) {
			return;
		}
		foreach ( (array) ( self::manifest()[ self::ENTRY ]['css'] ?? array() ) as $css ) {
			printf( '<link rel="preload" href="%s" as="style">' . "\n", esc_url( BOILERPLATE_URI . '/dist/' . $css ) );
		}
	}

	/**
	 * URL of a static file from src/images or src/fonts (copied as-is into dist/).
	 *
	 * @param string $path Path relative to src/, e.g. 'images/logo.svg'.
	 */
	public static function url( string $path ): string {
		$path = ltrim( $path, '/' );
		if ( ! self::dev_server() && file_exists( BOILERPLATE_DIR . '/dist/' . $path ) ) {
			return BOILERPLATE_URI . '/dist/' . $path;
		}
		return BOILERPLATE_URI . '/src/' . $path;
	}
}
