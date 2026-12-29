<?php
/**
 * Functions that the templates use.
 *
 * @package Zopra
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Layout of the current page: contained, narrow or full.
 *
 * @return string
 */
function zopra_layout() {
	if ( ! is_singular() ) {
		return 'contained';
	}

	if ( is_page_template( 'templates/full-width.php' ) || zopra_is_elementor_full() ) {
		return 'full';
	}

	$layout = zopra_page_option( 'layout' );
	if ( $layout ) {
		return $layout;
	}

	return is_page() ? zopra_get( 'page_layout' ) : zopra_get( 'post_layout' );
}

/**
 * Sidebar of the current page: none, left or right.
 *
 * @return string
 */
function zopra_sidebar() {
	if ( ! is_active_sidebar( 'sidebar-1' ) || is_404() || 'full' === zopra_layout() ) {
		return 'none';
	}

	if ( is_singular() ) {
		$sidebar = zopra_page_option( 'sidebar' );
		if ( $sidebar ) {
			return $sidebar;
		}
		return is_page() ? zopra_get( 'page_sidebar' ) : zopra_get( 'post_sidebar' );
	}

	return zopra_get( 'archive_sidebar' );
}

/**
 * Whether the header is transparent on the current page.
 *
 * @return bool
 */
function zopra_is_transparent() {
	$choice = is_singular() ? zopra_page_option( 'transparent' ) : '';
	if ( $choice ) {
		return 'on' === $choice;
	}

	$where = zopra_get( 'header_transparent' );

	return 'all' === $where || ( 'front' === $where && is_front_page() );
}

/**
 * Whether the page title is hidden on the current page.
 *
 * @return bool
 */
function zopra_hide_title() {
	return zopra_page_option( 'hide_title' ) || is_page_template( 'templates/full-width.php' ) || zopra_is_elementor_full();
}

/**
 * Body classes for layout and header options.
 *
 * @param array $classes Classes.
 * @return array
 */
function zopra_body_classes( $classes ) {
	$sidebar   = zopra_sidebar();
	$classes[] = 'zopra-layout-' . sanitize_html_class( zopra_layout() );
	$classes[] = 'zopra-header-layout-' . sanitize_html_class( zopra_get( 'header_layout' ) );

	if ( 'none' !== $sidebar ) {
		$classes[] = 'zopra-has-sidebar';
		$classes[] = 'zopra-sidebar-' . sanitize_html_class( $sidebar );
	}
	if ( zopra_get( 'header_sticky' ) ) {
		$classes[] = 'zopra-header-sticky';
	}
	if ( zopra_get( 'header_line' ) ) {
		$classes[] = 'zopra-header-line';
	}
	if ( zopra_is_transparent() ) {
		$classes[] = 'zopra-header-transparent';
	}

	return $classes;
}
add_filter( 'body_class', 'zopra_body_classes' );

/**
 * Print one of the theme's own line icons.
 *
 * @param string $name       Icon name.
 * @param string $class_name Extra class.
 */
function zopra_icon( $name, $class_name = '' ) {
	$paths = array(
		'menu'   => '<path d="M4 7h16M4 12h16M4 17h16"/>',
		'close'  => '<path d="M6 6l12 12M18 6L6 18"/>',
		'search' => '<circle cx="11" cy="11" r="6.5"/><path d="M16 16l4.5 4.5"/>',
		'down'   => '<path d="M5 9l7 7 7-7"/>',
		'up'     => '<path d="M12 19V5M6 11l6-6 6 6"/>',
	);

	if ( isset( $paths[ $name ] ) ) {
		printf(
			'<svg class="zopra-icon %1$s" viewBox="0 0 24 24" aria-hidden="true" focusable="false">%2$s</svg>',
			esc_attr( $class_name ),
			$paths[ $name ] // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Fixed markup from the list above.
		);
	}
}

/**
 * Logo, second logo, site title and tagline.
 */
