/**
 * Option panel: sliders with a number box, reset buttons and color sets.
 */
/* global wp, zopraPalettes */
( function ( api ) {
	'use strict';

	api.controlConstructor[ 'zopra-range' ] = api.Control.extend( {
		ready: function () {
			var control = this;
			var box = control.container[ 0 ];
			var slider = box.querySelector( 'input[type="range"]' );
			var reset = box.querySelector( '.zopra-range__reset' );

			slider.addEventListener( 'input', function () {
				control.setting.set( slider.value );
			} );
			control.setting.bind( function ( value ) {
				slider.value = value;
			} );
			reset.addEventListener( 'click', function () {
				control.setting.set( reset.dataset.default );
			} );
		}
	} );

	api.controlConstructor[ 'zopra-palette' ] = api.Control.extend( {
		ready: function () {
			this.container[ 0 ].querySelectorAll( '.zopra-palette' ).forEach( function ( button ) {
				button.addEventListener( 'click', function () {
					var colors = zopraPalettes[ button.dataset.palette ].colors;
					Object.keys( colors ).forEach( function ( key ) {
						api( 'zopra_' + key ).set( colors[ key ] );
					} );
				} );
			} );
		}
	} );

	function darker( color ) {
		return '#' + [ 1, 3, 5 ].map( function ( start ) {
			var part = Math.round( parseInt( color.substr( start, 2 ), 16 ) * 0.71 ).toString( 16 );
			return part.length < 2 ? '0' + part : part;
		} ).join( '' );
	}

	// Links and buttons follow the primary color while they still have the same color.
	api( 'zopra_color_primary', function ( primary ) {
		primary.bind( function ( value, old ) {
			if ( ! /^#[0-9a-f]{6}$/i.test( value ) || ! /^#[0-9a-f]{6}$/i.test( old ) ) {
				return;
			}
			[ 'color_link', 'btn_bg', 'header_hover' ].forEach( function ( key ) {
				if ( api( 'zopra_' + key ).get() === old ) {
					api( 'zopra_' + key ).set( value );
				}
			} );
			[ 'color_link_hover', 'btn_hover_bg' ].forEach( function ( key ) {
				if ( api( 'zopra_' + key ).get() === darker( old ) ) {
					api( 'zopra_' + key ).set( darker( value ) );
				}
			} );
		} );
	} );
}( wp.customize ) );
