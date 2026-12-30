<?php
/**
 * Theme supports, menus, widget areas, styles and scripts.
 *
 * @package Zopra
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register theme supports and menus.
 */
function zopra_setup() {
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support(
		'custom-logo',
		array(
			'width'       => 300,
			'height'      => 100,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);

	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/editor.css' );

	$colors  = array(
		'primary' => array( 'color_primary', __( 'Primary', 'zopra' ) ),
		'accent'  => array( 'color_accent', __( 'Accent', 'zopra' ) ),
		'heading' => array( 'color_heading', __( 'Headings', 'zopra' ) ),
		'text'    => array( 'color_text', __( 'Text', 'zopra' ) ),
		'surface' => array( 'color_surface', __( 'Light background', 'zopra' ) ),
		'base'    => array( 'color_bg', __( 'Page background', 'zopra' ) ),
	);
	$palette = array();
	foreach ( $colors as $slug => $color ) {
		$palette[] = array(
			'name'  => $color[1],
			'slug'  => 'zopra-' . $slug,
			'color' => zopra_get( $color[0] ),
		);
	}
	add_theme_support( 'editor-color-palette', $palette );

	register_nav_menus(
		array(
			'primary' => __( 'Header menu', 'zopra' ),
			'footer'  => __( 'Footer menu', 'zopra' ),
		)
	);
}
add_action( 'after_setup_theme', 'zopra_setup' );

/**
 * Width that WordPress uses for embeds and large images.
 */
function zopra_content_width() {
	$GLOBALS['content_width'] = absint( zopra_get( 'container_width' ) );
}
add_action( 'after_setup_theme', 'zopra_content_width', 0 );

/**
 * Register the sidebar and the footer columns.
 */
function zopra_widgets_init() {
	$shared = array(
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h2 class="widget-title">',
		'after_title'   => '</h2>',
	);

	register_sidebar(
		array(
			'name'        => __( 'Sidebar', 'zopra' ),
			'id'          => 'sidebar-1',
			'description' => __( 'Shown beside pages and posts when you turn on a sidebar in Customize > Layout.', 'zopra' ),
		) + $shared
	);

	for ( $i = 1; $i <= 4; $i++ ) {
		register_sidebar(
			array(
				/* translators: %d: footer column number. */
				'name'        => sprintf( __( 'Footer column %d', 'zopra' ), $i ),
				'id'          => 'footer-' . $i,
				'description' => __( 'Shown in the footer. Choose how many columns to use in Customize > Footer.', 'zopra' ),
			) + $shared
		);
	}
}
add_action( 'widgets_init', 'zopra_widgets_init' );

/**
 * Load the front-end styles and script.
 */
function zopra_scripts() {
	$google = zopra_google_fonts_url();
	if ( $google ) {
		// The address holds the font versions, so no version number is added.
		wp_enqueue_style( 'zopra-google-fonts', $google, array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
	}

	wp_enqueue_style( 'zopra-style', get_template_directory_uri() . '/style.css', array(), ZOPRA_VERSION );
	wp_add_inline_style( 'zopra-style', zopra_font_face_css() . zopra_dynamic_css() );

	wp_enqueue_script(
		'zopra-theme',
		get_template_directory_uri() . '/assets/js/theme.js',
		array(),
		ZOPRA_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	zopra_cursor_script();

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'zopra_scripts' );

/**
 * Give the block editor the same colors and fonts as the site.
 *
 * @param array $settings Editor settings.
 * @return array
 */
function zopra_editor_settings( $settings ) {
	$settings['styles'][] = array( 'css' => zopra_font_face_css() . zopra_variables_css() );

	return $settings;
}
add_filter( 'block_editor_settings_all', 'zopra_editor_settings' );

/**
 * Load the chosen Google font in the block editor too.
 */
function zopra_editor_fonts() {
	$google = zopra_google_fonts_url();
	if ( is_admin() && $google ) {
		wp_enqueue_style( 'zopra-google-fonts', $google, array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
	}
}
add_action( 'enqueue_block_assets', 'zopra_editor_fonts' );
