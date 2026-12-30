<?php
/**
 * Fonts: the list people can choose from and how each one is loaded.
 *
 * System and bundled fonts load from the site itself. Google Fonts load from
 * Google only when the site owner picks one.
 *
 * @package Zopra
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * All fonts. "type" is system, local or google.
 *
 * @return array
 */
function zopra_fonts() {
	$sans   = 'system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans Bengali", sans-serif';
	$serif  = 'Georgia, "Times New Roman", serif';
	$google = array(
		// Latin.
		'poppins'            => array( 'Poppins', '400;500;600;700', $sans ),
		'roboto'             => array( 'Roboto', '400;500;600;700', $sans ),
		'lato'               => array( 'Lato', '400;700', $sans ),
		'montserrat'         => array( 'Montserrat', '400;500;600;700', $sans ),
		'nunito'             => array( 'Nunito', '400;500;600;700', $sans ),
		'raleway'            => array( 'Raleway', '400;500;600;700', $sans ),
		'work-sans'          => array( 'Work Sans', '400;500;600;700', $sans ),
		'dm-sans'            => array( 'DM Sans', '400;500;600;700', $sans ),
		'manrope'            => array( 'Manrope', '400;500;600;700', $sans ),
		'rubik'              => array( 'Rubik', '400;500;600;700', $sans ),
		'oswald'             => array( 'Oswald', '400;500;600;700', $sans ),
		'playfair-display'   => array( 'Playfair Display', '400;500;600;700', $serif ),
		'merriweather'       => array( 'Merriweather', '400;700', $serif ),
		'lora'               => array( 'Lora', '400;500;600;700', $serif ),
		// Bangla.
		'hind-siliguri'      => array( 'Hind Siliguri', '400;500;600;700', $sans ),
		'noto-sans-bengali'  => array( 'Noto Sans Bengali', '400;500;600;700', $sans ),
		'noto-serif-bengali' => array( 'Noto Serif Bengali', '400;500;600;700', $serif ),
		'baloo-da-2'         => array( 'Baloo Da 2', '400;500;600;700', $sans ),
	);

	$fonts = array(
		'system'        => array(
			'label' => 'System',
			'type'  => 'system',
			'stack' => $sans,
		),
		'serif'         => array(
			'label' => 'Georgia',
			'type'  => 'system',
			'stack' => $serif,
		),
		'source-sans-3' => array(
			'label' => 'Source Sans 3',
			'type'  => 'local',
			'range' => '200 900',
			'stack' => '"Source Sans 3", ' . $sans,
		),
		'inter'         => array(
			'label' => 'Inter',
			'type'  => 'local',
			'range' => '100 900',
			'stack' => '"Inter", ' . $sans,
		),
		'open-sans'     => array(
			'label' => 'Open Sans',
			'type'  => 'local',
			'range' => '300 800',
			'stack' => '"Open Sans", ' . $sans,
		),
	);

	foreach ( $google as $slug => $font ) {
		$fonts[ $slug ] = array(
			'label'   => $font[0],
			'type'    => 'google',
			'weights' => $font[1],
			'stack'   => '"' . $font[0] . '", ' . $font[2],
		);
	}

	return $fonts;
}

/**
 * The fonts in use, without duplicates: slug => font.
 *
 * @return array
 */
function zopra_active_fonts() {
	$fonts  = zopra_fonts();
	$active = array();

	foreach ( array( 'body_font', 'heading_font' ) as $key ) {
		$slug = zopra_get( $key );
		if ( isset( $fonts[ $slug ] ) ) {
			$active[ $slug ] = $fonts[ $slug ];
		}
	}

	return $active;
}

/**
 * CSS font stack for a font option.
 *
 * @param string $key body_font or heading_font.
 * @return string
 */
function zopra_font_stack( $key ) {
	$fonts = zopra_fonts();
	$slug  = zopra_get( $key );

	return isset( $fonts[ $slug ] ) ? $fonts[ $slug ]['stack'] : $fonts['system']['stack'];
}

/**
 * The @font-face rules for the bundled fonts in use.
 *
 * @return string
 */
function zopra_font_face_css() {
	$css    = '';
	$base   = get_template_directory_uri() . '/assets/fonts/';
	$ranges = array(
		'latin-ext' => 'U+0100-02BA,U+02BD-02C5,U+02C7-02CC,U+02CE-02D7,U+02DD-02FF,U+0304,U+0308,U+0329,U+1D00-1DBF,U+1E00-1E9F,U+1EF2-1EFF,U+2020,U+20A0-20AB,U+20AD-20C0,U+2113,U+2C60-2C7F,U+A720-A7FF',
		'latin'     => 'U+0000-00FF,U+0131,U+0152-0153,U+02BB-02BC,U+02C6,U+02DA,U+02DC,U+0304,U+0308,U+0329,U+2000-206F,U+20AC,U+2122,U+2191,U+2193,U+2212,U+2215,U+FEFF,U+FFFD',
	);

	foreach ( zopra_active_fonts() as $slug => $font ) {
		if ( 'local' !== $font['type'] ) {
			continue;
		}
		foreach ( $ranges as $subset => $range ) {
			$css .= sprintf(
				'@font-face{font-family:"%1$s";font-style:normal;font-weight:%2$s;font-display:swap;src:url(%3$s) format("woff2");unicode-range:%4$s}',
				$font['label'],
				$font['range'],
				esc_url( $base . $slug . '-' . $subset . '-wght-normal.woff2' ),
				$range
			);
		}
	}

	return $css;
}

/**
 * Google Fonts stylesheet address, or an empty string when none is in use.
 *
 * @return string
 */
function zopra_google_fonts_url() {
	$families = array();

	foreach ( zopra_active_fonts() as $font ) {
		if ( 'google' === $font['type'] ) {
			$families[] = 'family=' . rawurlencode( $font['label'] ) . ':wght@' . $font['weights'];
		}
	}

	return $families ? 'https://fonts.googleapis.com/css2?' . implode( '&', $families ) . '&display=swap' : '';
}

/**
 * Preload the bundled font files that every page needs.
 *
 * @param array $resources Resources to preload.
 * @return array
 */
function zopra_preload_fonts( $resources ) {
	foreach ( zopra_active_fonts() as $slug => $font ) {
		if ( 'local' === $font['type'] ) {
			$resources[] = array(
				'href'        => get_template_directory_uri() . '/assets/fonts/' . $slug . '-latin-wght-normal.woff2',
				'as'          => 'font',
				'type'        => 'font/woff2',
				'crossorigin' => 'anonymous',
			);
		}
	}

	return $resources;
}
add_filter( 'wp_preload_resources', 'zopra_preload_fonts' );

/**
 * Connect early to the Google font server when a Google font is in use.
 *
 * @param array  $urls URLs for the hint.
 * @param string $type Hint type.
 * @return array
 */
function zopra_font_hints( $urls, $type ) {
	if ( 'preconnect' === $type && zopra_google_fonts_url() ) {
		$urls[] = array(
			'href'        => 'https://fonts.gstatic.com',
			'crossorigin' => 'anonymous',
		);
	}

	return $urls;
}
add_filter( 'wp_resource_hints', 'zopra_font_hints', 10, 2 );
