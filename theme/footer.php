<?php
/**
 * Site footer. Styles: src/scss/layout/_footer.scss.
 *
 * @package Boilerplate
 */

defined( 'ABSPATH' ) || exit;

$phone   = (string) boilerplate_option( 'contact_phone' );
$email   = (string) boilerplate_option( 'contact_email' );
$address = (string) boilerplate_option( 'contact_address' );
?>
</main>

<footer class="site-footer">
	<div class="container">
		<div class="row gy-4">
			<div class="col-md-6">
				<p class="site-footer__name"><?php bloginfo( 'name' ); ?></p>
				<?php if ( $address ) : ?>
					<address class="mb-0"><?php echo wp_kses( $address, array( 'br' => array() ) ); ?></address>
				<?php endif; ?>
			</div>
			<div class="col-md-6 text-md-end">
				<?php if ( $phone ) : ?>
					<p class="mb-1"><a href="tel:<?php echo esc_attr( preg_replace( '/[^\d+]/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a></p>
				<?php endif; ?>
				<?php if ( $email ) : ?>
					<p class="mb-1"><a href="mailto:<?php echo esc_attr( antispambot( $email ) ); ?>"><?php echo esc_html( antispambot( $email ) ); ?></a></p>
				<?php endif; ?>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'menu_class'     => 'site-footer__menu list-inline mb-0',
						'depth'          => 1,
						'fallback_cb'    => false,
					)
				);
				?>
			</div>
		</div>
		<p class="site-footer__copy">&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?></p>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
