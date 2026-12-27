/**
 * Course videos ([course_work], [course_exam]): play only while they are on screen.
 * With reduced motion the still image stays visible instead.
 */
( function () {
	if ( window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
		return;
	}

	var observer = new IntersectionObserver( function ( entries ) {
		entries.forEach( function ( entry ) {
			var video = entry.target;
			if ( entry.isIntersecting ) {
				video.muted = true;
				var playing = video.play();
				if ( playing ) {
					playing.catch( function () {} ); // Autoplay refused: the still image stays.
				}
			} else {
				video.pause();
			}
		} );
	}, { rootMargin: '200px' } );

	function watch( root ) {
		root.querySelectorAll( '.course-video' ).forEach( function ( video ) {
			observer.observe( video );
		} );
	}

	watch( document );

	// The Elementor editor adds widgets after the page has loaded.
	window.addEventListener( 'elementor/frontend/init', function () {
		window.elementorFrontend.hooks.addAction( 'frontend/element_ready/shortcode.default', function ( $widget ) {
			watch( $widget[ 0 ] );
		} );
	} );
}() );
