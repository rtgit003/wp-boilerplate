<?php
/**
 * What the current page says about itself: title, description, image, canonical URL.
 * Meta and Schema both read from here, so the two never disagree.
 *
 * Sources, in order: the SEO fields of the post/term, then content, then the defaults
 * in "Setări temă".
 *
 * @package Boilerplate
 */

declare(strict_types=1);

namespace Boilerplate\Seo;

defined( 'ABSPATH' ) || exit;

final class Data {

	private const DESCRIPTION_LENGTH = 155;

	/** The post or term behind the current request, if any. */
	public static function object(): \WP_Post|\WP_Term|null {
		if ( is_front_page() && 'page' === get_option( 'show_on_front' ) ) {
			return get_post( (int) get_option( 'page_on_front' ) );
		}
		if ( is_home() && ! is_front_page() ) {
			return get_post( (int) get_option( 'page_for_posts' ) );
		}
		$object = get_queried_object();
		return ( $object instanceof \WP_Post || $object instanceof \WP_Term ) ? $object : null;
	}

	/** A field of the current post/term, read straight from meta (works even if SCF is off). */
	public static function field( string $name ): mixed {
		$object = self::object();
		if ( $object instanceof \WP_Post ) {
			return get_post_meta( $object->ID, $name, true );
		}
		if ( $object instanceof \WP_Term ) {
			return get_term_meta( $object->term_id, $name, true );
		}
		return '';
	}

	/** A field from the "Setări temă" options page. */
	public static function option( string $name ): mixed {
		return get_option( 'options_' . $name, '' );
	}

	public static function title(): string {
		return trim( (string) self::field( 'seo_title' ) );
	}

	public static function description(): string {
		$text   = (string) self::field( 'seo_description' );
		$object = self::object();

		if ( '' === trim( $text ) ) {
			if ( $object instanceof \WP_Post ) {
				$text = has_excerpt( $object ) ? $object->post_excerpt : $object->post_content;
			} elseif ( $object instanceof \WP_Term ) {
				$text = $object->description;
			}
		}
		// Home page and listings without a text of their own: the default from "Setări temă".
		if ( '' === trim( $text ) && ( is_front_page() || ! is_singular() ) ) {
			$text = (string) self::option( 'seo_default_description' ) ?: (string) get_bloginfo( 'description' );
		}

		$text = trim( preg_replace( '/\s+/u', ' ', wp_strip_all_tags( strip_shortcodes( $text ) ) ) );
		if ( mb_strlen( $text ) > self::DESCRIPTION_LENGTH ) {
			$text = rtrim( mb_substr( $text, 0, self::DESCRIPTION_LENGTH - 1 ), " ,.;:-" ) . '…';
		}
		return $text;
	}

	/** @return array{url:string,width:int,height:int}|null */
	public static function image(): ?array {
		$id     = (int) self::field( 'seo_image' );
		$object = self::object();

		if ( ! $id && $object instanceof \WP_Post ) {
			$id = (int) get_post_thumbnail_id( $object );
		}
		if ( ! $id ) {
			$id = (int) self::option( 'seo_default_image' );
		}
		if ( ! $id ) {
			return null;
		}
		$src = wp_get_attachment_image_src( $id, 'hero' ) ?: wp_get_attachment_image_src( $id, 'full' );
		return $src ? array( 'url' => $src[0], 'width' => (int) $src[1], 'height' => (int) $src[2] ) : null;
	}

	public static function noindex(): bool {
		return (bool) self::field( 'seo_noindex' );
	}

	/** Canonical URL, or '' where a page should not have one (search, 404). */
	public static function canonical(): string {
		if ( is_search() || is_404() ) {
			return '';
		}
		if ( is_singular() ) {
			return (string) wp_get_canonical_url();
		}
		$paged = max( 1, (int) get_query_var( 'paged' ) );
		$url   = get_pagenum_link( $paged, false );
		return (string) strtok( $url, '?' );
	}

	public static function site_name(): string {
		return (string) ( self::option( 'org_name' ) ?: get_bloginfo( 'name' ) );
	}

	/** @return list<string> Profile URLs from "Setări temă". */
	public static function social_profiles(): array {
		$urls = array();
		foreach ( array( 'facebook', 'instagram', 'linkedin', 'youtube', 'tiktok' ) as $network ) {
			$url = (string) self::option( 'social_' . $network );
			if ( $url ) {
				$urls[] = esc_url_raw( $url );
			}
		}
		return $urls;
	}
}
