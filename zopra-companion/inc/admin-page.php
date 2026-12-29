<?php
/**
 * Appearance > Zopra demos: import a demo or remove it.
 *
 * @package ZopraCompanion
 */

namespace ZopraCompanion;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const PAGE   = 'zopra-demos';
const ACTION = 'zopra_companion';

/**
 * Whether the current user may import: it adds pages and files and changes theme settings.
 *
 * @return bool
 */
function can_import() {
	return current_user_can( 'edit_theme_options' ) && current_user_can( 'manage_options' ) && current_user_can( 'publish_pages' ) && current_user_can( 'upload_files' );
}

/**
 * Add the page.
 */
function admin_menu() {
	add_theme_page( __( 'Zopra demos', 'zopra-companion' ), __( 'Zopra demos', 'zopra-companion' ), 'manage_options', PAGE, __NAMESPACE__ . '\admin_page' );
}
add_action( 'admin_menu', __NAMESPACE__ . '\admin_menu' );

/**
 * Add a link to the page in the plugin list.
 *
 * @param array $links Links under the plugin name.
 * @return array
 */
function plugin_links( $links ) {
	array_unshift( $links, sprintf( '<a href="%s">%s</a>', esc_url( admin_url( 'themes.php?page=' . PAGE ) ), esc_html__( 'Demos', 'zopra-companion' ) ) );

	return $links;
}
add_filter( 'plugin_action_links_zopra-companion/zopra-companion.php', __NAMESPACE__ . '\plugin_links' );

/**
 * Load the page's style and script.
 *
 * @param string $hook Current admin page.
 */
function admin_assets( $hook ) {
	if ( 'appearance_page_' . PAGE !== $hook ) {
		return;
	}

	wp_enqueue_style( 'zopra-companion-admin', ZOPRA_COMPANION_URL . 'assets/css/admin.css', array(), ZOPRA_COMPANION_VERSION );
	wp_enqueue_script( 'zopra-companion-admin', ZOPRA_COMPANION_URL . 'assets/js/admin.js', array(), ZOPRA_COMPANION_VERSION, array( 'in_footer' => true ) );
	wp_localize_script(
		'zopra-companion-admin',
		'zopraCompanion',
		array(
			'url'      => admin_url( 'admin-ajax.php' ),
			'action'   => ACTION,
			'nonce'    => wp_create_nonce( ACTION ),
			'progress' => __( 'Importing. Please keep this page open.', 'zopra-companion' ),
			'removing' => __( 'Removing the demo.', 'zopra-companion' ),
			'confirm'  => __( 'Move the demo pages and sections to the trash, also the ones you edited, and bring back your old settings?', 'zopra-companion' ),
			'nothing'  => __( 'Choose at least one thing to import.', 'zopra-companion' ),
			'failed'   => __( 'The import stopped. Press Import to go on from here.', 'zopra-companion' ),
		)
	);
}
add_action( 'admin_enqueue_scripts', __NAMESPACE__ . '\admin_assets' );

/**
 * Print the page.
 */
function admin_page() {
	?>
	<div class="wrap zopra-demos">
		<h1><?php esc_html_e( 'Zopra demos', 'zopra-companion' ); ?></h1>
		<p><?php esc_html_e( 'Choose a demo, press Import, and then change the text and pictures with Elementor.', 'zopra-companion' ); ?></p>

		<?php if ( ! did_action( 'elementor/loaded' ) ) : ?>
			<div class="notice notice-warning inline"><p><?php esc_html_e( 'The demos are made with Elementor. Please install and activate the free Elementor plugin first.', 'zopra-companion' ); ?></p></div>
			<?php
			echo '</div>';
			return;
		endif;

		if ( ! function_exists( 'zopra_defaults' ) ) :
			?>
			<div class="notice notice-info inline"><p><?php esc_html_e( 'The Zopra theme is not active. The pages will work, but the demo cannot set the menu, header and colors.', 'zopra-companion' ); ?></p></div>
			<?php
		endif;

		foreach ( array_keys( Importer::folders() ) as $id ) {
			$importer = Importer::load( $id );
			if ( $importer ) {
				demo_card( $id, $importer );
			}
		}
		?>
		<noscript><p><?php esc_html_e( 'Please turn on JavaScript in your browser to import a demo.', 'zopra-companion' ); ?></p></noscript>
	</div>
	<?php
}

/**
 * Print one demo.
 *
 * @param string   $id       Demo ID.
 * @param Importer $importer Its importer.
 */
