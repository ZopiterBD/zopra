<?php
/**
 * Numbers that count up when they come into view.
 *
 * @package ZopraWidgets
 */

namespace ZopraWidgets\Widgets;

use Elementor\Controls_Manager;
use Elementor\Repeater;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Counting numbers widget.
 */
class Counters extends Widget {

	/**
	 * Internal name. Saved in pages, so it must never change.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'zopra-counters';
	}

	/**
	 * Name in the Elementor panel.
	 *
	 * @return string
	 */
	public function get_title() {
		return __( 'Counting numbers', 'zopra-widgets' );
	}

	/**
	 * Icon in the Elementor panel.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-counter';
	}

	/**
	 * Words that find this widget in the panel search.
	 *
	 * @return array
	 */
	public function get_keywords() {
		return array( 'zopra', 'counter', 'numbers', 'stats' );
	}

	/**
	 * Scripts this widget needs.
	 *
	 * @return array
	 */
	public function get_script_depends(): array {
		return array( 'zopra-widgets' );
	}

	/**
	 * Settings.
	 */
	protected function register_controls() {
		$this->start_content( 'section_counters', __( 'Numbers', 'zopra-widgets' ) );
		$item = new Repeater();
		$item->add_control(
			'number',
			array(
				'label'   => __( 'Number', 'zopra-widgets' ),
				'type'    => Controls_Manager::NUMBER,
				'min'     => 0,
				'default' => 10,
			)
		);
		$this->text( $item, 'suffix', __( 'Sign after the number', 'zopra-widgets' ), '', array( 'placeholder' => '+' ) );
		$this->text( $item, 'title', __( 'Text', 'zopra-widgets' ), __( 'What you counted', 'zopra-widgets' ) );
		$this->items(
			$item,
			array(
				array(
					'number' => 10,
					'title'  => __( 'Years of work', 'zopra-widgets' ),
				),
				array(
					'number' => 20,
					'title'  => __( 'Finished projects', 'zopra-widgets' ),
				),
				array(
					'number' => 30,
					'title'  => __( 'Happy clients', 'zopra-widgets' ),
				),
			)
		);
		$this->columns( 3, 3, 1 );
		$this->end_controls_section();

		$this->style(
			array(
				__( 'Number font', 'zopra-widgets' ) => '.zc-count__number',
				__( 'Text font', 'zopra-widgets' )   => '.zc-count__text',
			)
		);
	}

	/**
	 * Print the widget.
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();

		$this->open( $settings, 'zc-grid zc-counts' );
		foreach ( $settings['items'] as $item ) {
			$number = max( 0, (int) $item['number'] );
			echo '<div class="zc-count">';
			printf(
				'<p class="zc-count__number"><span data-count="%d">%s</span>%s</p>',
				(int) $number,
				esc_html( number_format_i18n( $number ) ),
				esc_html( $item['suffix'] )
			);
			$this->print_text( $item['title'], 'zc-count__text' );
			echo '</div>';
		}
		echo '</div>';
	}
}
