<?php
/**
 * Appearance > "Pluginuri recomandate": what each plugin is for, whether it is active,
 * and a one-click install/activate button. Nothing is installed without a click.
 *
 * The theme works without any of them; only the fields screens (theme settings, SEO,
 * home page) need Secure Custom Fields, so a notice asks for it when it is missing.
 *
 * To recommend another plugin, add an entry to plugins().
 *
 * @package Boilerplate
 */

declare(strict_types=1);

namespace Boilerplate\Admin;

defined( 'ABSPATH' ) || exit;

final class Plugins {

	private const PAGE   = 'boilerplate-plugins';
	private const ACTION = 'boilerplate_plugin';

	public static function register(): void {
		add_action( 'admin_menu', array( self::class, 'menu' ) );
		add_action( 'admin_post_' . self::ACTION, array( self::class, 'handle' ) );
		add_action( 'admin_notices', array( self::class, 'notices' ) );
	}

	/**
	 * The recommended plugins.
	 *
	 * file:  main plugin file(s) relative to wp-content/plugins (first one is used to activate).
	 * slug:  wordpress.org slug, or
	 * zip:   download URL of the plugin .zip.
	 * level: required | recommended | optional | dev | soon
	 *
	 * @return list<array{name:string,file:list<string>,slug?:string,zip?:string,url:string,level:string,why:string}>
	 */
	public static function plugins(): array {
		return array(
			array(
				'name'  => 'Secure Custom Fields',
				'file'  => array( 'secure-custom-fields/secure-custom-fields.php', 'advanced-custom-fields/acf.php', 'advanced-custom-fields-pro/acf.php' ),
				'slug'  => 'secure-custom-fields',
				'url'   => 'https://wordpress.org/plugins/secure-custom-fields/',
				'level' => 'required',
				'why'   => __( 'Câmpurile temei: Setări temă (contacte, rețele sociale), SEO pe fiecare pagină, conținutul primei pagini și al paginilor cu template. Gratuit, întreținut de WordPress.org. Fără el, câmpurile nu apar în admin.', 'boilerplate' ),
			),
			array(
				'name'  => 'BiscuitWP',
				'file'  => array( 'biscuitwp/biscuitwp.php', 'consent-manager-pro/consent-manager-pro.php' ),
				'zip'   => 'https://github.com/rtdesignstudio/biscuitwp/releases/latest/download/biscuitwp.zip',
				'url'   => 'https://biscuitwp.rt.md/',
				'level' => 'recommended',
				'why'   => __( 'Acordul pentru cookie-uri (Legea 195/2024, GDPR): blochează Google Analytics, Meta Pixel, YouTube, Google Maps până la acord, Google Consent Mode v2, pagini legale RO/RU/EN și jurnal de acorduri. Necesar de îndată ce site-ul are statistici, pixeli sau conținut încorporat. Gratuit, făcut de noi.', 'boilerplate' ),
			),
			array(
				'name'  => __( 'Plugin multilingv (RT)', 'boilerplate' ),
				'file'  => array(),
				'url'   => '',
				'level' => 'soon',
				'why'   => __( 'Site în mai multe limbi (RO/RU/EN), gratuit și fără tot ce nu folosim din WPML. Tema e deja pregătită: toate textele trec prin funcțiile de traducere.', 'boilerplate' ),
			),
			array(
				'name'  => 'Contact Form 7',
				'file'  => array( 'contact-form-7/wp-contact-form-7.php' ),
				'slug'  => 'contact-form-7',
				'url'   => 'https://wordpress.org/plugins/contact-form-7/',
				'level' => 'recommended',
				'why'   => __( 'Formularele de contact. Tema îi încarcă fișierele doar pe paginile cu formular, îi dă stilurile Bootstrap și oprește mesajele cu prea multe linkuri.', 'boilerplate' ),
			),
			array(
				'name'  => 'WooCommerce',
				'file'  => array( 'woocommerce/woocommerce.php' ),
				'slug'  => 'woocommerce',
				'url'   => 'https://wordpress.org/plugins/woocommerce/',
				'level' => 'optional',
				'why'   => __( 'Magazin online: produse, coș, plăți. Doar dacă site-ul vinde. Tema îl detectează singură: îi încarcă fișierele doar pe paginile magazinului, ca restul site-ului să rămână rapid. După instalare: pachetul de limbă al pluginului se actualizează din Panou → Actualizări.', 'boilerplate' ),
			),
			array(
				'name'  => 'SVG Support',
				'file'  => array( 'svg-support/svg-support.php' ),
				'slug'  => 'svg-support',
				'url'   => 'https://wordpress.org/plugins/svg-support/',
				'level' => 'optional',
				'why'   => __( 'Încărcarea fișierelor SVG (logo, iconițe) în Media, curățate de cod periculos. Doar dacă e nevoie de SVG-uri încărcate din admin.', 'boilerplate' ),
			),
			array(
				'name'  => 'Query Monitor',
				'file'  => array( 'query-monitor/query-monitor.php' ),
				'slug'  => 'query-monitor',
				'url'   => 'https://wordpress.org/plugins/query-monitor/',
				'level' => 'dev',
				'why'   => __( 'Arată erorile PHP, interogările lente și ce scripturi încarcă fiecare plugin. Folositor local; pe producție se dezactivează.', 'boilerplate' ),
			),
		);
	}

