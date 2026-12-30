<?php
/**
 * Recommended plugins: a notice after the theme is switched on, and a list in the Zopra guide.
 *
 * Nothing is installed by itself. Every button opens WordPress's own install or activate page.
 *
 * @package Zopra
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The plugins, in the order in which they should be installed.
 *
 * "hosted" says whether the plugin is on WordPress.org. If not, its zip file has to be uploaded.
 * WordPress.org accepts the theme only when every plugin in this list is hosted there.
 *
 * @return array
 */
function zopra_recommended_plugins() {
	return array(
		'elementor'      => array(
			'name'   => 'Elementor',
			'file'   => 'elementor/elementor.php',
			'text'   => __( 'Build pages by drag and drop.', 'zopra' ),
			'hosted' => true,
		),
		'zopra-widgets'  => array(
			'name'   => 'Zopra Widgets',
			'file'   => 'zopra-widgets/zopra-widgets.php',
			'text'   => __( 'Extra Elementor widgets that match this theme.', 'zopra' ),
			'hosted' => false,
		),
		'contact-form-7' => array(
			'name'   => 'Contact Form 7',
			'file'   => 'contact-form-7/wp-contact-form-7.php',
			'text'   => __( 'Contact forms for your pages.', 'zopra' ),
			'hosted' => true,
		),
		'zopra-demos'    => array(
			'name'   => 'Zopra Demos',
			'file'   => 'zopra-demos/zopra-demos.php',
			'text'   => __( 'Ready demo pages in one click.', 'zopra' ),
			'hosted' => false,
		),
	);
}

/**
 * Whether at least one recommended plugin is not active.
 *
 * @return bool
 */
function zopra_plugins_missing() {
	foreach ( zopra_recommended_plugins() as $plugin ) {
		if ( ! is_plugin_active( $plugin['file'] ) ) {
			return true;
		}
	}

	return false;
}

/**
 * Print the list with one button for each plugin.
 */
function zopra_plugin_list() {
	echo '<table class="widefat striped" style="max-width:760px;margin:12px 0"><tbody>';

	foreach ( zopra_recommended_plugins() as $slug => $plugin ) {
		printf( '<tr><td><strong>%1$s</strong><br>%2$s</td><td style="text-align:end;vertical-align:middle">', esc_html( $plugin['name'] ), esc_html( $plugin['text'] ) );

		$url   = '';
		$label = '';
		if ( is_plugin_active( $plugin['file'] ) ) {
			esc_html_e( 'Active', 'zopra' );
		} elseif ( file_exists( WP_PLUGIN_DIR . '/' . $plugin['file'] ) ) {
			if ( current_user_can( 'activate_plugin', $plugin['file'] ) ) {
				$url   = wp_nonce_url( admin_url( 'plugins.php?action=activate&plugin=' . rawurlencode( $plugin['file'] ) ), 'activate-plugin_' . $plugin['file'] );
				$label = __( 'Activate', 'zopra' );
			}
		} elseif ( $plugin['hosted'] ) {
			$url   = wp_nonce_url( admin_url( 'update.php?action=install-plugin&plugin=' . $slug ), 'install-plugin_' . $slug );
			$label = __( 'Install', 'zopra' );
		} else {
			$url   = admin_url( 'plugin-install.php?tab=upload' );
			$label = __( 'Upload its zip file', 'zopra' );
		}

		if ( $url ) {
			/* translators: 1: Install, Activate or Upload its zip file, 2: plugin name. */
			$name = sprintf( __( '%1$s: %2$s', 'zopra' ), $label, $plugin['name'] );
			printf( '<a class="button button-primary" href="%1$s" aria-label="%2$s">%3$s</a>', esc_url( $url ), esc_attr( $name ), esc_html( $label ) );
		}
		echo '</td></tr>';
	}

	echo '</tbody></table>';
}

/**
 * Show the list after the theme is switched on, until all plugins are active or the user hides it.
 */
function zopra_plugins_notice() {
	$screens = array( 'dashboard', 'themes', 'plugins' );

	if ( ! in_array( get_current_screen()->id, $screens, true ) || ! current_user_can( 'install_plugins' ) || get_user_meta( get_current_user_id(), 'zopra_hide_plugins', true ) || ! zopra_plugins_missing() ) {
		return;
	}
	?>
	<div class="notice notice-info">
		<p><strong><?php esc_html_e( 'Zopra works best with these plugins. All of them are free, and you can also use the theme without them.', 'zopra' ); ?></strong></p>
		<?php zopra_plugin_list(); ?>
		<p>
			<a href="<?php echo esc_url( admin_url( 'themes.php?page=zopra-guide' ) ); ?>"><?php esc_html_e( 'Open the setup guide', 'zopra' ); ?></a> |
			<a href="<?php echo esc_url( wp_nonce_url( admin_url( 'themes.php?page=zopra-guide&zopra-hide-plugins=1' ), 'zopra_hide_plugins' ) ); ?>"><?php esc_html_e( 'Hide this message', 'zopra' ); ?></a>
		</p>
	</div>
	<?php
}
add_action( 'admin_notices', 'zopra_plugins_notice' );

/**
 * Hide the notice for this user. The list stays in the Zopra guide.
 */
function zopra_hide_plugins_notice() {
	if ( isset( $_GET['zopra-hide-plugins'] ) && check_admin_referer( 'zopra_hide_plugins' ) ) {
		update_user_meta( get_current_user_id(), 'zopra_hide_plugins', 1 );
	}
}
add_action( 'admin_init', 'zopra_hide_plugins_notice' );

/**
 * Show the notice again when the theme is switched on again.
 */
function zopra_reset_plugins_notice() {
	delete_user_meta( get_current_user_id(), 'zopra_hide_plugins' );
}
add_action( 'after_switch_theme', 'zopra_reset_plugins_notice' );
