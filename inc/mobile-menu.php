<?php
/**
 * Mobile / tablet menu.
 *
 * [cintia_menu_button]  The 44×44 icon button in the header that opens the menu
 *                       (hide it on desktop in Elementor: Erweitert → Responsiv).
 *
 * The full-screen menu (a native <dialog>) is printed once in the footer of every
 * page. It shows the brand, a close button, the links of the WordPress menu
 * "Menu main" and a "Book a lesson" button.
 *
 * Styles: assets/css/mobile-menu.css · Behaviour: assets/js/mobile-menu.js
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** The WordPress menu shown in the mobile menu (same as the desktop nav). */
const CINTIA_MOBILE_MENU_NAME = 'Menu main';

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style(
		'cintia-mobile-menu',
		get_stylesheet_directory_uri() . '/assets/css/mobile-menu.css',
		array( 'cintia-child' ),
		CINTIA_CHILD_VERSION
	);

	wp_enqueue_script(
		'cintia-mobile-menu',
		get_stylesheet_directory_uri() . '/assets/js/mobile-menu.js',
		array(),
		CINTIA_CHILD_VERSION,
		array( 'in_footer' => true, 'strategy' => 'defer' )
	);
}, 20 );

/** True when TranslatePress is showing the Spanish version. */
function cintia_is_spanish() {
	global $TRP_LANGUAGE;
	return ! empty( $TRP_LANGUAGE ) && 0 === strpos( $TRP_LANGUAGE, 'es' );
}

/**
 * Brand (placeholder logo + name), same as the header.
 * Replace the placeholder square here once the real logo exists.
 */
function cintia_brand_html() {
	ob_start();
	?>
	<a class="qp-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
		<span class="qp-brand__mark" aria-hidden="true"></span>
		<span class="qp-brand__name" data-no-translation>Cintia English</span>
	</a>
	<?php
	return ob_get_clean();
}

add_shortcode( 'cintia_menu_button', function () {
	$label = cintia_is_spanish() ? 'Abrir menú' : 'Open menu';

	ob_start();
	?>
	<button type="button" class="qp-icon-button qp-menu-button" data-no-translation
		aria-label="<?php echo esc_attr( $label ); ?>"
		aria-expanded="false" aria-controls="qp-mobile-menu" aria-haspopup="dialog">
		<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" aria-hidden="true" focusable="false"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
	</button>
	<?php
	return ob_get_clean();
} );

add_action( 'wp_footer', function () {
	$spanish     = cintia_is_spanish();
	$close_label = $spanish ? 'Cerrar menú' : 'Close menu';
	$menu_label  = $spanish ? 'Menú' : 'Menu';

	$links = wp_nav_menu( array(
		'menu'        => CINTIA_MOBILE_MENU_NAME,
		'container'   => false,
		'menu_class'  => 'qp-mobile-menu__links',
		'depth'       => 1,
		'fallback_cb' => false,
		'echo'        => false,
	) );
	?>
	<dialog id="qp-mobile-menu" class="qp-mobile-menu" tabindex="-1" aria-label="<?php echo esc_attr( $menu_label ); ?>">
		<div class="qp-mobile-menu__header">
			<?php echo cintia_brand_html(); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<button type="button" class="qp-icon-button qp-mobile-menu__close" data-no-translation
				aria-label="<?php echo esc_attr( $close_label ); ?>">
				<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" aria-hidden="true" focusable="false"><path d="M6 6l12 12M18 6L6 18"/></svg>
			</button>
		</div>

		<nav class="qp-mobile-menu__nav" aria-label="<?php echo esc_attr( $menu_label ); ?>">
			<?php echo $links; // phpcs:ignore WordPress.Security.EscapeOutput ?>
		</nav>

		<div class="qp-mobile-menu__footer">
			<a class="qp-mobile-menu__cta" href="<?php echo esc_url( home_url( '/#booking' ) ); ?>">Book a lesson</a>
		</div>
	</dialog>
	<?php
} );
