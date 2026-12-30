<?php
/**
 * Adds the Zopra widgets to Elementor. These hooks only run while Elementor is active.
 *
 * @package ZopraWidgets
 */

namespace ZopraWidgets;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Add the "Zopra" group to the Elementor panel.
 *
 * @param \Elementor\Elements_Manager $manager Elements manager.
 */
function register_category( $manager ) {
	$manager->add_category( 'zopra', array( 'title' => __( 'Zopra', 'zopra-widgets' ) ) );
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
		'planet-hero'  => 'Planet_Hero',
		'gallery'      => 'Gallery',
		'tabs'         => 'Tabs',
		'drawing'      => 'Drawing',
		'posts'        => 'Posts',
	);

	require_once ZOPRA_WIDGETS_DIR . 'widgets/class-widget.php';

	foreach ( $widgets as $file => $name ) {
		require_once ZOPRA_WIDGETS_DIR . 'widgets/class-' . $file . '.php';
		$class = __NAMESPACE__ . '\Widgets\\' . $name;
		$manager->register( new $class() );
	}
}
add_action( 'elementor/widgets/register', __NAMESPACE__ . '\register_widgets' );

/**
 * Register the styles and scripts. Elementor loads each one only on pages that need it.
 */
function register_assets() {
	$styles = array(
		'zopra-widgets'               => 'widgets',
		'elementor-icons-zopra-icons' => 'icons',
		'zopra-effects'               => 'effects',
		'zopra-planet'                => 'planet',
		'zopra-gallery'               => 'gallery',
	);
	foreach ( $styles as $handle => $file ) {
		wp_register_style( $handle, ZOPRA_WIDGETS_URL . 'assets/css/' . $file . '.css', array(), ZOPRA_WIDGETS_VERSION );
	}

	$scripts = array(
		'zopra-widgets' => 'widgets',
		'zopra-effects' => 'effects',
		'zopra-planet'  => 'planet',
		'zopra-gallery' => 'gallery',
	);
	foreach ( $scripts as $handle => $file ) {
		wp_register_script(
			$handle,
			ZOPRA_WIDGETS_URL . 'assets/js/' . $file . '.js',
			array(),
			ZOPRA_WIDGETS_VERSION,
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
	}
}
add_action( 'wp_enqueue_scripts', __NAMESPACE__ . '\register_assets', 5 );

/**
 * Add the Zopra line icons to Elementor's icon window.
 *
 * @param array $tabs Icon libraries.
 * @return array
 */
function register_icons( $tabs ) {
	$tabs['zopra-icons'] = array(
		'name'          => 'zopra-icons',
		'label'         => __( 'Zopra line icons', 'zopra-widgets' ),
		'url'           => ZOPRA_WIDGETS_URL . 'assets/css/icons.css',
		'enqueue'       => array(),
		'prefix'        => 'zi-',
		'displayPrefix' => 'zi',
		'labelIcon'     => 'zi zi-website',
		'ver'           => ZOPRA_WIDGETS_VERSION,
		'icons'         => array( 'building', 'bag', 'pencil', 'news', 'target', 'refresh', 'website', 'code', 'mobile', 'barcode', 'megaphone', 'pointer', 'search', 'chart', 'mail', 'chat', 'speed', 'shield', 'hub', 'heart', 'factory', 'food', 'people', 'eye', 'key', 'check', 'arrow' ),
		'native'        => false,
	);

	return $tabs;
}
add_filter( 'elementor/icons_manager/additional_tabs', __NAMESPACE__ . '\register_icons' );
