<?php
/**
 * Imports a demo in small steps and can undo it.
 *
 * A demo is a folder with:
 * - demo.json      name, plugins (true when the demo cannot do without it), pages, menu, theme settings and images;
 * - pages/*.json   one file for each page, in the format of Elementor's own template export;
 * - sections.json  sections for the Elementor template library (optional);
 * - images/        pictures;
 * - preview.webp   picture for the demo list.
 *
 * Text values in these files may hold {{page:home}} (address of an imported page).
 * A Shortcode widget with {{form}} becomes a Contact Form 7 form. Without that plugin, the whole section is left out.
 * An image is written as { "url": "{{image:hero.webp}}" } and gets its media library ID by itself.
 *
 * @package ZopraDemos
 */

namespace ZopraDemos;

use WP_Error;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Importer for one demo.
 */
class Importer {

	const OPTION     = 'zopra_demos_imports';
	const PAGE_META  = '_zopra_demos_page';
	const IMAGE_META = '_zopra_demos_image';
	const FORM_META  = '_zopra_demos_form';

	/**
	 * Demo ID, which is also its folder name.
	 *
	 * @var string
	 */
	private $id;

	/**
	 * Folder of the demo.
	 *
	 * @var string
	 */
	private $dir;

	/**
	 * Content of demo.json.
	 *
	 * @var array
	 */
	private $demo;

	/**
	 * What was imported before and which settings it replaced.
	 *
	 * @var array
	 */
	private $record;

	/**
	 * All demos: ID => folder.
	 *
	 * @return array
	 */
	public static function folders() {
		$folders = array();
		foreach ( (array) glob( ZOPRA_DEMOS_DIR . 'demos/*/demo.json' ) as $file ) {
			$folders[ basename( dirname( $file ) ) ] = dirname( $file );
		}

		/**
		 * Lets another plugin add its own demo folders.
		 *
		 * @param array $folders Demo ID => full path of its folder.
		 */
		return apply_filters( 'zopra_demos_folders', $folders );
	}

	/**
	 * Load a demo.
	 *
	 * @param string $id Demo ID.
	 * @return Importer|null Null when there is no such demo.
	 */
	public static function load( $id ) {
		$folders = self::folders();
		if ( ! isset( $folders[ $id ] ) ) {
			return null;
		}

		$importer       = new self();
		$importer->id   = $id;
		$importer->dir  = trailingslashit( $folders[ $id ] );
		$importer->demo = $importer->read( 'demo.json' );
		$records        = get_option( self::OPTION, array() );

		$importer->record = isset( $records[ $id ] ) ? $records[ $id ] : array();

		return $importer->demo ? $importer : null;
	}

	/**
	 * Content of demo.json.
	 *
	 * @return array
	 */
	public function demo() {
		return $this->demo;
	}

	/**
	 * Folder of the demo.
	 *
	 * @return string
	 */
	public function dir() {
		return $this->dir;
	}

	/**
	 * Whether something from this demo is on the site.
	 *
	 * @return bool
	 */
	public function is_imported() {
		return (bool) $this->record;
	}

	/**
	 * The steps of an import, in order. Each one is a separate request, so slow servers do not time out.
	 *
	 * @param array $pages    Chosen page IDs.
	 * @param bool  $sections Whether to add the sections to the template library.
	 * @param bool  $settings Whether to change the menu, home page, colors and header.
	 * @return array
	 */
	public function steps( $pages, $sections, $settings ) {
		$pages = array_values( array_intersect( array_keys( $this->demo['pages'] ), $pages ) );
		$steps = array();

		if ( $pages || $sections ) {
			foreach ( $this->demo['images'] as $image ) {
				$steps[] = 'image:' . $image;
			}
		}
		if ( $pages && class_exists( 'WPCF7_ContactForm' ) ) {
			$steps[] = 'form:';
		}
		// All pages are created before they are filled, so that they can link to each other.
		foreach ( array( 'create', 'fill' ) as $action ) {
			foreach ( $pages as $page ) {
				$steps[] = $action . ':' . $page;
			}
		}
		if ( $sections ) {
			$steps[] = 'sections:';
		}
		if ( $settings ) {
			$steps[] = 'settings:';
		}

		return $steps;
	}