function zopra_branding() {
	$alt_id = absint( zopra_get( 'logo_alt' ) );
	$alt    = $alt_id && zopra_is_transparent();
	?>
	<div class="zopra-brand">
		<?php if ( has_custom_logo() ) : ?>
			<div class="zopra-logo-main<?php echo $alt ? ' has-alt' : ''; ?>"><?php the_custom_logo(); ?></div>
		<?php endif; ?>
		<?php if ( $alt ) : ?>
			<div class="zopra-logo-alt">
				<a class="custom-logo-link" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
					<?php echo wp_get_attachment_image( $alt_id, 'full', false, array( 'alt' => get_bloginfo( 'name' ) ) ); ?>
				</a>
			</div>
		<?php endif; ?>
		<?php if ( zopra_get( 'show_title' ) || zopra_get( 'show_tagline' ) ) : ?>
			<div>
				<?php if ( zopra_get( 'show_title' ) ) : ?>
					<p class="zopra-brand__name"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></p>
				<?php endif; ?>
				<?php if ( zopra_get( 'show_tagline' ) && get_bloginfo( 'description' ) ) : ?>
					<p class="zopra-brand__line"><?php bloginfo( 'description' ); ?></p>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * Show the site's pages until a header menu is chosen.
 */
function zopra_menu_fallback() {
	echo '<ul id="zopra-menu" class="zopra-nav__list">';
	wp_list_pages(
		array(
			'title_li' => '',
			'depth'    => 1,
			'number'   => 6,
		)
	);
	echo '</ul>';
}

/**
 * Add an open and close button to header menu items that have a submenu.
 *
 * @param string   $output Item markup.
 * @param WP_Post  $item   Menu item.
 * @param int      $depth  Depth.
 * @param stdClass $args   Menu arguments.
 * @return string
 */
function zopra_submenu_button( $output, $item, $depth, $args ) {
	if ( empty( $args->theme_location ) || 'primary' !== $args->theme_location || ! in_array( 'menu-item-has-children', (array) $item->classes, true ) ) {
		return $output;
	}

	ob_start();
	?>
	<button type="button" class="zopra-sub-toggle" aria-expanded="false">
		<?php zopra_icon( 'down' ); ?>
		<span class="screen-reader-text">
			<?php
			/* translators: %s: menu item name. */
			echo esc_html( sprintf( __( 'Submenu of %s', 'zopra' ), wp_strip_all_tags( $item->title ) ) );
			?>
		</span>
	</button>
	<?php
	return $output . ob_get_clean();
}
add_filter( 'walker_nav_menu_start_el', 'zopra_submenu_button', 10, 4 );

/**
 * Header button.
 */
function zopra_header_button() {
	if ( ! zopra_get( 'header_btn' ) || '' === zopra_get( 'header_btn_text' ) ) {
		return;
	}

	printf(
		'<a class="zopra-button" href="%1$s"%2$s>%3$s</a>',
		esc_url( zopra_get( 'header_btn_url' ) ),
		zopra_get( 'header_btn_new' ) ? ' target="_blank" rel="noopener"' : '',
		esc_html( zopra_get( 'header_btn_text' ) )
	);
}

/**
 * Names of the social profiles in the options.
 *
 * @return array
 */
function zopra_social_networks() {
	return array(
		'facebook'  => 'Facebook',
		'instagram' => 'Instagram',
		'linkedin'  => 'LinkedIn',
		'youtube'   => 'YouTube',
		'x'         => 'X',
		'whatsapp'  => 'WhatsApp',
	);
}

/**
 * Links to the social profiles. The icons are the ones WordPress includes.
 */
function zopra_social_links() {
	$items = '';

	foreach ( zopra_social_networks() as $key => $name ) {
		$url = zopra_get( 'social_' . $key );
		if ( ! $url ) {
			continue;
		}
		$icon   = function_exists( 'block_core_social_link_get_icon' ) ? block_core_social_link_get_icon( $key ) : esc_html( $name );
		$items .= sprintf(
			'<li><a href="%1$s" target="_blank" rel="noopener"><span class="screen-reader-text">%2$s</span>%3$s</a></li>',
			esc_url( $url ),
			/* translators: %s: social network name. */
			esc_html( sprintf( __( '%s (opens in a new tab)', 'zopra' ), $name ) ),
			$icon
		);
	}

	if ( $items ) {
		echo '<ul class="zopra-social">' . $items . '</ul>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above; icons come from WordPress.
	}
}

/**
 * Copyright text with {year} and {site} filled in.
 */
function zopra_copyright() {
	$text = strtr(
		zopra_get( 'footer_copyright' ),
		array(
			'{year}' => wp_date( 'Y' ),
			'{site}' => get_bloginfo( 'name' ),
		)
	);

	echo wp_kses_post( $text );
}

/**
 * Date, author, category and comment count of a post.
 */
function zopra_entry_meta() {
	if ( 'post' !== get_post_type() ) {
		return;
	}

	$parts = array();

	if ( zopra_get( 'meta_date' ) ) {
		$parts[] = sprintf( '<time datetime="%1$s">%2$s</time>', esc_attr( get_the_date( DATE_W3C ) ), esc_html( get_the_date() ) );
	}
	$author = (int) get_post_field( 'post_author' );
	$name   = get_the_author_meta( 'display_name', $author );
	if ( zopra_get( 'meta_author' ) && $name ) {
		/* translators: %s: author name. */
		$text    = sprintf( __( 'By %s', 'zopra' ), $name );
		$parts[] = sprintf( '<a href="%1$s">%2$s</a>', esc_url( get_author_posts_url( $author ) ), esc_html( $text ) );
	}
	if ( zopra_get( 'meta_category' ) && has_category() ) {
		$parts[] = get_the_category_list( ', ' );
	}
	if ( zopra_get( 'meta_comments' ) && ( comments_open() || get_comments_number() ) ) {
		$parts[] = sprintf( '<a href="%1$s">%2$s</a>', esc_url( get_comments_link() ), esc_html( get_comments_number_text() ) );
	}

	if ( $parts ) {
		echo '<div class="entry-meta"><span>' . wp_kses_post( implode( '</span><span>', $parts ) ) . '</span></div>';
	}
}

/**
 * Breadcrumb links.
 */
function zopra_breadcrumbs() {
	if ( ! zopra_get( 'breadcrumbs' ) || is_front_page() || 'full' === zopra_layout() ) {
		return;
	}

	$items = array( array( __( 'Home', 'zopra' ), home_url( '/' ) ) );
	$blog  = (int) get_option( 'page_for_posts' );

	if ( $blog && ( is_singular( 'post' ) || is_category() || is_tag() ) ) {
		$items[] = array( get_the_title( $blog ), get_permalink( $blog ) );
	}

	if ( is_home() ) {
		$items[] = array( single_post_title( '', false ), '' );
	} elseif ( is_singular() ) {
		if ( is_singular( 'post' ) ) {
			$categories = get_the_category();
			if ( $categories ) {
				$items[] = array( $categories[0]->name, get_category_link( $categories[0] ) );
			}
		}
		foreach ( array_reverse( get_post_ancestors( get_the_ID() ) ) as $parent ) {
			$items[] = array( get_the_title( $parent ), get_permalink( $parent ) );
		}
		$items[] = array( get_the_title(), '' );
	} elseif ( is_search() ) {
		$items[] = array( __( 'Search results', 'zopra' ), '' );
	} elseif ( is_404() ) {
		$items[] = array( __( 'Page not found', 'zopra' ), '' );
	} else {
		$items[] = array( wp_strip_all_tags( get_the_archive_title() ), '' );
	}

	echo '<nav class="zopra-crumbs zopra-wrap" aria-label="' . esc_attr__( 'Breadcrumbs', 'zopra' ) . '"><ol>';
	foreach ( $items as $item ) {
		if ( $item[1] ) {
			printf( '<li><a href="%1$s">%2$s</a></li>', esc_url( $item[1] ), esc_html( wp_strip_all_tags( $item[0] ) ) );
		} else {
			printf( '<li aria-current="page">%s</li>', esc_html( wp_strip_all_tags( $item[0] ) ) );
		}
	}
	echo '</ol></nav>';
}

/**
 * Length of automatic excerpts.
 *
 * @param int $length Words.
 * @return int
 */
function zopra_excerpt_length( $length ) {
	return is_admin() ? $length : absint( zopra_get( 'blog_excerpt' ) );
}
add_filter( 'excerpt_length', 'zopra_excerpt_length' );

/**
 * End of automatic excerpts.
 *
 * @param string $more Text.
 * @return string
 */
function zopra_excerpt_more( $more ) {
	return is_admin() ? $more : '&hellip;';
}
add_filter( 'excerpt_more', 'zopra_excerpt_more' );
