<?php
/**
 * Shared parts of all Zopra widgets.
 *
 * @package ZopraCompanion
 */

namespace ZopraCompanion\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Icons_Manager;
use Elementor\Repeater;
use Elementor\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Base widget. Colors are CSS variables that start from the theme's own values.
 */
abstract class Widget extends Widget_Base {

	/**
	 * Panel group.
	 *
	 * @return array
	 */
	public function get_categories() {
		return array( 'zopra' );
	}

	/**
	 * Styles this widget needs.
	 *
	 * @return array
	 */
	public function get_style_depends(): array {
		return array( 'zopra-companion' );
	}

	/**
	 * Drop Elementor's extra inner wrapper.
	 *
	 * @return bool
	 */
	public function has_widget_inner_wrapper(): bool {
		return false;
	}

	/**
	 * The output is the same for every visitor, so Elementor may cache it.
	 *
	 * @return bool
	 */
	protected function is_dynamic_content(): bool {
		return false;
	}

	/**
	 * Open a section in the Content tab.
	 *
	 * @param string $id    Section ID.
	 * @param string $label Section name.
	 */
	protected function start_content( $id, $label ) {
		$this->start_controls_section( $id, array( 'label' => $label ) );
	}

	/**
	 * Add a text field.
	 *
	 * @param Widget_Base|Repeater $target  Where to add it.
	 * @param string               $id      Control ID.
	 * @param string               $label   Label.
	 * @param string               $initial Starting text.
	 * @param array                $extra   More control settings.
	 */
	protected function text( $target, $id, $label, $initial = '', $extra = array() ) {
		$target->add_control(
			$id,
			$extra + array(
				'label'       => $label,
				'type'        => Controls_Manager::TEXT,
				'default'     => $initial,
				'label_block' => true,
				'dynamic'     => array( 'active' => true ),
			)
		);
	}

	/**
	 * Add a field for longer text.
	 *
	 * @param Widget_Base|Repeater $target  Where to add it.
	 * @param string               $id      Control ID.
	 * @param string               $label   Label.
	 * @param string               $initial Starting text.
	 * @param array                $extra   More control settings.
	 */
	protected function long_text( $target, $id, $label, $initial = '', $extra = array() ) {
		$this->text( $target, $id, $label, $initial, $extra + array( 'type' => Controls_Manager::TEXTAREA ) );
	}

	/**
	 * Add a link field.
	 *
	 * @param Widget_Base|Repeater $target Where to add it.
	 * @param string               $id     Control ID.
	 * @param string               $label  Label.
	 */
	protected function link( $target, $id, $label ) {
		$target->add_control(
			$id,
			array(
				'label'   => $label,
				'type'    => Controls_Manager::URL,
				'dynamic' => array( 'active' => true ),
			)
		);
	}

	/**
	 * Add an image field.
	 *
	 * @param Widget_Base|Repeater $target Where to add it.
	 * @param string               $id     Control ID.
	 * @param string               $label  Label.
	 * @param array                $extra  More control settings.
	 */
	protected function image( $target, $id, $label, $extra = array() ) {
		$target->add_control(
			$id,
			$extra + array(
				'label'   => $label,
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => array( 'active' => true ),
			)
		);
	}

	/**
	 * Add a select field.
	 *
	 * @param string $id      Control ID.
	 * @param string $label   Label.
	 * @param array  $options Choices. The first one is the default.
	 * @param array  $extra   More control settings.
	 */
	protected function choice( $id, $label, $options, $extra = array() ) {
		$this->add_control(
			$id,
			$extra + array(
				'label'   => $label,
				'type'    => Controls_Manager::SELECT,
				'options' => $options,
				'default' => (string) key( $options ),
			)
		);
	}

	/**
	 * Add the HTML tag field for a heading.
	 *
	 * @param string $initial Starting tag.
	 */
	protected function tag_choice( $initial ) {
		$this->choice(
			'tag',
			__( 'Heading level', 'zopra-companion' ),
			array(
				'h1' => 'H1',
				'h2' => 'H2',
				'h3' => 'H3',
				'h4' => 'H4',
			),
			array(
				'default'     => $initial,
				'description' => __( 'Use H1 once on a page, for its main title.', 'zopra-companion' ),
			)
		);
	}

