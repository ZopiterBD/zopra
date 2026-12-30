<?php
/**
 * Project gallery with laptop and phone widget.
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
 * Project gallery with laptop and phone widget.
 */
class Gallery extends Widget {

	/**
	 * Internal name. Saved in pages, so it must never change.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'zopra-gallery';
	}

	/**
	 * Name in the Elementor panel.
	 *
	 * @return string
	 */
	public function get_title() {
		return __( 'Project gallery (laptop and phone)', 'zopra-widgets' );
	}

	/**
	 * Icon in the Elementor panel.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-device-laptop';
	}

	/**
	 * Words that find this widget in the panel search.
	 *
	 * @return array
	 */
	public function get_keywords() {
		return array( 'zopra', 'gallery', 'portfolio', 'projects', 'laptop', 'phone', 'mockup', 'filter' );
	}

	/**
	 * Scripts this widget needs.
	 *
	 * @return array
	 */
	public function get_script_depends(): array {
		return array( 'zopra-effects', 'zopra-gallery' );
	}

	/**
	 * Styles this widget needs.
	 *
	 * @return array
	 */
	public function get_style_depends(): array {
		return array( 'zopra-widgets', 'elementor-icons-zopra-icons', 'zopra-effects', 'zopra-gallery' );
	}

	/**
	 * Settings.
	 */
	protected function register_controls() {
		$this->start_content( 'section_projects', __( 'Projects', 'zopra-widgets' ) );
		$item = new Repeater();
		$this->text( $item, 'title', __( 'Project name', 'zopra-widgets' ), __( 'Project name', 'zopra-widgets' ) );
		$this->text( $item, 'group', __( 'Kind of project', 'zopra-widgets' ), __( 'Website', 'zopra-widgets' ), array( 'description' => __( 'Every kind gets its own button above the projects. Write it the same way for projects that belong together.', 'zopra-widgets' ) ) );
		$this->text( $item, 'note', __( 'Second label', 'zopra-widgets' ), '', array( 'description' => __( 'Optional, for example "New".', 'zopra-widgets' ) ) );
		$this->text( $item, 'text', __( 'Short text', 'zopra-widgets' ) );
		$this->image( $item, 'laptop', __( 'Laptop screen', 'zopra-widgets' ), array( 'description' => __( 'A screenshot of the whole page, 1440 pixels wide.', 'zopra-widgets' ) ) );
		$this->image( $item, 'phone', __( 'Phone screen', 'zopra-widgets' ), array( 'description' => __( 'A screenshot of the whole page on a phone, 780 pixels wide.', 'zopra-widgets' ) ) );
		$this->link( $item, 'link', __( 'Link', 'zopra-widgets' ) );
		$this->text( $item, 'link_text', __( 'Link text', 'zopra-widgets' ), __( 'View Project', 'zopra-widgets' ) );
		$this->items(
			$item,
			array(
				array(
					'title' => __( 'First project', 'zopra-widgets' ),
					'group' => __( 'Website', 'zopra-widgets' ),
				),
				array(
					'title' => __( 'Second project', 'zopra-widgets' ),
					'group' => __( 'SEO', 'zopra-widgets' ),
				),
			)
		);
		$this->end_controls_section();

		$this->start_content( 'section_filter', __( 'Buttons and number', 'zopra-widgets' ) );
		$this->text( $this, 'all', __( 'Text of the "All" button', 'zopra-widgets' ), __( 'All', 'zopra-widgets' ), array( 'description' => __( 'Leave empty to hide the filter buttons.', 'zopra-widgets' ) ) );
		$this->text( $this, 'only', __( 'Show only this kind', 'zopra-widgets' ), '', array( 'description' => __( 'For example SEO on your SEO page. The filter buttons are then hidden.', 'zopra-widgets' ) ) );
		$this->add_control(
			'limit',
			array(
				'label'       => __( 'Projects shown at first', 'zopra-widgets' ),
				'type'        => Controls_Manager::NUMBER,
				'min'         => 0,
				'default'     => 6,
				'description' => __( '0 shows all of them.', 'zopra-widgets' ),
			)
		);
		$this->text( $this, 'more', __( 'Text of the "more" button', 'zopra-widgets' ), __( 'Show More Projects', 'zopra-widgets' ) );
		$this->columns( 2, 2, 1 );
		$this->toggle( 'scroll', __( 'Screens scroll by themselves', 'zopra-widgets' ) );
		$this->toggle( 'pointer', __( 'Arrow with turning text over the devices', 'zopra-widgets' ) );
		$this->end_controls_section();

		$this->start_look( 'look_filter', __( 'Filter buttons', 'zopra-widgets' ) );
		$this->font( 'filter_font', __( 'Font', 'zopra-widgets' ), '.zc-gallery__filter button' );
		$this->color( 'filter_color', __( 'Text color', 'zopra-widgets' ), '.zc-gallery__filter', '--zc-f' );
		$this->color( 'filter_back', __( 'Background', 'zopra-widgets' ), '.zc-gallery__filter', '--zc-f-back' );
		$this->color( 'filter_line', __( 'Border color', 'zopra-widgets' ), '.zc-gallery__filter', '--zc-f-line' );
		$this->color( 'filter_on_color', __( 'Chosen button: text', 'zopra-widgets' ), '.zc-gallery__filter button[aria-pressed=true]' );
		$this->color( 'filter_on_back', __( 'Chosen button: background', 'zopra-widgets' ), '.zc-gallery__filter', '--zc-on' );
		$this->size( 'filter_gap', __( 'Space below the buttons', 'zopra-widgets' ), '.zc-gallery__filter', 'margin-bottom', 120 );
		$this->end_controls_section();

		$this->start_look( 'look_project', __( 'Projects', 'zopra-widgets' ) );
		$this->size( 'gap_rows', __( 'Space between rows', 'zopra-widgets' ), '.zc-gallery__list', 'row-gap', 160 );
		$this->size( 'gap_columns', __( 'Space between columns', 'zopra-widgets' ), '.zc-gallery__list', 'column-gap', 120 );
		$this->color( 'title_color', __( 'Name color', 'zopra-widgets' ), '.zc-gallery__title' );
		$this->font( 'title_font', __( 'Name font', 'zopra-widgets' ), '.zc-gallery__title' );
		$this->color( 'text_color', __( 'Text color', 'zopra-widgets' ), '.zc-gallery__text' );
		$this->font( 'text_font', __( 'Text font', 'zopra-widgets' ), '.zc-gallery__text' );
		$this->color( 'tag_color', __( 'Label text color', 'zopra-widgets' ), '.zc-tags span' );
		$this->color( 'tag_back', __( 'Label background', 'zopra-widgets' ), '.zc-tags span', 'background-color' );
		$this->font( 'tag_font', __( 'Label font', 'zopra-widgets' ), '.zc-tags span' );
		$this->color( 'link_color', __( 'Link color', 'zopra-widgets' ), '.zc-gallery__link' );
		$this->font( 'link_font', __( 'Link font', 'zopra-widgets' ), '.zc-gallery__link' );
		$this->end_controls_section();

		$this->start_look( 'look_more', __( '"More" button', 'zopra-widgets' ) );
		$this->font( 'more_font', __( 'Font', 'zopra-widgets' ), '.zc-gallery__more' );
		$this->color( 'more_color', __( 'Text and border color', 'zopra-widgets' ), '.zc-gallery__more', '--zc-m' );
		$this->color( 'more_back', __( 'Background', 'zopra-widgets' ), '.zc-gallery__more', '--zc-m-back' );
		$this->end_controls_section();
	}

