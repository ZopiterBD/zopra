<?php
/**
 * Service packages with a feature list. The price is optional.
 *
 * @package ZopraWidgets
 */

namespace ZopraWidgets\Widgets;

use Elementor\Repeater;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Service packages widget.
 */
class Packages extends Widget {

	/**
	 * Internal name. Saved in pages, so it must never change.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'zopra-packages';
	}

	/**
	 * Name in the Elementor panel.
	 *
	 * @return string
	 */
	public function get_title() {
		return __( 'Service packages', 'zopra-widgets' );
	}

	/**
	 * Icon in the Elementor panel.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-price-table';
	}

	/**
	 * Words that find this widget in the panel search.
	 *
	 * @return array
	 */
	public function get_keywords() {
		return array( 'zopra', 'packages', 'pricing', 'price table', 'plans', 'gigs' );
	}

	/**
	 * Settings.
	 */
	protected function register_controls() {
		$this->start_content( 'section_packages', __( 'Packages', 'zopra-widgets' ) );
		$item = new Repeater();
		$this->text( $item, 'title', __( 'Package name', 'zopra-widgets' ), __( 'Package', 'zopra-widgets' ) );
		$this->text( $item, 'text', __( 'Short text', 'zopra-widgets' ), __( 'For whom it is.', 'zopra-widgets' ) );
		$this->text( $item, 'price', __( 'Price', 'zopra-widgets' ), '', array( 'description' => __( 'Leave empty to show no price.', 'zopra-widgets' ) ) );
		$this->long_text( $item, 'features', __( 'What is included', 'zopra-widgets' ), "First thing\nSecond thing\nThird thing", array( 'description' => __( 'Write one on each line.', 'zopra-widgets' ) ) );
		$this->text( $item, 'button_text', __( 'Button', 'zopra-widgets' ), __( 'Get a free quote', 'zopra-widgets' ) );
		$this->link( $item, 'button_link', __( 'Button link', 'zopra-widgets' ) );
		$this->text( $item, 'badge', __( 'Badge', 'zopra-widgets' ), '', array( 'description' => __( 'A short text such as "Popular". It also makes this package stand out.', 'zopra-widgets' ) ) );
		$this->items(
			$item,
			array(
				array( 'title' => __( 'Starter', 'zopra-widgets' ) ),
				array(
					'title' => __( 'Business', 'zopra-widgets' ),
					'badge' => __( 'Popular', 'zopra-widgets' ),
				),
				array( 'title' => __( 'Custom', 'zopra-widgets' ) ),
			)
		);
		$this->columns();
		$this->end_controls_section();

		$this->style(
			array(
				__( 'Name font', 'zopra-widgets' ) => '.zc-package__title',
				__( 'Text font', 'zopra-widgets' ) => '.zc-package li',
			)
		);
	}

	/**
	 * Print the widget.
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();

		$this->open( $settings, 'zc-grid zc-packages' );
		foreach ( $settings['items'] as $item ) {
			echo '<div class="zc-package' . ( $item['badge'] ? ' zc-package--top' : '' ) . '">';
			$this->print_text( $item['badge'], 'zc-package__badge', 'span' );
			$this->print_text( $item['title'], 'zc-package__title', 'h3' );
			$this->print_text( $item['text'], 'zc-package__text' );
			$this->print_text( $item['price'], 'zc-package__price' );
			$features = $this->lines( $item['features'] );
			if ( $features ) {
				echo '<ul>';
				foreach ( $features as $feature ) {
					echo '<li>' . esc_html( $feature ) . '</li>';
				}
				echo '</ul>';
			}
			$this->print_button( $item, 'button', $item['badge'] ? 'zc-btn' : 'zc-btn zc-btn--line' );
			echo '</div>';
		}
		echo '</div>';
	}
}