	/**
	 * Add the list of repeated items.
	 *
	 * @param Repeater $repeater Fields of one item.
	 * @param array    $items    Starting items.
	 * @param string   $title    Field shown as the item's name.
	 */
	protected function items( $repeater, $items, $title = 'title' ) {
		$this->add_control(
			'items',
			array(
				'label'       => __( 'Items', 'zopra-companion' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => $items,
				'title_field' => '{{{ ' . $title . ' }}}',
			)
		);
	}

	/**
	 * Add the number of columns for each screen size.
	 *
	 * @param int $desktop Columns on computers.
	 * @param int $tablet  Columns on tablets.
	 * @param int $mobile  Columns on phones.
	 */
	protected function columns( $desktop = 3, $tablet = 2, $mobile = 1 ) {
		$this->add_responsive_control(
			'columns',
			array(
				'label'          => __( 'Columns', 'zopra-companion' ),
				'type'           => Controls_Manager::SELECT,
				'options'        => array_combine( range( 1, 6 ), range( 1, 6 ) ),
				'default'        => (string) $desktop,
				'tablet_default' => (string) $tablet,
				'mobile_default' => (string) $mobile,
				'selectors'      => array( '{{WRAPPER}} .zc' => '--zc-cols: {{VALUE}}' ),
			)
		);
	}

	/**
	 * Add the text and link of one button.
	 *
	 * @param string $id      Prefix of both controls.
	 * @param string $label   Label.
	 * @param string $initial Starting text.
	 */
	protected function button( $id, $label, $initial = '' ) {
		$this->text( $this, $id . '_text', $label, $initial, array( 'separator' => 'before' ) );
		$this->link( $this, $id . '_link', __( 'Button link', 'zopra-companion' ) );
	}

	/**
	 * Add the alignment field.
	 *
	 * @param string $initial start or center.
	 */
	protected function align( $initial = 'start' ) {
		$this->choice(
			'align',
			__( 'Alignment', 'zopra-companion' ),
			array(
				'start'  => __( 'Start', 'zopra-companion' ),
				'center' => __( 'Center', 'zopra-companion' ),
			),
			array( 'default' => $initial )
		);
	}

	/**
	 * Add the Style tab: light or dark, colors and fonts.
	 *
	 * @param array $fonts Label => CSS selector inside the widget.
	 */
	protected function style( $fonts ) {
		$this->start_controls_section(
			'section_style',
			array(
				'label' => __( 'Colors and fonts', 'zopra-companion' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->choice(
			'tone',
			__( 'Behind this widget', 'zopra-companion' ),
			array(
				'light' => __( 'Light background', 'zopra-companion' ),
				'dark'  => __( 'Dark background', 'zopra-companion' ),
			),
			array( 'description' => __( 'Choose "Dark background" when the section behind it is dark, so that the text stays readable.', 'zopra-companion' ) )
		);

		$colors = array(
			'primary' => __( 'Main color', 'zopra-companion' ),
			'heading' => __( 'Heading color', 'zopra-companion' ),
			'text'    => __( 'Text color', 'zopra-companion' ),
			'card'    => __( 'Card background', 'zopra-companion' ),
		);
		foreach ( $colors as $name => $label ) {
			$this->add_control(
				'color_' . $name,
				array(
					'label'     => $label,
					'type'      => Controls_Manager::COLOR,
					'selectors' => array( '{{WRAPPER}} .zc' => '--zc-' . $name . ': {{VALUE}}' ),
				)
			);
		}

		$number = 0;
		foreach ( $fonts as $label => $selector ) {
			$this->add_group_control(
				Group_Control_Typography::get_type(),
				array(
					'name'     => 'font_' . ( ++$number ),
					'label'    => $label,
					'selector' => '{{WRAPPER}} ' . $selector,
				)
			);
		}

		$this->end_controls_section();
	}

	/**
	 * Print the opening tag of the widget.
	 *
	 * @param array  $settings Widget settings.
	 * @param string $classes  Extra classes.
	 */
	protected function open( $settings, $classes ) {
		$tone = isset( $settings['tone'] ) && 'dark' === $settings['tone'] ? ' zc--dark' : '';
		echo '<div class="' . esc_attr( 'zc ' . $classes . $tone ) . '">';
	}

	/**
	 * Print a link's opening tag, or nothing when no address is set.
	 *
	 * @param array  $link    Value of a link field.
	 * @param string $classes Classes.
	 * @return bool True when a tag was printed.
	 */
	protected function open_link( $link, $classes ) {
		static $number = 0;

		if ( empty( $link['url'] ) ) {
			return false;
		}

		$key = 'zc-link-' . ( ++$number );
		$this->add_link_attributes( $key, $link );
		$this->add_render_attribute( $key, 'class', $classes );
		echo '<a ';
		$this->print_render_attribute_string( $key );
		echo '>';

		return true;
	}

	/**
	 * Print a button. It stays hidden without a text.
	 *
	 * @param array  $settings Widget settings.
	 * @param string $id       Prefix used in button().
	 * @param string $classes  Classes.
	 */
	protected function print_button( $settings, $id, $classes = 'zc-btn' ) {
		if ( empty( $settings[ $id . '_text' ] ) ) {
			return;
		}

		$link = $this->open_link( $settings[ $id . '_link' ], $classes );
		if ( ! $link ) {
			echo '<span class="' . esc_attr( $classes ) . '">';
		}
		echo esc_html( $settings[ $id . '_text' ] );
		echo $link ? '</a>' : '</span>';
	}

	/**
	 * Print an image with its alt text and sizes.
	 *
	 * @param array  $image Value of an image field.
	 * @param string $alt   Alt text to use when the image has none.
	 * @param string $size  Image size.
	 */
	protected function print_image( $image, $alt = '', $size = 'large' ) {
		if ( ! empty( $image['id'] ) && wp_attachment_is_image( $image['id'] ) ) {
			$saved = trim( (string) get_post_meta( $image['id'], '_wp_attachment_image_alt', true ) );
			echo wp_get_attachment_image( $image['id'], $size, false, array( 'alt' => $saved ? $saved : $alt ) );
		} elseif ( ! empty( $image['url'] ) ) {
			printf( '<img src="%s" alt="%s" loading="lazy">', esc_url( $image['url'] ), esc_attr( $alt ) );
		}
	}

	/**
	 * Print an icon.
	 *
	 * @param array  $icon    Value of an icon field.
	 * @param string $classes Classes of the box around it.
	 */
	protected function print_icon( $icon, $classes = 'zc-icon' ) {
		if ( empty( $icon['value'] ) ) {
			return;
		}
		echo '<span class="' . esc_attr( $classes ) . '">';
		Icons_Manager::render_icon( $icon, array( 'aria-hidden' => 'true' ) );
		echo '</span>';
	}

	/**
	 * Print a piece of text inside a tag. It stays hidden when empty.
	 *
	 * @param string $text    Text. Simple HTML is allowed.
	 * @param string $classes Classes.
	 * @param string $tag     HTML tag.
	 */
	protected function print_text( $text, $classes, $tag = 'p' ) {
		if ( '' === trim( (string) $text ) ) {
			return;
		}
		$tag = in_array( $tag, array( 'h1', 'h2', 'h3', 'h4', 'p', 'span', 'div', 'strong' ), true ) ? $tag : 'p';
		printf( '<%1$s class="%2$s">%3$s</%1$s>', esc_html( $tag ), esc_attr( $classes ), wp_kses_post( $text ) );
	}

	/**
	 * Split a long text field into its lines.
	 *
	 * @param string $text Text with one entry on each line.
	 * @return array
	 */
	protected function lines( $text ) {
		return array_values( array_filter( array_map( 'trim', explode( "\n", wp_strip_all_tags( (string) $text ) ) ), 'strlen' ) );
	}
}
