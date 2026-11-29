<?php
/**
 * Options storage, defaults and sanitizing.
 *
 * All theme settings live in ONE autoloaded option (S21NZ_OPTION), read once
 * per request. Nothing here writes posts, post meta, menus or plugin data.
 *
 * @package S21NZ_Universal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Social networks with a built-in icon.
 */
function s21nz_social_networks() {
	return array(
		'facebook'  => 'Facebook',
		'x'         => 'X (Twitter)',
		'instagram' => 'Instagram',
		'youtube'   => 'YouTube',
		'linkedin'  => 'LinkedIn',
		'whatsapp'  => 'WhatsApp',
		'telegram'  => 'Telegram',
		'tiktok'    => 'TikTok',
		'email'     => 'Email',
	);
}

/**
 * Builder zones per area/device. Order matters (render order).
 */
function s21nz_builder_zones() {
	return array(
		'desktop' => array( 'top_left', 'top_center', 'top_right', 'main_left', 'main_center', 'main_right', 'bottom_left', 'bottom_center', 'bottom_right' ),
		'mobile'  => array( 'top_left', 'top_center', 'top_right', 'main_left', 'main_center', 'main_right', 'drawer' ),
		'footer'  => array( 'bottom_left', 'bottom_center', 'bottom_right' ),
	);
}

/**
 * Elements allowed per builder area.
 */
function s21nz_builder_elements() {
	return array(
		'desktop' => array( 'logo', 'menu_primary', 'menu_secondary', 'search', 'button1', 'button2', 'social', 'html', 'widget' ),
		'mobile'  => array( 'logo', 'toggle', 'menu_primary', 'menu_secondary', 'search', 'button1', 'button2', 'social', 'html', 'widget' ),
		'footer'  => array( 'copyright', 'footer_menu', 'social', 'footer_html' ),
	);
}

function s21nz_element_labels() {
	return array(
		'logo'           => __( 'Logo / Site Identity', 's21nz-universal' ),
		'menu_primary'   => __( 'Primary Menu', 's21nz-universal' ),
		'menu_secondary' => __( 'Secondary Menu', 's21nz-universal' ),
		'search'         => __( 'Search', 's21nz-universal' ),
		'button1'        => __( 'Button 1', 's21nz-universal' ),
		'button2'        => __( 'Button 2', 's21nz-universal' ),
		'social'         => __( 'Social Icons', 's21nz-universal' ),
		'html'           => __( 'HTML / Text', 's21nz-universal' ),
		'toggle'         => __( 'Menu Toggle (opens drawer)', 's21nz-universal' ),
		'widget'         => __( 'Header Widget Area', 's21nz-universal' ),
		'copyright'      => __( 'Copyright', 's21nz-universal' ),
		'footer_menu'    => __( 'Footer Menu', 's21nz-universal' ),
		'footer_html'    => __( 'Footer HTML / Text', 's21nz-universal' ),
	);
}

function s21nz_empty_layout( $area ) {
	$zones = s21nz_builder_zones();
	return array_fill_keys( $zones[ $area ], array() );
}

function s21nz_defaults() {
	$desktop              = s21nz_empty_layout( 'desktop' );
	$desktop['main_left'] = array( 'logo' );
	$desktop['main_right'] = array( 'menu_primary', 'search' );

	$mobile               = s21nz_empty_layout( 'mobile' );
	$mobile['main_left']  = array( 'logo' );
	$mobile['main_right'] = array( 'toggle' );
	$mobile['drawer']     = array( 'menu_primary', 'search', 'button1', 'social' );

	$footer                 = s21nz_empty_layout( 'footer' );
	$footer['bottom_left']  = array( 'copyright' );
	$footer['bottom_right'] = array( 'footer_menu' );

	return array_merge(
		s21nz_extra_defaults(),
		array(
		// General.
		'container_width'     => 1200,
		'post_layout'         => 'right',   // right | left | none.
		'page_layout'         => 'none',
		'archive_layout'      => 'right',
		'page_title'          => 'show',
		'narrow_content'      => 0,         // 820px reading width for no-sidebar pages/posts.    // show | hide_builder | hide (pages only).
		'color_primary'       => '#0b5cab',
		'color_text'          => '#1f2933',
		'color_heading'       => '#111827',
		'color_bg'            => '#ffffff',
		'color_border'        => '#e5e7eb',
		'font_body'           => '',        // Empty = system font stack.
		'font_heading'        => '',
		'font_size'           => 17,
		'scroll_top'          => 0,
		// Header.
		'header_bg'           => '#ffffff',
		'header_text'         => '#1f2933',
		'logo_width'          => 180,
		'logo_width_mobile'   => 140,
		'logo_title'          => 0,
		'header_full_width'   => 0,         // Header rows span the full window width.         // Show site title next to the logo image.
		'sticky'              => 'off',     // off | desktop | mobile | both.
		'transparent'         => 'off',     // off | front | all.
		'tablet_layout'       => 'mobile',  // mobile | desktop.
		'button1_text'        => '',
		'button1_url'         => '',
		'button1_style'       => 'solid',
		'button1_new_tab'     => 0,
		'button2_text'        => '',
		'button2_url'         => '',
		'button2_style'       => 'outline',
		'button2_new_tab'     => 0,
		'header_html'         => '',
		'social'              => array_fill_keys( array_keys( s21nz_social_networks() ), '' ),
		'social_new_tab'      => 1,
		'social_labels'       => 0,         // Show network name next to icon.
		'social_style'        => 'outline', // outline | brand (solid brand-coloured icons).
		'topbar'              => 0,         // Thin bar above the header: text + social icons.
		'topbar_text'         => '',
		'header_layout'       => array(
			'desktop' => $desktop,
			'mobile'  => $mobile,
		),
		// Footer.
		'footer_bg'           => '#0f172a',
		'footer_text'         => '#cbd5e1',
		'footer_on'           => 1,         // Print the theme footer at all.
		'footer_widget_cols'  => 4,
		'footer_layout'       => $footer,
		'copyright'           => '© {year} {site}. All rights reserved.',
		'footer_html'         => '',
		'show_credit'         => 1,
		// Integrations.
		'elementor_mode'      => 'auto',    // auto | native | builder.
		'theme_bridge'        => 1,         // Read-only use of the previous theme's saved colors, fonts and page settings.
		)
	);
}

