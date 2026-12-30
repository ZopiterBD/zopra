<?php
/**
 * Numbered steps of a process.
 *
 * @package ZopraWidgets
 */

namespace ZopraWidgets\Widgets;

use Elementor\Repeater;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Process steps widget.
 */
class Steps extends Widget {

	/**
	 * Internal name. Saved in pages, so it must never change.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'zopra-steps';
	}

	/**
	 * Name in the Elementor panel.
	 *
	 * @return string
	 */
	public function get_title() {
		return __( 'Process steps', 'zopra-widgets' );
	}

	/**
	 * Icon in the Elementor panel.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-number-field';
	}

	/**
	 * Words that find this widget in the panel search.
	 *
	 * @return array
	 */
	public function get_keywords() {
		return array( 'zopra', 'steps', 'process', 'timeline', 'how it works' );
	}

	/**
	 * Settings.
	 */
	protected function register_controls() {
		$this->start_content( 'section_steps', __( 'Steps', 'zopra-widgets' ) );
		$item = new Repeater();
		$this->text( $item, 'title', __( 'Title', 'zopra-widgets' ), __( 'Step name', 'zopra-widgets' ) );
		$this->long_text( $item, 'text', __( 'Text', 'zopra-widgets' ), __( 'Say what happens in this step.', 'zopra-widgets' ) );
		$this->items(
			$item,
			array(
				array( 'title' => __( 'Talk', 'zopra-widgets' ) ),
				array( 'title' => __( 'Design', 'zopra-widgets' ) ),
				array( 'title' => __( 'Build', 'zopra-widgets' ) ),
				array( 'title' => __( 'Launch', 'zopra-widgets' ) ),
			)
		);
		$this->columns( 4, 2, 1 );
		$this->choice(
			'design',
			__( 'Design', 'zopra-widgets' ),
			array(
				'round' => __( 'Number in a circle', 'zopra-widgets' ),
				'dots'  => __( 'Dot on the line, large pale number', 'zopra-widgets' ),
			)
		);
		$this->end_controls_section();

		$this->style(
			array(
				__( 'Title font', 'zopra-widgets' ) => '.zc-steps__title',
				__( 'Text font', 'zopra-widgets' )  => '.zc-steps__text',
			)
		);

		$this->start_look( 'look_line', __( 'Line and number', 'zopra-widgets' ) );
		$this->color( 'line_color', __( 'Line color', 'zopra-widgets' ), '.zc-steps li', 'border-color' );
		$this->color( 'dot_color', __( 'Dot or circle color', 'zopra-widgets' ), '.zc-steps li::before', 'background-color' );
		$this->color( 'number_color', __( 'Number color', 'zopra-widgets' ), '.zc-steps', '--zc-number' );
		$this->end_controls_section();
	}

	/**
	 * Print the widget.
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();

		$this->open( $settings, 'zc-steps-wrap' );
		echo '<ol class="zc-steps zc-grid' . ( 'dots' === $settings['design'] ? ' zc-steps--dots' : '' ) . '">';
		foreach ( $settings['items'] as $item ) {
			echo '<li>';
			$this->print_text( $item['title'], 'zc-steps__title', 'h3' );
			$this->print_text( $item['text'], 'zc-steps__text' );
			echo '</li>';
		}
		echo '</ol></div>';
	}
}
