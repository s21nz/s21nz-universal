<?php
/**
 * Theme migration bridge (READ-ONLY).
 *
 * Sites moving from another theme often have Elementor content that uses
 * that theme's global color variables, fonts and per-page layout settings.
 * Without the old theme those values are undefined and colors or layouts
 * change. This bridge re-defines them from the values the previous theme
 * left in the database. It never writes, migrates or deletes anything.
 * (The option, meta and CSS variable names below are the the previous theme's
 * own data keys, so they must be read exactly as stored.)
 *
 * Can be switched off: S21NZ Universal → Integrations → Migration bridge.
 *
 * @package S21NZ_Universal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function s21nz_bridge_enabled() {
	// Never needed while previous theme itself is the active parent theme.
	return (bool) s21nz_opt( 'theme_bridge' );
}

/**
 * Global color palette saved by the previous theme, or empty array.
 *
 * @return string[] Up to 9 color values.
 */
function s21nz_bridge_palette() {
	static $palette = null;
	if ( null !== $palette ) {
		return $palette;
	}
	$palette = array();
	$source  = array();

	// newer versions keeps named palettes; use the one that was active.
	$palettes = get_option( 'astra-color-palettes' );
	if ( is_array( $palettes ) && ! empty( $palettes['currentPalette'] ) && isset( $palettes['palettes'][ $palettes['currentPalette'] ] ) && is_array( $palettes['palettes'][ $palettes['currentPalette'] ] ) ) {
		$source = $palettes['palettes'][ $palettes['currentPalette'] ];
	}
	// older versions / fallback.
	if ( ! $source ) {
		$settings = get_option( 'astra-settings' );
		if ( is_array( $settings ) && ! empty( $settings['global-color-palette']['palette'] ) && is_array( $settings['global-color-palette']['palette'] ) ) {
			$source = $settings['global-color-palette']['palette'];
		}
	}
	foreach ( array_values( $source ) as $i => $color ) {
		if ( $i > 8 ) {
			break;
		}
		$color = is_string( $color ) ? trim( $color ) : '';
		// Accept hex, rgb(a)/hsl(a) only — this value is printed into CSS.
		if ( preg_match( '/^(#[0-9a-fA-F]{3,8}|(rgb|hsl)a?\(\s*[0-9.,%\s\/]+\))$/', $color ) ) {
			$palette[ $i ] = $color;
		}
	}
	return $palette;
}

/**
 * CSS custom properties for the previous theme palette (appended to the theme CSS).
 */
function s21nz_bridge_css() {
	if ( ! s21nz_bridge_enabled() ) {
		return '';
	}
	$palette = s21nz_bridge_palette();
	if ( ! $palette ) {
		return '';
	}
	$vars = '';
	foreach ( $palette as $i => $color ) {
		$vars .= '--ast-global-color-' . $i . ':' . $color . ';';
		$vars .= '--e-global-color-astglobalcolor' . $i . ':' . $color . ';';
	}
	return ':root{' . $vars . '}';
}

/**
 * Read an previous theme per-post meta value (only when the bridge is enabled).
 *
 * @param int    $post_id Post ID.
 * @param string $key     Meta key.
 * @return string
 */
function s21nz_bridge_meta( $post_id, $key ) {
	if ( ! s21nz_bridge_enabled() || ! $post_id ) {
		return '';
	}
	$v = get_post_meta( $post_id, $key, true );
	return is_string( $v ) ? $v : '';
}

/**
 * Translate the previous theme's per-page layout meta to this theme's layout names.
 *
 * @param int $post_id Post ID.
 * @return string '' when previous theme had no explicit setting.
 */
function s21nz_bridge_layout( $post_id ) {
	// newer versions content layout.
	$content = s21nz_bridge_meta( $post_id, 'ast-site-content-layout' );
	if ( 'full-width-container' === $content ) {
		return 'stretched';
	}
	// older versions content layout.
	$legacy = s21nz_bridge_meta( $post_id, 'site-content-layout' );
	if ( 'page-builder' === $legacy ) {
		return 'stretched';
	}
	$sidebar = s21nz_bridge_meta( $post_id, 'site-sidebar-layout' );
	$map     = array(
		'no-sidebar'    => 'none',
		'right-sidebar' => 'right',
		'left-sidebar'  => 'left',
	);
	return isset( $map[ $sidebar ] ) ? $map[ $sidebar ] : '';
}

function s21nz_bridge_hides( $post_id, $what ) {
	$keys = array(
		'title'  => array( 'site-post-title' ),
		'header' => array( 'ast-main-header-display' ),
		'footer' => array( 'footer-sml-layout' ),
	);
	foreach ( $keys[ $what ] as $key ) {
		if ( 'disabled' === s21nz_bridge_meta( $post_id, $key ) ) {
			return true;
		}
	}
	return false;
}

/* --------------------------------------------------------------------------
 * Typography bridge: reuse the previous theme's saved fonts and sizes (read-only).
 * the previous theme's "load fonts locally" file stays in wp-content after a theme
 * switch, so the same fonts load from this server — no external request.
 * Applied only while this theme's own font settings are left empty.
 * ----------------------------------------------------------------------- */

