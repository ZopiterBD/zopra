/**
 * Mouse cursors. A class on any element turns one on while the mouse is over it:
 * zopra-cursor-arrow, zopra-cursor-ring, zopra-cursor-label, or zopra-cursor-off for the normal mouse inside one of them.
 * The class nearest to the mouse wins. The design is in assets/css/cursor-*.css, loaded only when its class is used.
 */
( function () {
	'use strict';

	if ( ! window.zopraCursors || ! matchMedia( '(hover: hover) and (pointer: fine)' ).matches ) {
		return;
	}

	var html = {
		arrow: '<svg class="turn" viewBox="0 0 120 120"><circle cx="60" cy="60" r="47"/><path id="zopra-cursor-path" d="M60 17a43 43 0 1 1-.01 0" fill="none"/><text><textPath href="#zopra-cursor-path"></textPath></text></svg><svg class="tip" viewBox="0 0 44 44"><path d="M3 3l33 11-13 5 17 17-5 5-17-17-5 13z"/></svg>',
		ring: '<i></i>',
		label: '<span></span><svg viewBox="0 0 24 24"><path d="M7 17 17 7M8 7h9v9"/></svg>'
	};
	// The values that the CSS of the element under the mouse can set.
	var values = [ 'color', 'line', 'circle', 'fill', 'text-color', 'size', 'thickness', 'radius', 'speed' ];
	var pick = '.zopra-cursor-arrow, .zopra-cursor-ring, .zopra-cursor-label, .zopra-cursor-off';
	var made = {};
	var current = null; // Element whose cursor shows now.
	var cursor = null; // That cursor.
	var x = -200;
	var y = -200;
	var waiting = false;

	function typeOf( element ) {
		return Object.keys( html ).find( function ( type ) {
			return element.classList.contains( 'zopra-cursor-' + type );
		} );
	}

	// Make the cursor and load its CSS, the first time it is needed.
	function get( type ) {
		if ( made[ type ] ) {
			return made[ type ];
		}

		var box = document.createElement( 'div' );
		box.className = 'zopra-cursor is-' + type;
		box.setAttribute( 'aria-hidden', 'true' );
		box.innerHTML = html[ type ];
		made[ type ] = box;

		var css = document.createElement( 'link' );
		css.rel = 'stylesheet';
		css.href = window.zopraCursors[ type ];
		css.onload = function () {
			document.body.append( box );
			if ( current && cursor === box ) {
				design( current );
			}
		};
		// Before the site owner's own CSS, so that theirs wins.
		var style = document.getElementById( 'zopra-style-css' );
		if ( style ) {
			style.after( css );
		} else {
			document.head.prepend( css );
		}

		return box;
	}

	function setText( box, text ) {
		if ( box.zopraText === text ) {
			return;
		}
		box.zopraText = text;

		var label = box.querySelector( 'span' );
		if ( label ) {
			label.textContent = text;
			return;
		}

		// Repeat the text until it fills the circle.
		var circle = box.querySelector( 'textPath' );
		var once = text.toUpperCase() + ' • ';
		circle.textContent = once.repeat( Math.max( 1, Math.round( 268 / ( once.length * 8.6 ) ) ) );
		circle.setAttribute( 'textLength', 268 );
	}

	// Copy the design from the element under the mouse to the cursor.
	function design( element ) {
		var style = getComputedStyle( element );
		values.forEach( function ( name ) {
			cursor.style.setProperty( '--cursor-' + name, style.getPropertyValue( '--cursor-' + name ) );
		} );
		if ( ! cursor.classList.contains( 'is-ring' ) ) {
			setText( cursor, element.dataset.zopraText || style.getPropertyValue( '--cursor-text' ).trim().replace( /^["']|["']$/g, '' ) || 'Explore' );
		}
	}

	function over( target ) {
		var element = target && target.closest ? target.closest( pick ) : null;
		var type = element ? typeOf( element ) : '';

		if ( element !== current ) {
			var next = type ? get( type ) : null;
			if ( cursor && cursor !== next ) {
				cursor.classList.remove( 'is-on' );
			}
			current = element;
			cursor = next;
			if ( cursor ) {
				design( element );
				cursor.classList.add( 'is-on' );
			}
		}

		// The normal mouse hides only when the arrow is ready to take its place.
		document.documentElement.classList.toggle( 'zopra-cursor-hide', type === 'arrow' && cursor.isConnected );
		if ( cursor ) {
			cursor.classList.toggle( 'is-link', !! target.closest( 'a, button, summary' ) );
		}
	}

	// No easing here: the cursor is always exactly where the mouse is.
	function place() {
		if ( cursor ) {
			cursor.style.transform = 'translate3d(' + x + 'px,' + y + 'px,0)';
		}
	}

	addEventListener( 'pointermove', function ( event ) {
		if ( event.pointerType !== 'mouse' ) {
			return;
		}
		x = event.clientX;
		y = event.clientY;
		over( event.target );
		place();
	}, { passive: true } );

	addEventListener( 'scroll', function () {
		if ( waiting || x < 0 ) {
			return;
		}
		waiting = true;
		requestAnimationFrame( function () {
			waiting = false;
			over( document.elementFromPoint( x, y ) );
			place();
		} );
	}, { passive: true, capture: true } );

	document.documentElement.addEventListener( 'pointerleave', function () {
		x = -200;
		over( null );
	} );
}() );
