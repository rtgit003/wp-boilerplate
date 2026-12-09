<?php
/**
 * Uses the sitemap built into WordPress (/wp-sitemap.xml, already listed in robots.txt).
 * Leaves out author pages and every post or page marked "noindex" in its SEO fields.
 *
 * @package Boilerplate
 */

declare(strict_types=1);

namespace Boilerplate\Seo;

defined( 'ABSPATH' ) || exit;

final class Sitemap {

	public static function register(): void {
		add_filter(
			'wp_sitemaps_add_provider',
			static fn( $provider, string $name ) => 'users' === $name ? false : $provider,
			10,
			2
		);
		add_filter( 'wp_sitemaps_posts_query_args', array( self::class, 'skip_noindex' ) );
	}

	/**
	 * @param array<string, mixed> $args
	 * @return array<string, mixed>
	 */
	public static function skip_noindex( array $args ): array {
		$args['meta_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery
			'relation' => 'OR',
			array( 'key' => 'seo_noindex', 'compare' => 'NOT EXISTS' ),
			array( 'key' => 'seo_noindex', 'value' => '1', 'compare' => '!=' ),
		);
		return $args;
	}
}
