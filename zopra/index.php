<?php
/**
 * Blog, archives and search results.
 *
 * @package Zopra
 */

get_header();
?>
<main id="primary" class="site-main" tabindex="-1">
	<?php if ( ! zopra_elementor_location( 'archive' ) ) : ?>
	<div class="zopra-wrap zopra-main-wrap zopra-columns">
		<div class="zopra-content">
			<?php if ( is_search() ) : ?>
				<header class="page-header">
					<h1 class="page-title">
						<?php
						/* translators: %s: search words. */
						echo esc_html( sprintf( __( 'Search results for: %s', 'zopra' ), get_search_query( false ) ) );
						?>
					</h1>
				</header>
			<?php elseif ( is_archive() ) : ?>
				<header class="page-header">
					<?php
					the_archive_title( '<h1 class="page-title">', '</h1>' );
					the_archive_description( '<div class="archive-description">', '</div>' );
					?>
				</header>
			<?php elseif ( is_home() && ! is_front_page() ) : ?>
				<header class="page-header">
					<h1 class="page-title"><?php single_post_title(); ?></h1>
				</header>
			<?php else : ?>
				<h1 class="screen-reader-text"><?php bloginfo( 'name' ); ?></h1>
			<?php endif; ?>

			<?php if ( have_posts() ) : ?>
				<div class="zopra-posts zopra-posts--<?php echo esc_attr( zopra_get( 'blog_layout' ) ); ?> zopra-cols-<?php echo absint( zopra_get( 'blog_columns' ) ); ?>">
					<?php
					while ( have_posts() ) {
						the_post();
						get_template_part( 'template-parts/content/card' );
					}
					?>
				</div>
				<?php
				the_posts_pagination(
					array(
						'prev_text' => __( 'Previous', 'zopra' ),
						'next_text' => __( 'Next', 'zopra' ),
					)
				);
			else :
				get_template_part( 'template-parts/content/none' );
			endif;
			?>
		</div>
		<?php get_sidebar(); ?>
	</div>
	<?php endif; ?>
</main>
<?php
get_footer();
