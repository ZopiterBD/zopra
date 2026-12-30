<?php
/**
 * Tabs with a text and a picture widget.
 *
 * @package ZopraWidgets
 */

namespace ZopraWidgets\Widgets;

use Elementor\Repeater;


if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Tabs with a text and a picture widget.
 */
class Tabs extends Widget {

	/**
	 * Internal name. Saved in pages, so it must never change.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'zopra-tabs';
	}

	/**
	 * Name in the Elementor panel.
	 *
	 * @return string
	 */
	public function get_title() {
		return __( 'Tabs with picture', 'zopra-widgets' );
	}

	/**
	 * Icon in the Elementor panel.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-tabs';
	}

	/**
	 * Words that find this widget in the panel search.
	 *
	 * @return array
	 */
	public function get_keywords() {
		return array( 'zopra', 'tabs', 'industries', 'services', 'vertical' );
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
	 * Styles this widget needs.
	 *
	 * @return array
	 */
	public function get_style_depends(): array {
		return array( 'zopra-widgets', 'elementor-icons-zopra-icons' );
	}

	/**
	 * Settings.
	 */
	protected function register_controls() {
		$this->start_content( 'section_tabs', __( 'Tabs', 'zopra-widgets' ) );
		$item = new Repeater();
		$this->icon( $item );
		$this->text( $item, 'title', __( 'Name', 'zopra-widgets' ), __( 'Name of the tab', 'zopra-widgets' ) );
		$this->long_text( $item, 'text', __( 'Text', 'zopra-widgets' ), __( 'Write two or three sentences here.', 'zopra-widgets' ) );
		$this->long_text( $item, 'tags', __( 'Labels', 'zopra-widgets' ), '', array( 'description' => __( 'One label on each line.', 'zopra-widgets' ) ) );
		$this->picture( $item );
		$this->items(
			$item,
			array(
				array(
					'title'   => __( 'Shops', 'zopra-widgets' ),
					'drawing' => 'store',
				),
				array(
					'title'   => __( 'News', 'zopra-widgets' ),
					'drawing' => 'news',
				),
			)
		);
		$this->end_controls_section();

		$this->start_look( 'look_list', __( 'List of tabs', 'zopra-widgets' ) );
		$this->font( 'tab_font', __( 'Font', 'zopra-widgets' ), '.zc-tabs__list button' );
		$this->color( 'tab_color', __( 'Text color', 'zopra-widgets' ), '.zc-tabs__list button' );
		$this->color( 'tab_on', __( 'Text color of the open tab', 'zopra-widgets' ), '.zc-tabs__list [aria-selected=true]' );
		$this->color( 'tab_icon', __( 'Icon color', 'zopra-widgets' ), '.zc-tabs__list .zc-line-icon' );
		$this->color( 'tab_line', __( 'Line color', 'zopra-widgets' ), '.zc-tabs', '--zc-line' );
		$this->color( 'tab_mark', __( 'Line color of the open tab', 'zopra-widgets' ), '.zc-tabs', '--zc-open' );
		$this->end_controls_section();

		$this->start_look( 'look_box', __( 'Box', 'zopra-widgets' ) );
		$this->color( 'box_color', __( 'Background', 'zopra-widgets' ), '.zc-tabs__pane', 'background-color' );
		$this->color( 'box_line', __( 'Border color', 'zopra-widgets' ), '.zc-tabs__pane', 'border-color' );
		$this->color( 'art_color', __( 'Background of the picture', 'zopra-widgets' ), '.zc-tabs__art', 'background-color' );
		$this->size( 'box_radius', __( 'Rounded corners', 'zopra-widgets' ), '.zc-tabs__pane', 'border-radius', 60 );
		$this->size( 'box_height', __( 'Smallest height', 'zopra-widgets' ), '.zc-tabs__pane', 'min-height', 800 );
		$this->color( 'title_color', __( 'Title color', 'zopra-widgets' ), '.zc-tabs__title' );
		$this->font( 'title_font', __( 'Title font', 'zopra-widgets' ), '.zc-tabs__title' );
		$this->color( 'text_color', __( 'Text color', 'zopra-widgets' ), '.zc-tabs__text' );
		$this->font( 'text_font', __( 'Text font', 'zopra-widgets' ), '.zc-tabs__text' );
		$this->color( 'tag_color', __( 'Label color', 'zopra-widgets' ), '.zc-tags span' );
		$this->font( 'tag_font', __( 'Label font', 'zopra-widgets' ), '.zc-tags span' );
		$this->end_controls_section();
	}

	/**
	 * Print the widget.
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();
		$id       = 'zc-tab-' . $this->get_id() . '-';

		$this->open( $settings, 'zc--dark zc-tabs' );
		echo '<div class="zc-tabs__list" role="tablist">';
		foreach ( $settings['items'] as $index => $item ) {
			printf(
				'<button type="button" role="tab" id="%1$s" aria-controls="%1$s-pane" aria-selected="%2$s" tabindex="%3$s">',
				esc_attr( $id . $index ),
				$index ? 'false' : 'true',
				$index ? '-1' : '0'
			);
			$this->print_icon( $item['icon'], 'zc-line-icon' );
			echo esc_html( $item['title'] ) . '</button>';
		}
		echo '</div><div class="zc-tabs__panes">';
		foreach ( $settings['items'] as $index => $item ) {
			printf(
				'<div class="zc-tabs__pane" role="tabpanel" id="%1$s-pane" aria-labelledby="%1$s"%2$s>',
				esc_attr( $id . $index ),
				$index ? ' hidden' : ''
			);
			echo '<div class="zc-tabs__body">';
			$this->print_text( $item['title'], 'zc-tabs__title', 'h3' );
			$this->print_text( $item['text'], 'zc-tabs__text' );
			$tags = $this->lines( $item['tags'] );
			if ( $tags ) {
				echo '<div class="zc-tags">';
				foreach ( $tags as $tag ) {
					echo '<span>' . esc_html( $tag ) . '</span>';
				}
				echo '</div>';
			}
			echo '</div><div class="zc-tabs__art">';
			$this->print_picture( $item );
			echo '</div></div>';
		}
		echo '</div></div>';
	}
}
