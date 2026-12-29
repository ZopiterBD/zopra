<?php
/**
 * A moving strip of client logos.
 *
 * @package ZopraWidgets
 */

namespace ZopraWidgets\Widgets;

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
		return __( 'Logo strip', 'zopra-widgets' );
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
		$this->start_content( 'section_logos', __( 'Logos', 'zopra-widgets' ) );
		$item = new Repeater();
		$this->image( $item, 'image', __( 'Logo', 'zopra-widgets' ) );
		$this->text( $item, 'title', __( 'Company name', 'zopra-widgets' ), __( 'Company', 'zopra-widgets' ) );
		$this->link( $item, 'link', __( 'Link', 'zopra-widgets' ) );
		$this->items(
			$item,
			array(
				array( 'title' => __( 'Company one', 'zopra-widgets' ) ),
				array( 'title' => __( 'Company two', 'zopra-widgets' ) ),
				array( 'title' => __( 'Company three', 'zopra-widgets' ) ),
				array( 'title' => __( 'Company four', 'zopra-widgets' ) ),
			)
		);
		$this->choice(
			'motion',
			__( 'Movement', 'zopra-widgets' ),
			array(
				'40' => __( 'Slow', 'zopra-widgets' ),
				'25' => __( 'Fast', 'zopra-widgets' ),
				''   => __( 'Standing still', 'zopra-widgets' ),
			),
			array(
				'default'     => '40',
				'description' => __( 'The strip stops when a visitor points at it, and stays still for visitors who turned off motion on their device.', 'zopra-widgets' ),
			)
		);
		$this->end_controls_section();

		$this->style( array( __( 'Name font', 'zopra-widgets' ) => '.zc-logos__item' ) );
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
