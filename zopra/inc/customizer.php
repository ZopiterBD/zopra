<?php
/**
 * Customizer: every option, with a short instruction and a live preview.
 *
 * @package Zopra
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Ready color sets. Choosing one fills in the color options.
 *
 * @return array
 */
function zopra_palettes() {
	$sets = array(
		// Label, primary, accent, dark, text, hover, light background, footer text.
		'violet' => array( __( 'Violet', 'zopra' ), '#8000ff', '#de00ff', '#020a2e', '#525a7c', '#5b00b5', '#f4edff', '#c9cdea' ),
		'ocean'  => array( __( 'Ocean', 'zopra' ), '#0a66c2', '#00a3bf', '#0b2239', '#4a5b6c', '#07488a', '#eaf4fb', '#c3d3e2' ),
		'forest' => array( __( 'Forest', 'zopra' ), '#1f7a4d', '#c98a00', '#10291d', '#4c5e54', '#165737', '#edf6f0', '#c5d6cc' ),
		'sunset' => array( __( 'Sunset', 'zopra' ), '#c2410c', '#e11d72', '#2a1410', '#665550', '#8a2e09', '#fff3ec', '#e2cfc7' ),
		'mono'   => array( __( 'Black and white', 'zopra' ), '#1a1a1a', '#6b6b6b', '#111111', '#555555', '#444444', '#f3f3f3', '#cccccc' ),
	);

	$palettes = array();
	foreach ( $sets as $slug => $set ) {
		$palettes[ $slug ] = array(
			'label'  => $set[0],
			'colors' => array(
				'color_primary'    => $set[1],
				'color_accent'     => $set[2],
				'color_heading'    => $set[3],
				'color_text'       => $set[4],
				'color_link'       => $set[1],
				'color_link_hover' => $set[5],
				'color_surface'    => $set[6],
				'btn_bg'           => $set[1],
				'btn_hover_bg'     => $set[5],
				'header_text'      => $set[3],
				'header_hover'     => $set[1],
				'topbar_bg'        => $set[3],
				'footer_bg'        => $set[3],
				'footer_text'      => $set[7],
			),
		);
	}

	return $palettes;
}

/**
 * Sections: id => title and instruction.
 *
 * @return array
 */
function zopra_customizer_sections() {
	return array(
		'colors'  => array( __( 'Colors', 'zopra' ), __( 'Pick a ready color set first. Then change any single color below if you want to.', 'zopra' ) ),
		'fonts'   => array( __( 'Fonts', 'zopra' ), __( 'Choose one font for text and one for headings. Fonts marked "Fast" load from your own site, so pages open faster.', 'zopra' ) ),
		'layout'  => array( __( 'Layout', 'zopra' ), __( 'Set how wide the content is and where the sidebar goes. You can change this for one page in the "Zopra page options" box when you edit that page.', 'zopra' ) ),
		'buttons' => array( __( 'Buttons', 'zopra' ), __( 'These settings change every button of the theme and the block editor. Elementor buttons follow them too when you turn off the default colors and fonts in Elementor > Settings.', 'zopra' ) ),
		'header'  => array( __( 'Header', 'zopra' ), __( 'The header is the top part with your logo and menu. To choose the menu links, go back and open Menus.', 'zopra' ) ),
		'topbar'  => array( __( 'Top bar', 'zopra' ), __( 'A thin line above the header for a short message, phone number and email.', 'zopra' ) ),
		'footer'  => array( __( 'Footer', 'zopra' ), __( 'The footer is the bottom part of every page. To fill the columns, go back, open Widgets and add blocks to "Footer column 1" to "Footer column 4".', 'zopra' ) ),
		'blog'    => array( __( 'Blog', 'zopra' ), __( 'Choose how the list of posts and single posts look. Open your blog page in the preview to see the changes.', 'zopra' ) ),
		'social'  => array( __( 'Social profiles', 'zopra' ), __( 'Paste the full address of each profile. Leave a box empty to hide its icon. The icons show in the top bar and footer.', 'zopra' ) ),
	);
}

