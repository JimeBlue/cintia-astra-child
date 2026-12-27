<?php
/**
 * Course card animations.
 *
 * Usage in Elementor: add a Shortcode widget with one of these.
 *   [course_general]   General English                    skill cards (CSS)
 *   [course_speaking]  English for speaking and fluency   chat (CSS)
 *   [course_travel]    English for travel                 departures board (CSS)
 *   [course_work]      English for work                   video
 *   [course_exam]      Exam preparation                   video, with a closer version for narrow columns
 *
 * Each animation fills the width of its container and brings its own height and rounded corners.
 * Recreated from the Claude Design artboard "Courses · desktop".
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the assets; they are only loaded where a shortcode is used.
 */
add_action( 'wp_enqueue_scripts', function () {
	wp_register_style(
		'cintia-course-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:wght@500;600&family=Sora:wght@700&display=swap',
		array(),
		null
	);
	wp_register_style(
		'cintia-course-animations',
		get_stylesheet_directory_uri() . '/assets/css/course-animations.css',
		array( 'cintia-course-fonts' ),
		CINTIA_CHILD_VERSION
	);
	wp_register_script(
		'cintia-course-videos',
		get_stylesheet_directory_uri() . '/assets/js/course-videos.js',
		array(),
		CINTIA_CHILD_VERSION,
		array( 'in_footer' => true, 'strategy' => 'defer' )
	);

	// Load early on the homepage so the scenes never flash unstyled.
	if ( is_front_page() ) {
		wp_enqueue_style( 'cintia-course-animations' );
		wp_enqueue_script( 'cintia-course-videos' );
	}
}, 20 );

/**
 * Wrap a scene. The animated words are part of the picture, so TranslatePress skips them.
 *
 * @param string $name  Modifier for the wrapper class.
 * @param string $label Description for screen readers; empty means decorative.
 * @param string $scene Scene markup.
 */
function cintia_course_animation( $name, $label, $scene ) {
	wp_enqueue_style( 'cintia-course-animations' );

	$a11y = $label ? 'role="img" aria-label="' . esc_attr( $label ) . '"' : 'aria-hidden="true"';

	return '<div class="course-anim course-anim--' . esc_attr( $name ) . '" ' . $a11y . ' data-no-translation>' . $scene . '</div>';
}

/**
 * A muted, looping video on top of its still image. assets/js/course-videos.js plays it while it is on screen.
 *
 * @param string $file  File name in assets/video and assets/img, without extension.
 * @param string $class Class of the box around the video.
 */
function cintia_course_video( $file, $class ) {
	wp_enqueue_script( 'cintia-course-videos' );

	$dir = get_stylesheet_directory_uri() . '/assets/';

	return sprintf(
		'<div class="%1$s" style="background-image:url(\'%2$s\')"><video class="course-video" muted loop playsinline preload="none" tabindex="-1" aria-hidden="true" src="%3$s"></video></div>',
		esc_attr( $class ),
		esc_url( $dir . 'img/' . $file . '.webp' ),
		esc_url( $dir . 'video/' . $file . '.mp4' )
	);
}

/**
 * [course_general]: four skill cards in front of a rolling list of words.
 */
add_shortcode( 'course_general', function () {
	$words  = array( 'GRAMMAR', 'VOCABULARY', 'PRONUNCIATION', 'SPELLING', 'TENSES', 'PHRASES', 'IDIOMS', 'QUESTIONS' );
	$skills = array( 'Speak', 'Listen', 'Read', 'Write' );

	// The list runs twice so that the loop has no visible jump.
	$list = '';
	foreach ( array_merge( $words, $words ) as $word ) {
		$list .= '<div>' . $word . '</div>';
	}

	$cards = '';
	foreach ( $skills as $i => $skill ) {
		$cards .= sprintf(
			'<div class="gc-card gc-%1$d"><div class="gc-meta"><span>General English</span><span>%1$d/%2$d</span></div><div class="gc-word">%3$s</div></div>',
			$i + 1,
			count( $skills ),
			$skill
		);
	}

	return cintia_course_animation(
		'general',
		'',
		'<div class="ca-scene"><div class="gc-stage"><div class="gc-track">' . $list . '</div>' . $cards . '</div></div>'
	);
} );

/**
 * [course_speaking]: a chat in which the student's answers grow.
 */
