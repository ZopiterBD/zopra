<?php
/**
 * Page not found.
 *
 * @package Zopra
 */

get_header();
?>
<main id="primary" class="site-main" tabindex="-1">
	<?php if ( ! zopra_elementor_location( 'single' ) ) : ?>
	<div class="zopra-wrap">
		<header class="page-header">
			<h1 class="page-title"><?php esc_html_e( 'This page could not be found', 'zopra' ); ?></h1>
		</header>
		<p><?php esc_html_e( 'The address may be wrong, or the page may have moved. Try a search, or go back to the home page.', 'zopra' ); ?></p>
		<?php get_search_form(); ?>
		<p style="margin-top:1.4em"><a class="zopra-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Go to the home page', 'zopra' ); ?></a></p>
	</div>
	<?php endif; ?>
</main>
<?php
get_footer();
