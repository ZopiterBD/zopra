<?php
/**
 * Zopra functions: loads the theme's parts.
 *
 * @package Zopra
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ZOPRA_VERSION', '0.3.0' );

require get_template_directory() . '/inc/options.php';
require get_template_directory() . '/inc/fonts.php';
require get_template_directory() . '/inc/setup.php';
require get_template_directory() . '/inc/cursors.php';
require get_template_directory() . '/inc/dynamic-css.php';
require get_template_directory() . '/inc/template-tags.php';
require get_template_directory() . '/inc/page-options.php';
require get_template_directory() . '/inc/elementor.php';
require get_template_directory() . '/inc/customizer.php';

if ( is_admin() ) {
	require get_template_directory() . '/inc/recommended-plugins.php';
	require get_template_directory() . '/inc/admin-page.php';
}