	/**
	 * Run one step.
	 *
	 * @param string $step Step from steps().
	 * @return true|WP_Error
	 */
	public function run( $step ) {
		list( $action, $target ) = array_pad( explode( ':', $step, 2 ), 2, '' );

		if ( 'image' === $action && in_array( $target, $this->demo['images'], true ) ) {
			$result = $this->import_image( $target );
		} elseif ( 'create' === $action && isset( $this->demo['pages'][ $target ] ) ) {
			$result = $this->create_page( $target );
		} elseif ( 'fill' === $action && isset( $this->demo['pages'][ $target ] ) ) {
			$result = $this->fill_page( $target );
		} elseif ( 'form' === $action ) {
			$result = $this->create_form();
		} elseif ( 'sections' === $action ) {
			$result = $this->import_sections();
		} elseif ( 'settings' === $action ) {
			$result = $this->apply_settings();
		} else {
			$result = new WP_Error( 'zopra_step', __( 'This step does not exist.', 'zopra-demos' ) );
		}

		return is_wp_error( $result ) ? $result : true;
	}

	/**
	 * Undo the import: pages, sections and the form go to the trash and replaced settings come back.
	 *
	 * Settings that were changed again after the import stay as they are. Pictures stay in
	 * the media library, because other pages may use them by now.
	 */
	public function undo() {
		$record = $this->record;

		foreach ( array( 'pages', 'sections', 'forms' ) as $type ) {
			foreach ( isset( $record[ $type ] ) ? $record[ $type ] : array() as $post_id ) {
				if ( get_post( $post_id ) && 'trash' !== get_post_status( $post_id ) ) {
					wp_trash_post( $post_id );
				}
			}
		}

		foreach ( isset( $record['settings'] ) ? $record['settings'] : array() as $key => $change ) {
			list( $type, $name ) = explode( ':', $key, 2 );
			if ( $this->get_setting( $type, $name ) === $change['new'] ) {
				$this->set_setting( $type, $name, $change['old'] );
			}
		}

		// Last, because WordPress also clears the menu's place in the header.
		if ( ! empty( $record['menu'] ) ) {
			wp_delete_nav_menu( $record['menu'] );
		}

		$records = get_option( self::OPTION, array() );
		unset( $records[ $this->id ] );
		update_option( self::OPTION, $records, false );
		$this->record = array();
	}

	/**
	 * Read a JSON file of the demo.
	 *
	 * @param string $file File name inside the demo folder.
	 * @return array
	 */
	private function read( $file ) {
		$path = $this->dir . $file;
		$data = is_readable( $path ) ? json_decode( file_get_contents( $path ), true ) : null; // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- A file on this server.

		return is_array( $data ) ? $data : array();
	}

	/**
	 * Save the record of this demo.
	 */
	private function save_record() {
		$records              = get_option( self::OPTION, array() );
		$records[ $this->id ] = $this->record;
		update_option( self::OPTION, $records, false );
	}

	/**
	 * ID of a post that was imported before and is not in the trash.
	 *
	 * @param string $type  Post type.
	 * @param string $meta  Meta key that marks it.
	 * @param string $value Name inside the demo.
	 * @return int
	 */
	private function find( $type, $meta, $value ) {
		$found = get_posts(
			array(
				'post_type'      => $type,
				'post_status'    => array( 'publish', 'draft', 'pending', 'private', 'future', 'inherit' ),
				'posts_per_page' => 1,
				'fields'         => 'ids',
				'meta_key'       => $meta, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- Runs only during an import.
				'meta_value'     => $this->id . '/' . $value, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value -- Same.
			)
		);

		return $found ? (int) $found[0] : 0;
	}

