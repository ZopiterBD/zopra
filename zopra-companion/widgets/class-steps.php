<?php
/**
 * Numbered steps of a process.
 *
 * @package ZopraCompanion
 */

namespace ZopraCompanion\Widgets;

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
		return __( 'Process steps', 'zopra-companion' );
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
		$this->start_content( 'section_steps', __( 'Steps', 'zopra-companion' ) );
		$item = new Repeater();
		$this->text( $item, 'title', __( 'Title', 'zopra-companion' ), __( 'Step name', 'zopra-companion' ) );
		$this->long_text( $item, 'text', __( 'Text', 'zopra-companion' ), __( 'Say what happens in this step.', 'zopra-companion' ) );
		$this->items(
			$item,
			array(
				array( 'title' => __( 'Talk', 'zopra-companion' ) ),
				array( 'title' => __( 'Design', 'zopra-companion' ) ),
				array( 'title' => __( 'Build', 'zopra-companion' ) ),
				array( 'title' => __( 'Launch', 'zopra-companion' ) ),
			)
		);
		$this->columns( 4, 2, 1 );
		$this->end_controls_section();

		$this->style(
			array(
				__( 'Title font', 'zopra-companion' ) => '.zc-steps__title',
				__( 'Text font', 'zopra-companion' )  => '.zc-steps__text',
			)
		);
	}

	/**
	 * Print the widget.
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();

		$this->open( $settings, 'zc-steps-wrap' );
		echo '<ol class="zc-steps zc-grid">';
		foreach ( $settings['items'] as $item ) {
			echo '<li>';
			$this->print_text( $item['title'], 'zc-steps__title', 'h3' );
			$this->print_text( $item['text'], 'zc-steps__text' );
			echo '</li>';
		}
		echo '</ol></div>';
	}
}
