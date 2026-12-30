<?php
/**
 * Hero with a turning planet widget.
 *
 * @package ZopraWidgets
 */

namespace ZopraWidgets\Widgets;

use Elementor\Repeater;


if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Hero with a turning planet widget.
 */
class Planet_Hero extends Widget {

	/**
	 * Internal name. Saved in pages, so it must never change.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'zopra-planet-hero';
	}

	/**
	 * Name in the Elementor panel.
	 *
	 * @return string
	 */
	public function get_title() {
		return __( 'Planet hero', 'zopra-widgets' );
	}

	/**
	 * Icon in the Elementor panel.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-globe';
	}

	/**
	 * Words that find this widget in the panel search.
	 *
	 * @return array
	 */
	public function get_keywords() {
		return array( 'zopra', 'hero', 'planet', 'globe', 'typing', 'banner', 'header' );
	}

	/**
	 * Scripts this widget needs.
	 *
	 * @return array
	 */
	public function get_script_depends(): array {
		return array( 'zopra-widgets', 'zopra-planet' );
	}

	/**
	 * Styles this widget needs.
	 *
	 * @return array
	 */
	public function get_style_depends(): array {
		return array( 'zopra-widgets', 'elementor-icons-zopra-icons', 'zopra-planet' );
	}

	/**
	 * Settings.
	 */
	protected function register_controls() {
		$this->start_content( 'section_text', __( 'Text', 'zopra-widgets' ) );
		$this->text( $this, 'pill', __( 'Small line on top', 'zopra-widgets' ), __( '19 services, one team', 'zopra-widgets' ) );
		$this->text( $this, 'pill_more', __( 'Colored end of the small line', 'zopra-widgets' ), __( 'Explore', 'zopra-widgets' ) );
		$this->link( $this, 'pill_link', __( 'Link of the small line', 'zopra-widgets' ) );
		$this->text( $this, 'title', __( 'Title', 'zopra-widgets' ), __( 'Accelerate Your', 'zopra-widgets' ), array( 'separator' => 'before' ) );
		$this->long_text( $this, 'words', __( 'Changing words', 'zopra-widgets' ), __( 'Revenue Growth Now', 'zopra-widgets' ) . "\n" . __( 'Online Sales Now', 'zopra-widgets' ), array( 'description' => __( 'One entry on each line. They are typed one after the other.', 'zopra-widgets' ) ) );
		$this->tag_choice( 'h1' );
		$this->long_text( $this, 'text', __( 'Text', 'zopra-widgets' ), __( 'Say in one or two sentences what you do and who you do it for.', 'zopra-widgets' ) );
		$this->button( 'first', __( 'First button', 'zopra-widgets' ), __( 'Get a Free Quote', 'zopra-widgets' ) );
		$this->button( 'second', __( 'Second button', 'zopra-widgets' ), __( 'See Our Work', 'zopra-widgets' ) );
		$this->end_controls_section();

		$this->start_content( 'section_strip', __( 'Moving list at the bottom', 'zopra-widgets' ) );
		$item = new Repeater();
		$this->icon( $item );
		$this->text( $item, 'title', __( 'Text', 'zopra-widgets' ), __( 'Service', 'zopra-widgets' ) );
		$this->items( $item, array() );
		$this->size(
			'strip_time',
			__( 'Seconds for one round', 'zopra-widgets' ),
			'.zc-planet',
			'--zc-time',
			200,
			array(
				'size_units' => array( 's' ),
				'range'      => array(
					's' => array(
						'min' => 10,
						'max' => 200,
					),
				),
			)
		);
		$this->end_controls_section();

		$this->start_content( 'section_motion', __( 'Planet and pointer', 'zopra-widgets' ) );
		$this->toggle( 'pointer', __( 'Moving pointer that clicks the buttons', 'zopra-widgets' ) );
		$this->size( 'height', __( 'Smallest height', 'zopra-widgets' ), '.zc-planet', 'min-height', 1200, array( 'size_units' => array( 'px', 'vh', 'custom' ) ) );
		$this->size( 'top', __( 'Space above the text', 'zopra-widgets' ), '.zc-planet__in', 'padding-top', 200 );
		$this->size( 'horizon', __( 'Space between the buttons and the planet', 'zopra-widgets' ), '.zc-planet', '--zc-horizon', 300, array( 'size_units' => array( 'px' ) ) );
		$this->end_controls_section();

		$this->start_look( 'look_planet', __( 'Background and light', 'zopra-widgets' ) );
		$this->color( 'sky', __( 'Background', 'zopra-widgets' ), '.zc-planet', '--zc-sky', array( 'default' => '#020a2e' ) );
		$this->color( 'light_1', __( 'First light', 'zopra-widgets' ), '.zc-planet', '--zc-light-1', array( 'default' => '#de05ff' ) );
		$this->color( 'light_2', __( 'Glow around the planet', 'zopra-widgets' ), '.zc-planet', '--zc-light-2', array( 'default' => '#6b0fff' ) );
		$this->color( 'light_3', __( 'Second light', 'zopra-widgets' ), '.zc-planet', '--zc-light-3', array( 'default' => '#3347ff' ) );
		$this->end_controls_section();

		$this->start_look( 'look_text', __( 'Text', 'zopra-widgets' ) );
		$this->color( 'title_color', __( 'Title color', 'zopra-widgets' ), '.zc-planet__title' );
		$this->font( 'title_font', __( 'Title font', 'zopra-widgets' ), '.zc-planet__title' );
		$this->color( 'words_color', __( 'Color of the changing words', 'zopra-widgets' ), '.zc-type' );
		$this->font( 'words_font', __( 'Font of the changing words', 'zopra-widgets' ), '.zc-type' );
		$this->color( 'text_color', __( 'Text color', 'zopra-widgets' ), '.zc-planet__text' );
		$this->font( 'text_font', __( 'Text font', 'zopra-widgets' ), '.zc-planet__text' );
		$this->size( 'text_width', __( 'Text width', 'zopra-widgets' ), '.zc-planet__text', 'max-width', 1000 );
		$this->color( 'pill_color', __( 'Color of the small line', 'zopra-widgets' ), '.zc-planet__pill' );
		$this->color( 'pill_more_color', __( 'Color of its end', 'zopra-widgets' ), '.zc-planet__pill b' );
		$this->font( 'pill_font', __( 'Font of the small line', 'zopra-widgets' ), '.zc-planet__pill' );
		$this->end_controls_section();

		$this->start_look( 'look_buttons', __( 'Buttons', 'zopra-widgets' ) );
		$this->font( 'button_font', __( 'Font', 'zopra-widgets' ), '.zc-btn' );
		$this->color( 'first_color', __( 'First button: text', 'zopra-widgets' ), '.zc-planet__first' );
		$this->color( 'first_back', __( 'First button: background', 'zopra-widgets' ), '.zc-planet__first', 'background-color' );
		$this->color( 'first_hover', __( 'First button: background under the mouse', 'zopra-widgets' ), ':is(.zc-planet__first:hover, .zc-planet__first.is-over)', 'background-color' );
		$this->color( 'second_color', __( 'Second button: text', 'zopra-widgets' ), '.zc-planet__second', '--zc-second' );
		$this->end_controls_section();

		$this->start_look( 'look_strip', __( 'Moving list', 'zopra-widgets' ) );
		$this->color( 'strip_color', __( 'Text color', 'zopra-widgets' ), '.zc-planet__strip' );
		$this->color( 'strip_icon', __( 'Icon color', 'zopra-widgets' ), '.zc-planet__strip .zc-line-icon' );
		$this->font( 'strip_font', __( 'Font', 'zopra-widgets' ), '.zc-planet__strip' );
		$this->end_controls_section();
	}

