/**
 * Mobile / tablet menu: opens the full-screen <dialog id="qp-mobile-menu">
 * from the header's menu button.
 *
 * - showModal(): focus stays inside, the page behind is inert.
 * - Close button, Escape, choosing a link, or growing to desktop closes it.
 * - Slides in/out (CSS); with reduced motion it just appears.
 * - Focus returns to the menu button after closing.
 * - Focus rings only for keyboard use: on open, focus goes to the dialog itself
 *   (no ring); after a tap, the menu button gets focus back without a ring
 *   (iOS Safari would otherwise show it, looking like a stuck "pressed" state).
 */
( function () {
	var dialog = document.getElementById( 'qp-mobile-menu' );
	if ( ! dialog || typeof dialog.showModal !== 'function' ) {
		return;
	}

	var closeButton = dialog.querySelector( '.qp-mobile-menu__close' );
	var reduceMotion = window.matchMedia( '(prefers-reduced-motion: reduce)' );
	var lastTrigger = null;
	var openedByPointer = false;

	// Focus an element without showing the focus ring (for touch/mouse users).
	function focusQuietly( element ) {
		element.classList.add( 'qp-no-ring' );
		element.addEventListener( 'blur', function () {
			element.classList.remove( 'qp-no-ring' );
		}, { once: true } );
		element.focus();
	}

	function setExpanded( value ) {
		document.querySelectorAll( '.qp-menu-button' ).forEach( function ( button ) {
			button.setAttribute( 'aria-expanded', value ? 'true' : 'false' );
		} );
	}

	function open( trigger ) {
		if ( dialog.open ) {
			return;
		}
		lastTrigger = trigger || null;
		dialog.classList.remove( 'is-closing' );
		dialog.showModal();
		dialog.focus(); // the panel, not the first link: no ring on open
		setExpanded( true );
	}

	function finishClose() {
		dialog.classList.remove( 'is-closing' );
		if ( dialog.open ) {
			dialog.close();
		}
	}

	function close() {
		if ( ! dialog.open || dialog.classList.contains( 'is-closing' ) ) {
			return;
		}

		if ( reduceMotion.matches ) {
			finishClose();
			return;
		}

		dialog.classList.add( 'is-closing' );
		dialog.addEventListener( 'animationend', finishClose, { once: true } );
		// Safety net in case animationend doesn't fire.
		window.setTimeout( finishClose, 400 );
	}

	// Runs however the dialog closes.
	dialog.addEventListener( 'close', function () {
		setExpanded( false );
		if ( lastTrigger && document.contains( lastTrigger ) ) {
			if ( openedByPointer ) {
				focusQuietly( lastTrigger );
			} else {
				lastTrigger.focus();
			}
		}
	} );

	// Open from any menu button (the header can render more than one).
	document.addEventListener( 'click', function ( event ) {
		var trigger = event.target.closest( '.qp-menu-button' );
		if ( trigger ) {
			// event.detail is 0 for keyboard "clicks" (Enter/Space).
			openedByPointer = event.detail > 0;
			open( trigger );
		}
	} );

	if ( closeButton ) {
		closeButton.addEventListener( 'click', close );
	}

	// Escape: animate out instead of the browser's instant close.
	dialog.addEventListener( 'cancel', function ( event ) {
		event.preventDefault();
		close();
	} );

	// Choosing a link closes the menu (needed for /#courses on the same page).
	dialog.addEventListener( 'click', function ( event ) {
		if ( event.target.closest( 'a' ) ) {
			finishClose();
		}
	} );

	// The menu is for tablet and mobile only.
	window.matchMedia( '(min-width: 1025px)' ).addEventListener( 'change', function ( event ) {
		if ( event.matches ) {
			finishClose();
		}
	} );
}() );
