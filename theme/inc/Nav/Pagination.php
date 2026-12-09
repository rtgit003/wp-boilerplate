<?php
/**
 * Archive pagination with Bootstrap classes. Rendered by
 * template-parts/components/pagination.php.
 *
 * @package Boilerplate
 */

declare(strict_types=1);

namespace Boilerplate\Nav;

defined( 'ABSPATH' ) || exit;

final class Pagination {

	/** @return list<array{label:string,url:string,current:bool}> Empty when there is one page. */
	public static function links( ?\WP_Query $query = null ): array {
		$query = $query ?? $GLOBALS['wp_query'];
		if ( (int) $query->max_num_pages < 2 ) {
			return array();
		}

		$links = paginate_links(
			array(
				'total'     => (int) $query->max_num_pages,
				'current'   => max( 1, (int) get_query_var( 'paged' ) ),
				'type'      => 'array',
				'mid_size'  => 1,
				'prev_text' => __( '« Înapoi', 'boilerplate' ),
				'next_text' => __( 'Înainte »', 'boilerplate' ),
			)
		);

		$items = array();
		foreach ( (array) $links as $html ) {
			$url = preg_match( '/href=["\']([^"\']+)/', $html, $m ) ? html_entity_decode( $m[1] ) : '';
			$items[] = array(
				'label'   => wp_strip_all_tags( $html ),
				'url'     => $url,
				'current' => str_contains( $html, 'current' ),
			);
		}
		return $items;
	}
}