	/**
	 * Print the widget.
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();
		$words    = $this->lines( $settings['words'] );
		$tag      = in_array( $settings['tag'], array( 'h1', 'h2', 'h3', 'h4' ), true ) ? $settings['tag'] : 'h1';

		$this->open( $settings, 'zc--dark zc-planet' );
		echo '<canvas aria-hidden="true"></canvas>';

		echo '<div class="zc-planet__in">';
		if ( $settings['pill'] || $settings['pill_more'] ) {
			$link = $this->open_link( $settings['pill_link'], 'zc-planet__pill' );
			echo $link ? '' : '<span class="zc-planet__pill">';
			echo '<span>' . esc_html( $settings['pill'] ) . '</span>';
			if ( $settings['pill_more'] ) {
				echo '<b>' . esc_html( $settings['pill_more'] ) . ' <i class="zi zi-arrow" aria-hidden="true"></i></b>';
			}
			echo $link ? '</a>' : '</span>';
		}

		// Screen readers and search engines get one whole title. The typed words are only for the eye.
		echo '<' . esc_html( $tag ) . ' class="zc-planet__title">';
		echo '<span class="zc-sr">' . esc_html( trim( wp_strip_all_tags( $settings['title'] ) . ' ' . ( $words ? $words[0] : '' ) ) ) . '</span>';
		echo '<span aria-hidden="true">' . wp_kses_post( $settings['title'] );
		if ( $words ) {
			echo ' <span class="zc-type">';
			foreach ( $words as $word ) {
				echo '<span>' . esc_html( $word ) . '</span>';
			}
			echo '</span>';
		}
		echo '</span></' . esc_html( $tag ) . '>';

		$this->print_text( $settings['text'], 'zc-planet__text' );
		echo '<div class="zc-buttons">';
		$this->print_button( $settings, 'first', 'zc-btn zc-planet__first' );
		$this->print_button( $settings, 'second', 'zc-btn zc-planet__second' );
		echo '</div></div>';

		if ( $settings['items'] ) {
			// The list is printed twice so that it moves without a gap.
			echo '<div class="zc-planet__strip" aria-hidden="true"><div>';
			for ( $copy = 0; $copy < 2; $copy++ ) {
				foreach ( $settings['items'] as $item ) {
					echo '<span>';
					$this->print_icon( $item['icon'], 'zc-line-icon' );
					echo esc_html( $item['title'] ) . '</span>';
				}
			}
			echo '</div></div>';
		}

		if ( 'yes' === $settings['pointer'] ) {
			echo '<svg class="zc-planet__pointer" viewBox="0 0 28 32" aria-hidden="true"><path d="M3 2l20 17-9.2 1.1 5.4 9.2-4.2 2.3-5.2-9.5L3 28z" fill="#fff" stroke="#020a2e" stroke-width="1.8" stroke-linejoin="round"/></svg>';
		}
		echo '</div>';
	}
}
