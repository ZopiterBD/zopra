<?php
/**
 * Plugin Name:       Zopra Companion
 * Plugin URI:        https://github.com/ZopiterBD/zopra
 * Description:       Ready demo pages in one click and extra Elementor widgets, made for the Zopra theme.
 * Version:           0.1.0
 * Requires at least: 6.5
 * Requires PHP:      7.4
 * Requires Plugins:  elementor
 * Author:            Zopiter
 * Author URI:        https://zopiter.com/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       zopra-companion
 *
 * @package ZopraCompanion
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ZOPRA_COMPANION_VERSION', '0.1.0' );
define( 'ZOPRA_COMPANION_DIR', plugin_dir_path( __FILE__ ) );
define( 'ZOPRA_COMPANION_URL', plugin_dir_url( __FILE__ ) );

require ZOPRA_COMPANION_DIR . 'inc/elementor.php';

if ( is_admin() ) {
	require ZOPRA_COMPANION_DIR . 'inc/class-importer.php';
	require ZOPRA_COMPANION_DIR . 'inc/admin-page.php';
}
