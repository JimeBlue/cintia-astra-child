/**
 * Language switcher ([cintia_language_switcher]) behaviour.
 *
 * - Click / Enter / Space / ArrowDown on the button opens the menu.
 * - ArrowUp / ArrowDown / Home / End move between languages.
 * - Escape closes and returns focus to the button.
 * - Clicking outside or tabbing away closes it.
 */
( function () {
	document.querySelectorAll( '.qp-lang-switcher' ).forEach( function ( root ) {
		var button = root.querySelector( '.qp-lang-switcher__button' );
		var menu = root.querySelector( '.qp-lang-switcher__menu' );
		var items = Array.prototype.slice.call( root.querySelectorAll( '.qp-lang-switcher__item' ) );

		if ( ! button || ! menu || ! items.length ) {
			return;
		}

		function isOpen() {
			return button.getAttribute( 'aria-expanded' ) === 'true';
		}

		function open( focusIndex ) {
			menu.hidden = false;
			button.setAttribute( 'aria-expanded', 'true' );

			if ( typeof focusIndex === 'number' ) {
				items[ focusIndex ].focus();
			}
		}

		function close( returnFocus ) {
			menu.hidden = true;
			button.setAttribute( 'aria-expanded', 'false' );

			if ( returnFocus ) {
				button.focus();
			}
		}

		function currentIndex() {
			var index = items.findIndex( function ( item ) {
				return item.getAttribute( 'aria-checked' ) === 'true';
			} );
			return index < 0 ? 0 : index;
		}

		button.addEventListener( 'click', function () {
			if ( isOpen() ) {
				close( false );
			} else {
				open();
			}
		} );

		button.addEventListener( 'keydown', function ( event ) {
			if ( event.key === 'ArrowDown' || event.key === 'Enter' || event.key === ' ' ) {
				event.preventDefault();
				open( currentIndex() );
			} else if ( event.key === 'ArrowUp' ) {
				event.preventDefault();
				open( items.length - 1 );
			}
		} );

		menu.addEventListener( 'keydown', function ( event ) {
			var index = items.indexOf( document.activeElement );

			if ( event.key === 'Escape' ) {
				event.preventDefault();
				close( true );
			} else if ( event.key === 'ArrowDown' ) {
				event.preventDefault();
				items[ ( index + 1 ) % items.length ].focus();
			} else if ( event.key === 'ArrowUp' ) {
				event.preventDefault();
				items[ ( index - 1 + items.length ) % items.length ].focus();
			} else if ( event.key === 'Home' ) {
				event.preventDefault();
				items[ 0 ].focus();
			} else if ( event.key === 'End' ) {
				event.preventDefault();
				items[ items.length - 1 ].focus();
			} else if ( event.key === ' ' ) {
				event.preventDefault();
				document.activeElement.click();
			}
		} );

		root.addEventListener( 'keydown', function ( event ) {
			if ( event.key === 'Escape' && isOpen() ) {
				close( true );
			}
		} );

		// Close when focus leaves the switcher (e.g. Tab).
		root.addEventListener( 'focusout', function ( event ) {
			if ( isOpen() && ! root.contains( event.relatedTarget ) ) {
				close( false );
			}
		} );

		// Close on click outside.
		document.addEventListener( 'click', function ( event ) {
			if ( isOpen() && ! root.contains( event.target ) ) {
				close( false );
			}
		} );
	} );
}() );
