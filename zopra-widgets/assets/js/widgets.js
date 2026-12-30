/* Zopra widgets: typing words, card glow, project filter, before/after, numbers, reviews and tabs. */
( function () {
	'use strict';

	var still = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	// Run `start` when the element comes into view and `stop` when it leaves.
	function whenVisible( element, start, stop ) {
		new IntersectionObserver( function ( entries ) {
			if ( entries[ entries.length - 1 ].isIntersecting ) {
				start();
			} else if ( stop ) {
				stop();
			}
		} ).observe( element );
	}

	function typing( box ) {
		var words = Array.prototype.map.call( box.children, function ( word ) {
			return Array.from( word.textContent );
		} );
		var live = document.createElement( 'span' );
		var word = 0;
		var letters = words[ 0 ].length;
		var step = -1;
		var timer = 0;

		if ( still || words.length < 2 ) {
			return;
		}

		live.className = 'zc-type__live';
		live.textContent = words[ 0 ].join( '' );
		box.appendChild( live );
		box.classList.add( 'is-typing' );

		function tick() {
			var wait = step > 0 ? 70 : 35;

			letters += step;
			live.textContent = words[ word ].slice( 0, letters ).join( '' );
			if ( letters <= 0 ) {
				word = ( word + 1 ) % words.length;
				step = 1;
				wait = 250;
			} else if ( step > 0 && letters >= words[ word ].length ) {
				step = -1;
				wait = 1800;
			}
			timer = setTimeout( tick, wait );
		}

		whenVisible( box, function () {
			clearTimeout( timer );
			timer = setTimeout( tick, 1500 );
		}, function () {
			clearTimeout( timer );
		} );
	}

	function glow( card ) {
		card.addEventListener( 'pointermove', function ( event ) {
			var box = card.getBoundingClientRect();
			card.style.setProperty( '--zc-x', event.clientX - box.left + 'px' );
			card.style.setProperty( '--zc-y', event.clientY - box.top + 'px' );
		} );
	}

	function filter( bar ) {
		var works = bar.parentNode.querySelectorAll( '.zc-work' );

		bar.addEventListener( 'click', function ( event ) {
			var button = event.target.closest( 'button' );
			if ( ! button ) {
				return;
			}
			bar.querySelectorAll( 'button' ).forEach( function ( other ) {
				other.setAttribute( 'aria-pressed', String( other === button ) );
			} );
			works.forEach( function ( work ) {
				work.hidden = !! button.dataset.group && work.dataset.group !== button.dataset.group;
			} );
		} );
	}

	function compare( input ) {
		input.addEventListener( 'input', function () {
			input.parentNode.style.setProperty( '--zc-at', input.value + '%' );
		} );
	}

	function count( element ) {
		var goal = Number( element.dataset.count );
		var final = element.textContent;
		var done = false;

		if ( still || ! goal ) {
			return;
		}
		whenVisible( element, function () {
			var begin = performance.now();
			if ( done ) {
				return;
			}
			done = true;
			requestAnimationFrame( function frame( now ) {
				var part = Math.max( 0, Math.min( 1, ( now - begin ) / 1200 ) );
				if ( part < 1 ) {
					element.textContent = Math.round( goal * ( 1 - Math.pow( 1 - part, 3 ) ) ).toLocaleString( document.documentElement.lang || undefined );
					requestAnimationFrame( frame );
				} else {
					element.textContent = final;
				}
			} );
		} );
	}

	function reviews( box ) {
		var list = box.querySelector( '.zc-reviews__list' );
		var nav = box.querySelector( '.zc-reviews__nav' );

		function check() {
			nav.hidden = list.scrollWidth <= list.clientWidth + 2;
		}
		nav.addEventListener( 'click', function ( event ) {
			var button = event.target.closest( 'button' );
			var way = 'rtl' === getComputedStyle( list ).direction ? -1 : 1;
			if ( button ) {
				list.scrollBy( {
					left: Number( button.dataset.move ) * way * ( list.firstElementChild.offsetWidth + 24 ),
					behavior: still ? 'auto' : 'smooth'
				} );
			}
		} );
		new ResizeObserver( check ).observe( list );
	}

	function tabs( list ) {
		var buttons = Array.prototype.slice.call( list.querySelectorAll( '[role=tab]' ) );
		var panes = list.parentNode.querySelectorAll( '[role=tabpanel]' );

		function pick( chosen ) {
			buttons.forEach( function ( button, index ) {
				var on = button === chosen;
				button.setAttribute( 'aria-selected', String( on ) );
				button.tabIndex = on ? 0 : -1;
				panes[ index ].hidden = ! on;
			} );
		}
		list.addEventListener( 'click', function ( event ) {
			var button = event.target.closest( '[role=tab]' );
			if ( button ) {
				pick( button );
			}
		} );
		list.addEventListener( 'keydown', function ( event ) {
			var step = { ArrowDown: 1, ArrowRight: 1, ArrowUp: -1, ArrowLeft: -1 }[ event.key ];
			var next;
			if ( step ) {
				event.preventDefault();
				next = buttons[ ( buttons.indexOf( document.activeElement ) + step + buttons.length ) % buttons.length ];
				pick( next );
				next.focus();
			}
		} );
	}

	var parts = {
		'.zc-type': typing,
		'.zc-glow': glow,
		'.zc-filter': filter,
		'.zc-compare input': compare,
		'[data-count]': count,
		'.zc-reviews': reviews,
		'.zc-tabs__list': tabs
	};

	function start( root ) {
		Object.keys( parts ).forEach( function ( selector ) {
			root.querySelectorAll( selector ).forEach( function ( element ) {
				if ( ! element.zopraReady ) {
					element.zopraReady = true;
					parts[ selector ]( element );
				}
			} );
		} );
	}

	start( document );

	// In the Elementor editor a widget is printed again after each change.
	function editor() {
		window.elementorFrontend.hooks.addAction( 'frontend/element_ready/widget', function ( scope ) {
			start( scope[ 0 ] );
		} );
	}
	if ( window.elementorFrontend && window.elementorFrontend.hooks ) {
		editor();
	} else if ( window.jQuery ) {
		window.jQuery( window ).on( 'elementor/frontend/init', editor );
	}
}() );
