<?php
/**
 * Pages built from fields get no Gutenberg: the home page and every page using a
 * template from templates/. Their edit screen shows only the title, the SCF fields,
 * SEO and the template picker, so editors cannot break the layout.
 *
 * A template that should keep the block editor says so in its header:
 *
 *     Template Name: Landing
 *     Editor: yes
 *
 * Switching the template in Gutenberg to a fields-only one saves the page and reloads
 * it straight into the fields screen (src/admin/editor-template.js). Switching back
 * (Page Attributes > Template, then Update) brings Gutenberg back.
 *
 * @package Boilerplate
 */

declare(strict_types=1);

namespace Boilerplate\Admin;

defined( 'ABSPATH' ) || exit;

final class Editor {

	public static function register(): void {
		add_filter( 'use_block_editor_for_post', array( self::class, 'use_block_editor' ), 20, 2 );
		add_action( 'load-post.php', array( self::class, 'remove_editor' ) );
		add_action( 'enqueue_block_editor_assets', array( self::class, 'enqueue' ) );
	}

	/**
	 * Templates in templates/ without "Editor: yes".
	 *
	 * @return list<string> e.g. array( 'templates/contact.php' )
	 */
	public static function fields_only_templates(): array {
		$templates = array();
		foreach ( (array) glob( BOILERPLATE_DIR . '/templates/*.php' ) as $file ) {
			$header = get_file_data( $file, array( 'name' => 'Template Name', 'editor' => 'Editor' ) );
			if ( $header['name'] && ! in_array( strtolower( trim( $header['editor'] ) ), array( 'yes', 'da', 'true', '1' ), true ) ) {
				$templates[] = 'templates/' . basename( $file );
			}
		}
		return $templates;
	}

	public static function is_fields_only( \WP_Post $post ): bool {
		if ( 'page' !== $post->post_type ) {
			return false;
		}
		if ( (int) get_option( 'page_on_front' ) === $post->ID && 'page' === get_option( 'show_on_front' ) ) {
			return true;
		}
		return in_array( get_page_template_slug( $post ), self::fields_only_templates(), true );
	}

	public static function use_block_editor( bool $use, \WP_Post $post ): bool {
		return self::is_fields_only( $post ) ? false : $use;
	}

	/** On the classic screen of such a page, drop the content box too. */
	public static function remove_editor(): void {
		$post = get_post( absint( $_GET['post'] ?? 0 ) ); // phpcs:ignore WordPress.Security.NonceVerification
		if ( $post instanceof \WP_Post && self::is_fields_only( $post ) ) {
			remove_post_type_support( 'page', 'editor' );
		}
	}

	public static function enqueue(): void {
		if ( 'page' !== get_current_screen()?->post_type ) {
			return;
		}
		$file = '/src/admin/editor-template.js';
		wp_enqueue_script( 'boilerplate-editor-template', BOILERPLATE_URI . $file, array( 'wp-data', 'wp-editor', 'wp-notices' ), (string) filemtime( BOILERPLATE_DIR . $file ), true );
		wp_add_inline_script(
			'boilerplate-editor-template',
			'window.boilerplateEditor = ' . wp_json_encode(
				array(
					'fieldsOnly' => self::fields_only_templates(),
					'message'    => __( 'Acest template se completează din câmpuri. Salvez pagina și o redeschid…', 'boilerplate' ),
				)
			) . ';',
			'before'
		);
	}
}
