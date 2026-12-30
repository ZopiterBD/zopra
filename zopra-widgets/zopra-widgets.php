<?php
/**
 * Plugin Name:       Zopra Widgets
 * Plugin URI:        https://github.com/ZopiterBD/zopra
 * Description:       17 extra Elementor widgets for agencies and businesses, made for the Zopra theme.
 * Version:           0.2.0
 * Requires at least: 6.5
 * Requires PHP:      7.4
 * Requires Plugins:  elementor
 * Author:            Zopiter
 * Author URI:        https://zopiter.com/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       zopra-widgets
 *
 * @package ZopraWidgets
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ZOPRA_WIDGETS_VERSION', '0.2.0' );
define( 'ZOPRA_WIDGETS_DIR', plugin_dir_path( __FILE__ ) );
define( 'ZOPRA_WIDGETS_URL', plugin_dir_url( __FILE__ ) );

require ZOPRA_WIDGETS_DIR . 'inc/elementor.php';
require ZOPRA_WIDGETS_DIR . 'inc/effects.php';
