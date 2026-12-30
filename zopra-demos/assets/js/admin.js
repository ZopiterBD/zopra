/* Zopra demos page: runs an import one step at a time. */
( function () {
	'use strict';

	var settings = window.zopraDemos;

	function send( data ) {
		data.append( 'action', settings.action );
		data.append( 'nonce', settings.nonce );
		return fetch( settings.url, { method: 'POST', body: data, credentials: 'same-origin' } ).then( function ( response ) {
			return response.json();
		} ).then( function ( answer ) {
			if ( ! answer || ! answer.success ) {
				throw new Error( answer && 'string' === typeof answer.data ? answer.data : '' );
			}
			return answer.data;
		} );
	}

	document.querySelectorAll( '.zopra-demo' ).forEach( function ( form ) {
		var status = form.querySelector( '.zopra-demo__status' );
		var bar = form.querySelector( 'progress' );
		var remove = form.querySelector( '[data-remove]' );

		function request( task ) {
			var data = new FormData();
			data.append( 'demo', form.dataset.demo );
			data.append( 'task', task );
			return data;
		}

		// The Import button is off while a needed plugin is missing. Then only Remove can run.
		var start = form.querySelector( '[type=submit]' );
		var blocked = ! start || start.disabled;

		function busy( on ) {
			form.querySelectorAll( 'button, input' ).forEach( function ( field ) {
				field.disabled = on || ( blocked && 'submit' === field.type );
			} );
			window.onbeforeunload = on ? function () {
				return true;
			} : null;
		}

		function finish( done ) {
			var address = new URL( window.location.href );
			window.onbeforeunload = null;
			address.searchParams.set( 'zopra-done', done );
			window.location.assign( address );
		}

		function fail( error ) {
			busy( false );
			// A server that stops with an HTML page gives a technical message, which would not help here.
			status.textContent = ( error instanceof SyntaxError || error instanceof TypeError ? '' : error.message + ' ' ) + settings.failed;
		}

		form.addEventListener( 'submit', function ( event ) {
			var data = new FormData( form );

			event.preventDefault();
			data.append( 'demo', form.dataset.demo );
			data.append( 'task', 'steps' );
			status.textContent = settings.progress;
			busy( true );

			send( data ).then( function ( steps ) {
				if ( ! steps.length ) {
					busy( false );
					status.textContent = settings.nothing;
					return;
				}
				bar.hidden = false;
				bar.max = steps.length;
				bar.value = 0;

				return steps.reduce( function ( before, step ) {
					return before.then( function () {
						var next = request( 'run' );
						next.append( 'step', step );
						return send( next );
					} ).then( function () {
						bar.value += 1;
					} );
				}, Promise.resolve() ).then( function () {
					finish( 'import' );
				} );
			} ).catch( fail );
		} );

		if ( remove ) {
			remove.addEventListener( 'click', function () {
				if ( ! window.confirm( settings.confirm ) ) {
					return;
				}
				busy( true );
				status.textContent = settings.removing;
				send( request( 'remove' ) ).then( function () {
					finish( 'remove' );
				} ).catch( fail );
			} );
		}
	} );
}() );
