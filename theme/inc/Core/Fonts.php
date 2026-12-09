<?php
/**
 * Self-hosted fonts: @font-face inline in <head> plus preload for the fonts used above
 * the fold. Nothing is loaded from Google Fonts.
 *
 * To add a font: put the .woff2 files in src/fonts/ and list them in FONTS. Then set
 * $font-family-base in src/scss/settings/_variables.scss. Empty list = system fonts.
 *
 * @package Boilerplate
 */

declare(strict_types=1);

namespace Boilerplate\Core;

defined( 'ABSPATH' ) || exit;

final class Fonts {

	/**
	 * Example:
	 * array( 'family' => 'Inter', 'file' => 'inter-400.woff2', 'weight' => '400', 'style' => 'normal', 'preload' => true ),
	 *
	 * @var list<array{family:string,file:string,weight:string,style:string,preload:bool}>
	 */
	private const FONTS = array();

	public static function register(): void {
		add_action( 'wp_head', array( self::class, 'output' ), 2 );
	}

	public static function output(): void {
		if ( ! self::FONTS ) {
			return;
		}
		$css = '';
		foreach ( self::FONTS as $font ) {
			$url = Assets::url( 'fonts/' . $font['file'] );
			if ( $font['preload'] ) {
				printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( $url ) );
			}
			$css .= sprintf(
				'@font-face{font-family:"%s";src:url("%s") format("woff2");font-weight:%s;font-style:%s;font-display:swap}',
				esc_attr( $font['family'] ),
				esc_url( $url ),
				esc_attr( $font['weight'] ),
				esc_attr( $font['style'] )
			);
		}
		echo '<style id="boilerplate-fonts">' . $css . "</style>\n"; // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts.
	}
}