function demo_card( $id, $importer ) {
	$demo    = $importer->demo();
	$preview = $importer->dir() . 'preview.webp';
	?>
	<form class="zopra-demo" data-demo="<?php echo esc_attr( $id ); ?>">
		<?php if ( is_readable( $preview ) ) : ?>
			<img src="<?php echo esc_url( plugins_url( 'preview.webp', $preview ) ); ?>" alt="" width="640" height="480">
		<?php endif; ?>

		<div>
			<h2><?php echo esc_html( $demo['name'] ); ?></h2>
			<p><?php echo esc_html( $demo['description'] ); ?></p>

			<fieldset>
				<legend><?php esc_html_e( 'Pages', 'zopra-companion' ); ?></legend>
				<?php foreach ( $demo['pages'] as $page => $title ) : ?>
					<label><input type="checkbox" name="pages[]" value="<?php echo esc_attr( $page ); ?>" checked> <?php echo esc_html( $title ); ?></label>
				<?php endforeach; ?>
			</fieldset>

			<fieldset>
				<legend><?php esc_html_e( 'More', 'zopra-companion' ); ?></legend>
				<label><input type="checkbox" name="sections" value="1" checked> <?php esc_html_e( 'Sections for your own pages. You find them in Elementor under Templates.', 'zopra-companion' ); ?></label>
				<label><input type="checkbox" name="settings" value="1" checked> <?php esc_html_e( 'Menu, home page, header and colors. This replaces your current ones.', 'zopra-companion' ); ?></label>
			</fieldset>

			<p>
				<button type="submit" class="button button-primary button-hero"><?php esc_html_e( 'Import', 'zopra-companion' ); ?></button>
				<?php if ( $importer->is_imported() ) : ?>
					<button type="button" class="button button-hero" data-remove><?php esc_html_e( 'Remove this demo', 'zopra-companion' ); ?></button>
				<?php endif; ?>
			</p>
			<p class="description">
				<?php
				if ( $importer->is_imported() ) {
					esc_html_e( 'This demo is on your site. Importing again only adds what is missing and does not change pages you already have.', 'zopra-companion' );
				} else {
					esc_html_e( 'Your own pages stay as they are. You can remove the demo later and get your old settings back.', 'zopra-companion' );
				}
				?>
			</p>

			<progress max="1" value="0" hidden aria-label="<?php esc_attr_e( 'Import progress', 'zopra-companion' ); ?>"></progress>
			<p class="zopra-demo__status" role="status"></p>
		</div>
	</form>
	<?php
}

/**
 * Print the result after the page reloads.
 */
function admin_notice() {
	// The address only chooses which of two fixed messages to show.
	$done = isset( $_GET['zopra-done'] ) ? sanitize_key( $_GET['zopra-done'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( ! $done || 'appearance_page_' . PAGE !== get_current_screen()->id ) {
		return;
	}
	?>
	<div class="notice notice-success is-dismissible"><p>
		<?php if ( 'import' === $done ) : ?>
			<?php esc_html_e( 'The demo is ready.', 'zopra-companion' ); ?>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'View your site', 'zopra-companion' ); ?></a> |
			<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=page' ) ); ?>"><?php esc_html_e( 'Edit the pages', 'zopra-companion' ); ?></a>
		<?php else : ?>
			<?php esc_html_e( 'The demo was removed. Its pages are in the trash, and its pictures are still in your media library.', 'zopra-companion' ); ?>
		<?php endif; ?>
	</p></div>
	<?php
}
add_action( 'admin_notices', __NAMESPACE__ . '\admin_notice' );

/**
 * Answer the page's requests: make the list of steps, run one step, or remove a demo.
 */
function ajax() {
	check_ajax_referer( ACTION, 'nonce' );
	if ( ! can_import() ) {
		wp_send_json_error( __( 'You are not allowed to import demos.', 'zopra-companion' ), 403 );
	}

	$importer = Importer::load( isset( $_POST['demo'] ) ? sanitize_key( $_POST['demo'] ) : '' );
	if ( ! $importer || ! did_action( 'elementor/loaded' ) ) {
		wp_send_json_error( __( 'This demo cannot be imported now.', 'zopra-companion' ), 400 );
	}

	$task = isset( $_POST['task'] ) ? sanitize_key( $_POST['task'] ) : '';
	if ( 'steps' === $task ) {
		$pages = isset( $_POST['pages'] ) ? array_map( 'sanitize_key', (array) $_POST['pages'] ) : array();
		wp_send_json_success( $importer->steps( $pages, ! empty( $_POST['sections'] ), ! empty( $_POST['settings'] ) ) );
	}
	if ( 'remove' === $task ) {
		$importer->undo();
		wp_send_json_success();
	}

	$result = $importer->run( isset( $_POST['step'] ) ? sanitize_text_field( wp_unslash( $_POST['step'] ) ) : '' );
	if ( is_wp_error( $result ) ) {
		wp_send_json_error( $result->get_error_message(), 500 );
	}
	wp_send_json_success();
}
add_action( 'wp_ajax_' . ACTION, __NAMESPACE__ . '\ajax' );
