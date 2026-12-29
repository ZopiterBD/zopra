<?php
/**
 * Footer columns, menu, social links and copyright.
 *
 * @package Zopra
 */

$zopra_columns = array();
$zopra_count   = absint( zopra_get( 'footer_columns' ) );
for ( $zopra_i = 1; $zopra_i <= $zopra_count; $zopra_i++ ) {
	if ( is_active_sidebar( 'footer-' . $zopra_i ) ) {
		$zopra_columns[] = 'footer-' . $zopra_i;
	}
}
?>
<footer class="zopra-footer zopra-footer-<?php echo esc_attr( zopra_get( 'footer_layout' ) ); ?>" id="colophon">
	<?php if ( $zopra_columns ) : ?>
		<div class="zopra-wrap zopra-footer__widgets">
			<?php foreach ( $zopra_columns as $zopra_column ) : ?>
				<div><?php dynamic_sidebar( $zopra_column ); ?></div>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
	<div class="zopra-wrap zopra-footer__bar">
		<p>
			<span class="zopra-copyright"><?php zopra_copyright(); ?></span>
			<?php if ( zopra_get( 'footer_credit' ) ) : ?>
				<span class="zopra-credit">
					<?php
					printf(
						/* translators: %s: link to the theme author. */
						esc_html__( '| Zopra theme by %s', 'zopra' ),
						'<a href="' . esc_url( 'https://zopiter.com/' ) . '">Zopiter</a>'
					);
					?>
				</span>
			<?php endif; ?>
		</p>
		<?php
		if ( has_nav_menu( 'footer' ) ) {
			wp_nav_menu(
				array(
					'theme_location'       => 'footer',
					'container'            => 'nav',
					'container_aria_label' => __( 'Footer menu', 'zopra' ),
					'menu_class'           => 'zopra-footer__menu',
					'depth'                => 1,
				)
			);
		}
		if ( zopra_get( 'footer_social' ) ) {
			zopra_social_links();
		}
		?>
	</div>
</footer>
