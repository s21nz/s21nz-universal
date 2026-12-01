<?php
/**
 * Header / footer rendering. Decides between:
 *   Elementor Pro location → Header Footer Elementor addon → native builder.
 * Exactly one header and one footer are printed (no duplicates).
 *
 * @package S21NZ_Universal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Will the theme's own (native) header be printed on this request?
 */
function s21nz_native_header_active() {
	static $r = null;
	if ( null === $r ) {
		$r = s21nz_header_enabled() && ! apply_filters( 's21nz_external_header', false );
	}
	return $r;
}

function s21nz_do_header() {
	if ( ! s21nz_header_enabled() ) {
		return;
	}
	if ( apply_filters( 's21nz_render_external_header', false ) ) {
		return;
	}
	s21nz_render_native_header();
}

function s21nz_do_footer() {
	if ( ! s21nz_footer_enabled() ) {
		return;
	}
	if ( apply_filters( 's21nz_render_external_footer', false ) ) {
		return;
	}
	s21nz_render_native_footer();
}

/**
 * Print one row of zones.
 *
 * @param array  $layout Layout for the device/area.
 * @param string $row    top | main | bottom.
 * @param string $ctx    desktop | mobile | footer.
 */
function s21nz_render_row( $layout, $row, $ctx ) {
	$zones = array( 'left', 'center', 'right' );
	$has   = false;
	foreach ( $zones as $z ) {
		if ( ! empty( $layout[ $row . '_' . $z ] ) ) {
			$has = true;
		}
	}
	if ( ! $has ) {
		return;
	}
	$center = ! empty( $layout[ $row . '_center' ] );
	echo '<div class="s21-row s21-row--' . esc_attr( $row ) . ( $center ? ' s21-row--has-center' : '' ) . '"><div class="s21-container s21-row__inner">';
	foreach ( $zones as $z ) {
		$items = isset( $layout[ $row . '_' . $z ] ) ? $layout[ $row . '_' . $z ] : array();
		if ( ! $items && ! $center ) {
			// Keep left/right alignment stable even when one side is empty.
			echo '<div class="s21-zone s21-zone--' . esc_attr( $z ) . '"></div>';
			continue;
		}
		echo '<div class="s21-zone s21-zone--' . esc_attr( $z ) . '">';
		foreach ( $items as $el ) {
			s21nz_render_element( $el, $ctx );
		}
		echo '</div>';
	}
	echo '</div></div>';
}

/**
 * Top bar above the header (outside the sticky header, so it scrolls away).
 * Shows the "Top bar text" on the left and the social icons on the right.
 */
function s21nz_render_topbar() {
	if ( ! s21nz_opt( 'topbar' ) ) {
		return;
	}
	$text = (string) s21nz_opt( 'topbar_text' );
	ob_start();
	s21nz_el_social( 'topbar' );
	$social = ob_get_clean();
	if ( '' === $text && '' === $social ) {
		return;
	}
	echo '<div class="s21-topbar"><div class="s21-container s21-topbar__inner">';
	echo '' !== $text ? '<span class="s21-topbar__text">' . esc_html( $text ) . '</span>' : '<span></span>';
	if ( '' !== $social ) {
		echo '<div class="s21-topbar__social"><span class="s21-topbar__label">' . esc_html__( 'Follow us', 's21nz-universal' ) . '</span>' . $social . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in s21nz_el_social().
	}
	echo '</div></div>';
}
add_action( 's21nz_before_header', 's21nz_render_topbar' );

