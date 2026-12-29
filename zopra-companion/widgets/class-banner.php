<?php
/**
 * A colored box that asks visitors to get in touch.
 *
 * @package ZopraCompanion
 */

namespace ZopraCompanion\Widgets;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Call to action widget.
 */
class Banner extends Widget {

	/**
	 * Internal name. Saved in pages, so it must never change.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'zopra-banner';
	}

	/**
	 * Name in the Elementor panel.
	 *
	 * @return string
	 */
	public function get_title() {
		return __( 'Call to action', 'zopra-companion' );
	}

	/**
	 * Icon in the Elementor panel.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-call-to-action';
	}

	/**
	 * Words that find this widget in the panel search.
	 *
	 * @return array
	 */
	public function get_keywords() {
		return array( 'zopra', 'cta', 'call to action', 'banner', 'contact' );
	}

	/**
	 * Settings.
	 */
	protected function register_controls() {
		$this->start_content( 'section_banner', __( 'Call to action', 'zopra-companion' ) );
		$this->text( $this, 'title', __( 'Title', 'zopra-companion' ), __( 'Have a project in mind?', 'zopra-companion' ) );
		$this->tag_choice( 'h2' );
		$this->long_text( $this, 'text', __( 'Text', 'zopra-companion' ), __( 'Tell us what you need. We will answer with a free quote.', 'zopra-companion' ) );
		$this->button( 'first', __( 'Button', 'zopra-companion' ), __( 'Get a free quote', 'zopra-companion' ) );
		$this->button( 'second', __( 'Second button', 'zopra-companion' ) );
		$this->end_controls_section();

		$this->style(
			array(
				__( 'Title font', 'zopra-companion' ) => '.zc-banner__title',
				__( 'Text font', 'zopra-companion' )  => '.zc-banner__text',
			)
		);
	}

	/**
	 * Print the widget.
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();

		$this->open( $settings, 'zc-banner' );
		echo '<div>';
		$this->print_text( $settings['title'], 'zc-banner__title', $settings['tag'] );
		$this->print_text( $settings['text'], 'zc-banner__text' );
		echo '</div><div class="zc-buttons">';
		$this->print_button( $settings, 'first', 'zc-btn zc-btn--white' );
		$this->print_button( $settings, 'second', 'zc-btn zc-btn--line' );
		echo '</div></div>';
	}
}
