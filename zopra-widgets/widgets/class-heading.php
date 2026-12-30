<?php
/**
 * Section heading: small label, title with a highlighted part, and text.
 *
 * @package ZopraWidgets
 */

namespace ZopraWidgets\Widgets;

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
		return __( 'Section heading', 'zopra-widgets' );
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
		$this->start_content( 'section_heading', __( 'Heading', 'zopra-widgets' ) );
		$this->text( $this, 'label', __( 'Small text above', 'zopra-widgets' ), __( 'What we do', 'zopra-widgets' ) );
		$this->text( $this, 'title', __( 'Title', 'zopra-widgets' ), __( 'Everything your business needs', 'zopra-widgets' ) );
		$this->text( $this, 'highlight', __( 'Highlighted end of the title', 'zopra-widgets' ), __( 'to grow online', 'zopra-widgets' ) );
		$this->tag_choice( 'h2' );
		$this->long_text( $this, 'text', __( 'Text', 'zopra-widgets' ) );
		$this->align();
		$this->end_controls_section();

		$this->style(
			array(
				__( 'Title font', 'zopra-widgets' ) => '.zc-heading__title',
				__( 'Text font', 'zopra-widgets' )  => '.zc-text',
			)
		);

		$this->start_look( 'look_highlight', __( 'Highlighted words', 'zopra-widgets' ) );
		$this->color( 'mark_color', __( 'Color', 'zopra-widgets' ), '.zc-heading__title em' );
		$this->font( 'mark_font', __( 'Font', 'zopra-widgets' ), '.zc-heading__title em' );
		$this->end_controls_section();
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
