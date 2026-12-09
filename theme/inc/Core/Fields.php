<?php
/**
 * Secure Custom Fields (SCF): field groups are saved as JSON in acf-json/, so they live
 * in git with the theme. After a pull, sync them in Custom Fields > Field Groups.
 *
 * Also adds the options page "Setări temă" (contact data, socials, SEO defaults).
 *
 * @package Boilerplate
 */

declare(strict_types=1);

namespace Boilerplate\Core;

defined( 'ABSPATH' ) || exit;

final class Fields {

	public const OPTIONS_SLUG = 'theme-settings';

	public static function register(): void {
		add_filter( 'acf/settings/save_json', static fn(): string => BOILERPLATE_DIR . '/acf-json' );
		add_filter(
			'acf/settings/load_json',
			static function ( array $paths ): array {
				$paths[] = BOILERPLATE_DIR . '/acf-json';
				return array_unique( $paths );
			}
		);
		add_action( 'acf/init', array( self::class, 'options_page' ) );
	}

	public static function options_page(): void {
		if ( ! function_exists( 'acf_add_options_page' ) ) {
			return;
		}
		acf_add_options_page(
			array(
				'page_title' => __( 'Setări temă', 'boilerplate' ),
				'menu_title' => __( 'Setări temă', 'boilerplate' ),
				'menu_slug'  => self::OPTIONS_SLUG,
				'capability' => 'manage_options',
				'icon_url'   => 'dashicons-admin-customizer',
				'position'   => 59,
				'redirect'   => false,
			)
		);
	}
}
