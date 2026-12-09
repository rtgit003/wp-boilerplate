<?php
/**
 * Theme entry point. Everything else is wired up in inc/Bootstrap.php.
 *
 * @package Boilerplate
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

define( 'BOILERPLATE_DIR', get_template_directory() );
define( 'BOILERPLATE_URI', get_template_directory_uri() );
define( 'BOILERPLATE_VERSION', (string) ( wp_get_theme( get_template() )->get( 'Version' ) ?: '1.0.0' ) );

require_once BOILERPLATE_DIR . '/inc/autoload.php';
require_once BOILERPLATE_DIR . '/inc/helpers.php';

\Boilerplate\Bootstrap::run();
