<?php
/**
 * <title>, meta description, canonical, robots, Open Graph and Twitter cards.
 * Replaces Yoast / Rank Math: the values come from the "SEO" field group on each
 * post, page and term (acf-json/group_seo.json).
 *
 * @package Boilerplate
 */

declare(strict_types=1);

namespace Boilerplate\Seo;

defined( 'ABSPATH' ) || exit;

final class Meta {

	public static function register(): void {
		add_filter( 'pre_get_document_title', array( self::class, 'title' ) );
		add_filter( 'document_title_separator', static fn(): string => '–' );
		add_filter( 'wp_robots', array( self::class, 'robots' ) );
		remove_action( 'wp_head', 'rel_canonical' );
		add_action( 'wp_head', array( self::class, 'output' ), 3 );
	}

	/** A custom SEO title replaces the whole <title>, site name included. */
	public static function title( string $title ): string {
		return Data::title() ?: $title;
	}

	/**
	 * @param array<string, bool|string> $robots
	 * @return array<string, bool|string>
	 */
	public static function robots( array $robots ): array {
		if ( Data::noindex() ) {
			$robots['noindex'] = true;
			$robots['follow']  = true;
		}
		return $robots;
	}

	public static function output(): void {
		$tags = array();

		$description = Data::description();
		$canonical   = Data::canonical();
		$image       = Data::image();
		$title       = Data::title() ?: wp_get_document_title();
		$object      = Data::object();
		$is_article  = is_singular( 'post' );

		if ( $description ) {
			$tags[] = array( 'name', 'description', $description );
		}
		if ( $canonical ) {
			printf( '<link rel="canonical" href="%s">' . "\n", esc_url( $canonical ) );
		}

		$tags[] = array( 'property', 'og:locale', get_locale() );
		$tags[] = array( 'property', 'og:type', $is_article ? 'article' : 'website' );
		$tags[] = array( 'property', 'og:site_name', Data::site_name() );
		$tags[] = array( 'property', 'og:title', $title );
		if ( $description ) {
			$tags[] = array( 'property', 'og:description', $description );
		}
		if ( $canonical ) {
			$tags[] = array( 'property', 'og:url', $canonical );
		}
		if ( $image ) {
			$tags[] = array( 'property', 'og:image', $image['url'] );
			$tags[] = array( 'property', 'og:image:width', (string) $image['width'] );
			$tags[] = array( 'property', 'og:image:height', (string) $image['height'] );
		}
		if ( $is_article && $object instanceof \WP_Post ) {
			$tags[] = array( 'property', 'article:published_time', get_post_time( 'c', true, $object ) );
			$tags[] = array( 'property', 'article:modified_time', get_post_modified_time( 'c', true, $object ) );
		}
		$tags[] = array( 'name', 'twitter:card', $image ? 'summary_large_image' : 'summary' );

		foreach ( $tags as [ $attr, $key, $value ] ) {
			printf( '<meta %s="%s" content="%s">' . "\n", $attr, esc_attr( $key ), esc_attr( (string) $value ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- $attr is a fixed literal.
		}
	}
}
