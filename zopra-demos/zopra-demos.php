<?php
/**
 * Plugin Name:       Zopra Demos
 * Plugin URI:        https://github.com/ZopiterBD/zopra
 * Description:       Ready demo pages in one click for the Zopra theme.
 * Version:           0.2.0
 * Requires at least: 6.5
 * Requires PHP:      7.4
 * Author:            Zopiter
 * Author URI:        https://zopiter.com/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       zopra-demos
 *
 * @package ZopraDemos
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ZOPRA_DEMOS_VERSION', '0.2.0' );
define( 'ZOPRA_DEMOS_DIR', plugin_dir_path( __FILE__ ) );
define( 'ZOPRA_DEMOS_URL', plugin_dir_url( __FILE__ ) );

if ( is_admin() ) {
	require ZOPRA_DEMOS_DIR . 'inc/plugins.php';
	require ZOPRA_DEMOS_DIR . 'inc/server.php';
	require ZOPRA_DEMOS_DIR . 'inc/class-importer.php';
	require ZOPRA_DEMOS_DIR . 'inc/admin-page.php';
}
