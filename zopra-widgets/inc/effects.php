<?php
/**
 * "Zopra effects" in the Advanced tab of every container and widget:
 * mouse cursor, click anywhere, stick while scrolling and slide in.
 *
 * @package ZopraWidgets
 */

namespace ZopraWidgets;

use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Add the settings.
 *
 * @param \Elementor\Controls_Stack $element Container or widget.
 */
function effect_controls( $element ) {
	$controls = $element->get_controls();
	if ( isset( $controls['zopra_effects'] ) ) {
		return;
	}

	$element->start_controls_section(
		'zopra_effects',
		array(
			'label' => __( 'Zopra effects', 'zopra-widgets' ),
			'tab'   => Controls_Manager::TAB_ADVANCED,
		)
	);

	// The cursors are part of the Zopra theme.
	if ( current_theme_supports( 'zopra-cursors' ) ) {
		$element->add_control(
			'zopra_cursor',
			array(
				'label'        => __( 'Mouse cursor', 'zopra-widgets' ),
				'type'         => Controls_Manager::SELECT,
				'options'      => array(
					''      => __( 'Normal', 'zopra-widgets' ),
					'arrow' => __( 'Arrow with turning text', 'zopra-widgets' ),
					'ring'  => __( 'Ring', 'zopra-widgets' ),
					'label' => __( 'Label beside the mouse', 'zopra-widgets' ),
					'off'   => __( 'Normal, inside a part with another cursor', 'zopra-widgets' ),
				),
				'default'      => '',
				'prefix_class' => 'zopra-cursor-',
				'description'  => __( 'Appearance > Zopra guide shows how to change the design. Typing the class name in CSS Classes does the same, for example zopra-cursor-ring.', 'zopra-widgets' ),
			)
		);
		$element->add_control(
			'zopra_cursor_text',
			array(
				'label'       => __( 'Text of the cursor', 'zopra-widgets' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => __( 'Explore More', 'zopra-widgets' ),
				'condition'   => array( 'zopra_cursor' => array( 'arrow', 'label' ) ),
			)
		);
	}
	$element->add_control(
		'zopra_link',
		array(
			'label'         => __( 'A click anywhere opens', 'zopra-widgets' ),
			'type'          => Controls_Manager::URL,
			'options'       => false,
			'show_external' => false,
			'description'   => __( 'For the mouse only. Keep a normal button or link inside for visitors who use a keyboard.', 'zopra-widgets' ),
			'assets'        => effect_assets( 'zopra_link[url]', '!==', '' ),
		)
	);
	$element->add_control(
		'zopra_sticky',
		array(
			'label'        => __( 'Stick to the top while scrolling', 'zopra-widgets' ),
			'type'         => Controls_Manager::SWITCHER,
			'return_value' => 'yes',
			'prefix_class' => 'zopra-sticky-',
			'description'  => __( 'On computers only. Turn it on for several parts below each other and they slide over one another.', 'zopra-widgets' ),
			'assets'       => effect_assets( 'zopra_sticky', '===', 'yes' ),
			'separator'    => 'before',
		)
	);
	$element->add_control(
		'zopra_sticky_top',
		array(
			'label'      => __( 'Space above it', 'zopra-widgets' ),
			'type'       => Controls_Manager::SLIDER,
			'size_units' => array( 'px' ),
			'range'      => array( 'px' => array( 'max' => 300 ) ),
			'condition'  => array( 'zopra_sticky' => 'yes' ),
			'selectors'  => array( '{{WRAPPER}}' => '--zopra-top: {{SIZE}}{{UNIT}}' ),
		)
	);
	$element->add_control(
		'zopra_reveal',
		array(
			'label'        => __( 'Slide in quickly when it comes into view', 'zopra-widgets' ),
			'type'         => Controls_Manager::SWITCHER,
			'return_value' => 'yes',
			'prefix_class' => 'zopra-reveal-',
			'assets'       => effect_assets( 'zopra_reveal', '===', 'yes' ),
			'separator'    => 'before',
		)
	);

	$element->end_controls_section();
}
add_action( 'elementor/element/container/section_effects/after_section_end', __NAMESPACE__ . '\effect_controls' );
add_action( 'elementor/element/common/section_effects/after_section_end', __NAMESPACE__ . '\effect_controls' );

/**
 * Tell Elementor to load the effects files only where a setting is used.
 *
 * @param string $name     Control ID.
 * @param string $operator How to compare.
 * @param string $value    Value to compare with.
 * @return array
 */
function effect_assets( $name, $operator, $value ) {
	$file = array(
		array(
			'name'       => 'zopra-effects',
			'conditions' => array(
				'terms' => array(
					array(
						'name'     => $name,
						'operator' => $operator,
						'value'    => $value,
					),
				),
			),
		),
	);

	return array(
		'styles'  => $file,
		'scripts' => $file,
	);
}

/**
 * Print the texts and links the script needs.
 *
 * @param \Elementor\Element_Base $element Container or widget.
 */
function effect_attributes( $element ) {
	$settings = $element->get_settings_for_display();

	if ( ! empty( $settings['zopra_cursor'] ) && ! empty( $settings['zopra_cursor_text'] ) && in_array( $settings['zopra_cursor'], array( 'arrow', 'label' ), true ) ) {
		$element->add_render_attribute( '_wrapper', 'data-zopra-text', $settings['zopra_cursor_text'] );
	}
	if ( ! empty( $settings['zopra_link']['url'] ) ) {
		$element->add_render_attribute( '_wrapper', 'data-zopra-link', esc_url( $settings['zopra_link']['url'] ) );
	}
}
add_action( 'elementor/frontend/container/before_render', __NAMESPACE__ . '\effect_attributes' );
add_action( 'elementor/frontend/widget/before_render', __NAMESPACE__ . '\effect_attributes' );

/**
 * In the editor a setting can be turned on at any moment, so the files are always there.
 */
function effect_preview() {
	wp_enqueue_style( 'zopra-effects' );
	wp_enqueue_script( 'zopra-effects' );
}
add_action( 'elementor/preview/enqueue_scripts', __NAMESPACE__ . '\effect_preview' );
