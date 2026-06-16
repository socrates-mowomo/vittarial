/**
 * Smooth close animation for native <details> FAQ accordion.
 * Keeps `open` until the panel transition finishes.
 */
( function() {
	'use strict';

	function initFaqAccordions( root ) {
		var scope = root || document;
		var summaries = scope.querySelectorAll(
			'.wp-block-mwm-faq-qs details.mwm-faq-qs__item > summary.mwm-faq-qs__question'
		);

		summaries.forEach( function( summary ) {
			// Avoid double-binding if the script runs twice.
			if ( summary.dataset.mwmFaqBound === '1' ) return;
			summary.dataset.mwmFaqBound = '1';

			summary.addEventListener( 'click', function( e ) {
				var details = summary.parentElement;
				if ( ! details || details.tagName !== 'DETAILS' ) return;

				// Opening: let the browser handle it normally.
				if ( ! details.hasAttribute( 'open' ) ) {
					details.classList.remove( 'is-closing' );
					return;
				}

				// Closing: animate panel first, then remove `open`.
				if ( details.classList.contains( 'is-closing' ) ) {
					e.preventDefault();
					return;
				}

				var panel = details.querySelector( '.mwm-faq-qs__panel' );
				if ( ! panel ) return;

				e.preventDefault();
				details.classList.add( 'is-closing' );

				var done = false;
				var finish = function() {
					if ( done ) return;
					done = true;
					details.removeAttribute( 'open' );
					details.classList.remove( 'is-closing' );
					panel.removeEventListener( 'transitionend', onEnd );
				};

				var onEnd = function( ev ) {
					// Only react to the panel's own transition.
					if ( ev.target !== panel ) return;
					finish();
				};

				panel.addEventListener( 'transitionend', onEnd );

				// Fallback: if transitionend doesn't fire.
				window.setTimeout( finish, 500 );
			} );
		} );
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', function() {
			initFaqAccordions( document );
		} );
	} else {
		initFaqAccordions( document );
	}
}() );

