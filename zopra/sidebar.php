<?php
/**
 * Sidebar. Printed only when the options ask for one.
 *
 * @package Zopra
 */

if ( 'none' === zopra_sidebar() ) {
	return;
}
?>
<aside id="secondary" class="zopra-sidebar" aria-label="<?php esc_attr_e( 'Sidebar', 'zopra' ); ?>">
	<?php dynamic_sidebar( 'sidebar-1' ); ?>
</aside>
