/**
 * Live preview: updates CSS variables while an option changes.
 */
/* global wp, zopraCssMap */
( function ( api ) {
	'use strict';

	Object.keys( zopraCssMap ).forEach( function ( key ) {
		api( 'zopra_' + key, function ( setting ) {
			setting.bind( function ( value ) {
				var target = zopraCssMap[ key ];
				if ( '' === value || false === value ) {
					document.documentElement.style.removeProperty( target[ 0 ] );
				} else {
					document.documentElement.style.setProperty( target[ 0 ], value + target[ 1 ] );
				}
			} );
		} );
	} );
}( wp.customize ) );