	/**
	 * Copy a picture of the demo to the media library, once.
	 *
	 * @param string $name File name.
	 * @return int|WP_Error
	 */
	private function import_image( $name ) {
		$found = $this->find( 'attachment', self::IMAGE_META, $name );
		if ( $found ) {
			return $found;
		}

		$path = $this->dir . 'images/' . basename( $name );
		if ( ! is_readable( $path ) ) {
			/* translators: %s: file name. */
			return new WP_Error( 'zopra_image', sprintf( __( 'The picture %s is missing from the plugin.', 'zopra-demos' ), $name ) );
		}

		require_once ABSPATH . 'wp-admin/includes/image.php';

		$upload = wp_upload_bits( 'zopra-' . $this->id . '-' . basename( $name ), null, file_get_contents( $path ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- A file on this server.
		if ( ! empty( $upload['error'] ) ) {
			return new WP_Error( 'zopra_image', $upload['error'] );
		}

		$image_id = wp_insert_attachment(
			array(
				'post_title'     => ucfirst( str_replace( '-', ' ', pathinfo( $name, PATHINFO_FILENAME ) ) ),
				'post_mime_type' => $upload['type'],
				'post_status'    => 'inherit',
			),
			$upload['file'],
			0,
			true
		);
		if ( is_wp_error( $image_id ) ) {
			return $image_id;
		}

		update_post_meta( $image_id, self::IMAGE_META, $this->id . '/' . $name );
		wp_update_attachment_metadata( $image_id, wp_generate_attachment_metadata( $image_id, $upload['file'] ) );

		return $image_id;
	}

	/**
	 * Create the contact form, once. It is Contact Form 7's own standard form.
	 *
	 * @return int|WP_Error
	 */
	private function create_form() {
		$found = $this->find( 'wpcf7_contact_form', self::FORM_META, 'contact' );
		if ( $found || ! class_exists( 'WPCF7_ContactForm' ) ) {
			return $found;
		}

		$form    = \WPCF7_ContactForm::get_template( array( 'title' => $this->demo['name'] . ' form' ) );
		$form_id = $form->save();
		if ( ! $form_id ) {
			return new WP_Error( 'zopra_form', __( 'The contact form could not be created.', 'zopra-demos' ) );
		}

		update_post_meta( $form_id, self::FORM_META, $this->id . '/contact' );
		$this->record['forms'] = array( $form_id );
		$this->save_record();

		return $form_id;
	}

	/**
	 * Shortcode of the contact form.
	 *
	 * @return string Empty when there is no form.
	 */
	private function form_shortcode() {
		$form_id = $this->find( 'wpcf7_contact_form', self::FORM_META, 'contact' );
		$form    = $form_id && function_exists( 'wpcf7_contact_form' ) ? wpcf7_contact_form( $form_id ) : null;

		return $form ? $form->shortcode() : '';
	}

	/**
	 * Create an empty page. A page that is already there stays as it is.
	 *
	 * @param string $page Page ID inside the demo.
	 * @return int|WP_Error
	 */
	private function create_page( $page ) {
		$found = $this->find( 'page', self::PAGE_META, $page );
		if ( $found ) {
			return $found;
		}

		$page_id = wp_insert_post(
			array(
				'post_type'      => 'page',
				'post_title'     => $this->demo['pages'][ $page ],
				'post_name'      => $page,
				'post_status'    => 'draft',
				'comment_status' => 'closed',
			),
			true
		);
		if ( is_wp_error( $page_id ) ) {
			return $page_id;
		}

		update_post_meta( $page_id, self::PAGE_META, $this->id . '/' . $page );
		$this->record['pages'][ $page ] = $page_id;
		$this->save_record();

		return $page_id;
	}

	/**
	 * Fill a page and publish it. Only new, empty pages are filled.
	 *
	 * @param string $page Page ID inside the demo.
	 * @return true|WP_Error
	 */
	private function fill_page( $page ) {
		$page_id = $this->find( 'page', self::PAGE_META, $page );
		$error   = new WP_Error(
			'zopra_page',
			/* translators: %s: page name. */
			sprintf( __( 'The page "%s" could not be saved.', 'zopra-demos' ), $this->demo['pages'][ $page ] )
		);
		if ( ! $page_id ) {
			return $error;
		}
		if ( get_post_meta( $page_id, '_elementor_data', true ) ) {
			return true;
		}

		$data     = $this->read( 'pages/' . $page . '.json' );
		$document = \Elementor\Plugin::$instance->documents->get( $page_id );
		if ( ! $data || ! $document ) {
			return $error;
		}

		// Published first, because Elementor keeps the elements of a draft in a separate autosave.
		$published = wp_update_post(
			array(
				'ID'          => $page_id,
				'post_status' => 'publish',
			),
			true
		);
		if ( is_wp_error( $published ) ) {
			return $published;
		}

		$page_settings = isset( $data['page_settings'] ) ? $data['page_settings'] : array();
		if ( ! function_exists( 'zopra_defaults' ) ) {
			// Zopra gives Elementor pages the full width by itself. Other themes need Elementor's own template for that.
			$page_settings['template'] = 'elementor_header_footer';
		}

		$document->set_is_built_with_elementor( true );
		$saved = $document->save(
			array(
				'elements' => $this->prepare( $data['content'] ),
				'settings' => $page_settings,
			)
		);

		return $saved ? true : $error;
	}

	/**
	 * Add the sections to Elementor > Templates > Saved templates.
	 *
	 * @return true|WP_Error
	 */
	private function import_sections() {
		$source = \Elementor\Plugin::$instance->templates_manager->get_source( 'local' );

		foreach ( $this->read( 'sections.json' ) as $section ) {
			$name = sanitize_title( $section['title'] );
			if ( $this->find( 'elementor_library', self::PAGE_META, $name ) ) {
				continue;
			}

			$template_id = $source->save_item(
				array(
					'title'   => $this->demo['name'] . ': ' . $section['title'],
					'type'    => 'container',
					'content' => $this->prepare( $section['content'] ),
				)
			);
			if ( is_wp_error( $template_id ) ) {
				return $template_id;
			}

			update_post_meta( $template_id, self::PAGE_META, $this->id . '/' . $name );
			$this->record['sections'][ $name ] = $template_id;
			$this->save_record();
		}

		return true;
	}

	/**
	 * Create the menu, set the home page, and change the theme's settings.
	 *
	 * @return true|WP_Error
	 */
	private function apply_settings() {
		$menu_id = $this->create_menu();
		if ( is_wp_error( $menu_id ) ) {
			return $menu_id;
		}

		$home_id = $this->find( 'page', self::PAGE_META, $this->demo['home'] );
		if ( $home_id ) {
			$this->change( 'option', 'page_on_front', $home_id );
			$this->change( 'option', 'show_on_front', 'page' );
		}

		// Elementor then uses the theme's colors and fonts instead of its own.
		$this->change( 'option', 'elementor_disable_color_schemes', 'yes' );
		$this->change( 'option', 'elementor_disable_typography_schemes', 'yes' );

		if ( function_exists( 'zopra_defaults' ) ) {
			$known = zopra_defaults();
			foreach ( $this->demo['theme'] as $name => $value ) {
				if ( isset( $known[ $name ] ) ) {
					$this->change( 'mod', 'zopra_' . $name, $this->fill_tokens( $value ) );
				}
			}
			if ( $menu_id ) {
				$locations            = $this->get_setting( 'mod', 'nav_menu_locations' );
				$locations            = is_array( $locations ) ? $locations : array();
				$locations['primary'] = $menu_id;
				$this->change( 'mod', 'nav_menu_locations', $locations );
			}
		}

		$this->save_record();
		\Elementor\Plugin::$instance->files_manager->clear_cache();

		return true;
	}

	/**
	 * Create a menu with the imported pages, once.
	 *
	 * @return int|WP_Error Menu ID, or 0 when there is no page for it.
	 */
	private function create_menu() {
		if ( ! empty( $this->record['menu'] ) && wp_get_nav_menu_object( $this->record['menu'] ) ) {
			return $this->record['menu'];
		}

		$pages = array();
		foreach ( $this->demo['menu'] as $page ) {
			$page_id = $this->find( 'page', self::PAGE_META, $page );
			if ( $page_id ) {
				$pages[ $page ] = $page_id;
			}
		}
		if ( ! $pages ) {
			return 0;
		}

		$name   = $this->demo['name'];
		$number = 1;
		while ( wp_get_nav_menu_object( $name ) ) {
			$name = $this->demo['name'] . ' ' . ( ++$number );
		}
		$menu_id = wp_create_nav_menu( $name );
		if ( is_wp_error( $menu_id ) ) {
			return $menu_id;
		}
		$this->record['menu'] = $menu_id;
		$this->save_record();

		foreach ( $pages as $page => $page_id ) {
			wp_update_nav_menu_item(
				$menu_id,
				0,
				array(
					'menu-item-title'     => $this->demo['pages'][ $page ],
					'menu-item-object'    => 'page',
					'menu-item-object-id' => $page_id,
					'menu-item-type'      => 'post_type',
					'menu-item-status'    => 'publish',
				)
			);
		}

		return $menu_id;
	}

	/**
	 * Change a setting and remember the old value for undo().
	 *
	 * @param string $type  option or mod.
	 * @param string $name  Setting name.
	 * @param mixed  $value New value.
	 */
	private function change( $type, $name, $value ) {
		$key = $type . ':' . $name;
		$old = $this->get_setting( $type, $name );

		$this->set_setting( $type, $name, $value );

		// A second import must not remember the first import's value as the old one.
		if ( isset( $this->record['settings'][ $key ] ) && $this->record['settings'][ $key ]['new'] === $old ) {
			$old = $this->record['settings'][ $key ]['old'];
		}
		$this->record['settings'][ $key ] = array(
			'old' => $old,
			'new' => $this->get_setting( $type, $name ),
		);
	}

	/**
	 * Read a setting.
	 *
	 * @param string $type option or mod.
	 * @param string $name Setting name.
	 * @return mixed Null when it is not set.
	 */
	private function get_setting( $type, $name ) {
		return 'mod' === $type ? get_theme_mod( $name, null ) : get_option( $name, null );
	}

	/**
	 * Write a setting. Null removes it.
	 *
	 * @param string $type  option or mod.
	 * @param string $name  Setting name.
	 * @param mixed  $value Value.
	 */
	private function set_setting( $type, $name, $value ) {
		if ( 'mod' === $type ) {
			if ( null === $value ) {
				remove_theme_mod( $name );
			} else {
				set_theme_mod( $name, $value );
			}
		} elseif ( null === $value ) {
			delete_option( $name );
		} else {
			update_option( $name, $value );
		}
	}

	/**
	 * Make demo content ready for this site: new element IDs, real links and real pictures.
	 *
	 * @param mixed $data Content from a demo file.
	 * @return mixed
	 */
	private function prepare( $data ) {
		if ( ! is_array( $data ) ) {
			return $this->fill_tokens( $data );
		}

		if ( isset( $data['elType'] ) ) {
			$data['id'] = \Elementor\Utils::generate_random_string();
		}
		if ( isset( $data['url'] ) && is_string( $data['url'] ) && preg_match( '/^{{image:(.+)}}$/', $data['url'], $match ) ) {
			$data['id'] = $this->find( 'attachment', self::IMAGE_META, $match[1] );
		}

		if ( isset( $data[0]['elType'] ) && ! $this->form_shortcode() ) {
			$data = array_values(
				array_filter(
					$data,
					function ( $element ) {
						return false === strpos( (string) wp_json_encode( $element ), '{{form}}' );
					}
				)
			);
		}

		return array_map( array( $this, 'prepare' ), $data );
	}

	/**
	 * Replace {{page:…}} and {{image:…}} in a text.
	 *
	 * @param mixed $value Value.
	 * @return mixed
	 */
	private function fill_tokens( $value ) {
		if ( ! is_string( $value ) || false === strpos( $value, '{{' ) ) {
			return $value;
		}

		$value = str_replace( '{{form}}', $this->form_shortcode(), $value );

		return preg_replace_callback(
			'/{{(page|image):([^}]+)}}/',
			function ( $found ) {
				if ( 'image' === $found[1] ) {
					return (string) wp_get_attachment_url( $this->find( 'attachment', self::IMAGE_META, $found[2] ) );
				}
				$page_id = $this->find( 'page', self::PAGE_META, $found[2] );

				// A page that was not chosen gets an empty link target instead of a broken one.
				return $page_id ? $this->address( $page_id ) : '#';
			},
			$value
		);
	}

	/**
	 * Address of a page, also while it is still a draft.
	 *
	 * @param int $page_id Page ID.
	 * @return string
	 */
	private function address( $page_id ) {
		require_once ABSPATH . 'wp-admin/includes/post.php';

		if ( 'publish' === get_post_status( $page_id ) ) {
			return get_permalink( $page_id );
		}
		list( $link, $name ) = get_sample_permalink( $page_id );

		return str_replace( array( '%pagename%', '%postname%' ), $name, $link );
	}
}