/**
 * Get all options (merged with defaults). Cached per request.
 *
 * @param bool $refresh Re-read from the database.
 * @return array
 */
function s21nz_options( $refresh = false ) {
	static $cache = null;
	if ( null === $cache || $refresh ) {
		$saved = get_option( S21NZ_OPTION, array() );
		$cache = s21nz_merge_defaults( is_array( $saved ) ? $saved : array() );
	}
	return $cache;
}

function s21nz_merge_defaults( $saved ) {
	$defaults = s21nz_defaults();
	if ( isset( $saved['astra_bridge'] ) && ! isset( $saved['theme_bridge'] ) ) { // Key used before 1.5.
		$saved['theme_bridge'] = $saved['astra_bridge'];
	}
	$merged   = array_merge( $defaults, array_intersect_key( $saved, $defaults ) );
	$merged['social'] = array_merge( $defaults['social'], is_array( $merged['social'] ) ? $merged['social'] : array() );
	return $merged;
}

function s21nz_opt( $key ) {
	$o = s21nz_options();
	return isset( $o[ $key ] ) ? $o[ $key ] : null;
}

/* --------------------------------------------------------------------------
 * Sanitizing
 * ----------------------------------------------------------------------- */

function s21nz_sanitize_choice( $value, $choices, $default ) {
	return in_array( $value, $choices, true ) ? $value : $default;
}

function s21nz_sanitize_color( $value, $default ) {
	$c = sanitize_hex_color( $value );
	return $c ? $c : $default;
}

function s21nz_sanitize_int( $value, $min, $max, $default ) {
	if ( ! is_numeric( $value ) ) {
		return $default;
	}
	return max( $min, min( $max, (int) $value ) );
}

/**
 * Font-family stack: letters, digits, spaces, commas, quotes and hyphens only.
 */
function s21nz_sanitize_font( $value ) {
	$value = is_string( $value ) ? trim( wp_strip_all_tags( $value ) ) : '';
	return preg_replace( '/[^A-Za-z0-9 ,\'"\-]/', '', $value );
}

/**
 * Validate a builder layout: known zones, known elements, each element once.
 *
 * @param mixed  $layout Raw layout.
 * @param string $area   desktop | mobile | footer.
 * @return array
 */
function s21nz_sanitize_layout( $layout, $area ) {
	$zones   = s21nz_builder_zones();
	$allowed = s21nz_builder_elements();
	$clean   = s21nz_empty_layout( $area );
	$used    = array();

	if ( ! is_array( $layout ) ) {
		return $clean;
	}
	foreach ( $zones[ $area ] as $zone ) {
		if ( empty( $layout[ $zone ] ) || ! is_array( $layout[ $zone ] ) ) {
			continue;
		}
		foreach ( $layout[ $zone ] as $el ) {
			$el = sanitize_key( $el );
			if ( in_array( $el, $allowed[ $area ], true ) && ! isset( $used[ $el ] ) ) {
				// The toggle only makes sense in a visible mobile row, not inside the drawer.
				if ( 'toggle' === $el && 'drawer' === $zone ) {
					continue;
				}
				$clean[ $zone ][] = $el;
				$used[ $el ]      = true;
			}
		}
	}

	// A drawer with content but no way to open it: add the toggle.
	if ( 'mobile' === $area && ! empty( $clean['drawer'] ) && ! isset( $used['toggle'] ) ) {
		$clean['main_right'][] = 'toggle';
	}
	return $clean;
}

