<?php
/**
 * WooCommerce, when it is active (nothing happens otherwise):
 *
 * - theme support (shop pages render through woocommerce.php, gallery zoom/lightbox/slider);
 * - WooCommerce CSS and JS load ONLY where the shop is: shop, product, category, cart,
 *   checkout, account, and pages that contain a WooCommerce block or shortcode.
 *   Out of the box it loads 3 stylesheets, jQuery and ~7 scripts on every page.
 * - order attribution (sourcebuster.js, which sets tracking cookies before any consent)
 *   is limited to the same shop pages.
 *
 * A page that shows products some other way (a theme section) asks for the assets with:
 *   add_filter( 'boilerplate/woocommerce/load_assets', fn( $load ) => $load || is_front_page() );
 *
 * @package Boilerplate
 */

declare(strict_types=1);

namespace Boilerplate\Shop;

defined( 'ABSPATH' ) || exit;

final class WooCommerce {

	/** Scripts WooCommerce enqueues on every front-end page. */
	private const SCRIPTS = array(
		'woocommerce',
		'wc-add-to-cart',
		'wc-cart-fragments',
		'wc-jquery-blockui',
		'jquery-blockui',
		'wc-js-cookie',
		'js-cookie',
		'sourcebuster-js',
		'wc-order-attribution',
	);

	/** Stylesheets of WooCommerce and its blocks. */
	private const STYLES = array(
		'woocommerce-general',
		'woocommerce-layout',
		'woocommerce-smallscreen',
		'woocommerce-inline',
		'wc-blocks-style',
		'wc-blocks-vendors-style',
	);

	/** Shortcodes that render shop content. */
	private const SHORTCODES = array(
		'products', 'product', 'product_page', 'product_category', 'product_categories',
		'add_to_cart', 'add_to_cart_url', 'recent_products', 'featured_products', 'sale_products',
		'best_selling_products', 'top_rated_products', 'woocommerce_cart', 'woocommerce_checkout',
		'woocommerce_my_account', 'woocommerce_order_tracking',
	);

	public static function register(): void {
		if ( ! class_exists( 'WooCommerce' ) ) {
			return;
		}
		add_action( 'after_setup_theme', array( self::class, 'support' ) );
		add_filter( 'woocommerce_enqueue_styles', array( self::class, 'styles' ) );
		add_action( 'wp_enqueue_scripts', array( self::class, 'dequeue' ), 100 );
		add_action( 'wp_footer', array( self::class, 'dequeue' ), 1 ); // Scripts some blocks add late.
	}

	public static function support(): void {
		add_theme_support( 'woocommerce' );
		add_theme_support( 'wc-product-gallery-zoom' );
		add_theme_support( 'wc-product-gallery-lightbox' );
		add_theme_support( 'wc-product-gallery-slider' );
	}

	/** True on pages that show the shop. */
	public static function is_shop_page(): bool {
		static $result = null;
		if ( null !== $result ) {
			return $result;
		}

		$result = ( function_exists( 'is_woocommerce' ) && is_woocommerce() )
			|| ( function_exists( 'is_cart' ) && is_cart() )
			|| ( function_exists( 'is_checkout' ) && is_checkout() )
			|| ( function_exists( 'is_account_page' ) && is_account_page() );

		if ( ! $result ) {
			$post = get_queried_object();
			if ( $post instanceof \WP_Post ) {
				$result = str_contains( $post->post_content, '<!-- wp:woocommerce/' );
				foreach ( self::SHORTCODES as $shortcode ) {
					$result = $result || has_shortcode( $post->post_content, $shortcode );
				}
			}
		}

		$result = (bool) apply_filters( 'boilerplate/woocommerce/load_assets', $result );
		return $result;
	}

	/**
	 * @param array<string, mixed> $styles
	 * @return array<string, mixed>
	 */
	public static function styles( $styles ) {
		return self::is_shop_page() ? $styles : array();
	}

	public static function dequeue(): void {
		if ( is_admin() || self::is_shop_page() ) {
			return;
		}
		foreach ( self::SCRIPTS as $handle ) {
			wp_dequeue_script( $handle );
		}
		foreach ( self::STYLES as $handle ) {
			wp_dequeue_style( $handle );
		}
		remove_action( 'wp_footer', 'wc_no_js' ); // Inline script that only toggles a class for the shop.
	}
}
