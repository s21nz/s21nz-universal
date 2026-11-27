<?php
/**
 * Elementor / Elementor Pro integration.
 *
 * Loaded ONLY when Elementor is active (see functions.php).
 *
 * Rules this file follows:
 *  - Uses only documented APIs: elementor/theme/register_locations,
 *    elementor_theme_do_location(), Documents::get()->is_built_with_elementor(),
 *    Preview::is_preview_mode(), and the Header Footer Elementor theme-support
 *    functions (hfe_*).
 *  - Never dequeues, deregisters or alters Elementor assets, data, templates,
 *    display conditions or settings.
 *  - Only adds a tiny inline CSS block of its own, and only when the request
 *    actually involves Elementor output.
 *
 * Modes (S21NZ Universal (left admin menu) → Integrations → Elementor):
 *  - auto    (default) Elementor Pro / addon header, footer, single and archive
 *            templates are rendered where their display conditions match;
 *            the theme's own layout is used everywhere else.
 *  - native  The theme always renders its own header/footer/single/archive.
 *            Elementor templates are NOT deleted or edited — the theme simply
 *            does not output them. Elementor page content still renders.
 *  - builder Same as auto, and pages built with Elementor are rendered
 *            full-bleed with no theme title, for sites designed in Elementor.
 *
 * @package S21NZ_Universal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function s21nz_elementor_mode() {
	return s21nz_opt( 'elementor_mode' );
}

/**
 * Register Elementor Pro theme locations.
 *
 * Registered in every mode, including "native": if the theme did not register
 * them, Elementor Pro would fall back to replacing the theme's header.php /
 * footer.php itself, which can leave unbalanced markup when only one of the
 * two templates exists. Registering keeps the theme in control of the page
 * structure; whether a location is rendered is decided in templates below.
 *
 * @param \ElementorPro\Modules\ThemeBuilder\Classes\Locations_Manager $manager Locations manager.
 */
function s21nz_elementor_register_locations( $manager ) {
	if ( is_object( $manager ) && method_exists( $manager, 'register_all_core_location' ) ) {
		$manager->register_all_core_location();
	}
}
add_action( 'elementor/theme/register_locations', 's21nz_elementor_register_locations' );

/**
 * Declare support for the "Elementor Header & Footer Builder" addon so it
 * uses the theme's render calls instead of its own fallback methods.
 */
function s21nz_elementor_hfe_support() {
	add_theme_support( 'header-footer-elementor' );
}
add_action( 'after_setup_theme', 's21nz_elementor_hfe_support' );

/**
 * Render an Elementor Pro location if one applies and the mode allows it.
 *
 * @param string $location header | footer | single | archive.
 * @return bool True when Elementor rendered the location.
 */
function s21nz_elementor_do_location( $location ) {
	if ( 'native' === s21nz_elementor_mode() || ! function_exists( 'elementor_theme_do_location' ) ) {
		return false;
	}
	return (bool) elementor_theme_do_location( $location );
}

/**
 * Does an Elementor Pro template exist for this location on this request?
 * Uses Pro's public helper; false when Pro is not active.
 *
 * @param string $location Location.
 * @return bool
 */
function s21nz_elementor_location_exists( $location ) {
	static $cache = array();
	if ( isset( $cache[ $location ] ) ) {
		return $cache[ $location ];
	}
	$exists = false;
	if ( 'native' !== s21nz_elementor_mode() && function_exists( 'elementor_location_exits' ) ) {
		$exists = (bool) elementor_location_exits( $location, true );
	}
	$cache[ $location ] = $exists;
	return $exists;
}

/**
 * Header Footer Elementor addon (free) helpers.
 */
function s21nz_hfe_enabled( $part ) {
	if ( 'native' === s21nz_elementor_mode() ) {
		return false;
	}
	$fn = 'hfe_' . $part . '_enabled';
	return function_exists( $fn ) && $fn();
}

/**
 * Is the queried singular item built with Elementor?
 *
 * @param bool $built   Previous value.
 * @param int  $post_id Post ID.
 * @return bool
 */
