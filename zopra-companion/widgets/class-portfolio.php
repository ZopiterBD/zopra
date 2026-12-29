<?php
/**
 * Project pictures with filter buttons.
 *
 * @package ZopraCompanion
 */

namespace ZopraCompanion\Widgets;

use Elementor\Repeater;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Portfolio with filter widget.
 */
class Portfolio extends Widget {

	/**
	 * Internal name. Saved in pages, so it must never change.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'zopra-portfolio';
	}

	/**
	 * Name in the Elementor panel.
	 *
	 * @return string
	 */
	public function get_title() {
		return __( 'Portfolio with filter', 'zopra-companion' );
	}

	/**
	 * Icon in the Elementor panel.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-gallery-grid';
	}

	/**
	 * Words that find this widget in the panel search.
	 *
	 * @return array
	 */
	public function get_keywords() {
		return array( 'zopra', 'portfolio', 'projects', 'work', 'gallery', 'filter' );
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
		$this->start_content( 'section_portfolio', __( 'Projects', 'zopra-companion' ) );
		$item = new Repeater();
		$this->image( $item, 'image', __( 'Image', 'zopra-companion' ) );
		$this->text( $item, 'title', __( 'Project name', 'zopra-companion' ), __( 'Project name', 'zopra-companion' ) );
		$this->text( $item, 'group', __( 'Category', 'zopra-companion' ), __( 'Website', 'zopra-companion' ), array( 'description' => __( 'Projects with the same category share one filter button.', 'zopra-companion' ) ) );
		$this->link( $item, 'link', __( 'Link', 'zopra-companion' ) );
		$this->items(
			$item,
			array(
				array(
					'title' => __( 'First project', 'zopra-companion' ),
					'group' => __( 'Website', 'zopra-companion' ),
				),
				array(
					'title' => __( 'Second project', 'zopra-companion' ),
					'group' => __( 'Online store', 'zopra-companion' ),
				),
				array(
					'title' => __( 'Third project', 'zopra-companion' ),
					'group' => __( 'Website', 'zopra-companion' ),
				),
			)
		);
		$this->text( $this, 'all', __( 'Text of the "All" button', 'zopra-companion' ), __( 'All', 'zopra-companion' ), array( 'description' => __( 'Leave empty to hide the filter buttons.', 'zopra-companion' ) ) );
		$this->columns();
		$this->end_controls_section();

		$this->style( array( __( 'Title font', 'zopra-companion' ) => '.zc-work__title' ) );
	}

	/**
	 * Print the widget.
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();

		$groups = array_unique( array_filter( array_map( 'trim', array_map( 'wp_strip_all_tags', array_column( $settings['items'], 'group' ) ) ) ) );

		$this->open( $settings, 'zc-portfolio' );
		if ( $settings['all'] && count( $groups ) > 1 ) {
			echo '<div class="zc-filter" role="group" aria-label="' . esc_attr__( 'Filter projects', 'zopra-companion' ) . '">';
			echo '<button type="button" aria-pressed="true" data-group="">' . esc_html( $settings['all'] ) . '</button>';
			foreach ( $groups as $group ) {
				printf( '<button type="button" aria-pressed="false" data-group="%1$s">%1$s</button>', esc_attr( $group ) );
			}
			echo '</div>';
		}

		echo '<div class="zc-grid">';
		foreach ( $settings['items'] as $item ) {
			echo '<div class="zc-work" data-group="' . esc_attr( trim( wp_strip_all_tags( $item['group'] ) ) ) . '">';
			$link = $this->open_link( $item['link'], 'zc-work__link' );
			echo '<div class="zc-work__image">';
			$this->print_image( $item['image'], '', 'medium_large' );
			echo '</div>';
			$this->print_text( $item['title'], 'zc-work__title', 'h3' );
			$this->print_text( $item['group'], 'zc-work__group' );
			echo $link ? '</a>' : '';
			echo '</div>';
		}
		echo '</div></div>';
	}
}
