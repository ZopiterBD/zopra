<?php
/**
 * The plugins a demo needs, and a button to install or activate each one.
 *
 * @package ZopraDemos
 */

namespace ZopraDemos;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Plugins that demos can ask for in demo.json.
 *
 * "hosted" says whether the plugin is on WordPress.org. If not, its zip file has to be uploaded.
 *
 * @return array
 */
function known_plugins() {
	return array(
		'elementor'      => array(
			'name'   => 'Elementor',
			'file'   => 'elementor/elementor.php',
			'hosted' => true,
		),
		'zopra-widgets'  => array(
			'name'   => 'Zopra Widgets',
			'file'   => 'zopra-widgets/zopra-widgets.php',
			'hosted' => false,
		),
		'contact-form-7' => array(
			'name'   => 'Contact Form 7',
			'file'   => 'contact-form-7/wp-contact-form-7.php',
			'hosted' => true,
		),
	);
}

/**
 * Whether a plugin is active.
 *
 * @param string $slug Plugin slug from known_plugins().
 * @return bool
 */
function has_plugin( $slug ) {
	$plugins = known_plugins();

	return isset( $plugins[ $slug ] ) && is_plugin_active( $plugins[ $slug ]['file'] );
}

/**
 * Names of the required plugins that are not active.
 *
 * @param array $demo Content of demo.json.
 * @return array
 */
function missing_plugins( $demo ) {
	$missing = array();
	foreach ( $demo['plugins'] as $slug => $required ) {
		if ( $required && ! has_plugin( $slug ) ) {
			$missing[] = known_plugins()[ $slug ]['name'];
		}
	}

	return $missing;
}

/**
 * Print the list of plugins of a demo.
 *
 * @param array $demo Content of demo.json.
 */
function plugin_list( $demo ) {
	echo '<ul class="zopra-demo__plugins">';
	foreach ( $demo['plugins'] as $slug => $required ) {
		$plugin = known_plugins()[ $slug ];
		echo '<li><strong>' . esc_html( $plugin['name'] ) . '</strong> <span>' . ( $required ? esc_html__( 'needed', 'zopra-demos' ) : esc_html__( 'optional', 'zopra-demos' ) ) . '</span> ';

		if ( has_plugin( $slug ) ) {
			echo '<em>' . esc_html__( 'Active', 'zopra-demos' ) . '</em>';
		} elseif ( file_exists( WP_PLUGIN_DIR . '/' . $plugin['file'] ) ) {
			$url = wp_nonce_url( admin_url( 'plugins.php?action=activate&plugin=' . rawurlencode( $plugin['file'] ) ), 'activate-plugin_' . $plugin['file'] );
			echo '<a class="button button-small" href="' . esc_url( $url ) . '">' . esc_html__( 'Activate', 'zopra-demos' ) . '</a>';
		} elseif ( $plugin['hosted'] ) {
			$url = wp_nonce_url( admin_url( 'update.php?action=install-plugin&plugin=' . $slug ), 'install-plugin_' . $slug );
			echo '<a class="button button-small" href="' . esc_url( $url ) . '">' . esc_html__( 'Install', 'zopra-demos' ) . '</a>';
		} else {
			echo '<a class="button button-small" href="' . esc_url( admin_url( 'plugin-install.php?tab=upload' ) ) . '">' . esc_html__( 'Upload its zip file', 'zopra-demos' ) . '</a>';
		}
		echo '</li>';
	}
	echo '</ul>';
}