	/**
	 * Print the widget.
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();
		$only     = trim( (string) $settings['only'] );
		$projects = array();
		$groups   = array();

		foreach ( $settings['items'] as $item ) {
			$item['group'] = trim( wp_strip_all_tags( $item['group'] ) );
			if ( '' === $only || 0 === strcasecmp( $only, $item['group'] ) ) {
				$projects[] = $item;
				if ( '' !== $item['group'] && ! in_array( $item['group'], $groups, true ) ) {
					$groups[] = $item['group'];
				}
			}
		}

		$this->open( $settings, 'zc-gallery' . ( 'yes' === $settings['scroll'] ? ' zc-gallery--moving' : '' ) );
		if ( $settings['all'] && count( $groups ) > 1 ) {
			echo '<div class="zc-gallery__filter" role="group" aria-label="' . esc_attr__( 'Filter projects', 'zopra-widgets' ) . '">';
			echo '<button type="button" aria-pressed="true" data-group="">' . esc_html( $settings['all'] ) . '</button>';
			foreach ( $groups as $group ) {
				printf( '<button type="button" aria-pressed="false" data-group="%1$s">%1$s</button>', esc_attr( $group ) );
			}
			echo '</div>';
		}

		echo '<ul class="zc-gallery__list" data-limit="' . esc_attr( (string) absint( $settings['limit'] ) ) . '">';
		foreach ( $projects as $item ) {
			$this->print_project( $item, 'yes' === $settings['pointer'] );
		}
		echo '</ul>';

		if ( $settings['more'] ) {
			echo '<button type="button" class="zc-btn zc-btn--line zc-gallery__more" hidden>' . esc_html( $settings['more'] ) . '</button>';
		}
		echo '</div>';
	}

	/**
	 * Print one project.
	 *
	 * @param array $item    Project.
	 * @param bool  $pointer Whether the arrow with turning text is on.
	 */
	private function print_project( $item, $pointer ) {
		$name = wp_strip_all_tags( $item['title'] );
		$url  = empty( $item['link']['url'] ) ? '' : $item['link']['url'];

		echo '<li data-group="' . esc_attr( $item['group'] ) . '">';
		echo '<div class="zc-devices' . ( $pointer && $url ? ' zopra-cursor-arrow' : '' ) . '" data-zopra-text="' . esc_attr( $item['link_text'] ) . '"' . ( $url ? ' data-zopra-link="' . esc_url( $url ) . '"' : '' ) . '>';
		if ( ! empty( $item['laptop']['url'] ) ) {
			/* translators: %s: project name. */
			$label = sprintf( __( '%s on a laptop', 'zopra-widgets' ), $name );
			echo '<div class="zc-laptop"><div class="zc-laptop__lid">';
			$this->print_screen( $item['laptop'], $label );
			echo '</div><div class="zc-laptop__foot"></div></div>';
		}
		if ( ! empty( $item['phone']['url'] ) ) {
			/* translators: %s: project name. */
			$label = sprintf( __( '%s on a phone', 'zopra-widgets' ), $name );
			echo '<div class="zc-phone">';
			$this->print_screen( $item['phone'], $label );
			echo '</div>';
		}
		echo '</div><div class="zc-gallery__info"><div class="zc-tags">';
		foreach ( array( $item['group'], $item['note'] ) as $tag ) {
			if ( $tag ) {
				echo '<span>' . esc_html( $tag ) . '</span>';
			}
		}
		echo '</div>';
		$this->print_text( $item['title'], 'zc-gallery__title', 'h3' );
		$this->print_text( $item['text'], 'zc-gallery__text' );
		if ( $item['link_text'] && $this->open_link( $item['link'], 'zc-gallery__link' ) ) {
			echo esc_html( $item['link_text'] ) . '<span class="zc-sr">: ' . esc_html( $name ) . '</span> <i class="zi zi-arrow" aria-hidden="true"></i></a>';
		}
		echo '</div></li>';
	}

	/**
	 * Print the screen of one device. It can be scrolled with the mouse, a finger or the keyboard.
	 *
	 * @param array  $image Value of the image field.
	 * @param string $label Alt text.
	 */
	private function print_screen( $image, $label ) {
		/* translators: %s: name of the picture. */
		echo '<div class="zc-screen" tabindex="0" role="group" aria-label="' . esc_attr( sprintf( __( '%s. Scroll to see more.', 'zopra-widgets' ), $label ) ) . '">';
		$this->print_screenshot( $image, $label );
		echo '</div>';
	}
}
