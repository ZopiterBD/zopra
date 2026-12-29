<?php
/**
 * Bottom of every page.
 *
 * @package Zopra
 */

if ( ! zopra_page_option( 'hide_footer' ) && ! zopra_elementor_location( 'footer' ) ) {
	get_template_part( 'template-parts/footer/site-footer' );
}
?>
</div><!-- #page -->
<?php if ( zopra_get( 'to_top' ) ) : ?>
	<a class="zopra-to-top" href="#page">
		<?php zopra_icon( 'up' ); ?>
		<span class="screen-reader-text"><?php esc_html_e( 'Back to top', 'zopra' ); ?></span>
	</a>
<?php endif; ?>
<?php wp_footer(); ?>
</body>
</html>
