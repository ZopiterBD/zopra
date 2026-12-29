<?php
/**
 * Top bar, logo, menu, search and button.
 *
 * @package Zopra
 */

$zopra_phone = zopra_get( 'topbar_phone' );
$zopra_email = zopra_get( 'topbar_email' );
?>
<?php if ( zopra_get( 'topbar' ) ) : ?>
	<section class="zopra-topbar" aria-label="<?php esc_attr_e( 'Contact details', 'zopra' ); ?>">
		<div class="zopra-wrap">
			<p><?php echo wp_kses_post( zopra_get( 'topbar_text' ) ); ?></p>
			<?php if ( $zopra_phone ) : ?>
				<a href="<?php echo esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', $zopra_phone ) ); ?>"><?php echo esc_html( $zopra_phone ); ?></a>
			<?php endif; ?>
			<?php if ( $zopra_email ) : ?>
				<a href="<?php echo esc_url( 'mailto:' . antispambot( $zopra_email ) ); ?>"><?php echo esc_html( antispambot( $zopra_email ) ); ?></a>
			<?php endif; ?>
			<?php
			if ( zopra_get( 'topbar_social' ) ) {
				zopra_social_links();
			}
			?>
		</div>
	</section>
<?php endif; ?>
<header class="zopra-header" id="masthead">
	<div class="zopra-wrap zopra-header__bar">
		<?php zopra_branding(); ?>
		<nav class="zopra-nav" id="site-navigation" aria-label="<?php esc_attr_e( 'Header menu', 'zopra' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_id'        => 'zopra-menu',
					'menu_class'     => 'zopra-nav__list',
					'fallback_cb'    => 'zopra_menu_fallback',
				)
			);
			?>
		</nav>
		<div class="zopra-actions">
			<?php if ( zopra_get( 'header_search' ) ) : ?>
				<button type="button" class="zopra-icon-button zopra-search-toggle" aria-expanded="false" aria-controls="zopra-search">
					<?php zopra_icon( 'search' ); ?>
					<span class="screen-reader-text"><?php esc_html_e( 'Search', 'zopra' ); ?></span>
				</button>
			<?php endif; ?>
			<?php zopra_header_button(); ?>
			<button type="button" class="zopra-icon-button zopra-menu-toggle" aria-expanded="false" aria-controls="site-navigation">
				<?php zopra_icon( 'menu', 'zopra-icon--menu' ); ?>
				<?php zopra_icon( 'close', 'zopra-icon--close' ); ?>
				<span class="screen-reader-text"><?php esc_html_e( 'Menu', 'zopra' ); ?></span>
			</button>
		</div>
	</div>
	<?php if ( zopra_get( 'header_search' ) ) : ?>
		<div class="zopra-search-panel" id="zopra-search" hidden>
			<div class="zopra-wrap"><?php get_search_form( array( 'aria_label' => __( 'Header search', 'zopra' ) ) ); ?></div>
		</div>
	<?php endif; ?>
</header>
