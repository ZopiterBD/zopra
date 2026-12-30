<?php
/**
 * Shared parts of all Zopra widgets.
 *
 * @package ZopraWidgets
 */

namespace ZopraWidgets\Widgets;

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
		return array( 'zopra-widgets' );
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
			__( 'Heading level', 'zopra-widgets' ),
			array(
				'h1' => 'H1',
				'h2' => 'H2',
				'h3' => 'H3',
				'h4' => 'H4',
			),
			array(
				'default'     => $initial,
				'description' => __( 'Use H1 once on a page, for its main title.', 'zopra-widgets' ),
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
				'label'       => __( 'Items', 'zopra-widgets' ),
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
				'label'          => __( 'Columns', 'zopra-widgets' ),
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
		$this->link( $this, $id . '_link', __( 'Button link', 'zopra-widgets' ) );
	}

	/**
	 * Add the alignment field.
	 *
	 * @param string $initial start or center.
	 */
	protected function align( $initial = 'start' ) {
		$this->choice(
			'align',
			__( 'Alignment', 'zopra-widgets' ),
			array(
				'start'  => __( 'Start', 'zopra-widgets' ),
				'center' => __( 'Center', 'zopra-widgets' ),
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
				'label' => __( 'Colors and fonts', 'zopra-widgets' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->choice(
			'tone',
			__( 'Behind this widget', 'zopra-widgets' ),
			array(
				'light' => __( 'Light background', 'zopra-widgets' ),
				'dark'  => __( 'Dark background', 'zopra-widgets' ),
			),
			array( 'description' => __( 'Choose "Dark background" when the section behind it is dark, so that the text stays readable.', 'zopra-widgets' ) )
		);

		$colors = array(
			'primary' => __( 'Main color', 'zopra-widgets' ),
			'heading' => __( 'Heading color', 'zopra-widgets' ),
			'text'    => __( 'Text color', 'zopra-widgets' ),
			'card'    => __( 'Card background', 'zopra-widgets' ),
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
	 * Open a section in the Style tab.
	 *
	 * @param string $id    Section ID.
	 * @param string $label Section name.
	 * @param array  $extra More section settings.
	 */
	protected function start_look( $id, $label, $extra = array() ) {
		$this->start_controls_section(
			$id,
			$extra + array(
				'label' => $label,
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);
	}

	/**
	 * Add a color field.
	 *
	 * @param string $id       Control ID.
	 * @param string $label    Label.
	 * @param string $selector CSS selector inside the widget.
	 * @param string $property CSS property.
	 * @param array  $extra    More control settings.
	 */
	protected function color( $id, $label, $selector, $property = 'color', $extra = array() ) {
		$this->add_control(
			$id,
			$extra + array(
				'label'     => $label,
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} ' . $selector => $property . ': {{VALUE}}' ),
			)
		);
	}

	/**
	 * Add a font field.
	 *
	 * @param string $id       Control ID.
	 * @param string $label    Label.
	 * @param string $selector CSS selector inside the widget.
	 */
	protected function font( $id, $label, $selector ) {
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => $id,
				'label'    => $label,
				'selector' => '{{WRAPPER}} ' . $selector,
			)
		);
	}

	/**
	 * Add a size field for each screen size.
	 *
	 * @param string $id       Control ID.
	 * @param string $label    Label.
	 * @param string $selector CSS selector inside the widget.
	 * @param string $property CSS property.
	 * @param int    $max      Largest size in pixels.
	 * @param array  $extra    More control settings.
	 */
	protected function size( $id, $label, $selector, $property, $max = 100, $extra = array() ) {
		$this->add_responsive_control(
			$id,
			$extra + array(
				'label'      => $label,
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em', 'custom' ),
				'range'      => array( 'px' => array( 'max' => $max ) ),
				'selectors'  => array( '{{WRAPPER}} ' . $selector => $property . ': {{SIZE}}{{UNIT}}' ),
			)
		);
	}

	/**
	 * Add an on and off field.
	 *
	 * @param string $id      Control ID.
	 * @param string $label   Label.
	 * @param string $initial yes or empty.
	 * @param array  $extra   More control settings.
	 */
	protected function toggle( $id, $label, $initial = 'yes', $extra = array() ) {
		$this->add_control(
			$id,
			$extra + array(
				'label'        => $label,
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => $initial,
			)
		);
	}

	/**
	 * Add an icon field that opens the Zopra line icons first.
	 *
	 * @param Widget_Base|Repeater $target Where to add it.
	 */
	protected function icon( $target ) {
		$target->add_control(
			'icon',
			array(
				'label'   => __( 'Icon', 'zopra-widgets' ),
				'type'    => Controls_Manager::ICONS,
				'default' => array(
					'value'   => 'zi zi-check',
					'library' => 'zopra-icons',
				),
			)
		);
	}

	/**
	 * Add the fields for a picture: one of the plugin's drawings or an own image.
	 *
	 * @param Repeater $target Where to add them.
	 */
	protected function picture( $target ) {
		$target->add_control(
			'drawing',
			array(
				'label'   => __( 'Picture', 'zopra-widgets' ),
				'type'    => Controls_Manager::SELECT,
				'options' => $this->drawings() + array( '' => __( 'My own image', 'zopra-widgets' ) ),
				'default' => 'website',
			)
		);
		$this->image( $target, 'image', __( 'Image', 'zopra-widgets' ), array( 'condition' => array( 'drawing' => '' ) ) );
	}

	/**
	 * Print what was chosen in picture().
	 *
	 * @param array $item Item with the fields from picture().
	 */
	protected function print_picture( $item ) {
		if ( $item['drawing'] ) {
			$this->print_drawing( $item['drawing'] );
		} else {
			$this->print_image( $item['image'], wp_strip_all_tags( $item['title'] ), 'large' );
		}
	}

	/**
	 * The drawings that come with the plugin: file name => label.
	 *
	 * @return array
	 */
	protected function drawings() {
		return array(
			'website'    => __( 'Website on two screens', 'zopra-widgets' ),
			'app'        => __( 'Mobile app', 'zopra-widgets' ),
			'ads'        => __( 'Ad and chart', 'zopra-widgets' ),
			'speed'      => __( 'Speed meter', 'zopra-widgets' ),
			'automation' => __( 'Connected steps', 'zopra-widgets' ),
			'store'      => __( 'Online store', 'zopra-widgets' ),
			'news'       => __( 'News website', 'zopra-widgets' ),
			'design'     => __( 'Page design', 'zopra-widgets' ),
			'pos'        => __( 'Shop counter', 'zopra-widgets' ),
			'chat'       => __( 'Messages', 'zopra-widgets' ),
		);
	}

	/**
	 * Print one of the plugin's own drawings.
	 *
	 * @param string $name File name without its ending.
	 */
	protected function print_drawing( $name ) {
		if ( isset( $this->drawings()[ $name ] ) ) {
			readfile( ZOPRA_WIDGETS_DIR . 'assets/scenes/' . $name . '.svg' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_readfile -- A local file of this plugin from a fixed list.
		}
	}

	/**
	 * Print a long screenshot in its full size. WordPress shrinks tall images, which makes them blurred.
	 *
	 * @param array  $image Value of an image field.
	 * @param string $alt   Alt text to use when the image has none.
	 */
	protected function print_screenshot( $image, $alt ) {
		if ( empty( $image['url'] ) ) {
			return;
		}

		$url   = $image['url'];
		$sizes = '';
		if ( ! empty( $image['id'] ) && wp_attachment_is_image( $image['id'] ) ) {
			$original = wp_get_original_image_url( $image['id'] );
			$url      = $original ? $original : $url;
			$data     = wp_get_attachment_metadata( $image['id'] );
			$saved    = trim( (string) get_post_meta( $image['id'], '_wp_attachment_image_alt', true ) );
			$alt      = $saved ? $saved : $alt;
			if ( ! empty( $data['width'] ) && ! empty( $data['height'] ) ) {
				$sizes = sprintf( ' width="%d" height="%d"', $data['width'], $data['height'] );
			}
		}
		printf( '<img src="%s" alt="%s"%s loading="lazy" decoding="async">', esc_url( $url ), esc_attr( $alt ), $sizes ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- $sizes holds two whole numbers.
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
