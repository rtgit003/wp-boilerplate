<?php
/**
 * Custom post types and taxonomies. One class per post type in this folder, listed in
 * TYPES. Each class has a static register() that hooks into 'init'.
 *
 * Example inc/PostTypes/Project.php:
 *
 *     final class Project {
 *         public static function register(): void {
 *             add_action( 'init', static fn() => register_post_type( 'project', array(
 *                 'label'        => __( 'Proiecte', 'boilerplate' ),
 *                 'public'       => true,
 *                 'has_archive'  => true,
 *                 'show_in_rest' => true,
 *                 'menu_icon'    => 'dashicons-portfolio',
 *                 'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
 *                 'rewrite'      => array( 'slug' => 'proiecte' ),
 *             ) ) );
 *         }
 *     }
 *
 * Then: single-project.php, archive-project.php, src/scss/pages/_single-project.scss.
 *
 * @package Boilerplate
 */

declare(strict_types=1);

namespace Boilerplate\PostTypes;

defined( 'ABSPATH' ) || exit;

final class Registry {

	/** @var list<class-string> */
	private const TYPES = array();

	public static function register(): void {
		foreach ( self::TYPES as $type ) {
			$type::register();
		}
	}
}
