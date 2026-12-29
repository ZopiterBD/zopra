<?php
/**
 * Works with Elementor. Nothing here runs unless Elementor is active.
 *
 * @package Zopra
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Whether this page was built with Elementor and should fill the whole width.
 *
 * @return bool
 */
function zopra_is_elementor_full() {
	return did_action( 'elementor/loaded' )
		&& is_singular()
		&& zopra_get( 'elementor_full' )
		&& ! zopra_page_option( 'layout' )
		&& 'builder' === get_post_meta( get_queried_object_id(), '_elementor_edit_mode', true );
}

/**
 * Let Elementor Pro's theme builder replace the header, footer and other parts.
 *
 * @param object $manager Elementor Pro locations manager.
 */
function zopra_elementor_locations( $manager ) {
	$manager->register_all_core_location();
}
add_action( 'elementor/theme/register_locations', 'zopra_elementor_locations' );

/**
 * Print an Elementor Pro template for a location, if there is one.
 *
 * @param string $location Location name.
 * @return bool True when Elementor Pro printed it.
 */
function zopra_elementor_location( $location ) {
	return function_exists( 'elementor_theme_do_location' ) && elementor_theme_do_location( $location );
}
