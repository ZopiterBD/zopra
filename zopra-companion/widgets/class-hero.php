<?php
/**
 * Hero: page title with words that type themselves, text and two buttons.
 *
 * @package ZopraCompanion
 */

namespace ZopraCompanion\Widgets;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Hero with typing words widget.
 */
class Hero extends Widget {

	/**
	 * Internal name. Saved in pages, so it must never change.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'zopra-hero';
	}

	/**
	 * Name in the Elementor panel.
	 *
	 * @return string
	 */
	public function get_title() {
		return __( 'Hero with typing words', 'zopra-companion' );
	}

	/**
	 * Icon in the Elementor panel.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-animated-headline';
	}

	/**
	 * Words that find this widget in the panel search.
	 *
	 * @return array
	 */
	public function get_keywords() {
		return array( 'zopra', 'hero', 'heading', 'title', 'typewriter', 'typing', 'animated' );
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
		$this->start_content( 'section_hero', __( 'Hero', 'zopra-companion' ) );
		$this->text( $this, 'label', __( 'Small text above', 'zopra-companion' ), __( 'Your agency', 'zopra-companion' ) );
		$this->text( $this, 'before', __( 'Title', 'zopra-companion' ), __( 'We build', 'zopra-companion' ) );
		$this->long_text( $this, 'words', __( 'Words that change', 'zopra-companion' ), "websites\nonline stores\nbrands", array( 'description' => __( 'Write one on each line. They type themselves one after another. Leave empty for a normal title.', 'zopra-companion' ) ) );
		$this->text( $this, 'after', __( 'Title after the words', 'zopra-companion' ) );
		$this->tag_choice( 'h1' );
		$this->long_text( $this, 'text', __( 'Text', 'zopra-companion' ), __( 'Say in one or two sentences what you do and for whom.', 'zopra-companion' ) );
		$this->button( 'first', __( 'Main button', 'zopra-companion' ), __( 'Get a free quote', 'zopra-companion' ) );
		$this->button( 'second', __( 'Second button', 'zopra-companion' ), __( 'See our work', 'zopra-companion' ) );
		$this->align();
		$this->end_controls_section();

		$this->style(
			array(
				__( 'Title font', 'zopra-companion' ) => '.zc-hero__title',
				__( 'Text font', 'zopra-companion' )  => '.zc-text',
			)
		);
	}

	/**
	 * Print the widget.
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();

		$words = $this->lines( $settings['words'] );
		$tag   = in_array( $settings['tag'], array( 'h1', 'h2', 'h3', 'h4' ), true ) ? $settings['tag'] : 'h1';
		$full  = trim( $settings['before'] . ' ' . implode( ', ', $words ) . ' ' . $settings['after'] );

		$this->open( $settings, 'zc-hero zc--' . $settings['align'] );
		$this->print_text( $settings['label'], 'zc-label' );

		// Screen readers get the whole title once instead of every typed letter.
		printf( '<%s class="zc-hero__title" aria-label="%s">', esc_html( $tag ), esc_attr( wp_strip_all_tags( $full ) ) );
		echo '<span aria-hidden="true">' . wp_kses_post( $settings['before'] );
		if ( $words ) {
			echo ' <span class="zc-type">';
			foreach ( $words as $word ) {
				echo '<span>' . esc_html( $word ) . '</span>';
			}
			echo '</span> ';
		}
		echo wp_kses_post( $settings['after'] ) . '</span>';
		printf( '</%s>', esc_html( $tag ) );

		$this->print_text( $settings['text'], 'zc-text' );
		if ( $settings['first_text'] || $settings['second_text'] ) {
			echo '<div class="zc-buttons">';
			$this->print_button( $settings, 'first' );
			$this->print_button( $settings, 'second', 'zc-btn zc-btn--line' );
			echo '</div>';
		}
		echo '</div>';
	}
}
