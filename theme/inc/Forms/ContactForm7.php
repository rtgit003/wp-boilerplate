<?php
/**
 * Contact Form 7, lighter and with less spam:
 * - its CSS/JS load only on pages that contain a form (not on every page);
 * - its fields get Bootstrap classes (form-control, btn…), so no extra CSS is needed;
 * - messages with too many links are marked as spam (no email is sent).
 *
 * @package Boilerplate
 */

declare(strict_types=1);

namespace Boilerplate\Forms;

defined( 'ABSPATH' ) || exit;

final class ContactForm7 {

	private const MAX_LINKS = 2;

	public static function register(): void {
		add_filter( 'wpcf7_load_js', '__return_false' );
		add_filter( 'wpcf7_load_css', '__return_false' );
		add_filter( 'wpcf7_autop_or_not', '__return_false' );
		add_action( 'wp_enqueue_scripts', array( self::class, 'enqueue_when_needed' ) );
		add_filter( 'wpcf7_spam', array( self::class, 'spam' ), 10, 2 );
		add_filter( 'wpcf7_form_elements', array( self::class, 'bootstrap_classes' ) );
	}

	/** Adds Bootstrap classes to the fields CF7 renders. */
	public static function bootstrap_classes( string $html ): string {
		$map = array(
			'/class="wpcf7-form-control (wpcf7-(?:text|email|tel|url|number|date|textarea|quiz)\b)/' => 'class="form-control wpcf7-form-control $1',
			'/class="wpcf7-form-control (wpcf7-select\b)/' => 'class="form-select wpcf7-form-control $1',
			'/class="wpcf7-form-control (wpcf7-submit\b)/' => 'class="btn btn-primary wpcf7-form-control $1',
			'/class="wpcf7-form-control (wpcf7-(?:checkbox|radio|acceptance)\b)/' => 'class="form-check wpcf7-form-control $1',
		);
		return (string) preg_replace( array_keys( $map ), array_values( $map ), $html );
	}

	public static function enqueue_when_needed(): void {
		$post = get_queried_object();
		if ( ! $post instanceof \WP_Post ) {
			return;
		}
		$needs = has_shortcode( $post->post_content, 'contact-form-7' )
			|| has_block( 'contact-form-7/contact-form-selector', $post )
			|| is_page_template( 'templates/contact.php' );

		if ( $needs && function_exists( 'wpcf7_enqueue_scripts' ) ) {
			wpcf7_enqueue_scripts();
		}
	}

	/** @param mixed $submission WPCF7_Submission */
	public static function spam( bool $spam, $submission = null ): bool {
		if ( $spam || ! is_object( $submission ) || ! method_exists( $submission, 'get_posted_data' ) ) {
			return $spam;
		}
		$text   = '';
		$posted = (array) $submission->get_posted_data();
		array_walk_recursive(
			$posted,
			static function ( $value, $key ) use ( &$text ): void {
				if ( is_scalar( $value ) && ! str_starts_with( (string) $key, '_' ) ) {
					$text .= "\n" . $value;
				}
			}
		);
		$links = preg_match_all( '~https?://|www\.|\[url~i', $text );
		if ( $links <= self::MAX_LINKS ) {
			return false;
		}
		if ( method_exists( $submission, 'add_spam_log' ) ) {
			$submission->add_spam_log( array( 'agent' => 'boilerplate', 'reason' => sprintf( 'Too many links (%d).', $links ) ) );
		}
		return true;
	}
}
