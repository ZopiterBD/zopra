<?php
/**
 * Client reviews that slide.
 *
 * @package ZopraCompanion
 */

namespace ZopraCompanion\Widgets;

use Elementor\Repeater;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Client reviews widget.
 */
class Testimonials extends Widget {

	/**
	 * Internal name. Saved in pages, so it must never change.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'zopra-testimonials';
	}

	/**
	 * Name in the Elementor panel.
	 *
	 * @return string
	 */
	public function get_title() {
		return __( 'Client reviews', 'zopra-companion' );
	}

	/**
	 * Icon in the Elementor panel.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-testimonial-carousel';
	}

	/**
	 * Words that find this widget in the panel search.
	 *
	 * @return array
	 */
	public function get_keywords() {
		return array( 'zopra', 'testimonials', 'reviews', 'clients', 'quotes' );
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
		$this->start_content( 'section_reviews', __( 'Reviews', 'zopra-companion' ) );
		$item = new Repeater();
		$this->long_text( $item, 'text', __( 'Review', 'zopra-companion' ), __( 'Write what your client said here.', 'zopra-companion' ) );
		$this->text( $item, 'title', __( 'Client name', 'zopra-companion' ), __( 'Client name', 'zopra-companion' ) );
		$this->text( $item, 'role', __( 'Job or company', 'zopra-companion' ), __( 'Company', 'zopra-companion' ) );
		$this->image( $item, 'image', __( 'Photo', 'zopra-companion' ) );
		$this->items( $item, array( array(), array(), array(), array() ) );
		$this->columns();
		$this->end_controls_section();

		$this->style(
			array(
				__( 'Review font', 'zopra-companion' ) => '.zc-review__text',
				__( 'Name font', 'zopra-companion' )   => '.zc-review__name',
			)
		);
	}

	/**
	 * Print the widget.
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();

		$this->open( $settings, 'zc-reviews' );
		echo '<div class="zc-reviews__list" tabindex="0" role="group" aria-label="' . esc_attr__( 'Client reviews', 'zopra-companion' ) . '">';
		foreach ( $settings['items'] as $item ) {
			echo '<figure class="zc-review"><blockquote>';
			$this->print_text( $item['text'], 'zc-review__text' );
			echo '</blockquote><figcaption>';
			if ( ! empty( $item['image']['url'] ) ) {
				$this->print_image( $item['image'], '', 'thumbnail' );
			}
			echo '<span>';
			$this->print_text( $item['title'], 'zc-review__name', 'strong' );
			$this->print_text( $item['role'], 'zc-review__role', 'span' );
			echo '</span></figcaption></figure>';
		}
		echo '</div><div class="zc-reviews__nav" hidden>';
		echo '<button type="button" data-move="-1" aria-label="' . esc_attr__( 'Previous reviews', 'zopra-companion' ) . '"></button>';
		echo '<button type="button" data-move="1" aria-label="' . esc_attr__( 'Next reviews', 'zopra-companion' ) . '"></button>';
		echo '</div></div>';
	}
}
