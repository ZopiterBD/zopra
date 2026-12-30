<?php
/**
 * A moving strip of client logos.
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
			'design',
			__( 'Design', 'zopra-widgets' ),
			array(
				'strip' => __( 'One moving strip', 'zopra-widgets' ),
				'boxes' => __( 'Boxes in rows', 'zopra-widgets' ),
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
				'condition'   => array( 'design' => 'strip' ),
				'description' => __( 'The strip stops when a visitor points at it, and stays still for visitors who turned off motion on their device.', 'zopra-widgets' ),
			)
		);
		$this->add_responsive_control(
			'columns',
			array(
				'label'          => __( 'Columns', 'zopra-widgets' ),
				'type'           => Controls_Manager::SELECT,
				'options'        => array_combine( range( 1, 6 ), range( 1, 6 ) ),
				'default'        => '4',
				'tablet_default' => '4',
				'mobile_default' => '2',
				'condition'      => array( 'design' => 'boxes' ),
				'selectors'      => array( '{{WRAPPER}} .zc' => '--zc-cols: {{VALUE}}' ),
			)
		);
		$this->end_controls_section();

		$this->start_look( 'look_box', __( 'Boxes', 'zopra-widgets' ), array( 'condition' => array( 'design' => 'boxes' ) ) );
		$this->color( 'box_color', __( 'Background', 'zopra-widgets' ), '.zc-logos__item', 'background-color' );
		$this->color( 'box_line', __( 'Border color', 'zopra-widgets' ), '.zc-logos__item', 'border-color' );
		$this->size( 'box_radius', __( 'Rounded corners', 'zopra-widgets' ), '.zc-logos__item', 'border-radius', 60 );
		$this->size( 'box_height', __( 'Box height', 'zopra-widgets' ), '.zc-logos__item', 'height', 300 );
		$this->size( 'logo_height', __( 'Logo height', 'zopra-widgets' ), '.zc-logos__item img', 'max-height', 200 );
		$this->size( 'box_gap', __( 'Space between boxes', 'zopra-widgets' ), '.zc-logos ul', 'gap', 60 );
		$this->end_controls_section();

		$this->style( array( __( 'Name font', 'zopra-widgets' ) => '.zc-logos__item' ) );
	}

	/**
	 * Print the widget.
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();

		$boxes  = 'boxes' === $settings['design'];
		$moving = $boxes ? 0 : (int) $settings['motion'];

		$this->open( $settings, 'zc-logos' . ( $moving ? ' zc-logos--moving' : '' ) . ( $boxes ? ' zc-logos--boxes' : '' ) );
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
