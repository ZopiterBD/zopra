<?php
/**
 * Questions that open to show their answer.
 *
 * @package ZopraCompanion
 */

namespace ZopraCompanion\Widgets;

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
		return __( 'Questions and answers', 'zopra-companion' );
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
		$this->start_content( 'section_faq', __( 'Questions', 'zopra-companion' ) );
		$item = new Repeater();
		$this->text( $item, 'title', __( 'Question', 'zopra-companion' ), __( 'Write a question', 'zopra-companion' ) );
		$this->long_text( $item, 'text', __( 'Answer', 'zopra-companion' ), __( 'Write the answer here.', 'zopra-companion' ) );
		$this->items(
			$item,
			array(
				array( 'title' => __( 'How do we start?', 'zopra-companion' ) ),
				array( 'title' => __( 'How long does it take?', 'zopra-companion' ) ),
				array( 'title' => __( 'What do you need from me?', 'zopra-companion' ) ),
			)
		);
		$this->add_control(
			'first_open',
			array(
				'label'        => __( 'Open the first one', 'zopra-companion' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);
		$this->end_controls_section();

		$this->style(
			array(
				__( 'Question font', 'zopra-companion' ) => '.zc-faq summary',
				__( 'Answer font', 'zopra-companion' )   => '.zc-faq__text',
			)
		);
	}

	/**
	 * Print the widget.
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();

		$this->open( $settings, 'zc-faq' );
		foreach ( $settings['items'] as $index => $item ) {
			echo '<details' . ( 0 === $index && 'yes' === $settings['first_open'] ? ' open' : '' ) . '>';
			echo '<summary>' . esc_html( $item['title'] ) . '</summary>';
			$this->print_text( nl2br( $item['text'] ), 'zc-faq__text' );
			echo '</details>';
		}
		echo '</div>';
	}
}
