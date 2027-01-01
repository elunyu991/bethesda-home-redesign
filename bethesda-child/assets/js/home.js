( function () {
	'use strict';

	// Mobile menu: open and close.
	function initMenu() {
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
	}

	// Hero photo slideshow: fade between slides, dots, pause on hover and focus.
	function initHero() {
		var hero = document.querySelector( '[data-bhs-hero]' );
		if ( ! hero ) {
			return;
		}

		var slides = hero.querySelectorAll( '[data-bhs-slide]' );
		var panels = hero.querySelectorAll( '[data-bhs-panel]' );
		var dots = hero.querySelectorAll( '[data-bhs-dot]' );
		var pauseBtn = hero.querySelector( '.bhs-hero-pause' );

		if ( slides.length < 2 || panels.length !== slides.length ) {
			return;
		}

		// Respect the visitor's reduced motion setting: keep slide 1, no auto-change.
		if ( window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
			return;
		}

		var interval = parseInt( hero.getAttribute( 'data-bhs-interval' ), 10 );
		if ( ! interval || interval < 3000 ) {
			interval = 6000;
		}

		var pauseLabel = hero.getAttribute( 'data-bhs-pause-label' ) || 'Pause slideshow';
		var playLabel = hero.getAttribute( 'data-bhs-play-label' ) || 'Play slideshow';
		var count = slides.length;
		var current = 0;
		var userPaused = false;
		var hovering = false;
		var focused = false;

		hero.classList.add( 'bhs-ready' );

		// Load a slide photo only when it is needed (slides 2 to 4 start without a source).
		function load( i ) {
			var img = slides[ i ].querySelector( 'img[data-bhs-src]' );
			if ( img ) {
				img.src = img.getAttribute( 'data-bhs-src' );
				img.removeAttribute( 'data-bhs-src' );
			}
		}

		function preloadNext() {
			window.setTimeout( function () {
				load( ( current + 1 ) % count );
			}, 700 );
		}

		function show( i ) {
			if ( i === current ) {
				return;
			}

			load( i );
			slides[ current ].classList.remove( 'bhs-active' );
			panels[ current ].classList.remove( 'bhs-active' );
			current = i;
			slides[ current ].classList.add( 'bhs-active' );
			panels[ current ].classList.add( 'bhs-active' );

			for ( var d = 0; d < dots.length; d++ ) {
				if ( d === current ) {
					dots[ d ].setAttribute( 'aria-current', 'true' );
				} else {
					dots[ d ].removeAttribute( 'aria-current' );
				}
			}

			preloadNext();
		}

		function isPaused() {
			var active = document.activeElement;

			// Keyboard focus inside the slideshow (dots, pause button, slide link).
			if ( active && active !== document.body && hero.contains( active ) ) {
				return true;
			}

			return userPaused || hovering || focused || document.hidden;
		}

		for ( var i = 0; i < dots.length; i++ ) {
			( function ( index ) {
				dots[ index ].addEventListener( 'click', function ( event ) {
					show( index );
					// A mouse click leaves focus on the dot. Move focus away so the slideshow can go on.
					if ( event.detail && this.blur ) {
						this.blur();
					}
				} );
			}( i ) );
		}

		hero.addEventListener( 'mouseenter', function () {
			hovering = true;
		} );

		hero.addEventListener( 'mouseleave', function () {
			hovering = false;
		} );

		hero.addEventListener( 'focusin', function () {
			focused = true;
		} );

		hero.addEventListener( 'focusout', function ( event ) {
			if ( ! event.relatedTarget || ! hero.contains( event.relatedTarget ) ) {
				focused = false;
			}
		} );

		if ( pauseBtn ) {
			pauseBtn.addEventListener( 'click', function () {
				userPaused = ! userPaused;
				pauseBtn.setAttribute( 'aria-pressed', userPaused ? 'true' : 'false' );
				pauseBtn.setAttribute( 'aria-label', userPaused ? playLabel : pauseLabel );
			} );
		}

		window.setInterval( function () {
			if ( isPaused() ) {
				return;
			}
			show( ( current + 1 ) % count );
		}, interval );

		// Slide 1 shows right away. Load slide 2 after the page is on screen.
		preloadNext();
	}

	document.addEventListener( 'DOMContentLoaded', function () {
		initMenu();
		initHero();
	} );
}() );
