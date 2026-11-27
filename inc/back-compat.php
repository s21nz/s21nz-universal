<?php
/**
 * Safety net for unsupported PHP / WordPress versions.
 *
 * Loaded INSTEAD of the full theme. It:
 *  - switches back to the previous theme right after activation (nothing else
 *    is changed; content is untouched),
 *  - shows an admin notice explaining why,
 *  - if the theme is somehow already active (e.g. the host downgraded PHP),
 *    renders pages with a minimal core-only template instead of a fatal error,
 *    so the public site stays readable.
 *
 * Keep this file free of PHP 7+ syntax.
 *
 * @package S21NZ_Universal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function s21nz_backcompat_message() {
	return sprintf(
		/* translators: 1: required PHP, 2: current PHP, 3: required WP, 4: current WP */
		__( 'S21NZ Universal requires PHP %1$s+ (you have %2$s) and WordPress %3$s+ (you have %4$s). The previous theme has been kept active. No content or settings were changed.', 's21nz-universal' ),
		S21NZ_MIN_PHP,
		PHP_VERSION,
		S21NZ_MIN_WP,
		$GLOBALS['wp_version']
	);
}

function s21nz_backcompat_switch_back( $old_name, $old_theme = false ) {
	if ( $old_theme && is_object( $old_theme ) && method_exists( $old_theme, 'get_stylesheet' ) ) {
		switch_theme( $old_theme->get_stylesheet() );
	} elseif ( defined( 'WP_DEFAULT_THEME' ) ) {
		switch_theme( WP_DEFAULT_THEME );
	}
	unset( $_GET['activated'] );
	add_action( 'admin_notices', 's21nz_backcompat_notice' );
}
add_action( 'after_switch_theme', 's21nz_backcompat_switch_back', 10, 2 );

function s21nz_backcompat_notice() {
	echo '<div class="notice notice-error"><p>' . esc_html( s21nz_backcompat_message() ) . '</p></div>';
}
add_action( 'admin_notices', 's21nz_backcompat_notice' );

function s21nz_backcompat_customize() {
	wp_die( esc_html( s21nz_backcompat_message() ), '', array( 'back_link' => true ) );
}
add_action( 'load-customize.php', 's21nz_backcompat_customize' );

function s21nz_backcompat_template( $template ) {
	return S21NZ_DIR . '/inc/fallback-template.php';
}
add_filter( 'template_include', 's21nz_backcompat_template', 99 );
