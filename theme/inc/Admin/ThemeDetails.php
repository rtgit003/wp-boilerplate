<?php
/**
 * Appearance > Themes > theme details: the author link of themes built on Temelie opens
 * in a new tab, so clicking it does not leave the admin.
 *
 * @package Boilerplate
 */

declare(strict_types=1);

namespace Boilerplate\Admin;

defined( 'ABSPATH' ) || exit;

final class ThemeDetails {

	public static function register(): void {
		add_filter( 'wp_prepare_themes_for_js', array( self::class, 'author_link_new_tab' ) );
	}

	/**
	 * @param array<string, array<string, mixed>> $themes
	 * @return array<string, array<string, mixed>>
	 */
	public static function author_link_new_tab( array $themes ): array {
		foreach ( $themes as &$theme ) {
			// Themes built on Temelie, recognised by their author (this code runs while one is active).
			if ( 'Sergiu Pascaru' === wp_strip_all_tags( (string) ( $theme['author'] ?? '' ) ) && isset( $theme['authorAndUri'] ) ) {
				$theme['authorAndUri'] = str_replace( '<a href=', '<a target="_blank" rel="noopener" href=', (string) $theme['authorAndUri'] );
			}
		}
		unset( $theme );
		return $themes;
	}
}
