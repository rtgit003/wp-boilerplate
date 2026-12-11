<?php
/**
 * Starts every part of the theme. To switch a part off, remove its line.
 *
 * @package Boilerplate
 */

declare(strict_types=1);

namespace Boilerplate;

defined( 'ABSPATH' ) || exit;

final class Bootstrap {

	/**
	 * Classes with a static register() method, in load order.
	 *
	 * @var list<class-string>
	 */
	private const PARTS = array(
		Core\Setup::class,
		Core\Assets::class,
		Core\Fonts::class,
		Core\Cleanup::class,
		Core\Performance::class,
		Core\Images::class,
		Core\Security::class,
		Core\Fields::class,
		Seo\Meta::class,
		Seo\Schema::class,
		Seo\Sitemap::class,
		PostTypes\Registry::class,
		Forms\ContactForm7::class,
		Shop\WooCommerce::class,
		Admin\Plugins::class,
		Admin\Editor::class,
		Admin\ThemeDetails::class,
	);

	public static function run(): void {
		foreach ( self::PARTS as $part ) {
			$part::register();
		}
	}
}
