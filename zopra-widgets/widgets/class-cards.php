<?php
/**
 * Cards with an icon or image, for services or features.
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
 * Service cards widget.
 */
class Cards extends Widget {

	/**
	 * Internal name. Saved in pages, so it must never change.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'zopra-cards';
	}

	/**
	 * Name in the Elementor panel.
	 *
	 * @return string
	 */
	public function get_title() {
		return __( 'Service cards', 'zopra-widgets' );
	}

	/**
	 * Icon in the Elementor panel.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-info-box';
	}

	/**
	 * Words that find this widget in the panel search.
	 *
	 * @return array
	 */
	public function get_keywords() {
		return array( 'zopra', 'cards', 'services', 'features', 'icon box' );
	}

	/**
	 * Scripts this widget needs.
	 *
	 * @return array
	 */
	public function get_script_depends(): array {
		return array( 'zopra-widgets' );
	}

	/**
	 * Settings.
	 */
	protected function register_controls() {
		$this->start_content( 'section_cards', __( 'Cards', 'zopra-widgets' ) );
		$item = new Repeater();
		$item->add_control(
			'icon',
			array(
				'label' => __( 'Icon', 'zopra-widgets' ),
				'type'  => Controls_Manager::ICONS,
			)
		);
		$this->image( $item, 'image', __( 'Image instead of the icon', 'zopra-widgets' ) );
		$this->text( $item, 'title', __( 'Title', 'zopra-widgets' ), __( 'Service name', 'zopra-widgets' ) );
		$this->long_text( $item, 'text', __( 'Text', 'zopra-widgets' ), __( 'Say in one sentence what the customer gets.', 'zopra-widgets' ) );
		$this->link( $item, 'link', __( 'Link', 'zopra-widgets' ) );
		$this->items(
			$item,
			array(
				array(
					'title' => __( 'Website design', 'zopra-widgets' ),
					'icon'  => array(
						'value'   => 'fas fa-desktop',
						'library' => 'fa-solid',
					),
				),
				array(
					'title' => __( 'Online store', 'zopra-widgets' ),
					'icon'  => array(
						'value'   => 'fas fa-shopping-bag',
						'library' => 'fa-solid',
					),
				),
				array(
					'title' => __( 'Search engine optimization', 'zopra-widgets' ),
					'icon'  => array(
						'value'   => 'fas fa-search',
						'library' => 'fa-solid',
					),
				),
			)
		);
		$this->text( $this, 'more', __( 'Link text', 'zopra-widgets' ), __( 'Learn more', 'zopra-widgets' ), array( 'description' => __( 'Shown on cards that have a link.', 'zopra-widgets' ) ) );
		$this->columns();
		$this->end_controls_section();

		$this->style(
			array(
				__( 'Title font', 'zopra-widgets' ) => '.zc-card__title',
				__( 'Text font', 'zopra-widgets' )  => '.zc-card__text',
			)
		);
	}

	/**
	 * Print the widget.
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();

		$this->open( $settings, 'zc-grid' );
		foreach ( $settings['items'] as $item ) {
			echo '<div class="zc-card zc-glow">';
			if ( ! empty( $item['image']['url'] ) ) {
				echo '<div class="zc-card__image">';
				$this->print_image( $item['image'], '', 'medium_large' );
				echo '</div>';
			} else {
				$this->print_icon( $item['icon'] );
			}
			$this->print_text( $item['title'], 'zc-card__title', 'h3' );
			$this->print_text( $item['text'], 'zc-card__text' );
			if ( $settings['more'] && $this->open_link( $item['link'], 'zc-more' ) ) {
				// The card's title is added for screen readers, so that the links do not all sound the same.
				echo esc_html( $settings['more'] ) . '<span class="zc-sr">: ' . esc_html( wp_strip_all_tags( $item['title'] ) ) . '</span></a>';
			}
			echo '</div>';
		}
		echo '</div>';
	}
}
