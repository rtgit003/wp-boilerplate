<?php
/**
 * JSON-LD structured data in one @graph: Organization, WebSite (with search),
 * WebPage, Article on posts, BreadcrumbList.
 *
 * @package Boilerplate
 */

declare(strict_types=1);

namespace Boilerplate\Seo;

use Boilerplate\Nav\Breadcrumb;

defined( 'ABSPATH' ) || exit;

final class Schema {

	public static function register(): void {
		add_action( 'wp_head', array( self::class, 'output' ), 20 );
	}

	public static function output(): void {
		if ( is_404() ) {
			return;
		}
		$home  = home_url( '/' );
		$graph = array( self::organization( $home ), self::website( $home ) );

		$url = Data::canonical() ?: $home;
		$page = array(
			'@type'      => is_singular() ? 'WebPage' : 'CollectionPage',
			'@id'        => $url . '#webpage',
			'url'        => $url,
			'name'       => wp_get_document_title(),
			'isPartOf'   => array( '@id' => $home . '#website' ),
			'inLanguage' => get_bloginfo( 'language' ),
		);
		if ( $description = Data::description() ) {
			$page['description'] = $description;
		}
		$crumbs = Breadcrumb::items();
		if ( count( $crumbs ) > 1 ) {
			$page['breadcrumb'] = array( '@id' => $url . '#breadcrumb' );
			$graph[]            = self::breadcrumb( $url, $crumbs );
		}
		$graph[] = $page;

		$object = Data::object();
		if ( is_singular( 'post' ) && $object instanceof \WP_Post ) {
			$graph[] = self::article( $url, $object );
		}

		$json = wp_json_encode( array( '@context' => 'https://schema.org', '@graph' => $graph ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE );
		echo '<script type="application/ld+json">' . $json . "</script>\n"; // phpcs:ignore WordPress.Security.EscapeOutput -- wp_json_encode escapes "</" as "<\/".
	}

	/** @return array<string, mixed> */
	private static function organization( string $home ): array {
		$org = array(
			'@type' => 'Organization',
			'@id'   => $home . '#organization',
			'name'  => Data::site_name(),
			'url'   => $home,
		);
		$logo_id = (int) get_theme_mod( 'custom_logo' );
		if ( $logo_id && ( $logo = wp_get_attachment_image_src( $logo_id, 'full' ) ) ) {
			$org['logo'] = $logo[0];
		}
		if ( $profiles = Data::social_profiles() ) {
			$org['sameAs'] = $profiles;
		}
		foreach ( array( 'telephone' => 'contact_phone', 'email' => 'contact_email' ) as $key => $option ) {
			if ( $value = (string) Data::option( $option ) ) {
				$org[ $key ] = $value;
			}
		}
		return $org;
	}

	/** @return array<string, mixed> */
	private static function website( string $home ): array {
		return array(
			'@type'           => 'WebSite',
			'@id'             => $home . '#website',
			'url'             => $home,
			'name'            => get_bloginfo( 'name' ),
			'publisher'       => array( '@id' => $home . '#organization' ),
			'inLanguage'      => get_bloginfo( 'language' ),
			'potentialAction' => array(
				'@type'       => 'SearchAction',
				'target'      => home_url( '/?s={search_term_string}' ),
				'query-input' => 'required name=search_term_string',
			),
		);
	}

	/**
	 * @param list<array{label:string,url:string}> $crumbs
	 * @return array<string, mixed>
	 */
	private static function breadcrumb( string $url, array $crumbs ): array {
		$items = array();
		foreach ( array_values( $crumbs ) as $i => $crumb ) {
			$items[] = array(
				'@type'    => 'ListItem',
				'position' => $i + 1,
				'name'     => $crumb['label'],
				'item'     => $crumb['url'] ?: $url,
			);
		}
		return array( '@type' => 'BreadcrumbList', '@id' => $url . '#breadcrumb', 'itemListElement' => $items );
	}

	/** @return array<string, mixed> */
	private static function article( string $url, \WP_Post $post ): array {
		$article = array(
			'@type'            => 'Article',
			'@id'              => $url . '#article',
			'headline'         => get_the_title( $post ),
			'datePublished'    => get_post_time( 'c', true, $post ),
			'dateModified'     => get_post_modified_time( 'c', true, $post ),
			'mainEntityOfPage' => array( '@id' => $url . '#webpage' ),
			'publisher'        => array( '@id' => home_url( '/' ) . '#organization' ),
			'author'           => array( '@type' => 'Person', 'name' => get_the_author_meta( 'display_name', (int) $post->post_author ) ),
		);
		if ( $image = Data::image() ) {
			$article['image'] = $image['url'];
		}
		return $article;
	}
}
