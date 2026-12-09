<?php
/**
 * The breadcrumb trail of the current page, as data. Rendered by
 * template-parts/components/breadcrumb.php and reused by the JSON-LD schema.
 *
 * @package Boilerplate
 */

declare(strict_types=1);

namespace Boilerplate\Nav;

defined( 'ABSPATH' ) || exit;

final class Breadcrumb {

	/** @return list<array{label:string,url:string}> The last item has url '' (current page). */
	public static function items(): array {
		static $cache = null;
		if ( null !== $cache ) {
			return $cache;
		}

		$items = array( self::item( __( 'Acasă', 'boilerplate' ), home_url( '/' ) ) );

		if ( is_front_page() ) {
			return $cache = array();
		}

		if ( is_home() ) {
			$items[] = self::item( get_the_title( (int) get_option( 'page_for_posts' ) ) ?: __( 'Blog', 'boilerplate' ) );
		} elseif ( is_singular() ) {
			$post = get_queried_object();
			if ( $post instanceof \WP_Post ) {
				$items = array_merge( $items, self::post_parents( $post ) );
				$items[] = self::item( get_the_title( $post ) );
			}
		} elseif ( is_category() || is_tag() || is_tax() ) {
			$term = get_queried_object();
			if ( $term instanceof \WP_Term ) {
				foreach ( array_reverse( get_ancestors( $term->term_id, $term->taxonomy, 'taxonomy' ) ) as $parent_id ) {
					$parent = get_term( $parent_id, $term->taxonomy );
					if ( $parent instanceof \WP_Term ) {
						$items[] = self::item( $parent->name, (string) get_term_link( $parent ) );
					}
				}
				$items[] = self::item( $term->name );
			}
		} elseif ( is_post_type_archive() ) {
			$items[] = self::item( post_type_archive_title( '', false ) );
		} elseif ( is_search() ) {
			/* translators: %s: search query */
			$items[] = self::item( sprintf( __( 'Rezultate pentru „%s"', 'boilerplate' ), get_search_query() ) );
		} elseif ( is_404() ) {
			$items[] = self::item( __( 'Pagina nu a fost găsită', 'boilerplate' ) );
		} elseif ( is_archive() ) {
			$items[] = self::item( wp_strip_all_tags( get_the_archive_title() ) );
		}

		return $cache = $items;
	}

	/** @return list<array{label:string,url:string}> */
	private static function post_parents( \WP_Post $post ): array {
		$items = array();

		if ( 'page' === $post->post_type ) {
			foreach ( array_reverse( get_post_ancestors( $post ) ) as $parent_id ) {
				$items[] = self::item( get_the_title( $parent_id ), (string) get_permalink( $parent_id ) );
			}
			return $items;
		}

		if ( 'post' === $post->post_type ) {
			$blog = (int) get_option( 'page_for_posts' );
			if ( $blog ) {
				$items[] = self::item( get_the_title( $blog ), (string) get_permalink( $blog ) );
			}
			$categories = get_the_category( $post->ID );
			if ( $categories ) {
				$items[] = self::item( $categories[0]->name, (string) get_category_link( $categories[0] ) );
			}
			return $items;
		}

		$type = get_post_type_object( $post->post_type );
		if ( $type && $type->has_archive ) {
			$items[] = self::item( $type->labels->name, (string) get_post_type_archive_link( $post->post_type ) );
		}
		return $items;
	}

	/** @return array{label:string,url:string} */
	private static function item( string $label, string $url = '' ): array {
		return array( 'label' => wp_strip_all_tags( $label ), 'url' => $url );
	}
}
