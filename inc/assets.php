<?php
/**
 * Front-end assets. Conditional, small, no frameworks, no jQuery.
 *
 * This theme NEVER dequeues or deregisters assets that belong to Elementor,
 * WooCommerce or any other plugin.
 *
 * @package S21NZ_Universal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function s21nz_asset_ver( $rel ) {
	// File modification time busts caches during development; version otherwise.
	$path = S21NZ_DIR . '/' . $rel;
	return ( defined( 'WP_DEBUG' ) && WP_DEBUG && file_exists( $path ) ) ? (string) filemtime( $path ) : S21NZ_VERSION;
}

/**
 * CSS custom properties from the settings.
 */
function s21nz_root_css() {
	$o     = s21nz_options();
	$stack = 'system-ui,-apple-system,"Segoe UI",Roboto,"Helvetica Neue",Arial,"Noto Sans",sans-serif';
	$body  = $o['font_body'] ? $o['font_body'] : $stack;
	$head  = $o['font_heading'] ? $o['font_heading'] : 'inherit';

	$css  = ':root{';
	$css .= '--s21-container:' . (int) $o['container_width'] . 'px;';
	$css .= '--s21-primary:' . $o['color_primary'] . ';';
	$css .= '--s21-text:' . $o['color_text'] . ';';
	$css .= '--s21-heading:' . $o['color_heading'] . ';';
	$css .= '--s21-bg:' . $o['color_bg'] . ';';
	$css .= '--s21-border:' . $o['color_border'] . ';';
	$css .= '--s21-header-bg:' . $o['header_bg'] . ';';
	$css .= '--s21-header-text:' . $o['header_text'] . ';';
	$css .= '--s21-footer-bg:' . $o['footer_bg'] . ';';
	$css .= '--s21-footer-text:' . $o['footer_text'] . ';';
	$css .= '--s21-font:' . $body . ';';
	$css .= '--s21-font-heading:' . $head . ';';
	$css .= '--s21-font-size:' . (int) $o['font_size'] . 'px;';
	$css .= '--s21-logo-w:' . (int) $o['logo_width'] . 'px;';
	$css .= '--s21-logo-w-m:' . (int) $o['logo_width_mobile'] . 'px;';
	$css .= '}';
	return $css;
}

/**
 * Minified stylesheet unless SCRIPT_DEBUG is on (sources stay readable).
 *
 * @param string $name File name without extension, e.g. 'main'.
 * @return string Theme-relative path.
 */
function s21nz_css_path( $name ) {
	$min = ( defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ) ? '' : '.min';
	$rel = 'assets/css/' . $name . $min . '.css';
	return file_exists( S21NZ_DIR . '/' . $rel ) ? $rel : 'assets/css/' . $name . '.css';
}

function s21nz_enqueue_assets() {
	$css = s21nz_css_path( 'main' );
	wp_enqueue_style( 's21nz-main', S21NZ_URI . '/' . $css, array(), s21nz_asset_ver( $css ) );

	$inline = s21nz_root_css() . s21nz_bridge_css() . s21nz_bridge_typography_css();

	/*
	 * Tablet breakpoint handling for the header. Elementor's default
	 * breakpoints are 767 / 1024, so the header switches at the same widths.
	 */
	$bp      = 'desktop' === s21nz_opt( 'tablet_layout' ) ? 767 : 1024;
	$inline .= '@media (max-width:' . $bp . 'px){.s21-header-desktop{display:none}.s21-header-mobile{display:block}}';

	// Sticky must be on .s21-header itself (a sticky child cannot leave its parent).
	$sticky_rule = '.s21-header{position:sticky;top:var(--s21-sticky-top)}';
	switch ( s21nz_opt( 'sticky' ) ) {
		case 'both':
			$inline .= $sticky_rule;
			break;
		case 'desktop':
			$inline .= '@media (min-width:' . ( $bp + 1 ) . 'px){' . $sticky_rule . '}';
			break;
		case 'mobile':
			$inline .= '@media (max-width:' . $bp . 'px){' . $sticky_rule . '}';
			break;
	}

	wp_add_inline_style( 's21nz-main', apply_filters( 's21nz_inline_css', $inline ) );

	// Navigation JS only when the theme's own header is on the page.
	if ( s21nz_native_header_active() || s21nz_opt( 'scroll_top' ) || s21nz_features_need_js() ) {
		wp_enqueue_script(
			's21nz-navigation',
			S21NZ_URI . '/assets/js/navigation.js',
			array(),
			s21nz_asset_ver( 'assets/js/navigation.js' ),
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
	}

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 's21nz_enqueue_assets', 20 );

/**
 * Preload nothing, inline nothing extra: the theme makes zero external
 * requests. Fonts are system fonts unless a font family that the site
 * already loads (e.g. via Elementor) is entered in the settings.
 */
