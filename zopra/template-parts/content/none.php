<?php
/**
 * Shown when there is nothing to list.
 *
 * @package Zopra
 */

?>
<section class="no-results">
	<?php if ( is_search() ) : ?>
		<p><?php esc_html_e( 'Nothing matched your search. Try other words.', 'zopra' ); ?></p>
		<?php get_search_form(); ?>
	<?php elseif ( current_user_can( 'publish_posts' ) ) : ?>
		<p><a href="<?php echo esc_url( admin_url( 'post-new.php' ) ); ?>"><?php esc_html_e( 'There are no posts yet. Write your first post.', 'zopra' ); ?></a></p>
	<?php else : ?>
		<p><?php esc_html_e( 'There are no posts yet.', 'zopra' ); ?></p>
	<?php endif; ?>
</section>