	/** @return array{0:string,1:string} Label and CSS color for a level. */
	private static function level( string $level ): array {
		return match ( $level ) {
			'required'    => array( __( 'Necesar', 'boilerplate' ), '#b32d2e' ),
			'recommended' => array( __( 'Recomandat', 'boilerplate' ), '#2271b1' ),
			'dev'         => array( __( 'Pentru dezvoltare', 'boilerplate' ), '#646970' ),
			'soon'        => array( __( 'În curând', 'boilerplate' ), '#996800' ),
			default       => array( __( 'Opțional', 'boilerplate' ), '#646970' ),
		};
	}

	/** installed file (relative to plugins dir), or '' if none of the plugin's files exist. */
	private static function installed_file( array $plugin ): string {
		foreach ( $plugin['file'] as $file ) {
			if ( file_exists( WP_PLUGIN_DIR . '/' . $file ) ) {
				return $file;
			}
		}
		return '';
	}

	/** active | inactive | missing | soon */
	private static function status( array $plugin ): string {
		if ( 'soon' === $plugin['level'] ) {
			return 'soon';
		}
		$file = self::installed_file( $plugin );
		if ( ! $file ) {
			return 'missing';
		}
		if ( ! function_exists( 'is_plugin_active' ) ) {
			require_once ABSPATH . 'wp-admin/includes/plugin.php';
		}
		return is_plugin_active( $file ) ? 'active' : 'inactive';
	}

	public static function menu(): void {
		add_theme_page(
			__( 'Pluginuri recomandate', 'boilerplate' ),
			__( 'Pluginuri recomandate', 'boilerplate' ),
			'install_plugins',
			self::PAGE,
			array( self::class, 'render' )
		);
	}

	public static function page_url(): string {
		return admin_url( 'themes.php?page=' . self::PAGE );
	}

