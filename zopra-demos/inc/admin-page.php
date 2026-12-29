<?php
/**
 * Appearance > Zopra demos: import a demo or remove it.
 *
 * @package ZopraDemos
 */

namespace ZopraDemos;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const PAGE   = 'zopra-demos';
const ACTION = 'zopra_demos';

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
	add_theme_page( __( 'Zopra demos', 'zopra-demos' ), __( 'Zopra demos', 'zopra-demos' ), 'manage_options', PAGE, __NAMESPACE__ . '\admin_page' );
}
add_action( 'admin_menu', __NAMESPACE__ . '\admin_menu' );

/**
 * Add a link to the page in the plugin list.
 *
 * @param array $links Links under the plugin name.
 * @return array
 */
function plugin_links( $links ) {
	array_unshift( $links, sprintf( '<a href="%s">%s</a>', esc_url( admin_url( 'themes.php?page=' . PAGE ) ), esc_html__( 'Demos', 'zopra-demos' ) ) );

	return $links;
}
add_filter( 'plugin_action_links_zopra-demos/zopra-demos.php', __NAMESPACE__ . '\plugin_links' );

/**
 * Load the page's style and script.
 *
 * @param string $hook Current admin page.
 */
function admin_assets( $hook ) {
	if ( 'appearance_page_' . PAGE !== $hook ) {
		return;
	}

	wp_enqueue_style( 'zopra-demos-admin', ZOPRA_DEMOS_URL . 'assets/css/admin.css', array(), ZOPRA_DEMOS_VERSION );
	wp_enqueue_script( 'zopra-demos-admin', ZOPRA_DEMOS_URL . 'assets/js/admin.js', array(), ZOPRA_DEMOS_VERSION, array( 'in_footer' => true ) );
	wp_localize_script(
		'zopra-demos-admin',
		'zopraDemos',
		array(
			'url'      => admin_url( 'admin-ajax.php' ),
			'action'   => ACTION,
			'nonce'    => wp_create_nonce( ACTION ),
			'progress' => __( 'Importing. Please keep this page open.', 'zopra-demos' ),
			'removing' => __( 'Removing the demo.', 'zopra-demos' ),
			'confirm'  => __( 'Move the demo pages and sections to the trash, also the ones you edited, and bring back your old settings?', 'zopra-demos' ),
			'nothing'  => __( 'Choose at least one thing to import.', 'zopra-demos' ),
			'failed'   => __( 'The import stopped. Press Import to go on from here.', 'zopra-demos' ),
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
		<h1><?php esc_html_e( 'Zopra demos', 'zopra-demos' ); ?></h1>
		<p><?php esc_html_e( 'Choose a demo, press Import, and then change the text and pictures with Elementor.', 'zopra-demos' ); ?></p>

		<?php
		if ( ! function_exists( 'zopra_defaults' ) ) :
			?>
			<div class="notice notice-info inline"><p><?php esc_html_e( 'The Zopra theme is not active. The pages will work, but the demo cannot set the menu, header and colors.', 'zopra-demos' ); ?></p></div>
			<?php
		endif;

		$demos = demos();
		if ( is_wp_error( $demos ) ) {
			problem( __( 'The demos cannot be loaded now. Please try again later.', 'zopra-demos' ) . ' ' . $demos->get_error_message() );
			$demos = array();
		}
		foreach ( $demos as $id => $demo ) {
			if ( is_wp_error( $demo ) ) {
				problem( $demo->get_error_message() );
			} else {
				demo_card( $id, Importer::load( $id ) );
			}
		}

		// Imported demos that are not on the server now can still be removed.
		foreach ( get_option( Importer::OPTION, array() ) as $id => $record ) {
			if ( ! isset( $demos[ $id ] ) || is_wp_error( $demos[ $id ] ) ) {
				?>
				<form class="zopra-demo" data-demo="<?php echo esc_attr( $id ); ?>">
					<div>
						<h2><?php echo esc_html( $record['name'] ); ?></h2>
						<p><button type="button" class="button button-hero" data-remove><?php esc_html_e( 'Remove this demo', 'zopra-demos' ); ?></button></p>
						<p class="zopra-demo__status" role="status"></p>
					</div>
				</form>
				<?php
			}
		}
		?>
		<p>
			<a class="button" href="<?php echo esc_url( wp_nonce_url( admin_url( 'themes.php?page=' . PAGE . '&zopra-refresh=1' ), 'zopra_refresh' ) ); ?>"><?php esc_html_e( 'Look for new demos', 'zopra-demos' ); ?></a>
		</p>
		<p class="description">
			<?php
			/* translators: %s: address of the demo server. */
			echo esc_html( sprintf( __( 'The demos and their pictures come from %s, the site of the makers of Zopra. Nothing about your site is sent there except its IP address and yours.', 'zopra-demos' ), wp_parse_url( server_url(), PHP_URL_HOST ) ) );
			?>
		</p>
		<noscript><p><?php esc_html_e( 'Please turn on JavaScript in your browser to import a demo.', 'zopra-demos' ); ?></p></noscript>
	</div>
	<?php
}

/**
 * Print a warning.
 *
 * @param string $text Text.
 */
function problem( $text ) {
	echo '<div class="notice notice-warning inline"><p>' . esc_html( $text ) . '</p></div>';
}

/**
 * Forget the saved list, so that new demos show up at once.
 */
function refresh() {
	if ( isset( $_GET['zopra-refresh'] ) && check_admin_referer( 'zopra_refresh' ) ) {
		delete_transient( 'zopra_demos_list' );
		wp_safe_redirect( admin_url( 'themes.php?page=' . PAGE ) );
		exit;
	}
}
add_action( 'admin_init', __NAMESPACE__ . '\refresh' );

/**
 * Print one demo.
 *
 * @param string   $id       Demo ID.
 * @param Importer $importer Its importer.
 */
function demo_card( $id, $importer ) {
	$demo    = $importer->demo();
	$missing = missing_plugins( $demo );
	?>
	<form class="zopra-demo" data-demo="<?php echo esc_attr( $id ); ?>">
		<img src="<?php echo esc_url( server_url() . $id . '/preview.webp' ); ?>" alt="" width="640" height="480">

		<div>
			<h2><?php echo esc_html( $demo['name'] ); ?></h2>
			<p><?php echo esc_html( $demo['description'] ); ?></p>

			<h3><?php esc_html_e( 'Plugins', 'zopra-demos' ); ?></h3>
			<?php plugin_list( $demo ); ?>

			<fieldset>
				<legend><?php esc_html_e( 'Pages', 'zopra-demos' ); ?></legend>
				<?php foreach ( $demo['pages'] as $page => $title ) : ?>
					<label><input type="checkbox" name="pages[]" value="<?php echo esc_attr( $page ); ?>" checked> <?php echo esc_html( $title ); ?></label>
				<?php endforeach; ?>
			</fieldset>

			<fieldset>
				<legend><?php esc_html_e( 'More', 'zopra-demos' ); ?></legend>
				<label><input type="checkbox" name="sections" value="1" checked> <?php esc_html_e( 'Sections for your own pages. You find them in Elementor under Templates.', 'zopra-demos' ); ?></label>
				<label><input type="checkbox" name="settings" value="1" checked> <?php esc_html_e( 'Menu, home page, header and colors. This replaces your current ones.', 'zopra-demos' ); ?></label>
			</fieldset>

			<p>
				<button type="submit" class="button button-primary button-hero"<?php disabled( (bool) $missing ); ?>><?php esc_html_e( 'Import', 'zopra-demos' ); ?></button>
				<?php if ( $importer->is_imported() ) : ?>
					<button type="button" class="button button-hero" data-remove><?php esc_html_e( 'Remove this demo', 'zopra-demos' ); ?></button>
				<?php endif; ?>
			</p>
			<p class="description">
				<?php
				if ( $missing ) {
					/* translators: %s: plugin names. */
					echo esc_html( sprintf( __( 'Activate these plugins first: %s.', 'zopra-demos' ), implode( ', ', $missing ) ) );
				} elseif ( $importer->is_imported() ) {
					esc_html_e( 'This demo is on your site. Importing again only adds what is missing and does not change pages you already have.', 'zopra-demos' );
				} else {
					esc_html_e( 'Your own pages stay as they are. You can remove the demo later and get your old settings back.', 'zopra-demos' );
				}
				?>
			</p>

			<progress max="1" value="0" hidden aria-label="<?php esc_attr_e( 'Import progress', 'zopra-demos' ); ?>"></progress>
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
			<?php esc_html_e( 'The demo is ready.', 'zopra-demos' ); ?>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'View your site', 'zopra-demos' ); ?></a> |
			<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=page' ) ); ?>"><?php esc_html_e( 'Edit the pages', 'zopra-demos' ); ?></a>
		<?php else : ?>
			<?php esc_html_e( 'The demo was removed. Its pages are in the trash, and its pictures are still in your media library.', 'zopra-demos' ); ?>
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
		wp_send_json_error( __( 'You are not allowed to import demos.', 'zopra-demos' ), 403 );
	}

	$demo = isset( $_POST['demo'] ) ? sanitize_key( $_POST['demo'] ) : '';
	$task = isset( $_POST['task'] ) ? sanitize_key( $_POST['task'] ) : '';
	if ( 'remove' === $task ) {
		Importer::imported( $demo )->undo();
		wp_send_json_success();
	}

	$importer = Importer::load( $demo );
	if ( ! $importer || missing_plugins( $importer->demo() ) ) {
		wp_send_json_error( __( 'This demo cannot be imported now.', 'zopra-demos' ), 400 );
	}

	if ( 'steps' === $task ) {
		$pages = isset( $_POST['pages'] ) ? array_map( 'sanitize_key', (array) $_POST['pages'] ) : array();
		wp_send_json_success( $importer->steps( $pages, ! empty( $_POST['sections'] ), ! empty( $_POST['settings'] ) ) );
	}

	$result = $importer->run( isset( $_POST['step'] ) ? sanitize_text_field( wp_unslash( $_POST['step'] ) ) : '' );
	if ( is_wp_error( $result ) ) {
		wp_send_json_error( $result->get_error_message(), 500 );
	}
	wp_send_json_success();
}
add_action( 'wp_ajax_' . ACTION, __NAMESPACE__ . '\ajax' );
