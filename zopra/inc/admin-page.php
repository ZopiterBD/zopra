<?php
/**
 * Appearance > Zopra: short instructions with links to each setting.
 *
 * @package Zopra
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Add the page.
 */
function zopra_admin_menu() {
	add_theme_page( __( 'Zopra guide', 'zopra' ), __( 'Zopra guide', 'zopra' ), 'edit_theme_options', 'zopra-guide', 'zopra_admin_page' );
}
add_action( 'admin_menu', 'zopra_admin_menu' );

/**
 * Customizer address that opens one section, panel or control.
 *
 * @param string $type   section, panel or control.
 * @param string $target Its ID.
 * @return string
 */
function zopra_customizer_url( $type, $target ) {
	return add_query_arg( array( 'autofocus' => array( $type => $target ) ), admin_url( 'customize.php' ) );
}

/**
 * Print the page.
 */
function zopra_admin_page() {
	$steps = array(
		array( __( 'Add your logo and site icon', 'zopra' ), __( 'Upload your logo and set its size. The site icon (favicon) is the small picture in the browser tab. Use a square picture of at least 512 by 512 pixels.', 'zopra' ), 'section', 'title_tagline', __( 'Open Site Identity', 'zopra' ) ),
		array( __( 'Choose your colors', 'zopra' ), __( 'Click a ready color set, or pick each color yourself.', 'zopra' ), 'section', 'zopra_colors', __( 'Open Colors', 'zopra' ) ),
		array( __( 'Choose your fonts', 'zopra' ), __( 'Choose fonts for text and headings and set their size. Bangla fonts are in the list too.', 'zopra' ), 'section', 'zopra_fonts', __( 'Open Fonts', 'zopra' ) ),
		array( __( 'Make your menu', 'zopra' ), __( 'Create a menu, add your pages, then tick "Header menu" under Menu Locations.', 'zopra' ), 'panel', 'nav_menus', __( 'Open Menus', 'zopra' ) ),
		array( __( 'Set up the header', 'zopra' ), __( 'Choose a header style, add a button, and decide if the header stays on screen.', 'zopra' ), 'section', 'zopra_header', __( 'Open Header', 'zopra' ) ),
		array( __( 'Set up the footer', 'zopra' ), __( 'Choose the number of columns and write your copyright text. Fill the columns in Widgets.', 'zopra' ), 'section', 'zopra_footer', __( 'Open Footer', 'zopra' ) ),
		array( __( 'Choose your home page', 'zopra' ), __( 'Select "A static page" and pick the page visitors should see first.', 'zopra' ), 'section', 'static_front_page', __( 'Open Homepage Settings', 'zopra' ) ),
	);
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Zopra guide', 'zopra' ); ?></h1>
		<p><?php esc_html_e( 'Follow these steps to set up your site. Each button opens the right setting with a live preview. Press Publish there to save.', 'zopra' ); ?></p>

		<?php foreach ( $steps as $number => $step ) : ?>
			<div class="card">
				<h2><?php echo esc_html( ( $number + 1 ) . '. ' . $step[0] ); ?></h2>
				<p><?php echo esc_html( $step[1] ); ?></p>
				<p><a class="button button-primary" href="<?php echo esc_url( zopra_customizer_url( $step[2], $step[3] ) ); ?>"><?php echo esc_html( $step[4] ); ?></a></p>
			</div>
		<?php endforeach; ?>

		<div class="card">
			<h2><?php esc_html_e( 'Build pages with Elementor (optional)', 'zopra' ); ?></h2>
			<?php if ( did_action( 'elementor/loaded' ) ) : ?>
				<p><?php esc_html_e( 'Elementor is active. Pages you make with it use the full screen width by themselves.', 'zopra' ); ?></p>
				<p><?php esc_html_e( 'To use your Zopra colors and fonts in Elementor, open Elementor > Settings and tick "Disable Default Colors" and "Disable Default Fonts".', 'zopra' ); ?></p>
			<?php else : ?>
				<p><?php esc_html_e( 'Zopra works well without Elementor. If you like to build pages by drag and drop, you can install the free Elementor plugin from WordPress.org.', 'zopra' ); ?></p>
				<?php if ( current_user_can( 'install_plugins' ) ) : ?>
					<p><a class="button" href="<?php echo esc_url( admin_url( 'plugin-install.php?tab=search&type=term&s=elementor' ) ); ?>"><?php esc_html_e( 'Find Elementor', 'zopra' ); ?></a></p>
				<?php endif; ?>
			<?php endif; ?>
		</div>

		<div class="card">
			<h2><?php esc_html_e( 'Change one page only', 'zopra' ); ?></h2>
			<p><?php esc_html_e( 'Edit the page and find the "Zopra page options" box in the settings sidebar. There you can hide the title, header or footer, change the width and choose a sidebar.', 'zopra' ); ?></p>
		</div>
	</div>
	<?php
}

/**
 * Point to the guide right after the theme is switched on.
 */
function zopra_welcome_notice() {
	global $pagenow;

	// WordPress adds "activated" to the address; it is only read here.
	if ( 'themes.php' !== $pagenow || ! isset( $_GET['activated'] ) || ! current_user_can( 'edit_theme_options' ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return;
	}
	?>
	<div class="notice notice-info is-dismissible">
		<p>
			<?php esc_html_e( 'Thank you for choosing Zopra.', 'zopra' ); ?>
			<a href="<?php echo esc_url( admin_url( 'themes.php?page=zopra-guide' ) ); ?>"><?php esc_html_e( 'Open the setup guide', 'zopra' ); ?></a>
		</p>
	</div>
	<?php
}
add_action( 'admin_notices', 'zopra_welcome_notice' );