	public static function render(): void {
		$done = sanitize_key( wp_unslash( $_GET['done'] ?? '' ) ); // phpcs:ignore WordPress.Security.NonceVerification
		$err  = sanitize_text_field( wp_unslash( $_GET['error'] ?? '' ) ); // phpcs:ignore WordPress.Security.NonceVerification
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Pluginuri recomandate', 'boilerplate' ); ?></h1>
			<p><?php esc_html_e( 'Tema funcționează fără ele. Fiecare are un rol precis; instalează doar ce folosește site-ul.', 'boilerplate' ); ?></p>

			<?php if ( 'ok' === $done ) : ?>
				<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Gata: pluginul e instalat și activ.', 'boilerplate' ); ?></p></div>
			<?php elseif ( $err ) : ?>
				<div class="notice notice-error"><p><?php echo esc_html( $err ); ?></p></div>
			<?php endif; ?>

			<style>
				.bp-plugins{display:grid;grid-template-columns:repeat(auto-fill,minmax(320px,1fr));gap:16px;margin-top:16px}
				.bp-plugin{background:#fff;border:1px solid #dcdcde;border-radius:6px;padding:16px 18px;display:flex;flex-direction:column;gap:10px}
				.bp-plugin h2{margin:0;font-size:15px;display:flex;justify-content:space-between;gap:8px;align-items:center}
				.bp-plugin p{margin:0;color:#50575e;flex:1}
				.bp-badge{font-size:11px;font-weight:600;color:#fff;border-radius:10px;padding:2px 8px;white-space:nowrap}
				.bp-actions{display:flex;gap:8px;align-items:center}
				.bp-active{color:#008a20;font-weight:600}
			</style>

			<div class="bp-plugins">
				<?php foreach ( self::plugins() as $i => $plugin ) : ?>
					<?php
					[ $label, $color ] = self::level( $plugin['level'] );
					$status            = self::status( $plugin );
					?>
					<div class="bp-plugin">
						<h2>
							<?php echo esc_html( $plugin['name'] ); ?>
							<span class="bp-badge" style="background:<?php echo esc_attr( $color ); ?>"><?php echo esc_html( $label ); ?></span>
						</h2>
						<p><?php echo esc_html( $plugin['why'] ); ?></p>
						<div class="bp-actions">
							<?php if ( 'active' === $status ) : ?>
								<span class="bp-active">✓ <?php esc_html_e( 'Activ', 'boilerplate' ); ?></span>
							<?php elseif ( 'soon' === $status ) : ?>
								<button type="button" class="button" disabled><?php esc_html_e( 'În lucru', 'boilerplate' ); ?></button>
							<?php else : ?>
								<a class="button button-primary" href="<?php echo esc_url( self::action_url( $i ) ); ?>">
									<?php echo 'inactive' === $status ? esc_html__( 'Activează', 'boilerplate' ) : esc_html__( 'Instalează și activează', 'boilerplate' ); ?>
								</a>
							<?php endif; ?>
							<?php if ( $plugin['url'] ) : ?>
								<a href="<?php echo esc_url( $plugin['url'] ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Detalii', 'boilerplate' ); ?></a>
							<?php endif; ?>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
		<?php
	}

	private static function action_url( int $index ): string {
		return wp_nonce_url( admin_url( 'admin-post.php?action=' . self::ACTION . '&plugin=' . $index ), self::ACTION . $index );
	}

	/** Installs (if needed) and activates one plugin from the list. */
	public static function handle(): void {
		$index = absint( $_GET['plugin'] ?? -1 ); // phpcs:ignore WordPress.Security.NonceVerification -- checked below.
		check_admin_referer( self::ACTION . $index );
		if ( ! current_user_can( 'install_plugins' ) || ! current_user_can( 'activate_plugins' ) ) {
			wp_die( esc_html__( 'Nu ai drepturi să instalezi pluginuri.', 'boilerplate' ) );
		}

		$plugin = self::plugins()[ $index ] ?? null;
		if ( ! $plugin || 'soon' === $plugin['level'] ) {
			self::back( __( 'Plugin necunoscut.', 'boilerplate' ) );
		}

		$file = self::installed_file( $plugin );
		if ( ! $file ) {
			$error = self::install( $plugin );
			if ( $error ) {
				self::back( $error );
			}
			wp_clean_plugins_cache();
			$file = self::installed_file( $plugin );
		}
		if ( ! $file ) {
			self::back( __( 'Pluginul s-a descărcat, dar nu îi găsesc fișierul principal.', 'boilerplate' ) );
		}

		$result = activate_plugin( $file );
		if ( is_wp_error( $result ) ) {
			self::back( $result->get_error_message() );
		}
		wp_safe_redirect( add_query_arg( 'done', 'ok', self::page_url() ) );
		exit;
	}

	/** @return string Error message, or '' on success. */
	private static function install( array $plugin ): string {
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/plugin-install.php';
		require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';

		$package = $plugin['zip'] ?? '';
		if ( ! $package && ! empty( $plugin['slug'] ) ) {
			$api = plugins_api( 'plugin_information', array( 'slug' => $plugin['slug'], 'fields' => array( 'sections' => false ) ) );
			if ( is_wp_error( $api ) ) {
				return $api->get_error_message();
			}
			$package = $api->download_link;
		}
		if ( ! $package ) {
			return __( 'Nu știu de unde să descarc pluginul.', 'boilerplate' );
		}

		$upgrader = new \Plugin_Upgrader( new \WP_Ajax_Upgrader_Skin() );
		$result   = $upgrader->install( $package );
		if ( is_wp_error( $result ) ) {
			return $result->get_error_message();
		}
		if ( ! $result ) {
			$errors = $upgrader->skin->get_errors();
			return $errors->has_errors() ? $errors->get_error_message() : __( 'Instalarea nu a reușit (permisiuni pe server?).', 'boilerplate' );
		}
		return '';
	}

	private static function back( string $error ): never {
		wp_safe_redirect( add_query_arg( 'error', rawurlencode( $error ), self::page_url() ) );
		exit;
	}

	/** One notice, only for the required plugin, only for people who can act on it. */
	public static function notices(): void {
		if ( ! current_user_can( 'install_plugins' ) || ( get_current_screen()->id ?? '' ) === 'appearance_page_' . self::PAGE ) {
			return;
		}
		foreach ( self::plugins() as $plugin ) {
			if ( 'required' === $plugin['level'] && 'active' !== self::status( $plugin ) ) {
				printf(
					'<div class="notice notice-warning"><p>%s <a href="%s">%s</a></p></div>',
					/* translators: %s: plugin name */
					esc_html( sprintf( __( 'Tema are nevoie de %s pentru câmpurile din admin.', 'boilerplate' ), $plugin['name'] ) ),
					esc_url( self::page_url() ),
					esc_html__( 'Instalează din Pluginuri recomandate', 'boilerplate' )
				);
			}
		}
	}
}
