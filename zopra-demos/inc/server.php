<?php
/**
 * Reads demos from the demo server. Only this file contacts it.
 *
 * The server is a plain folder with files. index.json holds the list: { "demos": [ "agency" ] }.
 *
 * @package ZopraDemos
 */

namespace ZopraDemos;

use WP_Error;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Address of the demo server, with a slash at the end.
 *
 * @return string
 */
function server_url() {
	/**
	 * Lets developers use their own demo server.
	 *
	 * @param string $url Address of the folder that holds index.json.
	 */
	return trailingslashit( apply_filters( 'zopra_demos_server', 'https://zopiter.com/zopra-demos/' ) );
}

/**
 * Download a file.
 *
 * @param string $url   Address.
 * @param int    $limit Largest size in bytes.
 * @return string|WP_Error
 */
function download( $url, $limit ) {
	$response = wp_safe_remote_get(
		$url,
		array(
			'timeout'             => 30,
			'limit_response_size' => $limit + 1,
			// WordPress would send this site's address here. The server does not need it.
			'user-agent'          => 'Zopra Demos/' . ZOPRA_DEMOS_VERSION,
		)
	);
	if ( is_wp_error( $response ) ) {
		return $response;
	}

	$body = wp_remote_retrieve_body( $response );
	if ( 200 !== wp_remote_retrieve_response_code( $response ) || '' === $body || strlen( $body ) > $limit ) {
		/* translators: %s: address of a file. */
		return new WP_Error( 'zopra_download', sprintf( __( 'This file could not be downloaded: %s.', 'zopra-demos' ), $url ) );
	}

	return $body;
}

/**
 * Download a JSON file of the demo server.
 *
 * @param string $path File path on the demo server.
 * @return array|WP_Error
 */
function server_json( $path ) {
	// The number changes every five minutes, so that a cache in front of the server cannot hide new files for long.
	$body = download( add_query_arg( 't', floor( time() / ( 5 * MINUTE_IN_SECONDS ) ), server_url() . $path ), 4 * MB_IN_BYTES );
	if ( is_wp_error( $body ) ) {
		return $body;
	}

	$data = json_decode( $body, true );
	if ( ! is_array( $data ) ) {
		/* translators: %s: file name. */
		return new WP_Error( 'zopra_json', sprintf( __( 'The file %s on the demo server has a mistake in it.', 'zopra-demos' ), $path ) );
	}

	return $data;
}

/**
 * All demos on the server: ID => content of its demo.json, or an error. Kept for an hour.
 *
 * @return array|WP_Error
 */
function demos() {
	$demos = get_transient( 'zopra_demos_list' );
	if ( is_array( $demos ) ) {
		return $demos;
	}

	$index = server_json( 'index.json' );
	if ( is_wp_error( $index ) ) {
		return $index;
	}

	$demos  = array();
	$failed = false;
	foreach ( isset( $index['demos'] ) ? (array) $index['demos'] : array() as $id ) {
		if ( ! is_string( $id ) || sanitize_key( $id ) !== $id ) {
			continue;
		}
		$demo         = server_json( $id . '/demo.json' );
		$demos[ $id ] = is_wp_error( $demo ) ? $demo : clean_demo( $demo );
		$failed       = $failed || is_wp_error( $demo );
	}
	if ( $demos && ! $failed ) {
		set_transient( 'zopra_demos_list', $demos, HOUR_IN_SECONDS );
	}

	return $demos;
}

/**
 * Check demo.json and fill in what is missing.
 *
 * @param array $demo Content of demo.json.
 * @return array
 */
function clean_demo( $demo ) {
	$demo = wp_parse_args(
		$demo,
		array(
			'name'        => __( 'Demo', 'zopra-demos' ),
			'description' => '',
			'source'      => '',
			'plugins'     => array( 'elementor' => true ),
			'pages'       => array(),
			'home'        => '',
			'menu'        => array(),
			'images'      => array(),
			'theme'       => array(),
		)
	);

	foreach ( array( 'name', 'description', 'home' ) as $key ) {
		$demo[ $key ] = sanitize_text_field( $demo[ $key ] );
	}
	$demo['source']  = untrailingslashit( esc_url_raw( $demo['source'], array( 'http', 'https' ) ) );
	$demo['plugins'] = array_intersect_key( (array) $demo['plugins'], known_plugins() );
	$demo['theme']   = array_filter( (array) $demo['theme'], 'is_scalar' );
	$demo['menu']    = array_filter( (array) $demo['menu'], 'is_string' );
	$demo['images']  = array_values( preg_grep( '/^[a-z0-9][a-z0-9_-]*\.(webp|jpe?g|png|gif)$/i', array_filter( (array) $demo['images'], 'is_string' ) ) );

	$pages = array();
	foreach ( (array) $demo['pages'] as $id => $title ) {
		if ( is_string( $title ) && sanitize_key( $id ) === (string) $id ) {
			$pages[ $id ] = sanitize_text_field( $title );
		}
	}
	$demo['pages'] = $pages;

	return $demo;
}
