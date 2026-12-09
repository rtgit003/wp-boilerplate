<?php
/**
 * Menu markup with Bootstrap 5 navbar classes. Submenus open with a small button next
 * to the link (src/js/components/nav.js), so no Bootstrap JS or Popper is needed.
 *
 * Use: wp_nav_menu( array( 'theme_location' => 'primary', 'walker' => new NavWalker(), ... ) )
 *
 * @package Boilerplate
 */

declare(strict_types=1);

namespace Boilerplate\Nav;

defined( 'ABSPATH' ) || exit;

final class NavWalker extends \Walker_Nav_Menu {

	/** @param \stdClass|null $args */
	public function start_lvl( &$output, $depth = 0, $args = null ): void {
		$output .= '<ul class="dropdown-menu">';
	}

	/** @param \stdClass|null $args */
	public function end_lvl( &$output, $depth = 0, $args = null ): void {
		$output .= '</ul>';
	}

	/**
	 * @param \WP_Post       $item
	 * @param \stdClass|null $args
	 */
	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ): void {
		$classes      = array_filter( (array) $item->classes );
		$has_children = in_array( 'menu-item-has-children', $classes, true );
		$is_current   = (bool) array_intersect( $classes, array( 'current-menu-item', 'current_page_item' ) );
		$in_branch    = (bool) array_intersect( $classes, array( 'current-menu-ancestor', 'current-menu-parent' ) );

		$li = array( 'menu-item', 'menu-item-' . $item->ID );
		$li[] = 0 === $depth ? 'nav-item' : '';
		$li[] = $has_children ? 'dropdown' : '';
		$li   = array_merge( $li, array_intersect( $classes, array( 'menu-item-has-children', 'current-menu-item', 'current-menu-ancestor' ) ) );

		$link_class = 0 === $depth ? 'nav-link' : 'dropdown-item';
		if ( $is_current || $in_branch ) {
			$link_class .= ' active';
		}

		$atts = array(
			'href'         => $item->url ?: '#',
			'class'        => $link_class,
			'target'       => $item->target ?: '',
			'rel'          => $item->xfn ?: ( '_blank' === $item->target ? 'noopener' : '' ),
			'title'        => $item->attr_title ?: '',
			'aria-current' => $is_current ? 'page' : '',
		);

		$attributes = '';
		foreach ( $atts as $name => $value ) {
			if ( '' !== $value ) {
				$attributes .= ' ' . $name . '="' . ( 'href' === $name ? esc_url( $value ) : esc_attr( $value ) ) . '"';
			}
		}

		$title = apply_filters( 'nav_menu_item_title', apply_filters( 'the_title', $item->title, $item->ID ), $item, $args, $depth );

		$output .= '<li class="' . esc_attr( implode( ' ', array_filter( $li ) ) ) . '">';
		$output .= '<a' . $attributes . '>' . $title . '</a>';

		if ( $has_children ) {
			$output .= sprintf(
				'<button type="button" class="submenu-toggle" aria-expanded="false" aria-label="%s"><span aria-hidden="true"></span></button>',
				/* translators: %s: menu item title */
				esc_attr( sprintf( __( 'Deschide submeniul %s', 'boilerplate' ), wp_strip_all_tags( $title ) ) )
			);
		}
	}
}
