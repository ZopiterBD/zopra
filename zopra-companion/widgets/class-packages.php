<?php
/**
 * Service packages with a feature list. The price is optional.
 *
 * @package ZopraCompanion
 */

namespace ZopraCompanion\Widgets;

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
		return __( 'Service packages', 'zopra-companion' );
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
		$this->start_content( 'section_packages', __( 'Packages', 'zopra-companion' ) );
		$item = new Repeater();
		$this->text( $item, 'title', __( 'Package name', 'zopra-companion' ), __( 'Package', 'zopra-companion' ) );
		$this->text( $item, 'text', __( 'Short text', 'zopra-companion' ), __( 'For whom it is.', 'zopra-companion' ) );
		$this->text( $item, 'price', __( 'Price', 'zopra-companion' ), '', array( 'description' => __( 'Leave empty to show no price.', 'zopra-companion' ) ) );
		$this->long_text( $item, 'features', __( 'What is included', 'zopra-companion' ), "First thing\nSecond thing\nThird thing", array( 'description' => __( 'Write one on each line.', 'zopra-companion' ) ) );
		$this->text( $item, 'button_text', __( 'Button', 'zopra-companion' ), __( 'Get a free quote', 'zopra-companion' ) );
		$this->link( $item, 'button_link', __( 'Button link', 'zopra-companion' ) );
		$this->text( $item, 'badge', __( 'Badge', 'zopra-companion' ), '', array( 'description' => __( 'A short text such as "Popular". It also makes this package stand out.', 'zopra-companion' ) ) );
		$this->items(
			$item,
			array(
				array( 'title' => __( 'Starter', 'zopra-companion' ) ),
				array(
					'title' => __( 'Business', 'zopra-companion' ),
					'badge' => __( 'Popular', 'zopra-companion' ),
				),
				array( 'title' => __( 'Custom', 'zopra-companion' ) ),
			)
		);
		$this->columns();
		$this->end_controls_section();

		$this->style(
			array(
				__( 'Name font', 'zopra-companion' ) => '.zc-package__title',
				__( 'Text font', 'zopra-companion' ) => '.zc-package li',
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
