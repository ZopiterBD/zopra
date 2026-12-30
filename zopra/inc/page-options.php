<?php
/**
 * "Zopra page options" box in the editor: settings for one page only.
 *
 * @package Zopra
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Choices for the select fields. An empty value means "use the Customizer setting".
 *
 * @return array
 */
function zopra_page_option_choices() {
	return array(
		'layout'      => array(
			''          => __( 'Same as Customizer', 'zopra' ),
			'contained' => __( 'Normal width', 'zopra' ),
			'narrow'    => __( 'Narrow, for reading', 'zopra' ),
			'full'      => __( 'Full width, edge to edge', 'zopra' ),
		),
		'sidebar'     => array(
			''      => __( 'Same as Customizer', 'zopra' ),
			'none'  => __( 'No sidebar', 'zopra' ),
			'left'  => __( 'Left', 'zopra' ),
			'right' => __( 'Right', 'zopra' ),
		),
		'transparent' => array(
			''    => __( 'Same as Customizer', 'zopra' ),
			'on'  => __( 'Transparent', 'zopra' ),
			'off' => __( 'Normal', 'zopra' ),
		),
	);
}

/**
 * Read an option of the current page.
 *
 * @param string $key Option name.
 * @return string
 */
function zopra_page_option( $key ) {
	if ( ! is_singular() ) {
		return '';
	}

	$options = get_post_meta( get_queried_object_id(), '_zopra_page', true );

	return is_array( $options ) && isset( $options[ $key ] ) ? $options[ $key ] : '';
}

/**
 * Add the box to every public post type.
 */
function zopra_add_page_options() {
	$types = array_diff( get_post_types( array( 'public' => true ) ), array( 'attachment', 'elementor_library' ) );
	add_meta_box( 'zopra-page-options', __( 'Zopra page options', 'zopra' ), 'zopra_page_options_box', array_values( $types ), 'side' );
}
add_action( 'add_meta_boxes', 'zopra_add_page_options' );

/**
 * Print the box.
 *
 * @param WP_Post $post Post.
 */
function zopra_page_options_box( $post ) {
	$options = get_post_meta( $post->ID, '_zopra_page', true );
	$options = is_array( $options ) ? $options : array();
	$selects = array(
		'layout'      => __( 'Content width', 'zopra' ),
		'sidebar'     => __( 'Sidebar', 'zopra' ),
		'transparent' => __( 'Header', 'zopra' ),
	);
	$checks  = array(
		'hide_title'  => __( 'Hide the page title', 'zopra' ),
		'hide_header' => __( 'Hide the header', 'zopra' ),
		'hide_footer' => __( 'Hide the footer', 'zopra' ),
	);
	$choices = zopra_page_option_choices();

	wp_nonce_field( 'zopra_page_options', 'zopra_page_nonce' );
	echo '<p>' . esc_html__( 'These settings change this page only.', 'zopra' ) . '</p>';

	foreach ( $selects as $key => $label ) {
		$current = isset( $options[ $key ] ) ? $options[ $key ] : '';
		printf( '<p><label for="zopra-%1$s"><strong>%2$s</strong></label><br><select id="zopra-%1$s" name="zopra_page[%1$s]" class="widefat">', esc_attr( $key ), esc_html( $label ) );
		foreach ( $choices[ $key ] as $value => $name ) {
			printf( '<option value="%1$s"%2$s>%3$s</option>', esc_attr( $value ), selected( $current, $value, false ), esc_html( $name ) );
		}
		echo '</select></p>';
	}

	foreach ( $checks as $key => $label ) {
		printf(
			'<p><label><input type="checkbox" name="zopra_page[%1$s]" value="1"%2$s> %3$s</label></p>',
			esc_attr( $key ),
			checked( ! empty( $options[ $key ] ), true, false ),
			esc_html( $label )
		);
	}
}

/**
 * Save the box.
 *
 * @param int $post_id Post ID.
 */
function zopra_save_page_options( $post_id ) {
	if ( ! isset( $_POST['zopra_page_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['zopra_page_nonce'] ), 'zopra_page_options' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$input = isset( $_POST['zopra_page'] ) && is_array( $_POST['zopra_page'] ) ? array_map( 'sanitize_key', wp_unslash( $_POST['zopra_page'] ) ) : array();
	$clean = array();

	foreach ( zopra_page_option_choices() as $key => $choices ) {
		if ( ! empty( $input[ $key ] ) && isset( $choices[ $input[ $key ] ] ) ) {
			$clean[ $key ] = $input[ $key ];
		}
	}
	foreach ( array( 'hide_title', 'hide_header', 'hide_footer' ) as $key ) {
		if ( ! empty( $input[ $key ] ) ) {
			$clean[ $key ] = '1';
		}
	}

	if ( $clean ) {
		update_post_meta( $post_id, '_zopra_page', $clean );
	} else {
		delete_post_meta( $post_id, '_zopra_page' );
	}
}
add_action( 'save_post', 'zopra_save_page_options' );