function s21nz_elementor_is_built( $built, $post_id ) {
	if ( $built || ! $post_id || ! class_exists( '\Elementor\Plugin' ) ) {
		return $built;
	}
	$plugin = \Elementor\Plugin::instance();
	if ( ! isset( $plugin->documents ) || ! is_object( $plugin->documents ) ) {
		return $built;
	}
	$document = $plugin->documents->get( $post_id );
	return $document && method_exists( $document, 'is_built_with_elementor' ) && $document->is_built_with_elementor();
}
add_filter( 's21nz_is_builder_page', 's21nz_elementor_is_built', 10, 2 );

function s21nz_elementor_preview_mode() {
	if ( ! class_exists( '\Elementor\Plugin' ) ) {
		return false;
	}
	$plugin = \Elementor\Plugin::instance();
	return isset( $plugin->preview ) && is_object( $plugin->preview ) && method_exists( $plugin->preview, 'is_preview_mode' ) && $plugin->preview->is_preview_mode();
}

/**
 * Header/footer replacement decisions used by inc/builder/render.php.
 */
function s21nz_elementor_external_header( $external ) {
	return $external || s21nz_elementor_location_exists( 'header' ) || s21nz_hfe_enabled( 'header' );
}
add_filter( 's21nz_external_header', 's21nz_elementor_external_header' );

function s21nz_elementor_render_header( $done ) {
	if ( $done ) {
		return $done;
	}
	if ( s21nz_elementor_do_location( 'header' ) ) {
		return true;
	}
	if ( s21nz_hfe_enabled( 'header' ) && function_exists( 'hfe_render_header' ) ) {
		hfe_render_header();
		return true;
	}
	return false;
}
add_filter( 's21nz_render_external_header', 's21nz_elementor_render_header' );

function s21nz_elementor_render_footer( $done ) {
	if ( $done ) {
		return $done;
	}
	if ( 'native' !== s21nz_elementor_mode() && function_exists( 'hfe_render_before_footer' ) && function_exists( 'hfe_is_before_footer_enabled' ) && hfe_is_before_footer_enabled() ) {
		hfe_render_before_footer();
	}
	if ( s21nz_elementor_do_location( 'footer' ) ) {
		return true;
	}
	if ( s21nz_hfe_enabled( 'footer' ) && function_exists( 'hfe_render_footer' ) ) {
		hfe_render_footer();
		return true;
	}
	return false;
}
add_filter( 's21nz_render_external_footer', 's21nz_elementor_render_footer' );

/**
 * Small compatibility CSS — only when this request involves Elementor output.
 *
 * Usage is NOT detected from page content alone: Theme Builder locations,
 * the header/footer addon and the editor preview are all considered. This
 * only controls the theme's own few lines of CSS; Elementor decides its own
 * assets (popups, global widgets, kits) entirely by itself.
 */
function s21nz_elementor_needs_compat() {
	return s21nz_is_builder_page()
		|| s21nz_elementor_preview_mode()
		|| s21nz_elementor_location_exists( 'header' )
		|| s21nz_elementor_location_exists( 'footer' )
		|| s21nz_elementor_location_exists( 'single' )
		|| s21nz_elementor_location_exists( 'archive' )
		|| s21nz_hfe_enabled( 'header' )
		|| s21nz_hfe_enabled( 'footer' )
		|| (bool) apply_filters( 's21nz_elementor_force_compat', false );
}

function s21nz_elementor_inline_css( $css ) {
	if ( ! s21nz_elementor_needs_compat() ) {
		return $css;
	}
	/*
	 * - Stretched pages: no theme padding, Elementor controls widths.
	 * - Elementor "Hide Title" targets .entry-title by default; theme titles
	 *   use that class so the Elementor setting keeps working.
	 * - Theme-built content rules (max-width, margins) are scoped away from
	 *   Elementor containers so existing layouts are not altered.
	 */
	$css .= '.s21-builder-page .s21-stretched .s21-entry-content{max-width:none;padding:0}'
		. '.elementor-page .s21-entry-content>.elementor{max-width:none;margin:0}'
		. '.elementor-location-header+.site-content,.elementor-location-footer{clear:both}';
	return $css;
}
add_filter( 's21nz_inline_css', 's21nz_elementor_inline_css' );
