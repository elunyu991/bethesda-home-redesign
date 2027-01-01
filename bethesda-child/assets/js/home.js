( function () {
	'use strict';

	document.addEventListener( 'DOMContentLoaded', function () {
		var toggle = document.querySelector( '.bhs-menu-toggle' );
		var menu = document.getElementById( 'bhs-main-menu' );

		if ( ! toggle || ! menu ) {
			return;
		}

		toggle.addEventListener( 'click', function () {
			var isOpen = menu.classList.toggle( 'bhs-open' );
			toggle.setAttribute( 'aria-expanded', isOpen ? 'true' : 'false' );
		} );

		// Close the menu after a link is clicked.
		menu.addEventListener( 'click', function ( event ) {
			if ( event.target && event.target.tagName === 'A' ) {
				menu.classList.remove( 'bhs-open' );
				toggle.setAttribute( 'aria-expanded', 'false' );
			}
		} );
	} );
}() );
