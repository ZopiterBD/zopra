<?php
/**
 * Section heading: small label, title with a highlighted part, and text.
 *
 * @package ZopraCompanion
 */

namespace ZopraCompanion\Widgets;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Section heading widget.
 */
class Heading extends Widget {

	/**
	 * Internal name. Saved in pages, so it must never change.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'zopra-heading';
	}

	/**
	 * Name in the Elementor panel.
	 *
	 * @return string
	 */
	public function get_title() {
		return __( 'Section heading', 'zopra-companion' );
	}

	/**
	 * Icon in the Elementor panel.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-t-letter';
	}

	/**
	 * Words that find this widget in the panel search.
	 *
	 * @return array
	 */
	public function get_keywords() {
		return array( 'zopra', 'heading', 'title', 'section' );
	}

	/**
	 * Settings.
	 */
	protected function register_controls() {
		$this->start_content( 'section_heading', __( 'Heading', 'zopra-companion' ) );
		$this->text( $this, 'label', __( 'Small text above', 'zopra-companion' ), __( 'What we do', 'zopra-companion' ) );
		$this->text( $this, 'title', __( 'Title', 'zopra-companion' ), __( 'Everything your business needs', 'zopra-companion' ) );
		$this->text( $this, 'highlight', __( 'Highlighted end of the title', 'zopra-companion' ), __( 'to grow online', 'zopra-companion' ) );
		$this->tag_choice( 'h2' );
		$this->long_text( $this, 'text', __( 'Text', 'zopra-companion' ) );
		$this->align();
		$this->end_controls_section();

		$this->style(
			array(
				__( 'Title font', 'zopra-companion' ) => '.zc-heading__title',
				__( 'Text font', 'zopra-companion' )  => '.zc-text',
			)
		);
	}

	/**
	 * Print the widget.
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();

		$title = $settings['title'];
		if ( $settings['highlight'] ) {
			$title .= ' <em>' . $settings['highlight'] . '</em>';
		}

		$this->open( $settings, 'zc-heading zc--' . $settings['align'] );
		$this->print_text( $settings['label'], 'zc-label' );
		$this->print_text( $title, 'zc-heading__title', $settings['tag'] );
		$this->print_text( $settings['text'], 'zc-text' );
		echo '</div>';
	}
}