function s21nz_render_native_header() {
	$layout  = s21nz_opt( 'header_layout' );
	$desktop = isset( $layout['desktop'] ) ? $layout['desktop'] : array();
	$mobile  = isset( $layout['mobile'] ) ? $layout['mobile'] : array();

	do_action( 's21nz_before_header' );
	echo '<header id="masthead" class="site-header s21-header">';

	echo '<div class="s21-header-desktop">';
	foreach ( array( 'top', 'main', 'bottom' ) as $row ) {
		s21nz_render_row( $desktop, $row, 'desktop' );
	}
	echo '</div>';

	echo '<div class="s21-header-mobile">';
	foreach ( array( 'top', 'main' ) as $row ) {
		s21nz_render_row( $mobile, $row, 'mobile' );
	}
	if ( ! empty( $mobile['drawer'] ) ) {
		echo '<div id="s21-drawer" class="s21-drawer" hidden>';
		echo '<div class="s21-drawer__backdrop" data-s21-close></div>';
		echo '<div class="s21-drawer__panel" role="dialog" aria-modal="true" aria-label="' . esc_attr__( 'Menu', 's21nz-universal' ) . '">';
		echo '<button type="button" class="s21-drawer__close" data-s21-close>' . s21nz_icon( 'close' ) . '<span class="screen-reader-text">' . esc_html__( 'Close menu', 's21nz-universal' ) . '</span></button>'; // phpcs:ignore WordPress.Security.EscapeOutput
		// Logo and site name at the top of the phone menu (since 1.6.0).
		if ( ! in_array( 'logo', $mobile['drawer'], true ) ) {
			echo '<div class="s21-drawer__brand">';
			s21nz_render_element( 'logo', 'drawer' );
			echo '</div>';
		}
		foreach ( $mobile['drawer'] as $el ) {
			s21nz_render_element( $el, 'drawer' );
		}
		echo '</div></div>';
	}
	echo '</div>';

	echo '</header>';
	do_action( 's21nz_after_header' );
}

function s21nz_render_native_footer() {
	$o    = s21nz_options();
	$cols = (int) $o['footer_widget_cols'];

	do_action( 's21nz_before_footer' );
	echo '<footer id="colophon" class="site-footer s21-footer">';

	if ( 'simple' === $o['footer_style'] ) {
		s21nz_render_simple_footer();
	}
	$active = false;
	for ( $i = 1; $i <= $cols && 'widgets' === $o['footer_style']; $i++ ) {
		if ( is_active_sidebar( 'footer-' . $i ) ) {
			$active = true;
		}
	}
	if ( $cols && $active ) {
		echo '<div class="s21-footer-widgets"><div class="s21-container s21-footer-grid s21-cols-' . (int) $cols . '">';
		for ( $i = 1; $i <= $cols; $i++ ) {
			echo '<div class="s21-footer-col">';
			dynamic_sidebar( 'footer-' . $i );
			echo '</div>';
		}
		echo '</div></div>';
	}

	echo '<div class="s21-footer-bottom">';
	s21nz_render_row( $o['footer_layout'], 'bottom', 'footer' );
	echo '</div>';

	echo '</footer>';
	do_action( 's21nz_after_footer' );
}

/**
 * Ready-made footer columns: brand/about/social, two menus, contact.
 * Empty columns are skipped and the grid adapts.
 */
