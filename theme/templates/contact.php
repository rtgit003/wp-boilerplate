<?php
/**
 * Template Name: Contact
 *
 * Built from fields (no block editor, see inc/Admin/Editor.php): intro text and the
 * Contact Form 7 form from "Pagina Contact", contact data from "Setări temă".
 * Styles: src/scss/templates/_contact.scss.
 *
 * @package Boilerplate
 */

defined( 'ABSPATH' ) || exit;

get_header();

$phone   = (string) boilerplate_option( 'contact_phone' );
$email   = (string) boilerplate_option( 'contact_email' );
$address = (string) boilerplate_option( 'contact_address' );
$intro   = (string) boilerplate_field( 'contact_intro' );
$form_id = (int) boilerplate_field( 'contact_form' );

while ( have_posts() ) :
	the_post();
	?>
	<div class="container template-contact">
		<?php boilerplate_component( 'breadcrumb' ); ?>
		<h1 class="page-title"><?php the_title(); ?></h1>

		<div class="row g-5">
			<div class="col-lg-7">
				<?php if ( $intro ) : ?>
					<div class="template-contact__intro"><?php echo wp_kses_post( $intro ); ?></div>
				<?php endif; ?>
				<?php
				if ( $form_id && 'wpcf7_contact_form' === get_post_type( $form_id ) ) {
					echo do_shortcode( sprintf( '[contact-form-7 id="%d"]', $form_id ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- CF7 output.
				}
				?>
			</div>
			<aside class="col-lg-5">
				<dl class="template-contact__details">
					<?php if ( $phone ) : ?>
						<dt><?php esc_html_e( 'Telefon', 'boilerplate' ); ?></dt>
						<dd><a href="tel:<?php echo esc_attr( preg_replace( '/[^\d+]/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a></dd>
					<?php endif; ?>
					<?php if ( $email ) : ?>
						<dt><?php esc_html_e( 'Email', 'boilerplate' ); ?></dt>
						<dd><a href="mailto:<?php echo esc_attr( antispambot( $email ) ); ?>"><?php echo esc_html( antispambot( $email ) ); ?></a></dd>
					<?php endif; ?>
					<?php if ( $address ) : ?>
						<dt><?php esc_html_e( 'Adresă', 'boilerplate' ); ?></dt>
						<dd><?php echo wp_kses( $address, array( 'br' => array() ) ); ?></dd>
					<?php endif; ?>
				</dl>
			</aside>
		</div>
	</div>
	<?php
endwhile;

get_footer();