add_shortcode( 'course_speaking', function () {
	// Message, and its distance from the top (in hundredths of the width).
	$messages = array(
		array( 'How was your weekend?', 12 ),
		array( 'Good!', 25.2 ),
		array( 'Tell me more.', 38.4 ),
		array( 'I met some friends and<br>we cooked together.', 51.6 ),
		array( 'Sounds fun!<br>What did you cook?', 70.2 ),
		array( 'Empanadas, actually.<br>They were delicious!', 88.8 ),
	);

	$chat = '';
	foreach ( $messages as $i => $message ) {
		list( $text, $top ) = $message;

		$number = $i + 1;
		$who    = 0 === $i % 2 ? 'sc-tutor' : 'sc-student';

		// Typing dots appear just before every message except the first.
		if ( $i > 0 ) {
			$chat .= "<div class=\"sc-bubble sc-typing $who sc-d$number\" style=\"top:{$top}cqw\"><span></span><span></span><span></span></div>";
		}
		$chat .= "<div class=\"sc-bubble $who sc-m$number\" style=\"top:{$top}cqw\">$text</div>";
	}

	return cintia_course_animation(
		'speaking',
		'A chat between a tutor and a student. The student\'s answers grow from one word to full sentences.',
		'<div class="ca-scene"><div class="sc-stage"><div class="sc-fade"><div class="sc-track">' . $chat . '</div></div></div></div>'
	);
} );

/**
 * [course_travel]: a departures board that flips through four phrases.
 */
add_shortcode( 'course_travel', function () {
	$columns = 11;
	$phrases = array(
		'At the airport'    => array( 'EXCUSE ME,', 'WHERE IS', 'GATE 12?' ),
		'At the restaurant' => array( 'A TABLE', 'FOR TWO,', 'PLEASE.' ),
		'At the station'    => array( 'ONE TICKET', 'TO LONDON,', 'PLEASE.' ),
		'At the hotel'      => array( 'I HAVE A', 'BOOKING FOR', 'TONIGHT.' ),
	);

	$places = '';
	foreach ( array_keys( $phrases ) as $i => $place ) {
		$places .= "<span class=\"tb-l$i\">$place</span>";
	}

	$boards = array_values( $phrases );
	$count  = count( $boards );
	$tiles  = '';
	for ( $row = 0; $row < 3; $row++ ) {
		for ( $col = 0; $col < $columns; $col++ ) {
			// This tile's letter in each phrase.
			$letters = array();
			foreach ( $boards as $board ) {
				$letters[] = trim( substr( str_pad( $board[ $row ], $columns ), $col, 1 ) );
			}

			// Tiles flip one after another, from left to right.
			$delay = sprintf( 'animation-delay:%.2Fs', $col * 0.07 + $row * 0.22 );

			// Upper halves fall away (tb-t), lower halves drop in (tb-b). Letters that stay the same do not flip.
			$top    = '';
			$bottom = '';
			for ( $i = 0; $i < $count; $i++ ) {
				$next = $letters[ ( $i + 1 ) % $count ];
				if ( $letters[ $i ] === $next ) {
					continue;
				}
				$top     = "<i class=\"tb-u tb-t$i\" style=\"$delay\">{$letters[ $i ]}</i>" . $top;
				$bottom .= '<i class="tb-d tb-b' . ( $i + 1 ) . "\" style=\"$delay\">$next</i>";
			}

			$tiles .= "<div class=\"tb-tile\"><i class=\"tb-u\">{$letters[0]}</i>$top<i class=\"tb-d\">{$letters[0]}</i>$bottom</div>";
		}
	}

	return cintia_course_animation(
		'travel',
		'A departures board that flips through useful travel phrases, such as: Excuse me, where is gate 12?',
		'<div class="ca-scene"><div class="tb-board"><div class="tb-head"><span>Travel phrases</span><span class="tb-places">' . $places . '</span></div><div class="tb-grid">' . $tiles . '</div></div></div>'
	);
} );

/**
 * [course_work]: pictures of working life moving around the words BUSINESS and TALK.
 */
add_shortcode( 'course_work', function () {
	return cintia_course_animation(
		'work',
		'Animation: the words Talk business move between pictures of working life, a to-do list and a monthly sales chart',
		'<div class="ca-scene">' . cintia_course_video( 'course-work', 'wk-video' ) . '</div>'
	);
} );

/**
 * [course_exam]: a practice exam screen. Narrow columns get a closer, square version so that the text stays readable.
 */
add_shortcode( 'course_exam', function () {
	return cintia_course_animation(
		'exam',
		'Animation: a practice screen for the B2 First exam. A cursor answers a reading question, writes an essay, answers a listening question and opens the speaking paper',
		cintia_course_video( 'course-exam', 'ex-wide' ) . cintia_course_video( 'course-exam-close', 'ex-close' )
	);
} );
