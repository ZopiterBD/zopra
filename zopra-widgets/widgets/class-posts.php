<?php
/**
 * Blog posts widget.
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
 * Blog posts widget.
 */
class Posts extends Widget {

	/**
	 * Internal name. Saved in pages, so it must never change.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'zopra-posts';
	}

	/**
	 * Name in the Elementor panel.
	 *
	 * @return string
	 */
	public function get_title() {
		return __( 'Blog posts', 'zopra-widgets' );
	}

	/**
	 * Icon in the Elementor panel.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-post-list';
	}

	/**
	 * Words that find this widget in the panel search.
	 *
	 * @return array
	 */
	public function get_keywords() {
		return array( 'zopra', 'blog', 'posts', 'news', 'articles' );
	}

	/**
	 * The list of the newest posts changes by itself, so Elementor must not cache it.
	 *
	 * @return bool
	 */
	protected function is_dynamic_content(): bool {
		return true;
	}

	/**
	 * Settings.
	 */
	protected function register_controls() {
		$this->start_content( 'section_posts', __( 'Posts', 'zopra-widgets' ) );
		$this->choice(
			'source',
			__( 'Which posts', 'zopra-widgets' ),
			array(
				'latest' => __( 'The newest posts, by themselves', 'zopra-widgets' ),
				'own'    => __( 'My own list', 'zopra-widgets' ),
			)
		);
		$this->add_control(
			'count',
			array(
				'label'     => __( 'Number of posts', 'zopra-widgets' ),
				'type'      => Controls_Manager::NUMBER,
				'min'       => 1,
				'max'       => 24,
				'default'   => 4,
				'condition' => array( 'source' => 'latest' ),
			)
		);
		$item = new Repeater();
		$this->image( $item, 'image', __( 'Image', 'zopra-widgets' ) );
		$this->text( $item, 'title', __( 'Title', 'zopra-widgets' ), __( 'Post title', 'zopra-widgets' ) );
		$this->text( $item, 'date', __( 'Date', 'zopra-widgets' ) );
		$this->link( $item, 'link', __( 'Link', 'zopra-widgets' ) );
		$this->add_control(
			'items',
			array(
				'label'       => __( 'Items', 'zopra-widgets' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $item->get_controls(),
				'default'     => array(),
				'title_field' => '{{{ title }}}',
				'condition'   => array( 'source' => 'own' ),
			)
		);
		$this->columns( 4, 2, 1 );
		$this->end_controls_section();

		$this->start_look( 'look_posts', __( 'Posts', 'zopra-widgets' ) );
		$this->size( 'gap', __( 'Space between posts', 'zopra-widgets' ), '.zc-grid', 'gap', 80 );
		$this->size( 'radius', __( 'Rounded corners of the image', 'zopra-widgets' ), '.zc-post img', 'border-radius', 60 );
		$this->color( 'title_color', __( 'Title color', 'zopra-widgets' ), '.zc-post__title' );
		$this->color( 'title_hover', __( 'Title color under the mouse', 'zopra-widgets' ), '.zc-post:hover .zc-post__title' );
		$this->font( 'title_font', __( 'Title font', 'zopra-widgets' ), '.zc-post__title' );
		$this->color( 'date_color', __( 'Date color', 'zopra-widgets' ), '.zc-post__date' );
		$this->font( 'date_font', __( 'Date font', 'zopra-widgets' ), '.zc-post__date' );
		$this->end_controls_section();
	}

	/**
	 * Print the widget.
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();
		$posts    = 'own' === $settings['source'] ? $settings['items'] : $this->latest( absint( $settings['count'] ) );

		$this->open( $settings, 'zc-posts' );
		echo '<div class="zc-grid">';
		foreach ( $posts as $post ) {
			$link = $this->open_link( $post['link'], 'zc-post' );
			echo $link ? '' : '<div class="zc-post">';
			$this->print_image( $post['image'], '', 'medium_large' );
			$this->print_text( $post['title'], 'zc-post__title', 'h3' );
			$this->print_text( $post['date'], 'zc-post__date', 'span' );
			echo $link ? '</a>' : '</div>';
		}
		echo '</div></div>';
	}

	/**
	 * The newest posts in the same form as the person's own list.
	 *
	 * @param int $count How many.
	 * @return array
	 */
	private function latest( $count ) {
		$list  = array();
		$posts = get_posts(
			array(
				'numberposts' => $count ? $count : 4,
			)
		);
		foreach ( $posts as $post ) {
			$list[] = array(
				'image' => array( 'id' => get_post_thumbnail_id( $post ) ),
				'title' => get_the_title( $post ),
				'date'  => get_the_date( '', $post ),
				'link'  => array( 'url' => get_permalink( $post ) ),
			);
		}

		return $list;
	}
}
