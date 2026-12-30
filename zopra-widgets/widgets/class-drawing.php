<?php
/**
 * Moving drawing widget.
 *
 * @package ZopraWidgets
 */

namespace ZopraWidgets\Widgets;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Moving drawing widget.
 */
class Drawing extends Widget {

	/**
	 * Internal name. Saved in pages, so it must never change.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'zopra-drawing';
	}

	/**
	 * Name in the Elementor panel.
	 *
	 * @return string
	 */
	public function get_title() {
		return __( 'Moving drawing', 'zopra-widgets' );
	}

	/**
	 * Icon in the Elementor panel.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-animation';
	}

	/**
	 * Words that find this widget in the panel search.
	 *
	 * @return array
	 */
	public function get_keywords() {
		return array( 'zopra', 'drawing', 'illustration', 'picture', 'animation', 'scene' );
	}

	/**
	 * Styles this widget needs.
	 *
	 * @return array
	 */
	public function get_style_depends(): array {
		return array( 'zopra-widgets' );
	}

	/**
	 * Settings.
	 */
	protected function register_controls() {
		$this->start_content( 'section_drawing', __( 'Drawing', 'zopra-widgets' ) );
		$this->choice( 'drawing', __( 'Drawing', 'zopra-widgets' ), $this->drawings(), array( 'description' => __( 'To use your own picture, replace this widget with the Image widget.', 'zopra-widgets' ) ) );
		$this->toggle( 'motion', __( 'Parts of the drawing move', 'zopra-widgets' ) );
		$this->end_controls_section();

		$this->start_look( 'look_drawing', __( 'Colors', 'zopra-widgets' ) );
		$this->color( 'main', __( 'First color', 'zopra-widgets' ), '.zc-drawing', '--zc-art-main' );
		$this->color( 'accent', __( 'Second color', 'zopra-widgets' ), '.zc-drawing', '--zc-art-accent' );
		$this->color( 'dark', __( 'Dark color', 'zopra-widgets' ), '.zc-drawing', '--zc-art-dark' );
		$this->end_controls_section();
	}

	/**
	 * Print the widget.
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();

		$this->open( $settings, 'zc-drawing' . ( 'yes' === $settings['motion'] ? '' : ' zc-drawing--still' ) );
		$this->print_drawing( $settings['drawing'] );
		echo '</div>';
	}
}