/**
 * Fields owned by each admin tab. Checkboxes are listed separately so an
 * unchecked box saves as 0.
 */
function s21nz_tab_fields() {
	return s21nz_extra_tab_fields( array(
		'general'      => array(
			'fields'     => array( 'container_width', 'post_layout', 'page_layout', 'archive_layout', 'page_title', 'color_primary', 'color_text', 'color_heading', 'color_bg', 'color_border', 'font_body', 'font_heading', 'font_size' ),
			'checkboxes' => array( 'scroll_top', 'narrow_content' ),
		),
		'header'       => array(
			'fields'     => array( 'header_bg', 'header_text', 'logo_width', 'logo_width_mobile', 'sticky', 'transparent', 'tablet_layout', 'button1_text', 'button1_url', 'button1_style', 'button2_text', 'button2_url', 'button2_style', 'header_html', 'social', 'header_layout', 'topbar_text', 'social_style' ),
			'checkboxes' => array( 'button1_new_tab', 'button2_new_tab', 'social_new_tab', 'logo_title', 'header_full_width', 'social_labels', 'topbar' ),
		),
		'footer'       => array(
			'fields'     => array( 'footer_bg', 'footer_text', 'footer_widget_cols', 'footer_layout', 'copyright', 'footer_html' ),
			'checkboxes' => array( 'show_credit', 'footer_on' ),
		),
		'integrations' => array(
			'fields'     => array( 'elementor_mode' ),
			'checkboxes' => array( 'theme_bridge' ),
		),
	) );
}

/**
 * Settings API sanitize callback.
 *
 * When the form posts a `_tab`, only that tab's fields are replaced and the
 * rest of the stored settings are kept. Without `_tab` the whole array is
 * re-sanitized (idempotent: WordPress may call this twice on first save).
 *
 * @param mixed $input Raw input.
 * @return array
 */
