<?php
/**
 * One post in the blog list.
 *
 * @package Zopra
 */

$zopra_image = zopra_get( 'blog_image' ) && has_post_thumbnail();
$zopra_class = $zopra_image ? 'zopra-card' : 'zopra-card no-thumbnail';
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( $zopra_class ); ?>>
	<?php if ( $zopra_image ) : ?>
		<a class="entry-thumbnail" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1"><?php the_post_thumbnail( 'medium_large', array( 'alt' => '' ) ); ?></a>
	<?php endif; ?>
	<div>
		<h2 class="entry-title"><a href="<?php the_permalink(); ?>" rel="bookmark"><?php the_title(); ?></a></h2>
		<?php zopra_entry_meta(); ?>
		<div class="entry-summary">
			<?php the_excerpt(); ?>
			<?php if ( zopra_get( 'blog_more' ) ) : ?>
				<a class="zopra-more" href="<?php the_permalink(); ?>">
					<?php esc_html_e( 'Read more', 'zopra' ); ?><span class="screen-reader-text">: <?php the_title(); ?></span>
				</a>
			<?php endif; ?>
		</div>
	</div>
</article>