function s21nz_bridge_settings() {
	static $s = null;
	if ( null === $s ) {
		$s = get_option( 'astra-settings' );
		$s = is_array( $s ) ? $s : array();
	}
	return $s;
}

/**
 * Font family from an previous theme setting ('' when unset/inherit).
 *
 * @param string $key Setting key.
 * @return string
 */
function s21nz_bridge_font( $key ) {
	$s = s21nz_bridge_settings();
	$v = isset( $s[ $key ] ) && is_string( $s[ $key ] ) ? trim( $s[ $key ] ) : '';
	if ( '' === $v || 'inherit' === $v || 'default' === $v ) {
		return '';
	}
	return s21nz_sanitize_font( $v );
}

function s21nz_bridge_weight( $key ) {
	$s = s21nz_bridge_settings();
	$v = isset( $s[ $key ] ) ? (string) $s[ $key ] : '';
	return preg_match( '/^([1-9]00|normal|bold)$/', $v ) ? $v : '';
}

/**
 * Desktop font size in px from an previous theme responsive size setting.
 *
 * @param string $key Setting key.
 * @return float 0 when unset.
 */
function s21nz_bridge_size( $key ) {
	$s = s21nz_bridge_settings();
	if ( empty( $s[ $key ] ) || ! is_array( $s[ $key ] ) || empty( $s[ $key ]['desktop'] ) || ! is_numeric( $s[ $key ]['desktop'] ) ) {
		return 0;
	}
	$unit = isset( $s[ $key ]['desktop-unit'] ) ? $s[ $key ]['desktop-unit'] : 'px';
	$n    = (float) $s[ $key ]['desktop'];
	if ( 'px' === $unit ) {
		return $n;
	}
	return in_array( $unit, array( 'em', 'rem' ), true ) ? $n * 16 : 0;
}

function s21nz_bridge_typography_active() {
	return s21nz_bridge_enabled() && s21nz_bridge_settings() && 'site' === s21nz_opt( 'font_preset' ) && '' === s21nz_opt( 'font_body' ) && '' === s21nz_opt( 'font_heading' );
}

/**
 * CSS for the typography/color bridge.
 */
function s21nz_bridge_typography_css() {
	if ( ! s21nz_bridge_typography_active() ) {
		return '';
	}
	$root  = '';
	$body  = s21nz_bridge_font( 'body-font-family' );
	$head  = s21nz_bridge_font( 'headings-font-family' );
	$bw    = s21nz_bridge_weight( 'body-font-weight' );
	$hw    = s21nz_bridge_weight( 'headings-font-weight' );
	$bsize = s21nz_bridge_size( 'font-size-body' );
	if ( $body ) {
		$root .= '--s21-font:' . $body . ';';
	}
	if ( $head ) {
		$root .= '--s21-font-heading:' . $head . ';';
	}
	if ( $hw ) {
		$root .= '--s21-heading-weight:' . $hw . ';';
	}
	if ( $bw ) {
		$root .= '--s21-body-weight:' . $bw . ';';
	}
	if ( $bsize ) {
		$root .= '--s21-font-size:' . $bsize . 'px;';
	}
	$css = $root ? ':root{' . $root . '}' : '';
	foreach ( array( 1, 2, 3, 4, 5, 6 ) as $n ) {
		$px = s21nz_bridge_size( 'font-size-h' . $n );
		if ( $px ) {
			// Large headings scale down on small screens.
			$size = $px > 28 ? 'clamp(' . round( $px * 0.62 ) . 'px,' . round( $px * 0.62 ) . 'px + 2vw,' . $px . 'px)' : $px . 'px';
			$css .= ':where(h' . $n . '){font-size:' . $size . '}';
		}
	}
	$title = s21nz_bridge_size( 'font-size-site-title' );
	if ( $title ) {
		$css .= '.s21-header .site-title{font-size:' . $title . 'px}';
	}
	$defaults = s21nz_defaults();
	if ( s21nz_bridge_palette() ) {
		// previous theme: text = global color 3, headings = global color 2, links = 0.
		if ( $defaults['color_text'] === s21nz_opt( 'color_text' ) && $defaults['color_heading'] === s21nz_opt( 'color_heading' ) ) {
			$css .= ':root{--s21-text:var(--ast-global-color-3);--s21-heading:var(--ast-global-color-2)}';
		}
		if ( $defaults['color_primary'] === s21nz_opt( 'color_primary' ) ) {
			$css .= ':root{--s21-primary:var(--ast-global-color-0)}';
		}
	}
	return $css;
}

/**
 * the previous theme's local font stylesheet, if previous theme left one in wp-content.
 */
function s21nz_bridge_local_fonts() {
	if ( ! s21nz_bridge_typography_active() ) {
		return;
	}
	$rel  = 'astra-local-fonts/astra-local-fonts.css';
	$file = trailingslashit( WP_CONTENT_DIR ) . $rel;
	if ( file_exists( $file ) ) {
		wp_enqueue_style( 's21nz-previous-theme-fonts', content_url( $rel ), array(), (string) filemtime( $file ) );
	}
}
add_action( 'wp_enqueue_scripts', 's21nz_bridge_local_fonts', 15 );
