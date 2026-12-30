<?php
/**
 * Top of every page.
 *
 * @package Zopra
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'zopra' ); ?></a>
<div id="page" class="site">
<?php
if ( ! zopra_page_option( 'hide_header' ) && ! zopra_elementor_location( 'header' ) ) {
	get_template_part( 'template-parts/header/site-header' );
}
zopra_breadcrumbs();