/**
 * Controls: option name => array( section, type, label, instruction, extra ).
 *
 * Extra holds: choices, min, max, step, unit, and "if" (show only when that option is on).
 *
 * @return array
 */
function zopra_customizer_controls() {
	$sidebars = array(
		'none'  => __( 'No sidebar', 'zopra' ),
		'left'  => __( 'Left', 'zopra' ),
		'right' => __( 'Right', 'zopra' ),
	);
	$widths   = array(
		'contained' => __( 'Normal width', 'zopra' ),
		'narrow'    => __( 'Narrow, for reading', 'zopra' ),
		'full'      => __( 'Full width, edge to edge', 'zopra' ),
	);
	$fonts    = array();
	foreach ( zopra_fonts() as $slug => $font ) {
		$fonts[ $slug ] = 'google' === $font['type'] ? $font['label'] : $font['label'] . ' (' . __( 'Fast', 'zopra' ) . ')';
	}
	$size = array(
		'min'  => 14,
		'max'  => 90,
		'unit' => 'px',
	);

	$controls = array(
		// Logo, in the core "Site Identity" section.
		'logo_width'         => array(
			'title_tagline',
			'range',
			__( 'Logo width on computers', 'zopra' ),
			'',
			array(
				'min'  => 30,
				'max'  => 400,
				'unit' => 'px',
			),
		),
		'logo_width_mobile'  => array(
			'title_tagline',
			'range',
			__( 'Logo width on phones', 'zopra' ),
			'',
			array(
				'min'  => 30,
				'max'  => 260,
				'unit' => 'px',
			),
		),
		'logo_alt'           => array( 'title_tagline', 'media', __( 'Logo for the transparent header', 'zopra' ), __( 'Optional. A light logo that shows when the header is transparent.', 'zopra' ) ),
		'show_title'         => array( 'title_tagline', 'checkbox', __( 'Show the site title', 'zopra' ), __( 'Turn this off if your logo already has the name.', 'zopra' ) ),
		'show_tagline'       => array( 'title_tagline', 'checkbox', __( 'Show the tagline', 'zopra' ) ),

		// Colors.
		'palette'            => array( 'colors', 'palette', __( 'Ready color sets', 'zopra' ), __( 'This also changes the button, header and footer colors.', 'zopra' ) ),
		'color_primary'      => array( 'colors', 'color', __( 'Primary', 'zopra' ), __( 'Your main brand color. Links and buttons follow it until you give them their own color.', 'zopra' ) ),
		'color_accent'       => array( 'colors', 'color', __( 'Accent', 'zopra' ), __( 'A second brand color for small details.', 'zopra' ) ),
		'color_heading'      => array( 'colors', 'color', __( 'Headings', 'zopra' ) ),
		'color_text'         => array( 'colors', 'color', __( 'Text', 'zopra' ), __( 'Keep it dark on a light background so it is easy to read.', 'zopra' ) ),
		'color_link'         => array( 'colors', 'color', __( 'Links', 'zopra' ) ),
		'color_link_hover'   => array( 'colors', 'color', __( 'Links under the mouse', 'zopra' ) ),
		'color_bg'           => array( 'colors', 'color', __( 'Page background', 'zopra' ) ),
		'color_surface'      => array( 'colors', 'color', __( 'Light background', 'zopra' ), __( 'Used behind boxes such as the author box.', 'zopra' ) ),
		'color_border'       => array( 'colors', 'color', __( 'Lines and borders', 'zopra' ) ),

		// Fonts.
		'body_font'          => array( 'fonts', 'select', __( 'Text font', 'zopra' ), __( 'For Bangla text choose Hind Siliguri, Noto Sans Bengali, Noto Serif Bengali or Baloo Da 2. Fonts without "Fast" load from Google, which receives your visitors\' IP address.', 'zopra' ), array( 'choices' => $fonts ) ),
		'heading_font'       => array( 'fonts', 'select', __( 'Heading font', 'zopra' ), __( 'Using the same font as the text keeps the site fastest.', 'zopra' ), array( 'choices' => $fonts ) ),
		'body_size'          => array(
			'fonts',
			'range',
			__( 'Text size', 'zopra' ),
			'',
			array(
				'min'  => 14,
				'max'  => 24,
				'unit' => 'px',
			),
		),
		'body_line'          => array(
			'fonts',
			'range',
			__( 'Space between text lines', 'zopra' ),
			'',
			array(
				'min'  => 1.2,
				'max'  => 2.2,
				'step' => 0.05,
			),
		),
		'heading_weight'     => array(
			'fonts',
			'select',
			__( 'Heading thickness', 'zopra' ),
			'',
			array(
				'choices' => array(
					400 => __( 'Normal', 'zopra' ),
					500 => __( 'Medium', 'zopra' ),
					600 => __( 'Semi bold', 'zopra' ),
					700 => __( 'Bold', 'zopra' ),
				),
			),
		),
		'heading_line'       => array(
			'fonts',
			'range',
			__( 'Space between heading lines', 'zopra' ),
			'',
			array(
				'min'  => 0.9,
				'max'  => 1.8,
				'step' => 0.05,
			),
		),
		'h1_size'            => array( 'fonts', 'range', __( 'Heading 1 size', 'zopra' ), __( 'Sizes are for computers. Large headings get smaller on phones by themselves.', 'zopra' ), $size ),
		'h2_size'            => array( 'fonts', 'range', __( 'Heading 2 size', 'zopra' ), '', $size ),
		'h3_size'            => array( 'fonts', 'range', __( 'Heading 3 size', 'zopra' ), '', $size ),
		'h4_size'            => array( 'fonts', 'range', __( 'Heading 4 size', 'zopra' ), '', $size ),
		'h5_size'            => array( 'fonts', 'range', __( 'Heading 5 size', 'zopra' ), '', $size ),
		'h6_size'            => array( 'fonts', 'range', __( 'Heading 6 size', 'zopra' ), '', $size ),

		// Layout.
		'container_width'    => array(
			'layout',
			'range',
			__( 'Site width', 'zopra' ),
			__( 'The widest the content can be. 1200 suits most sites.', 'zopra' ),
			array(
				'min'  => 800,
				'max'  => 1800,
				'step' => 10,
				'unit' => 'px',
			),
		),
		'narrow_width'       => array(
			'layout',
			'range',
			__( 'Narrow width', 'zopra' ),
			__( 'Used by pages and posts with the narrow layout.', 'zopra' ),
			array(
				'min'  => 500,
				'max'  => 1100,
				'step' => 10,
				'unit' => 'px',
			),
		),
		'content_gap'        => array(
			'layout',
			'range',
			__( 'Space above and below the content', 'zopra' ),
			'',
			array(
				'min'  => 0,
				'max'  => 160,
				'unit' => 'px',
			),
		),
		'page_layout'        => array( 'layout', 'select', __( 'Page width', 'zopra' ), '', array( 'choices' => $widths ) ),
		'post_layout'        => array( 'layout', 'select', __( 'Post width', 'zopra' ), '', array( 'choices' => $widths ) ),
		'elementor_full'     => array( 'layout', 'checkbox', __( 'Full width for Elementor pages', 'zopra' ), __( 'Pages made with Elementor use the whole screen width and hide the page title by themselves.', 'zopra' ) ),
		'page_sidebar'       => array( 'layout', 'select', __( 'Sidebar on pages', 'zopra' ), __( 'A sidebar shows only after you add blocks to it: go back, open Widgets, then Sidebar.', 'zopra' ), array( 'choices' => $sidebars ) ),
		'post_sidebar'       => array( 'layout', 'select', __( 'Sidebar on posts', 'zopra' ), '', array( 'choices' => $sidebars ) ),
		'archive_sidebar'    => array( 'layout', 'select', __( 'Sidebar on the blog and archives', 'zopra' ), '', array( 'choices' => $sidebars ) ),
		'breadcrumbs'        => array( 'layout', 'checkbox', __( 'Show breadcrumbs', 'zopra' ), __( 'Small links above the title that show where the visitor is, such as Home / Blog.', 'zopra' ) ),
		'to_top'             => array( 'layout', 'checkbox', __( 'Show the "Back to top" button', 'zopra' ) ),

		// Buttons.
		'btn_bg'             => array( 'buttons', 'color', __( 'Background', 'zopra' ) ),
		'btn_text'           => array( 'buttons', 'color', __( 'Text', 'zopra' ) ),
		'btn_hover_bg'       => array( 'buttons', 'color', __( 'Background under the mouse', 'zopra' ) ),
		'btn_hover_text'     => array( 'buttons', 'color', __( 'Text under the mouse', 'zopra' ) ),
		'btn_radius'         => array(
			'buttons',
			'range',
			__( 'Round corners', 'zopra' ),
			__( '0 gives square corners, 50 gives a pill shape.', 'zopra' ),
			array(
				'min'  => 0,
				'max'  => 50,
				'unit' => 'px',
			),
		),
		'btn_x'              => array(
			'buttons',
			'range',
			__( 'Space left and right', 'zopra' ),
			'',
			array(
				'min'  => 8,
				'max'  => 60,
				'unit' => 'px',
			),
		),
		'btn_y'              => array(
			'buttons',
			'range',
			__( 'Space above and below', 'zopra' ),
			'',
			array(
				'min'  => 6,
				'max'  => 30,
				'unit' => 'px',
			),
		),

		// Header.
		'header_layout'      => array(
			'header',
			'select',
			__( 'Header style', 'zopra' ),
			'',
			array(
				'choices' => array(
					'left'   => __( 'Logo left, menu right', 'zopra' ),
					'split'  => __( 'Logo left, menu in the middle', 'zopra' ),
					'center' => __( 'Logo on top, menu below', 'zopra' ),
				),
			),
		),
		'header_sticky'      => array( 'header', 'checkbox', __( 'Keep the header on screen while scrolling', 'zopra' ) ),
		'header_line'        => array( 'header', 'checkbox', __( 'Show a thin line under the header', 'zopra' ) ),
		'header_height'      => array(
			'header',
			'range',
			__( 'Header height', 'zopra' ),
			'',
			array(
				'min'  => 50,
				'max'  => 160,
				'unit' => 'px',
			),
		),
		'header_bg'          => array( 'header', 'color', __( 'Background', 'zopra' ) ),
		'header_text'        => array( 'header', 'color', __( 'Text and menu links', 'zopra' ) ),
		'header_hover'       => array( 'header', 'color', __( 'Current link and link under the mouse', 'zopra' ) ),
		'header_search'      => array( 'header', 'checkbox', __( 'Show a search icon', 'zopra' ) ),
		'header_btn'         => array( 'header', 'checkbox', __( 'Show a button', 'zopra' ), __( 'For example "Get a Free Quote".', 'zopra' ) ),
		'header_btn_text'    => array( 'header', 'text', __( 'Button text', 'zopra' ), '', array( 'if' => 'header_btn' ) ),
		'header_btn_url'     => array( 'header', 'url', __( 'Button link', 'zopra' ), __( 'Paste a full address, such as https://example.com/contact/', 'zopra' ), array( 'if' => 'header_btn' ) ),
		'header_btn_new'     => array( 'header', 'checkbox', __( 'Open the button link in a new tab', 'zopra' ), '', array( 'if' => 'header_btn' ) ),
		'menu_breakpoint'    => array(
			'header',
			'range',
			__( 'Use the phone menu below this screen width', 'zopra' ),
			__( 'Raise this number if your menu has many links and does not fit on one line.', 'zopra' ),
			array(
				'min'  => 480,
				'max'  => 1400,
				'step' => 10,
				'unit' => 'px',
			),
		),
		'header_transparent' => array(
			'header',
			'select',
			__( 'Transparent header', 'zopra' ),
			__( 'The header lies over the first section. Use it when that section has a dark picture or color.', 'zopra' ),
			array(
				'choices' => array(
					'none'  => __( 'Off', 'zopra' ),
					'front' => __( 'Home page only', 'zopra' ),
					'all'   => __( 'All pages', 'zopra' ),
				),
			),
		),
		'header_over_text'   => array( 'header', 'color', __( 'Text color of the transparent header', 'zopra' ) ),

		// Top bar.
		'topbar'             => array( 'topbar', 'checkbox', __( 'Show the top bar', 'zopra' ) ),
		'topbar_text'        => array( 'topbar', 'text', __( 'Message', 'zopra' ), '', array( 'if' => 'topbar' ) ),
		'topbar_phone'       => array( 'topbar', 'text', __( 'Phone number', 'zopra' ), '', array( 'if' => 'topbar' ) ),
		'topbar_email'       => array( 'topbar', 'email', __( 'Email', 'zopra' ), '', array( 'if' => 'topbar' ) ),
		'topbar_social'      => array( 'topbar', 'checkbox', __( 'Show social icons', 'zopra' ), '', array( 'if' => 'topbar' ) ),
		'topbar_bg'          => array( 'topbar', 'color', __( 'Background', 'zopra' ), '', array( 'if' => 'topbar' ) ),
		'topbar_color'       => array( 'topbar', 'color', __( 'Text', 'zopra' ), '', array( 'if' => 'topbar' ) ),

		// Footer.
		'footer_columns'     => array(
			'footer',
			'select',
			__( 'Number of columns', 'zopra' ),
			__( 'Empty columns stay hidden.', 'zopra' ),
			array(
				'choices' => array(
					0 => __( 'No columns', 'zopra' ),
					1 => '1',
					2 => '2',
					3 => '3',
					4 => '4',
				),
			),
		),
		'footer_layout'      => array(
			'footer',
			'select',
			__( 'Bottom line style', 'zopra' ),
			'',
			array(
				'choices' => array(
					'split'  => __( 'Text left, links right', 'zopra' ),
					'center' => __( 'Everything in the middle', 'zopra' ),
				),
			),
		),
		'footer_copyright'   => array( 'footer', 'textarea', __( 'Copyright text', 'zopra' ), __( 'Write {year} for the current year and {site} for your site name.', 'zopra' ) ),
		'footer_credit'      => array( 'footer', 'checkbox', __( 'Show the "Zopra theme" credit', 'zopra' ) ),
		'footer_social'      => array( 'footer', 'checkbox', __( 'Show social icons', 'zopra' ) ),
		'footer_bg'          => array( 'footer', 'color', __( 'Background', 'zopra' ) ),
		'footer_text'        => array( 'footer', 'color', __( 'Text', 'zopra' ) ),
		'footer_link'        => array( 'footer', 'color', __( 'Titles and links', 'zopra' ) ),

		// Blog.
		'blog_layout'        => array(
			'blog',
			'select',
			__( 'List style', 'zopra' ),
			'',
			array(
				'choices' => array(
					'grid' => __( 'Grid', 'zopra' ),
					'list' => __( 'List, picture on the side', 'zopra' ),
				),
			),
		),
		'blog_columns'       => array(
			'blog',
			'select',
			__( 'Grid columns', 'zopra' ),
			'',
			array(
				'choices' => array(
					1 => '1',
					2 => '2',
					3 => '3',
				),
			),
		),
		'blog_image'         => array( 'blog', 'checkbox', __( 'Show pictures in the list', 'zopra' ) ),
		'blog_excerpt'       => array(
			'blog',
			'range',
			__( 'Words in the short text', 'zopra' ),
			'',
			array(
				'min' => 5,
				'max' => 80,
			),
		),
		'blog_more'          => array( 'blog', 'checkbox', __( 'Show "Read more"', 'zopra' ) ),
		'meta_date'          => array( 'blog', 'checkbox', __( 'Show the date', 'zopra' ) ),
		'meta_author'        => array( 'blog', 'checkbox', __( 'Show the author', 'zopra' ) ),
		'meta_category'      => array( 'blog', 'checkbox', __( 'Show the category', 'zopra' ) ),
		'meta_comments'      => array( 'blog', 'checkbox', __( 'Show the number of comments', 'zopra' ) ),
		'single_image'       => array( 'blog', 'checkbox', __( 'Single post: show the main picture', 'zopra' ) ),
		'single_tags'        => array( 'blog', 'checkbox', __( 'Single post: show tags', 'zopra' ) ),
		'single_author'      => array( 'blog', 'checkbox', __( 'Single post: show the author box', 'zopra' ), __( 'It shows when the author has a biography in Users > Profile.', 'zopra' ) ),
		'single_nav'         => array( 'blog', 'checkbox', __( 'Single post: show previous and next links', 'zopra' ) ),
	);

	foreach ( zopra_social_networks() as $key => $name ) {
		$controls[ 'social_' . $key ] = array( 'social', 'url', $name, 'whatsapp' === $key ? __( 'For example https://wa.me/8801XXXXXXXXX', 'zopra' ) : '' );
	}

	return $controls;
}

