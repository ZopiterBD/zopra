<?php
/**
 * Title, image and content of one page or post.
 *
 * @package Zopra
 */

$zopra_post = is_singular( 'post' );
?>
<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<?php if ( ! zopra_hide_title() ) : ?>
		<header class="entry-header">
			<?php
			the_title( '<h1 class="entry-title">', '</h1>' );
			zopra_entry_meta();
			?>
		</header>
	<?php endif; ?>

	<?php if ( has_post_thumbnail() && 'full' !== zopra_layout() && ( ! $zopra_post || zopra_get( 'single_image' ) ) ) : ?>
		<div class="entry-thumbnail"><?php the_post_thumbnail( 'full' ); ?></div>
	<?php endif; ?>

	<div class="entry-content">
		<?php
		the_content();
		wp_link_pages(
			array(
				'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'zopra' ),
				'after'  => '</div>',
			)
		);
		?>
	</div>

	<?php if ( $zopra_post && zopra_get( 'single_tags' ) && has_tag() ) : ?>
		<footer class="entry-footer"><?php the_tags( esc_html__( 'Tags: ', 'zopra' ), ', ' ); ?></footer>
	<?php endif; ?>

	<?php if ( $zopra_post && zopra_get( 'single_author' ) && get_the_author_meta( 'description' ) ) : ?>
		<section class="zopra-author">
			<?php echo get_avatar( get_the_author_meta( 'ID' ), 72 ); ?>
			<div>
				<h2><?php the_author(); ?></h2>
				<p><?php echo wp_kses_post( get_the_author_meta( 'description' ) ); ?></p>
			</div>
		</section>
	<?php endif; ?>
</article>
