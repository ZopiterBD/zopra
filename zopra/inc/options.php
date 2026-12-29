<?php
/**
 * Theme options: default values and the function that reads them.
 *
 * Every option is stored as a theme mod with the prefix "zopra_".
 *
 * @package Zopra
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default value of every option.
 *
 * @return array
 */
function zopra_defaults() {
	static $defaults = null;

	if ( null === $defaults ) {
		$defaults = array(
			// Logo.
			'logo_width'         => 150,
			'logo_width_mobile'  => 120,
			'logo_alt'           => 0,
			'show_title'         => true,
			'show_tagline'       => false,

			// Colors.
			'color_primary'      => '#8000ff',
			'color_accent'       => '#de00ff',
			'color_heading'      => '#020a2e',
			'color_text'         => '#525a7c',
			'color_link'         => '#8000ff',
			'color_link_hover'   => '#5b00b5',
			'color_bg'           => '#ffffff',
			'color_surface'      => '#f4edff',
			'color_border'       => '#dfe1ee',

			// Fonts.
			'body_font'          => 'source-sans-3',
			'heading_font'       => 'source-sans-3',
			'body_size'          => 18,
			'body_line'          => 1.6,
			'heading_weight'     => 600,
			'heading_line'       => 1.15,
			'h1_size'            => 54,
			'h2_size'            => 40,
			'h3_size'            => 30,
			'h4_size'            => 24,
			'h5_size'            => 20,
			'h6_size'            => 18,

			// Layout.
			'container_width'    => 1200,
			'narrow_width'       => 760,
			'content_gap'        => 64,
			'page_layout'        => 'contained',
			'post_layout'        => 'narrow',
			'page_sidebar'       => 'none',
			'post_sidebar'       => 'none',
			'archive_sidebar'    => 'none',
			'breadcrumbs'        => false,
			'to_top'             => true,

			// Buttons.
			'btn_bg'             => '#8000ff',
			'btn_text'           => '#ffffff',
			'btn_hover_bg'       => '#5b00b5',
			'btn_hover_text'     => '#ffffff',
			'btn_radius'         => 50,
			'btn_x'              => 28,
			'btn_y'              => 14,

			// Header.
			'header_layout'      => 'left',
			'header_sticky'      => true,
			'header_line'        => true,
			'header_height'      => 80,
			'header_bg'          => '#ffffff',
			'header_text'        => '#020a2e',
			'header_hover'       => '#8000ff',
			'header_search'      => false,
			'header_btn'         => false,
			'header_btn_text'    => '',
			'header_btn_url'     => '',
			'header_btn_new'     => false,
			'menu_breakpoint'    => 960,
			'header_transparent' => 'none',
			'header_over_text'   => '#ffffff',

			// Top bar.
			'topbar'             => false,
			'topbar_text'        => '',
			'topbar_phone'       => '',
			'topbar_email'       => '',
			'topbar_social'      => true,
			'topbar_bg'          => '#020a2e',
			'topbar_color'       => '#ffffff',

			// Footer.
			'footer_columns'     => 4,
			'footer_layout'      => 'split',
			'footer_bg'          => '#020a2e',
			'footer_text'        => '#c9cdea',
			'footer_link'        => '#ffffff',
			'footer_copyright'   => '© {year} {site}',
			'footer_credit'      => true,
			'footer_social'      => true,

			// Social profiles.
			'social_facebook'    => '',
			'social_instagram'   => '',
			'social_linkedin'    => '',
			'social_youtube'     => '',
			'social_x'           => '',
			'social_whatsapp'    => '',

			// Blog.
			'blog_layout'        => 'grid',
			'blog_columns'       => 3,
			'blog_image'         => true,
			'blog_excerpt'       => 24,
			'blog_more'          => true,
			'meta_date'          => true,
			'meta_author'        => true,
			'meta_category'      => true,
			'meta_comments'      => false,
			'single_image'       => true,
			'single_tags'        => true,
			'single_author'      => true,
			'single_nav'         => true,

			// Elementor.
			'elementor_full'     => true,
		);
	}

	return $defaults;
}

/**
 * Read one option.
 *
 * @param string $key Option name without the prefix.
 * @return mixed
 */
function zopra_get( $key ) {
	$defaults = zopra_defaults();
	$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';

	return get_theme_mod( 'zopra_' . $key, $default );
}

/**
 * Options that become a CSS variable: option name => array( variable, unit ).
 *
 * The page output and the live preview both use this list.
 *
 * @return array
 */
function zopra_css_map() {
	return array(
		'logo_width'        => array( '--zopra-logo-desktop', 'px' ),
		'logo_width_mobile' => array( '--zopra-logo-mobile', 'px' ),
		'color_primary'     => array( '--zopra-primary', '' ),
		'color_accent'      => array( '--zopra-accent', '' ),
		'color_heading'     => array( '--zopra-heading', '' ),
		'color_text'        => array( '--zopra-text', '' ),
		'color_link'        => array( '--zopra-link', '' ),
		'color_link_hover'  => array( '--zopra-link-hover', '' ),
		'color_bg'          => array( '--zopra-bg', '' ),
		'color_surface'     => array( '--zopra-surface', '' ),
		'color_border'      => array( '--zopra-border', '' ),
		'body_size'         => array( '--zopra-body-px', '' ),
		'body_line'         => array( '--zopra-body-line', '' ),
		'heading_weight'    => array( '--zopra-heading-weight', '' ),
		'heading_line'      => array( '--zopra-heading-line', '' ),
		'h1_size'           => array( '--zopra-h1', '' ),
		'h2_size'           => array( '--zopra-h2', '' ),
		'h3_size'           => array( '--zopra-h3', '' ),
		'h4_size'           => array( '--zopra-h4', '' ),
		'h5_size'           => array( '--zopra-h5', '' ),
		'h6_size'           => array( '--zopra-h6', '' ),
		'container_width'   => array( '--zopra-container', 'px' ),
		'narrow_width'      => array( '--zopra-narrow', 'px' ),
		'content_gap'       => array( '--zopra-gap-max', 'px' ),
		'btn_bg'            => array( '--zopra-btn-bg', '' ),
		'btn_text'          => array( '--zopra-btn-text', '' ),
		'btn_hover_bg'      => array( '--zopra-btn-hover-bg', '' ),
		'btn_hover_text'    => array( '--zopra-btn-hover-text', '' ),
		'btn_radius'        => array( '--zopra-btn-radius', 'px' ),
		'btn_x'             => array( '--zopra-btn-x', 'px' ),
		'btn_y'             => array( '--zopra-btn-y', 'px' ),
		'header_height'     => array( '--zopra-header-height', 'px' ),
		'header_bg'         => array( '--zopra-header-bg', '' ),
		'header_text'       => array( '--zopra-header-text', '' ),
		'header_hover'      => array( '--zopra-header-hover', '' ),
		'header_over_text'  => array( '--zopra-header-over-text', '' ),
		'topbar_bg'         => array( '--zopra-topbar-bg', '' ),
		'topbar_color'      => array( '--zopra-topbar-text', '' ),
		'footer_bg'         => array( '--zopra-footer-bg', '' ),
		'footer_text'       => array( '--zopra-footer-text', '' ),
		'footer_link'       => array( '--zopra-footer-link', '' ),
	);
}