function s21nz_sanitize_options( $input ) {
	$input    = is_array( $input ) ? wp_unslash( $input ) : array();
	$defaults = s21nz_defaults();
	$tabs     = s21nz_tab_fields();

	if ( isset( $input['_tab'] ) && isset( $tabs[ $input['_tab'] ] ) ) {
		// Only a single-tab save needs the stored values (to keep the other
		// tabs). Reading them anywhere else would loop inside the Customizer
		// preview, where get_option() itself runs this sanitizer.
		$stored  = get_option( S21NZ_OPTION, array() );
		$current = s21nz_merge_defaults( is_array( $stored ) ? $stored : array() );
		$tab     = $tabs[ $input['_tab'] ];
		$raw     = $current;
		foreach ( $tab['fields'] as $f ) {
			if ( isset( $input[ $f ] ) ) {
				$raw[ $f ] = $input[ $f ];
			}
		}
		foreach ( $tab['checkboxes'] as $f ) {
			$raw[ $f ] = empty( $input[ $f ] ) ? 0 : 1;
		}
		// Builder layouts arrive as JSON from the admin builder.
		if ( 'header' === $input['_tab'] && isset( $input['header_layout_json'] ) ) {
			$decoded = json_decode( (string) $input['header_layout_json'], true );
			if ( is_array( $decoded ) ) {
				$raw['header_layout'] = $decoded;
			}
		}
		if ( 'footer' === $input['_tab'] && isset( $input['footer_layout_json'] ) ) {
			$decoded = json_decode( (string) $input['footer_layout_json'], true );
			if ( is_array( $decoded ) ) {
				$raw['footer_layout'] = $decoded;
			}
		}
	} else {
		$raw = s21nz_merge_defaults( $input );
	}

	$o = array();
	$o['container_width'] = s21nz_sanitize_int( $raw['container_width'], 640, 2400, $defaults['container_width'] );
	foreach ( array( 'post_layout', 'page_layout', 'archive_layout' ) as $k ) {
		$o[ $k ] = s21nz_sanitize_choice( $raw[ $k ], array( 'right', 'left', 'none' ), $defaults[ $k ] );
	}
	$o['page_title'] = s21nz_sanitize_choice( $raw['page_title'], array( 'show', 'hide_builder', 'hide' ), 'show' );
	foreach ( array( 'color_primary', 'color_text', 'color_heading', 'color_bg', 'color_border', 'header_bg', 'header_text', 'footer_bg', 'footer_text' ) as $k ) {
		$o[ $k ] = s21nz_sanitize_color( $raw[ $k ], $defaults[ $k ] );
	}
	$o['font_body']         = s21nz_sanitize_font( $raw['font_body'] );
	$o['font_heading']      = s21nz_sanitize_font( $raw['font_heading'] );
	$o['font_size']         = s21nz_sanitize_int( $raw['font_size'], 12, 24, $defaults['font_size'] );
	$o['narrow_content']    = empty( $raw['narrow_content'] ) ? 0 : 1;
	$o['scroll_top']        = empty( $raw['scroll_top'] ) ? 0 : 1;
	$o['logo_width']        = s21nz_sanitize_int( $raw['logo_width'], 40, 600, $defaults['logo_width'] );
	$o['logo_width_mobile'] = s21nz_sanitize_int( $raw['logo_width_mobile'], 40, 400, $defaults['logo_width_mobile'] );
	$o['header_full_width'] = empty( $raw['header_full_width'] ) ? 0 : 1;
	$o['logo_title']        = empty( $raw['logo_title'] ) ? 0 : 1;
	$o['sticky']            = s21nz_sanitize_choice( $raw['sticky'], array( 'off', 'desktop', 'mobile', 'both' ), 'off' );
	$o['transparent']       = s21nz_sanitize_choice( $raw['transparent'], array( 'off', 'front', 'all' ), 'off' );
	$o['tablet_layout']     = s21nz_sanitize_choice( $raw['tablet_layout'], array( 'mobile', 'desktop' ), 'mobile' );
	foreach ( array( 'button1', 'button2' ) as $b ) {
		$o[ $b . '_text' ]    = sanitize_text_field( $raw[ $b . '_text' ] );
		$o[ $b . '_url' ]     = esc_url_raw( $raw[ $b . '_url' ] );
		$o[ $b . '_style' ]   = s21nz_sanitize_choice( $raw[ $b . '_style' ], array( 'solid', 'outline', 'link' ), 'solid' );
		$o[ $b . '_new_tab' ] = empty( $raw[ $b . '_new_tab' ] ) ? 0 : 1;
	}
	$o['header_html'] = wp_kses_post( $raw['header_html'] );
	$o['topbar']      = empty( $raw['topbar'] ) ? 0 : 1;
	$o['social_style'] = s21nz_sanitize_choice( isset( $raw['social_style'] ) ? $raw['social_style'] : 'outline', array( 'outline', 'brand' ), 'outline' );
	$o['topbar_text'] = sanitize_text_field( isset( $raw['topbar_text'] ) ? $raw['topbar_text'] : '' );
	$o['footer_html'] = wp_kses_post( $raw['footer_html'] );
	$o['copyright']   = wp_kses_post( $raw['copyright'] );

	$o['social'] = array();
	foreach ( array_keys( s21nz_social_networks() ) as $net ) {
		$val = isset( $raw['social'][ $net ] ) ? trim( (string) $raw['social'][ $net ] ) : '';
		if ( 'email' === $net ) {
			$val = sanitize_email( str_replace( 'mailto:', '', $val ) );
		} else {
			$val = esc_url_raw( $val );
		}
		$o['social'][ $net ] = $val;
	}
	$o['social_labels']  = empty( $raw['social_labels'] ) ? 0 : 1;
	$o['social_new_tab'] = empty( $raw['social_new_tab'] ) ? 0 : 1;

	$hl                     = is_array( $raw['header_layout'] ) ? $raw['header_layout'] : array();
	$o['header_layout']     = array(
		'desktop' => s21nz_sanitize_layout( isset( $hl['desktop'] ) ? $hl['desktop'] : array(), 'desktop' ),
		'mobile'  => s21nz_sanitize_layout( isset( $hl['mobile'] ) ? $hl['mobile'] : array(), 'mobile' ),
	);
	$o['footer_layout']      = s21nz_sanitize_layout( $raw['footer_layout'], 'footer' );
	$o['footer_widget_cols'] = s21nz_sanitize_int( $raw['footer_widget_cols'], 0, 4, $defaults['footer_widget_cols'] );
	$o['footer_on']          = empty( $raw['footer_on'] ) ? 0 : 1;
	$o['show_credit']        = empty( $raw['show_credit'] ) ? 0 : 1;
	$o['elementor_mode']     = s21nz_sanitize_choice( $raw['elementor_mode'], array( 'auto', 'native', 'builder' ), 'auto' );
	$o['theme_bridge']       = empty( $raw['theme_bridge'] ) ? 0 : 1;
	s21nz_extra_sanitize( $raw, $o );

	return $o;
}

/**
 * Is Elementor (free) active in this request?
 */
function s21nz_elementor_active() {
	return defined( 'ELEMENTOR_VERSION' );
}

function s21nz_elementor_pro_active() {
	return defined( 'ELEMENTOR_PRO_VERSION' );
}
