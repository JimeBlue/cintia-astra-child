<?php
/**
 * Mobile / tablet menu.
 *
 * [cintia_menu_button]  The 44×44 icon button that opens the full-screen menu
 *                       (Quiet Primary IconButton: light border, 1.75px stroke icon).
 *
 * The full-screen menu itself comes later; the button already points to it
 * with aria-controls="qp-mobile-menu".
 * Hide the button on desktop in Elementor (Erweitert → Responsiv → Auf Desktop ausblenden).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_shortcode( 'cintia_menu_button', function () {
	global $TRP_LANGUAGE;
	$is_spanish = ! empty( $TRP_LANGUAGE ) && 0 === strpos( $TRP_LANGUAGE, 'es' );
	$label      = $is_spanish ? 'Abrir menú' : 'Open menu';

	ob_start();
	?>
	<button type="button" class="qp-icon-button qp-menu-button" data-no-translation
		aria-label="<?php echo esc_attr( $label ); ?>"
		aria-expanded="false" aria-controls="qp-mobile-menu">
		<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" aria-hidden="true" focusable="false"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
	</button>
	<?php
	return ob_get_clean();
} );
