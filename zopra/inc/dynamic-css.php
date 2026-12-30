<?php
/**
 * CSS made from the Customizer options.
 *
 * @package Zopra
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The CSS variables for all options.
 *
 * @return string
 */
function zopra_variables_css() {
	$css = ':root{';

	foreach ( zopra_css_map() as $key => $target ) {
		$value = zopra_get( $key );
		if ( 0 === strpos( (string) $value, '#' ) ) {
			$value = sanitize_hex_color( $value );
		} else {
			$value = (float) $value;
		}
		if ( null !== $value ) {
			$css .= $target[0] . ':' . $value . $target[1] . ';';
		}
	}

	$css .= '--zopra-body-size:calc(var(--zopra-body-px)*.0625rem);';
	$css .= '--zopra-gap:clamp(calc(var(--zopra-gap-max)*.55),6vw,var(--zopra-gap-max));';
	$css .= '--zopra-body-font:' . zopra_font_stack( 'body_font' ) . ';';
	$css .= '--zopra-heading-font:' . zopra_font_stack( 'heading_font' ) . ';';

	return $css . '}';
}

/**
 * All dynamic CSS for the front end.
 *
 * The menu rules are here because a media query cannot read a CSS variable.
 *
 * @return string
 */
function zopra_dynamic_css() {
	$small = absint( zopra_get( 'menu_breakpoint' ) );
	$wide  = $small + 1;

	$css  = zopra_variables_css();
	$css .= ':root{--zopra-logo-width:var(--zopra-logo-desktop)}@media(max-width:600px){:root{--zopra-logo-width:var(--zopra-logo-mobile)}}';

	// Wide screens: submenus drop down.
	$css .= "@media(min-width:{$wide}px){"
		. '.zopra-nav__list .sub-menu,.zopra-nav__list .children{position:absolute;inset-block-start:100%;inset-inline-start:-14px;z-index:10;min-width:230px;padding:8px;background:var(--zopra-bg);color:var(--zopra-heading);border-radius:10px;box-shadow:0 18px 44px rgb(2 10 46/.18);visibility:hidden;opacity:0;transition:opacity .15s,visibility .15s}'
		. '.zopra-nav__list .sub-menu .sub-menu{inset-block-start:-8px;inset-inline-start:100%}'
		. '.zopra-nav__list li:hover>.sub-menu,.zopra-nav__list li:focus-within>.sub-menu,.zopra-nav__list li.is-open>.sub-menu{visibility:visible;opacity:1}'
		. '.zopra-nav__list li.is-closed>.sub-menu{visibility:hidden;opacity:0}'
		. '.zopra-nav__list .sub-menu li{display:flex;align-items:center}'
		. '.zopra-nav__list .sub-menu a{flex:1;padding:9px 12px;border-radius:6px}'
		. '.zopra-nav__list .sub-menu a:hover{background:var(--zopra-surface);color:var(--zopra-link)}'
		. '}';

	// Small screens: the menu opens under the header.
	$css .= "@media(max-width:{$small}px){"
		. '.zopra-header__bar{flex-wrap:nowrap!important;justify-content:space-between!important}'
		. '.zopra-header .zopra-brand{flex-basis:auto;text-align:start}'
		. '.zopra-menu-toggle{display:inline-grid}'
		. '.zopra-actions{margin-inline-start:auto}'
		. '.zopra-nav{display:none;position:absolute;inset:100% 0 auto;max-height:calc(100dvh - 100%);overflow:auto;padding:10px var(--zopra-gutter) 24px;background:var(--zopra-header-bg);border-top:1px solid var(--zopra-border);box-shadow:0 24px 40px rgb(2 10 46/.14)}'
		. '.is-open .zopra-nav{display:block}'
		. '.zopra-nav__list{display:block}'
		. '.zopra-nav__list li{display:flex;flex-wrap:wrap;align-items:center;border-bottom:1px solid var(--zopra-border)}'
		. '.zopra-nav__list li a{flex:1;padding:13px 0}'
		. '.zopra-nav__list .zopra-sub-toggle{width:48px;height:48px}'
		. '.zopra-nav__list .sub-menu{display:none;flex-basis:100%;padding-inline-start:18px}'
		. '.zopra-nav__list li.is-open>.sub-menu{display:block}'
		. '.zopra-nav__list .sub-menu li:last-child{border:0}'
		. '}'
		. '@media(max-width:480px){.zopra-header .zopra-button{padding:9px 12px;font-size:.85rem;white-space:nowrap}.zopra-header__bar{gap:8px}.zopra-actions{gap:2px}.zopra-actions .zopra-icon-button{width:40px}.zopra-brand .custom-logo-link{flex-shrink:1}}';

	return $css;
}
