<?php
/**
 * Two pictures with a handle to compare them.
 *
 * @package ZopraCompanion
 */

namespace ZopraCompanion\Widgets;

use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Before and after widget.
 */
class Before_After extends Widget {

	/**
	 * Internal name. Saved in pages, so it must never change.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'zopra-before-after';
	}

	/**
	 * Name in the Elementor panel.
	 *
	 * @return string
	 */
	public function get_title() {
		return __( 'Before and after', 'zopra-companion' );
	}

	/**
	 * Icon in the Elementor panel.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-image-before-after';
	}

	/**
	 * Words that find this widget in the panel search.
	 *
	 * @return array
	 */
	public function get_keywords() {
		return array( 'zopra', 'before after', 'compare', 'redesign', 'slider' );
	}

	/**
	 * Scripts this widget needs.
	 *
	 * @return array
	 */
	public function get_script_depends(): array {
		return array( 'zopra-companion' );
	}

	/**
	 * Settings.
	 */
	protected function register_controls() {
		$this->start_content( 'section_compare', __( 'Pictures', 'zopra-companion' ) );
		$this->image( $this, 'before', __( 'Before', 'zopra-companion' ), array( 'description' => __( 'Use two pictures of the same size.', 'zopra-companion' ) ) );
		$this->text( $this, 'before_label', __( 'Label', 'zopra-companion' ), __( 'Before', 'zopra-companion' ) );
		$this->image( $this, 'after', __( 'After', 'zopra-companion' ) );
		$this->text( $this, 'after_label', __( 'Label', 'zopra-companion' ), __( 'After', 'zopra-companion' ) );
		$this->add_control(
			'start',
			array(
				'label'   => __( 'Starting point (%)', 'zopra-companion' ),
				'type'    => Controls_Manager::NUMBER,
				'min'     => 0,
				'max'     => 100,
				'default' => 50,
			)
		);
		$this->end_controls_section();

		$this->style( array( __( 'Label font', 'zopra-companion' ) => '.zc-compare__label' ) );
	}

	/**
	 * Print the widget.
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();

		if ( empty( $settings['before']['url'] ) || empty( $settings['after']['url'] ) ) {
			if ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
				echo '<p>' . esc_html__( 'Choose a "before" and an "after" picture in the panel.', 'zopra-companion' ) . '</p>';
			}
			return;
		}
		$start = min( 100, max( 0, (int) $settings['start'] ) );

		$this->open( $settings, 'zc-compare-wrap' );
		echo '<div class="zc-compare" style="--zc-at:' . esc_attr( $start ) . '%">';
		$this->print_image( $settings['after'], $settings['after_label'], 'large' );
		echo '<div class="zc-compare__before">';
		$this->print_image( $settings['before'], $settings['before_label'], 'large' );
		echo '</div>';
		$this->print_text( $settings['before_label'], 'zc-compare__label', 'span' );
		$this->print_text( $settings['after_label'], 'zc-compare__label zc-compare__label--after', 'span' );
		printf( '<input type="range" min="0" max="100" value="%d" aria-label="%s"><i aria-hidden="true"></i>', (int) $start, esc_attr__( 'Compare before and after', 'zopra-companion' ) );
		echo '</div></div>';
	}
}
