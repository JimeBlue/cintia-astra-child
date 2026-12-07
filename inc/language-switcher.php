<?php
/**
 * Language switcher: [cintia_language_switcher]
 *
 * A custom switcher for TranslatePress that follows the Quiet Primary design:
 * a globe button with the current code (EN / ES) opens a dropdown that lists
 * every language by its own name (English, Español), with a check on the
 * current one.
 *
 * Data comes from trp_custom_language_switcher() (TranslatePress), so links
 * always point to the same page in the other language.
 * Behaviour (open/close, Escape, arrow keys, click outside): assets/js/language-switcher.js
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'wp_enqueue_scripts', function () {
	wp_register_script(
		'cintia-language-switcher',
		get_stylesheet_directory_uri() . '/assets/js/language-switcher.js',
		array(),
		CINTIA_CHILD_VERSION,
		array( 'in_footer' => true, 'strategy' => 'defer' )
	);
} );

/**
 * Language names written in their own language (design system rule).
 * Falls back to TranslatePress's name for any language not listed here.
 */
function cintia_language_native_name( $code, $fallback ) {
	$names = array(
		'en_GB' => 'English',
		'en_US' => 'English',
		'es_AR' => 'Español',
		'es_ES' => 'Español',
	);

	return isset( $names[ $code ] ) ? $names[ $code ] : $fallback;
}

add_shortcode( 'cintia_language_switcher', function () {
	if ( ! function_exists( 'trp_custom_language_switcher' ) ) {
		return ''; // TranslatePress is not active.
	}

	$languages = trp_custom_language_switcher();
	if ( empty( $languages ) ) {
		return '';
	}

	global $TRP_LANGUAGE;
	$current = ! empty( $TRP_LANGUAGE ) ? $TRP_LANGUAGE : array_key_first( $languages );
	$current_name = isset( $languages[ $current ] )
		? cintia_language_native_name( $current, $languages[ $current ]['language_name'] )
		: '';
	$current_short = isset( $languages[ $current ] )
		? strtoupper( $languages[ $current ]['short_language_name'] )
		: '';

	// The button label is read out by screen readers, in the page's language.
	$label = ( 0 === strpos( $current, 'es' ) ) ? 'Idioma' : 'Language';

	wp_enqueue_script( 'cintia-language-switcher' );

	$menu_id = wp_unique_id( 'qp-lang-menu-' );

	ob_start();
	?>
	<div class="qp-lang-switcher" data-no-translation>
		<button type="button" class="qp-lang-switcher__button"
			aria-haspopup="true" aria-expanded="false" aria-controls="<?php echo esc_attr( $menu_id ); ?>"
			aria-label="<?php echo esc_attr( $label . ': ' . $current_name ); ?>">
			<svg class="qp-lang-switcher__globe" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="9"/><path d="M3 12h18"/><path d="M12 3c2.5 2.6 3.75 5.6 3.75 9S14.5 18.4 12 21c-2.5-2.6-3.75-5.6-3.75-9S9.5 5.6 12 3Z"/></svg>
			<span class="qp-lang-switcher__code"><?php echo esc_html( $current_short ); ?></span>
		</button>

		<ul class="qp-lang-switcher__menu" id="<?php echo esc_attr( $menu_id ); ?>" role="menu" hidden>
			<?php foreach ( $languages as $code => $language ) :
				$is_current = ( $code === $current );
				$hreflang   = str_replace( '_', '-', $code );
				?>
				<li role="none">
					<a class="qp-lang-switcher__item" role="menuitemradio" tabindex="-1"
						href="<?php echo esc_url( $language['current_page_url'] ); ?>"
						lang="<?php echo esc_attr( $hreflang ); ?>" hreflang="<?php echo esc_attr( $hreflang ); ?>"
						aria-checked="<?php echo $is_current ? 'true' : 'false'; ?>">
						<span><?php echo esc_html( cintia_language_native_name( $code, $language['language_name'] ) ); ?></span>
						<?php if ( $is_current ) : ?>
							<svg class="qp-lang-switcher__check" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>
						<?php endif; ?>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
	<?php
	return ob_get_clean();
} );
