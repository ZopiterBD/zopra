/**
 * Zopra front end: mobile menu, submenus, search, sticky header state and back to top.
 */
( function () {
	'use strict';

	var header = document.querySelector( '.zopra-header' );
	var toTop = document.querySelector( '.zopra-to-top' );

	function setOpen( button, open ) {
		button.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
	}

	function onScroll() {
		var y = window.scrollY;
		if ( header ) {
			header.classList.toggle( 'is-stuck', y > 10 );
		}
		if ( toTop ) {
			toTop.classList.toggle( 'is-visible', y > 600 );
		}
	}
	window.addEventListener( 'scroll', onScroll, { passive: true } );
	onScroll();

	if ( ! header ) {
		return;
	}

	var menuButton = header.querySelector( '.zopra-menu-toggle' );
	var searchButton = header.querySelector( '.zopra-search-toggle' );
	var searchPanel = header.querySelector( '.zopra-search-panel' );

	function toggleMenu( open ) {
		header.classList.toggle( 'is-open', open );
		setOpen( menuButton, open );
	}

	function toggleSearch( open ) {
		searchPanel.hidden = ! open;
		setOpen( searchButton, open );
		if ( open ) {
			searchPanel.querySelector( 'input[type="search"]' ).focus();
		}
	}

	function closeItems( except ) {
		header.querySelectorAll( 'li.is-open' ).forEach( function ( item ) {
			if ( ! except || ! item.contains( except ) ) {
				item.classList.remove( 'is-open' );
				setOpen( item.querySelector( '.zopra-sub-toggle' ), false );
			}
		} );
	}

	menuButton.addEventListener( 'click', function () {
		toggleMenu( ! header.classList.contains( 'is-open' ) );
	} );

	if ( searchButton && searchPanel ) {
		searchButton.addEventListener( 'click', function () {
			toggleSearch( searchPanel.hidden );
		} );
	}

	header.querySelectorAll( '.zopra-sub-toggle' ).forEach( function ( button ) {
		var item = button.parentElement;

		button.addEventListener( 'click', function () {
			var open = ! item.classList.contains( 'is-open' );
			closeItems( item );
			item.classList.toggle( 'is-open', open );
			item.classList.toggle( 'is-closed', ! open );
			setOpen( button, open );
		} );

		// A submenu closed by hand opens again on the next visit.
		item.addEventListener( 'mouseleave', function () {
			item.classList.remove( 'is-closed' );
		} );
		item.addEventListener( 'focusout', function ( event ) {
			if ( ! item.contains( event.relatedTarget ) ) {
				item.classList.remove( 'is-closed' );
			}
		} );
	} );

	document.addEventListener( 'click', function ( event ) {
		if ( ! header.contains( event.target ) ) {
			closeItems();
		}
	} );

	// A menu link that points to a section of the same page closes the mobile menu.
	header.querySelector( '.zopra-nav' ).addEventListener( 'click', function ( event ) {
		var link = event.target.closest( 'a' );
		if ( link && link.hash && link.pathname === window.location.pathname ) {
			toggleMenu( false );
		}
	} );

	document.addEventListener( 'keydown', function ( event ) {
		if ( 'Escape' !== event.key ) {
			return;
		}
		var item = document.activeElement.closest( '.zopra-nav li.menu-item-has-children' );
		if ( searchPanel && ! searchPanel.hidden ) {
			toggleSearch( false );
			searchButton.focus();
		} else if ( item && ! item.classList.contains( 'is-closed' ) && ( item.classList.contains( 'is-open' ) || ! header.classList.contains( 'is-open' ) ) ) {
			item.classList.remove( 'is-open' );
			item.classList.add( 'is-closed' );
			setOpen( item.querySelector( '.zopra-sub-toggle' ), false );
			item.querySelector( '.zopra-sub-toggle' ).focus();
		} else if ( header.classList.contains( 'is-open' ) ) {
			toggleMenu( false );
			menuButton.focus();
		}
	} );
}() );
