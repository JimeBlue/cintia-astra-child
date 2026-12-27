<?php
/**
 * Cintia English – Astra child theme.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CINTIA_CHILD_VERSION', '0.7.0' );

/**
 * Load the child theme's stylesheet after Astra's.
 */
add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style(
		'cintia-child',
		get_stylesheet_uri(),
		array( 'astra-theme-css' ),
		CINTIA_CHILD_VERSION
	);

	// Button states (hover on mouse devices, pressed, focus) – every page.
	wp_enqueue_style(
		'cintia-buttons',
		get_stylesheet_directory_uri() . '/assets/css/buttons.css',
		array( 'cintia-child' ),
		CINTIA_CHILD_VERSION
	);

	// Header: nav active state, focus ring, outline globe icon.
	wp_enqueue_style(
		'cintia-header',
		get_stylesheet_directory_uri() . '/assets/css/header.css',
		array( 'cintia-child' ),
		CINTIA_CHILD_VERSION
	);

	// Header: marks anchor links (Courses → /#courses) active while their section is on screen.
	wp_enqueue_script(
		'cintia-nav-scrollspy',
		get_stylesheet_directory_uri() . '/assets/js/nav-scrollspy.js',
		array(),
		CINTIA_CHILD_VERSION,
		array( 'in_footer' => true, 'strategy' => 'defer' )
	);

	// Makes the pressed state (:active) work on iPhone/iPad.
	wp_enqueue_script(
		'cintia-touch-active',
		get_stylesheet_directory_uri() . '/assets/js/touch-active.js',
		array(),
		CINTIA_CHILD_VERSION,
		array( 'in_footer' => true, 'strategy' => 'defer' )
	);
}, 15 );

/**
 * Hero statue animation: [hero_statue] shortcode and its CSS.
 */
require_once get_stylesheet_directory() . '/inc/hero-statue.php';

/**
 * Language switcher: [cintia_language_switcher] (needs TranslatePress).
 */
require_once get_stylesheet_directory() . '/inc/language-switcher.php';

/**
 * Mobile/tablet menu: [cintia_menu_button].
 */
require_once get_stylesheet_directory() . '/inc/mobile-menu.php';

/**
 * Course card animations: [course_general], [course_speaking], [course_travel], [course_work], [course_exam].
 */
require_once get_stylesheet_directory() . '/inc/course-animations.php';
