<?php
/**
 * Questions that open to show their answer.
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
 * Questions and answers widget.
 */
class Faq extends Widget {

	/**
	 * Internal name. Saved in pages, so it must never change.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'zopra-faq';
	}

	/**
	 * Name in the Elementor panel.
	 *
	 * @return string
	 */
	public function get_title() {
		return __( 'Questions and answers', 'zopra-widgets' );
	}

	/**
	 * Icon in the Elementor panel.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-help-o';
	}

	/**
	 * Words that find this widget in the panel search.
	 *
	 * @return array
	 */
	public function get_keywords() {
		return array( 'zopra', 'faq', 'questions', 'accordion', 'toggle' );
	}

	/**
	 * Settings.
	 */
	protected function register_controls() {
		$this->start_content( 'section_faq', __( 'Questions', 'zopra-widgets' ) );
		$item = new Repeater();
		$this->text( $item, 'title', __( 'Question', 'zopra-widgets' ), __( 'Write a question', 'zopra-widgets' ) );
		$this->long_text( $item, 'text', __( 'Answer', 'zopra-widgets' ), __( 'Write the answer here.', 'zopra-widgets' ) );
		$this->items(
			$item,
			array(
				array( 'title' => __( 'How do we start?', 'zopra-widgets' ) ),
				array( 'title' => __( 'How long does it take?', 'zopra-widgets' ) ),
				array( 'title' => __( 'What do you need from me?', 'zopra-widgets' ) ),
			)
		);
		$this->toggle( 'first_open', __( 'Open the first one', 'zopra-widgets' ) );
		$this->choice(
			'design',
			__( 'Design', 'zopra-widgets' ),
			array(
				'boxes' => __( 'Boxes', 'zopra-widgets' ),
				'lines' => __( 'Lines with a plus sign', 'zopra-widgets' ),
			)
		);
		$this->add_responsive_control(
			'columns',
			array(
				'label'     => __( 'Columns', 'zopra-widgets' ),
				'type'      => Controls_Manager::SELECT,
				'options'   => array(
					'1' => '1',
					'2' => '2',
				),
				'default'   => '1',
				'selectors' => array( '{{WRAPPER}} .zc-faq' => 'columns: {{VALUE}}' ),
			)
		);
		$this->end_controls_section();

		$this->style(
			array(
				__( 'Question font', 'zopra-widgets' ) => '.zc-faq summary',
				__( 'Answer font', 'zopra-widgets' )   => '.zc-faq__text',
			)
		);

		$this->start_look( 'look_line', __( 'Lines and sign', 'zopra-widgets' ) );
		$this->color( 'line_color', __( 'Line color', 'zopra-widgets' ), '.zc-faq', '--zc-line' );
		$this->color( 'sign_color', __( 'Sign color', 'zopra-widgets' ), '.zc-faq', '--zc-mark' );
		$this->end_controls_section();
	}

	/**
	 * Print the widget.
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();

		$this->open( $settings, 'zc-faq' . ( 'lines' === $settings['design'] ? ' zc-faq--lines' : '' ) );
		foreach ( $settings['items'] as $index => $item ) {
			echo '<details' . ( 0 === $index && 'yes' === $settings['first_open'] ? ' open' : '' ) . '>';
			echo '<summary>' . esc_html( $item['title'] ) . '</summary>';
			$this->print_text( nl2br( $item['text'] ), 'zc-faq__text' );
			echo '</details>';
		}
		echo '</div>';
	}
}
