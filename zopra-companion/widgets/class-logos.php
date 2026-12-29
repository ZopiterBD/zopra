<?php
/**
 * A moving strip of client logos.
 *
 * @package ZopraCompanion
 */

namespace ZopraCompanion\Widgets;

use Elementor\Repeater;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Logo strip widget.
 */
class Logos extends Widget {

	/**
	 * Internal name. Saved in pages, so it must never change.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'zopra-logos';
	}

	/**
	 * Name in the Elementor panel.
	 *
	 * @return string
	 */
	public function get_title() {
		return __( 'Logo strip', 'zopra-companion' );
	}

	/**
	 * Icon in the Elementor panel.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-slider-push';
	}

	/**
	 * Words that find this widget in the panel search.
	 *
	 * @return array
	 */
	public function get_keywords() {
		return array( 'zopra', 'logos', 'clients', 'brands', 'carousel', 'marquee' );
	}

	/**
	 * Settings.
	 */
	protected function register_controls() {
		$this->start_content( 'section_logos', __( 'Logos', 'zopra-companion' ) );
		$item = new Repeater();
		$this->image( $item, 'image', __( 'Logo', 'zopra-companion' ) );
		$this->text( $item, 'title', __( 'Company name', 'zopra-companion' ), __( 'Company', 'zopra-companion' ) );
		$this->link( $item, 'link', __( 'Link', 'zopra-companion' ) );
		$this->items(
			$item,
			array(
				array( 'title' => __( 'Company one', 'zopra-companion' ) ),
				array( 'title' => __( 'Company two', 'zopra-companion' ) ),
				array( 'title' => __( 'Company three', 'zopra-companion' ) ),
				array( 'title' => __( 'Company four', 'zopra-companion' ) ),
			)
		);
		$this->choice(
			'motion',
			__( 'Movement', 'zopra-companion' ),
			array(
				'40' => __( 'Slow', 'zopra-companion' ),
				'25' => __( 'Fast', 'zopra-companion' ),
				''   => __( 'Standing still', 'zopra-companion' ),
			),
			array(
				'default'     => '40',
				'description' => __( 'The strip stops when a visitor points at it, and stays still for visitors who turned off motion on their device.', 'zopra-companion' ),
			)
		);
		$this->end_controls_section();

		$this->style( array( __( 'Name font', 'zopra-companion' ) => '.zc-logos__item' ) );
	}

	/**
	 * Print the widget.
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();

		$moving = (int) $settings['motion'];

		$this->open( $settings, 'zc-logos' . ( $moving ? ' zc-logos--moving' : '' ) );
		echo '<div class="zc-logos__track" style="--zc-time:' . esc_attr( $moving ) . 's">';

		// The moving strip needs the list twice to have no gap. Screen readers and the keyboard skip the copy.
		for ( $copy = 0; $copy < ( $moving ? 2 : 1 ); $copy++ ) {
			echo '<ul' . ( $copy ? ' aria-hidden="true"' : '' ) . '>';
			foreach ( $settings['items'] as $item ) {
				echo '<li class="zc-logos__item">';
				$link = ! $copy && $this->open_link( $item['link'], 'zc-logos__link' );
				if ( ! empty( $item['image']['url'] ) ) {
					$this->print_image( $item['image'], wp_strip_all_tags( $item['title'] ), 'medium' );
				} else {
					echo esc_html( $item['title'] );
				}
				echo $link ? '</a>' : '';
				echo '</li>';
			}
			echo '</ul>';
		}
		echo '</div></div>';
	}
}
