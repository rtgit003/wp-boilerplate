<?php
/**
 * Theme supports, menus, image sizes, translations.
 *
 * @package Boilerplate
 */

declare(strict_types=1);

namespace Boilerplate\Core;

defined( 'ABSPATH' ) || exit;

final class Setup {

	public static function register(): void {
		add_action( 'after_setup_theme', array( self::class, 'setup' ) );
		add_action( 'after_setup_theme', array( self::class, 'content_width' ), 0 );
	}

	public static function setup(): void {
		load_theme_textdomain( 'boilerplate', BOILERPLATE_DIR . '/languages' );

		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support(
			'html5',
			array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' )
		);
		add_theme_support(
			'custom-logo',
			array(
				'height'      => 80,
				'width'       => 240,
				'flex-height' => true,
				'flex-width'  => true,
			)
		);

		register_nav_menus(
			array(
				'primary' => __( 'Meniu principal', 'boilerplate' ),
				'footer'  => __( 'Meniu subsol', 'boilerplate' ),
			)
		);

		// Sizes used by boilerplate_image(); WordPress builds srcset from all of them.
		add_image_size( 'card', 640, 400, true );
		add_image_size( 'hero', 1920, 900, true );
	}

	public static function content_width(): void {
		$GLOBALS['content_width'] = 1320;
	}
}
