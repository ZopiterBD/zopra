<?php
/**
 * Adds the Zopra widgets to Elementor. These hooks only run while Elementor is active.
 *
 * @package ZopraCompanion
 */

namespace ZopraCompanion;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Add the "Zopra" group to the Elementor panel.
 *
 * @param \Elementor\Elements_Manager $manager Elements manager.
 */
function register_category( $manager ) {
	$manager->add_category( 'zopra', array( 'title' => __( 'Zopra', 'zopra-companion' ) ) );
}
add_action( 'elementor/elements/categories_registered', __NAMESPACE__ . '\register_category' );

/**
 * Register the widgets. To add one, create its file in widgets/ and add its name here.
 *
 * @param \Elementor\Widgets_Manager $manager Widgets manager.
 */
function register_widgets( $manager ) {
	$widgets = array(
		'hero'         => 'Hero',
		'heading'      => 'Heading',
		'cards'        => 'Cards',
		'steps'        => 'Steps',
		'portfolio'    => 'Portfolio',
		'before-after' => 'Before_After',
		'logos'        => 'Logos',
		'counters'     => 'Counters',
		'testimonials' => 'Testimonials',
		'packages'     => 'Packages',
		'faq'          => 'Faq',
		'banner'       => 'Banner',
	);

	require_once ZOPRA_COMPANION_DIR . 'widgets/class-widget.php';

	foreach ( $widgets as $file => $name ) {
		require_once ZOPRA_COMPANION_DIR . 'widgets/class-' . $file . '.php';
		$class = __NAMESPACE__ . '\Widgets\\' . $name;
		$manager->register( new $class() );
	}
}
add_action( 'elementor/widgets/register', __NAMESPACE__ . '\register_widgets' );

/**
 * Register the style and script. Elementor loads them only on pages that use a Zopra widget.
 */
function register_assets() {
	wp_register_style( 'zopra-companion', ZOPRA_COMPANION_URL . 'assets/css/widgets.css', array(), ZOPRA_COMPANION_VERSION );
	wp_register_script(
		'zopra-companion',
		ZOPRA_COMPANION_URL . 'assets/js/widgets.js',
		array(),
		ZOPRA_COMPANION_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'wp_enqueue_scripts', __NAMESPACE__ . '\register_assets', 5 );