/**
 * Checkbox value.
 *
 * @param mixed $value Value.
 * @return bool
 */
function zopra_sanitize_checkbox( $value ) {
	return (bool) $value;
}

/**
 * Value of a select: must be one of its choices.
 *
 * @param mixed                $value   Value.
 * @param WP_Customize_Setting $setting Setting.
 * @return mixed
 */
function zopra_sanitize_select( $value, $setting ) {
	$controls = zopra_customizer_controls();
	$key      = substr( $setting->id, 6 );

	return isset( $controls[ $key ][4]['choices'][ $value ] ) ? $value : $setting->default;
}

/**
 * Value of a slider: must be a number between its limits.
 *
 * @param mixed                $value   Value.
 * @param WP_Customize_Setting $setting Setting.
 * @return int|float
 */
function zopra_sanitize_range( $value, $setting ) {
	$controls = zopra_customizer_controls();
	$key      = substr( $setting->id, 6 );

	if ( ! is_numeric( $value ) || ! isset( $controls[ $key ] ) ) {
		return $setting->default;
	}

	return min( $controls[ $key ][4]['max'], max( $controls[ $key ][4]['min'], $value + 0 ) );
}

/**
 * Register the sections, settings and controls.
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 */
function zopra_customize_register( $wp_customize ) {
	require_once get_template_directory() . '/inc/class-zopra-range-control.php';
	require_once get_template_directory() . '/inc/class-zopra-palette-control.php';

	$defaults = zopra_defaults();
	$css_map  = zopra_css_map();

	$wp_customize->add_panel(
		'zopra',
		array(
			'title'       => __( 'Zopra theme options', 'zopra' ),
			'description' => __( 'Change something and look at the preview. Nothing changes on your site until you press Publish.', 'zopra' ),
			'priority'    => 25,
		)
	);

	$priority = 10;
	foreach ( zopra_customizer_sections() as $id => $section ) {
		$wp_customize->add_section(
			'zopra_' . $id,
			array(
				'title'       => $section[0],
				'description' => $section[1],
				'panel'       => 'zopra',
				'priority'    => $priority,
			)
		);
		$priority += 10;
	}

	$sanitizers = array(
		'checkbox' => 'zopra_sanitize_checkbox',
		'select'   => 'zopra_sanitize_select',
		'range'    => 'zopra_sanitize_range',
		'color'    => 'sanitize_hex_color',
		'media'    => 'absint',
		'text'     => 'sanitize_text_field',
		'textarea' => 'wp_kses_post',
		'url'      => 'esc_url_raw',
		'email'    => 'sanitize_email',
	);

	$partials = array( 'header_btn_text', 'footer_copyright' );
	$priority = 60;

	foreach ( zopra_customizer_controls() as $key => $control ) {
		$id      = 'zopra_' . $key;
		$type    = $control[1];
		$extra   = isset( $control[4] ) ? $control[4] : array();
		$section = 'title_tagline' === $control[0] ? $control[0] : 'zopra_' . $control[0];
		$args    = array(
			'label'       => $control[2],
			'description' => isset( $control[3] ) ? $control[3] : '',
			'section'     => $section,
			'priority'    => $priority++,
		);

		// The color sets only fill in other options, so they store nothing.
		if ( 'palette' === $type ) {
			$wp_customize->add_control( new Zopra_Palette_Control( $wp_customize, $id, $args + array( 'settings' => array() ) ) );
			continue;
		}

		$wp_customize->add_setting(
			$id,
			array(
				'default'           => $defaults[ $key ],
				'sanitize_callback' => $sanitizers[ $type ],
				'transport'         => isset( $css_map[ $key ] ) || in_array( $key, $partials, true ) ? 'postMessage' : 'refresh',
			)
		);

		if ( isset( $extra['if'] ) ) {
			$parent                  = $extra['if'];
			$args['active_callback'] = static function () use ( $parent ) {
				return (bool) zopra_get( $parent );
			};
		}

		if ( 'color' === $type ) {
			$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, $id, $args ) );
		} elseif ( 'media' === $type ) {
			$wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, $id, $args + array( 'mime_type' => 'image' ) ) );
		} elseif ( 'range' === $type ) {
			$args['unit']        = isset( $extra['unit'] ) ? $extra['unit'] : '';
			$args['input_attrs'] = array(
				'min'  => $extra['min'],
				'max'  => $extra['max'],
				'step' => isset( $extra['step'] ) ? $extra['step'] : 1,
			);
			$wp_customize->add_control( new Zopra_Range_Control( $wp_customize, $id, $args ) );
		} else {
			$args['type'] = $type;
			if ( isset( $extra['choices'] ) ) {
				$args['choices'] = $extra['choices'];
			}
			$wp_customize->add_control( $id, $args );
		}
	}

	// Edit pencils in the preview, and updates without a reload.
	$wp_customize->get_setting( 'blogname' )->transport        = 'postMessage';
	$wp_customize->get_setting( 'blogdescription' )->transport = 'postMessage';

	if ( isset( $wp_customize->selective_refresh ) ) {
		$partial_args = array(
			'blogname'               => array( '.zopra-brand__name a', 'zopra_partial_name' ),
			'blogdescription'        => array( '.zopra-brand__line', 'zopra_partial_tagline' ),
			'zopra_footer_copyright' => array( '.zopra-copyright', 'zopra_copyright' ),
		);
		foreach ( $partial_args as $id => $partial ) {
			$wp_customize->selective_refresh->add_partial(
				$id,
				array(
					'selector'        => $partial[0],
					'render_callback' => $partial[1],
				)
			);
		}
		$wp_customize->selective_refresh->add_partial(
			'zopra_header_btn_text',
			array(
				'selector'            => '.zopra-header .zopra-button',
				'container_inclusive' => true,
				'render_callback'     => 'zopra_header_button',
			)
		);
	}
}
add_action( 'customize_register', 'zopra_customize_register' );

