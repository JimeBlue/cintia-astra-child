/**
 * Nav scroll-spy: marks an anchor link in the header (e.g. Courses → /#courses)
 * as active while its section is on screen, and removes it when you scroll away.
 *
 * Only links that point to a section on the current page are watched, so on
 * other pages (e.g. About) nothing happens. Sections that don't exist yet are
 * skipped.
 */
( function () {
	if ( ! ( 'IntersectionObserver' in window ) ) {
		return;
	}

	var links = document.querySelectorAll( '.qp-nav a[href*="#"], .qp-mobile-menu__links a[href*="#"]' );
	var map = [];

	links.forEach( function ( link ) {
		var url = new URL( link.href, window.location.href );
		var samePage = url.pathname.replace( /\/$/, '' ) === window.location.pathname.replace( /\/$/, '' );
		var section = url.hash && samePage ? document.getElementById( url.hash.slice( 1 ) ) : null;

		if ( section ) {
			map.push( { link: link, section: section } );
		}
	} );

	if ( ! map.length ) {
		return;
	}

	function setActive( activeSection ) {
		map.forEach( function ( item ) {
			var on = item.section === activeSection;
			item.link.classList.toggle( 'is-active', on );

			if ( on ) {
				item.link.setAttribute( 'aria-current', 'location' );
			} else {
				item.link.removeAttribute( 'aria-current' );
			}
		} );
	}

	// A section counts as "on screen" when it crosses a line 40% down the viewport.
	var visible = new Set();
	var observer = new IntersectionObserver( function ( entries ) {
		entries.forEach( function ( entry ) {
			if ( entry.isIntersecting ) {
				visible.add( entry.target );
			} else {
				visible.delete( entry.target );
			}
		} );

		var current = null;
		map.forEach( function ( item ) {
			if ( visible.has( item.section ) ) {
				current = item.section;
			}
		} );
		setActive( current );
	}, { rootMargin: '-40% 0px -59% 0px' } );

	map.forEach( function ( item ) {
		observer.observe( item.section );
	} );
}() );
