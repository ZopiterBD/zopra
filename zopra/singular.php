<?php
/**
 * One page or one post.
 *
 * @package Zopra
 */

get_header();
?>
<main id="primary" class="site-main" tabindex="-1">
	<?php if ( ! zopra_elementor_location( 'single' ) ) : ?>
	<div class="zopra-wrap zopra-main-wrap zopra-columns">
		<div class="zopra-content">
			<?php
			while ( have_posts() ) {
				the_post();
				get_template_part( 'template-parts/content/singular' );

				if ( is_singular( 'post' ) && zopra_get( 'single_nav' ) ) {
					the_post_navigation(
						array(
							'prev_text' => '<small>' . esc_html__( 'Previous post', 'zopra' ) . '</small>%title',
							'next_text' => '<small>' . esc_html__( 'Next post', 'zopra' ) . '</small>%title',
						)
					);
				}

				if ( comments_open() || get_comments_number() ) {
					comments_template();
				}
			}
			?>
		</div>
		<?php get_sidebar(); ?>
	</div>
	<?php endif; ?>
</main>
<?php
get_footer();
