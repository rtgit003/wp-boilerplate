<?php
/**
 * Removes what WordPress prints by default and the theme does not use: emoji, embeds,
 * generator tags, block styles on pages without blocks, global styles.
 *
 * @package Boilerplate
 */

declare(strict_types=1);

namespace Boilerplate\Core;

defined( 'ABSPATH' ) || exit;

final class Cleanup {

	public static function register(): void {
		// <head> links nobody reads.
		remove_action( 'wp_head', 'wp_generator' );
		remove_action( 'wp_head', 'rsd_link' );
		remove_action( 'wp_head', 'wlwmanifest_link' );
		remove_action( 'wp_head', 'wp_shortlink_wp_head' );
		remove_action( 'wp_head', 'adjacent_posts_rel_link_wp_head' );
		remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
		remove_action( 'wp_head', 'rest_output_link_wp_head' );
		remove_action( 'template_redirect', 'rest_output_link_header', 11 );
		remove_action( 'template_redirect', 'wp_shortlink_header', 11 );

		// Emoji: script + styles on every page.
		remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
		remove_action( 'wp_print_styles', 'print_emoji_styles' );
		remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
		remove_action( 'admin_print_styles', 'print_emoji_styles' );
		remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
		remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
		remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
		add_filter( 'emoji_svg_url', '__return_false' );

		// Embeds of this site in other sites.
		remove_action( 'wp_head', 'wp_oembed_add_host_js' );
		add_action( 'wp_footer', static fn() => wp_dequeue_script( 'wp-embed' ) );

		add_action( 'template_redirect', array( self::class, 'skip_global_styles' ) );
		add_action( 'wp_enqueue_scripts', array( self::class, 'dequeue_block_styles' ), 100 );
		add_filter( 'should_load_separate_core_block_assets', '__return_true' );
	}

	/** True when the current page shows editor blocks, which need WordPress's block CSS. */
	private static function page_has_blocks(): bool {
		$post = get_queried_object();
		return is_singular() && $post instanceof \WP_Post && has_blocks( $post );
	}

	/**
	 * Global styles (~8 KB inline: theme.json colors, presets) only matter for block
	 * content. WordPress adds them in <head> and again in the footer.
	 */
	public static function skip_global_styles(): void {
		if ( self::page_has_blocks() ) {
			return;
		}
		remove_action( 'wp_enqueue_scripts', 'wp_enqueue_global_styles' );
		remove_action( 'wp_footer', 'wp_enqueue_global_styles', 1 );
	}

	/** The theme styles its own markup; block CSS loads only on posts that contain blocks. */
	public static function dequeue_block_styles(): void {
		wp_dequeue_style( 'classic-theme-styles' );
		if ( ! self::page_has_blocks() ) {
			wp_dequeue_style( 'wp-block-library' );
			wp_dequeue_style( 'wp-block-library-theme' );
		}
	}
}