/**
 * Site title for the preview.
 */
function zopra_partial_name() {
	bloginfo( 'name' );
}

/**
 * Tagline for the preview.
 */
function zopra_partial_tagline() {
	bloginfo( 'description' );
}

/**
 * Script for the live preview.
 */
function zopra_customize_preview() {
	wp_enqueue_script( 'zopra-customize-preview', get_template_directory_uri() . '/assets/js/customize-preview.js', array( 'customize-preview' ), ZOPRA_VERSION, true );
	wp_add_inline_script( 'zopra-customize-preview', 'var zopraCssMap = ' . wp_json_encode( zopra_css_map() ) . ';', 'before' );
}
add_action( 'customize_preview_init', 'zopra_customize_preview' );

/**
 * Script and styles for the option panel.
 */
function zopra_customize_controls() {
	wp_enqueue_script( 'zopra-customize-controls', get_template_directory_uri() . '/assets/js/customize-controls.js', array( 'customize-controls' ), ZOPRA_VERSION, true );
	wp_add_inline_script( 'zopra-customize-controls', 'var zopraPalettes = ' . wp_json_encode( zopra_palettes() ) . ';', 'before' );
	wp_enqueue_style( 'zopra-customize-controls', get_template_directory_uri() . '/assets/css/customize-controls.css', array(), ZOPRA_VERSION );
}
add_action( 'customize_controls_enqueue_scripts', 'zopra_customize_controls' );