function s21nz_render_simple_footer() {
	$o    = s21nz_options();
	$cols = array();

	ob_start();
	if ( $o['footer_logo'] ) {
		echo '<div class="s21-footer-brand">';
		if ( has_custom_logo() ) {
			the_custom_logo();
		}
		echo '<p class="s21-footer-brand__name">' . esc_html( get_bloginfo( 'name' ) ) . '</p></div>';
	}
	$about = '' !== trim( wp_strip_all_tags( $o['footer_about'] ) ) ? $o['footer_about'] : esc_html( get_bloginfo( 'description' ) );
	if ( $about ) {
		echo '<div class="s21-footer-about">' . wpautop( wp_kses_post( $about ) ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
	s21nz_el_social( 'footer' );
	$cols[] = ob_get_clean();

	foreach ( array( 'footer' => 'footer_col2_title', 'footer-2' => 'footer_col3_title' ) as $loc => $title_key ) {
		if ( has_nav_menu( $loc ) ) {
			ob_start();
			if ( $o[ $title_key ] ) {
				echo '<h2 class="s21-footer-title">' . esc_html( $o[ $title_key ] ) . '</h2>';
			}
			wp_nav_menu(
				array(
					'theme_location'       => $loc,
					'container'            => 'nav',
					'container_class'      => 's21-footer-links',
					'container_aria_label' => $o[ $title_key ] ? $o[ $title_key ] : $loc,
					'menu_id'              => $loc . '-menu-columns',
					'menu_class'           => 's21-footer-links__list' . ( s21nz_menu_item_count( $loc ) > 6 ? ' s21-footer-links__list--two' : '' ),
					'depth'                => 1,
					'fallback_cb'          => false,
				)
			);
			$cols[] = ob_get_clean();
		}
	}

	if ( $o['footer_address'] || $o['footer_phone'] || $o['footer_email'] ) {
		ob_start();
		if ( $o['footer_col4_title'] ) {
			echo '<h2 class="s21-footer-title">' . esc_html( $o['footer_col4_title'] ) . '</h2>';
		}
		echo '<ul class="s21-footer-contact">';
		if ( $o['footer_address'] ) {
			echo '<li>' . s21nz_icon( 'pin' ) . '<span>' . esc_html( $o['footer_address'] ) . '</span></li>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		if ( $o['footer_phone'] ) {
			echo '<li>' . s21nz_icon( 'phone' ) . '<a href="tel:' . esc_attr( preg_replace( '/[^0-9+]/', '', $o['footer_phone'] ) ) . '">' . esc_html( $o['footer_phone'] ) . '</a></li>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		if ( $o['footer_email'] ) {
			echo '<li>' . s21nz_icon( 'email' ) . '<a href="mailto:' . esc_attr( antispambot( $o['footer_email'] ) ) . '">' . esc_html( antispambot( $o['footer_email'] ) ) . '</a></li>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		echo '</ul>';
		$cols[] = ob_get_clean();
	}

	$map = s21nz_footer_map_url( $o['footer_map'] );
	if ( $map ) {
		ob_start();
		if ( $o['footer_map_title'] ) {
			echo '<h2 class="s21-footer-title">' . esc_html( $o['footer_map_title'] ) . '</h2>';
		}
		echo '<div class="s21-footer-map"><iframe title="' . esc_attr( $o['footer_map_title'] ? $o['footer_map_title'] : __( 'Map', 's21nz-universal' ) ) . '" src="' . esc_url( $map['embed'] ) . '" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe></div>';
		echo '<a class="s21-footer-maplink" href="' . esc_url( $map['link'] ) . '" target="_blank" rel="noopener">' . esc_html__( 'Open in Google Maps', 's21nz-universal' ) . ' ↗</a>';
		$cols[] = ob_get_clean();
	}

	$cols = array_filter( array_map( 'trim', $cols ) );
	if ( ! $cols ) {
		return;
	}
	echo '<div class="s21-footer-widgets s21-footer-simple"><div class="s21-container s21-footer-grid s21-cols-' . count( $cols ) . '">';
	foreach ( $cols as $c ) {
		echo '<div class="s21-footer-col">' . $c . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped when built.
	}
	echo '</div></div>';
}

/**
 * Optional scroll-to-top button (independent of who renders the footer).
 */
function s21nz_scroll_top_button() {
	if ( ! s21nz_opt( 'scroll_top' ) ) {
		return;
	}
	echo '<a href="#page" class="s21-scroll-top" hidden aria-label="' . esc_attr__( 'Scroll to top', 's21nz-universal' ) . '">' . s21nz_icon( 'up' ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput
}
add_action( 'wp_footer', 's21nz_scroll_top_button', 5 );

/**
 * Number of items in the menu assigned to a location (0 if none).
 *
 * @param string $location Menu location.
 * @return int
 */
function s21nz_menu_item_count( $location ) {
	$locations = get_nav_menu_locations();
	if ( empty( $locations[ $location ] ) ) {
		return 0;
	}
	$items = wp_get_nav_menu_items( $locations[ $location ] );
	return is_array( $items ) ? count( $items ) : 0;
}

/**
 * Google Maps embed + link from coordinates, an address or a Google link.
 *
 * @param string $value Setting value.
 * @return array|null embed, link.
 */
function s21nz_footer_map_url( $value ) {
	$value = trim( (string) $value );
	if ( '' === $value ) {
		return null;
	}
	if ( preg_match( '/^(-?\d{1,2}(?:\.\d+)?)\s*,\s*(-?\d{1,3}(?:\.\d+)?)$/', $value, $m ) ) {
		$q = $m[1] . ',' . $m[2];
		return array(
			'embed' => 'https://www.google.com/maps?q=' . rawurlencode( $q ) . '&z=17&output=embed',
			'link'  => 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( $q ),
		);
	}
	if ( preg_match( '#^https://(www\.)?google\.[a-z.]+/maps#i', $value ) ) {
		$embed = false !== strpos( $value, 'output=embed' ) || false !== strpos( $value, '/maps/embed' ) ? $value : $value . ( false === strpos( $value, '?' ) ? '?' : '&' ) . 'output=embed';
		return array(
			'embed' => $embed,
			'link'  => $value,
		);
	}
	return array(
		'embed' => 'https://www.google.com/maps?q=' . rawurlencode( $value ) . '&z=16&output=embed',
		'link'  => 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( $value ),
	);
}
