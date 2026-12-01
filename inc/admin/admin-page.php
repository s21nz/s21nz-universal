<?php
/**
 * S21NZ Universal (left admin menu) admin page.
 * Admin assets load ONLY on this screen.
 *
 * @package S21NZ_Universal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Top-level admin menu right below Dashboard, with one
 * sub-item per settings tab.
 */
function s21nz_admin_menu() {
	$icon = 'data:image/svg+xml;base64,' . base64_encode( '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="4"/><path d="M3 9h18M9 21V9"/></svg>' );
	$hook = add_menu_page(
		__( 'S21NZ Universal', 's21nz-universal' ),
		__( 'S21NZ Universal', 's21nz-universal' ),
		'edit_theme_options',
		's21nz-universal',
		's21nz_admin_render',
		$icon,
		2.1
	);
	add_action( 'admin_print_styles-' . $hook, 's21nz_admin_assets' );

	foreach ( s21nz_admin_tabs() as $tab => $label ) {
		add_submenu_page(
			's21nz-universal',
			$label,
			$label,
			'edit_theme_options',
			'general' === $tab ? 's21nz-universal' : 's21nz-universal&tab=' . $tab,
			's21nz_admin_render'
		);
	}
}
add_action( 'admin_menu', 's21nz_admin_menu' );

/**
 * Highlight the sub-item of the open tab.
 *
 * @param string|null $submenu_file Current submenu file.
 * @return string|null
 */
function s21nz_admin_submenu_file( $submenu_file ) {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- navigation only.
	if ( isset( $_GET['page'] ) && 's21nz-universal' === $_GET['page'] && ! empty( $_GET['tab'] ) && 'general' !== $_GET['tab'] ) {
		return 's21nz-universal&tab=' . sanitize_key( wp_unslash( $_GET['tab'] ) );
	}
	return $submenu_file;
}
add_filter( 'submenu_file', 's21nz_admin_submenu_file' );

/**
 * Old address (S21NZ Universal (left admin menu), before 1.1.1) → new menu.
 */
function s21nz_admin_old_url_redirect() {
	global $pagenow;
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- redirect only.
	if ( 'themes.php' === $pagenow && isset( $_GET['page'] ) && 's21nz-universal' === $_GET['page'] ) {
		$args = array( 'page' => 's21nz-universal' );
		foreach ( array( 'tab', 'recorded', 'imported' ) as $k ) {
			if ( isset( $_GET[ $k ] ) ) {
				$args[ $k ] = sanitize_key( wp_unslash( $_GET[ $k ] ) );
			}
		}
		wp_safe_redirect( add_query_arg( $args, admin_url( 'admin.php' ) ) );
		exit;
	}
}
add_action( 'admin_init', 's21nz_admin_old_url_redirect', 1 );

function s21nz_admin_register() {
	register_setting(
		's21nz_universal',
		S21NZ_OPTION,
		array(
			'type'              => 'array',
			'sanitize_callback' => 's21nz_sanitize_options',
			'default'           => array(),
			'show_in_rest'      => false,
		)
	);
}
add_action( 'admin_init', 's21nz_admin_register' );

// Saving theme settings needs edit_theme_options, same as the menu.
add_filter(
	'option_page_capability_s21nz_universal',
	function () {
		return 'edit_theme_options';
	}
);

function s21nz_admin_assets() {
	wp_enqueue_style( 's21nz-admin', S21NZ_URI . '/assets/css/admin.css', array(), s21nz_asset_ver( 'assets/css/admin.css' ) );
	wp_enqueue_script( 's21nz-admin', S21NZ_URI . '/assets/js/admin.js', array(), s21nz_asset_ver( 'assets/js/admin.js' ), true );
}

/**
 * One-time notice after activation, pointing to the compatibility report.
 */
function s21nz_admin_welcome_notice() {
	if ( ! get_option( 's21nz_universal_show_welcome' ) || ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	$screen = get_current_screen();
	if ( $screen && in_array( $screen->id, array( 'toplevel_page_s21nz-universal', 'appearance_page_s21nz-universal' ), true ) ) {
		delete_option( 's21nz_universal_show_welcome' );
		return;
	}
	echo '<div class="notice notice-info"><p><strong>S21NZ Universal</strong> — ';
	echo esc_html__( 'No content was changed by activating this theme. Please run the compatibility report to find anything that depended on the previous theme.', 's21nz-universal' );
	echo ' <a class="button button-primary" href="' . esc_url( admin_url( 'admin.php?page=s21nz-universal&tab=compatibility' ) ) . '">' . esc_html__( 'Open compatibility report', 's21nz-universal' ) . '</a></p></div>';
}
add_action( 'admin_notices', 's21nz_admin_welcome_notice' );

/* --------------------------------------------------------------------------
 * Field helpers
 * ----------------------------------------------------------------------- */

function s21nz_name( $key, $sub = null ) {
	return S21NZ_OPTION . '[' . $key . ']' . ( null !== $sub ? '[' . $sub . ']' : '' );
}

function s21nz_f_select( $key, $label, $choices, $desc = '' ) {
	$val = s21nz_opt( $key );
	echo '<tr><th scope="row"><label for="s21-' . esc_attr( $key ) . '">' . esc_html( $label ) . '</label></th><td><select id="s21-' . esc_attr( $key ) . '" name="' . esc_attr( s21nz_name( $key ) ) . '">';
	foreach ( $choices as $v => $l ) {
		echo '<option value="' . esc_attr( $v ) . '"' . selected( (string) $val, (string) $v, false ) . '>' . esc_html( $l ) . '</option>';
	}
	echo '</select>';
	if ( $desc ) {
		echo '<p class="description">' . esc_html( $desc ) . '</p>';
	}
	echo '</td></tr>';
}

function s21nz_f_text( $key, $label, $type = 'text', $desc = '', $attrs = '' ) {
	$val = s21nz_opt( $key );
	echo '<tr><th scope="row"><label for="s21-' . esc_attr( $key ) . '">' . esc_html( $label ) . '</label></th><td>';
	echo '<input class="regular-text" type="' . esc_attr( $type ) . '" id="s21-' . esc_attr( $key ) . '" name="' . esc_attr( s21nz_name( $key ) ) . '" value="' . esc_attr( $val ) . '" ' . $attrs . '>'; // phpcs:ignore WordPress.Security.EscapeOutput -- static attrs.
	if ( $desc ) {
		echo '<p class="description">' . esc_html( $desc ) . '</p>';
	}
	echo '</td></tr>';
}

function s21nz_f_color( $key, $label ) {
	$val = s21nz_opt( $key );
	echo '<tr><th scope="row"><label for="s21-' . esc_attr( $key ) . '">' . esc_html( $label ) . '</label></th><td>';
	echo '<input type="color" id="s21-' . esc_attr( $key ) . '" name="' . esc_attr( s21nz_name( $key ) ) . '" value="' . esc_attr( $val ) . '"> <code>' . esc_html( $val ) . '</code></td></tr>';
}

function s21nz_f_check( $key, $label, $desc = '' ) {
	echo '<tr><th scope="row">' . esc_html( $label ) . '</th><td><label><input type="checkbox" name="' . esc_attr( s21nz_name( $key ) ) . '" value="1"' . checked( (int) s21nz_opt( $key ), 1, false ) . '> ' . esc_html( $desc ? $desc : __( 'Enabled', 's21nz-universal' ) ) . '</label></td></tr>';
}

function s21nz_f_textarea( $key, $label, $desc = '' ) {
	echo '<tr><th scope="row"><label for="s21-' . esc_attr( $key ) . '">' . esc_html( $label ) . '</label></th><td><textarea class="large-text code" rows="3" id="s21-' . esc_attr( $key ) . '" name="' . esc_attr( s21nz_name( $key ) ) . '">' . esc_textarea( s21nz_opt( $key ) ) . '</textarea>';
	if ( $desc ) {
		echo '<p class="description">' . esc_html( $desc ) . '</p>';
	}
	echo '</td></tr>';
}

/* --------------------------------------------------------------------------
 * Page
 * ----------------------------------------------------------------------- */

function s21nz_admin_tabs() {
	return array(
		'templates'     => __( 'Templates', 's21nz-universal' ),
		'general'       => __( 'General', 's21nz-universal' ),
		'header'        => __( 'Header Builder', 's21nz-universal' ),
		'footer'        => __( 'Footer Builder', 's21nz-universal' ),
		'blog'          => __( 'Blog & Posts', 's21nz-universal' ),
		'integrations'  => __( 'Integrations', 's21nz-universal' ),
		'compatibility' => __( 'Compatibility & Tools', 's21nz-universal' ),
	);
}

function s21nz_admin_render() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	$tabs = s21nz_admin_tabs();
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- tab navigation only.
	$tab = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'general';
	$tab = isset( $tabs[ $tab ] ) ? $tab : 'general';

	echo '<div class="wrap s21-admin">';
	echo '<h1>' . esc_html__( 'S21NZ Universal', 's21nz-universal' ) . ' <span class="s21-ver">' . esc_html( S21NZ_VERSION ) . '</span></h1>';
	echo '<p><a class="button button-primary" href="' . esc_url( admin_url( 'customize.php?autofocus[panel]=s21nz_panel' ) ) . '">' . esc_html__( 'Customize with live preview', 's21nz-universal' ) . ' →</a> <a class="button" href="' . esc_url( admin_url( 'customize.php?autofocus[panel]=nav_menus' ) ) . '">' . esc_html__( 'Edit menus (drag & drop, live preview)', 's21nz-universal' ) . '</a></p>';
	settings_errors();
	echo '<nav class="nav-tab-wrapper">';
	foreach ( $tabs as $k => $label ) {
		echo '<a class="nav-tab' . ( $k === $tab ? ' nav-tab-active' : '' ) . '" href="' . esc_url( admin_url( 'admin.php?page=s21nz-universal&tab=' . $k ) ) . '">' . esc_html( $label ) . '</a>';
	}
	echo '</nav>';

	if ( 'compatibility' === $tab ) {
		s21nz_admin_tab_compatibility();
	} elseif ( 'templates' === $tab ) {
		s21nz_admin_tab_templates();
	} else {
		echo '<form method="post" action="options.php" class="s21-form" data-tab="' . esc_attr( $tab ) . '">';
		settings_fields( 's21nz_universal' );
		echo '<input type="hidden" name="' . esc_attr( s21nz_name( '_tab' ) ) . '" value="' . esc_attr( $tab ) . '">';
		call_user_func( 's21nz_admin_tab_' . $tab );
		submit_button();
		echo '</form>';
	}
	s21nz_admin_about();
	echo '</div>';
}

function s21nz_admin_tab_general() {
	$layouts = array(
		'right' => __( 'Right sidebar', 's21nz-universal' ),
		'left'  => __( 'Left sidebar', 's21nz-universal' ),
		'none'  => __( 'No sidebar', 's21nz-universal' ),
	);
	echo '<h2>' . esc_html__( 'Layout', 's21nz-universal' ) . '</h2><table class="form-table" role="presentation">';
	s21nz_f_text( 'container_width', __( 'Container width (px)', 's21nz-universal' ), 'number', '', 'min="640" max="2400"' );
	s21nz_f_select( 'post_layout', __( 'Posts', 's21nz-universal' ), $layouts );
	s21nz_f_select( 'page_layout', __( 'Pages', 's21nz-universal' ), $layouts );
	s21nz_f_select( 'archive_layout', __( 'Blog & archives', 's21nz-universal' ), $layouts, __( 'Pages built with Elementor are always shown full width unless set otherwise on the page.', 's21nz-universal' ) );
	s21nz_f_select(
		'page_title',
		__( 'Page titles', 's21nz-universal' ),
		array(
			'show'         => __( 'Show', 's21nz-universal' ),
			'hide_builder' => __( 'Hide on pages built with Elementor', 's21nz-universal' ),
			'hide'         => __( 'Hide on all pages', 's21nz-universal' ),
		),
		__( 'Pages only (posts always show their title). Can still be changed per page in the S21NZ Layout box.', 's21nz-universal' )
	);
	echo '</table><h2>' . esc_html__( 'Site layout & titles', 's21nz-universal' ) . '</h2><table class="form-table" role="presentation">';
	s21nz_extra_fields( 'general', 'site' );
	echo '</table><h2>' . esc_html__( 'Colors', 's21nz-universal' ) . '</h2><table class="form-table" role="presentation">';
	s21nz_f_color( 'color_primary', __( 'Primary / links', 's21nz-universal' ) );
	s21nz_f_color( 'color_text', __( 'Text', 's21nz-universal' ) );
	s21nz_f_color( 'color_heading', __( 'Headings', 's21nz-universal' ) );
	s21nz_f_color( 'color_bg', __( 'Background', 's21nz-universal' ) );
	s21nz_f_color( 'color_border', __( 'Borders', 's21nz-universal' ) );
	echo '</table><h2>' . esc_html__( 'Typography', 's21nz-universal' ) . '</h2><table class="form-table" role="presentation">';
	s21nz_extra_fields( 'general', 'type' );
	s21nz_f_text( 'font_body', __( 'Body font family', 's21nz-universal' ), 'text', __( 'Empty = fast system fonts. The theme loads no web fonts; enter a family the site already loads (for example through Elementor), e.g. Roboto, sans-serif.', 's21nz-universal' ) );
	s21nz_f_text( 'font_heading', __( 'Heading font family', 's21nz-universal' ) );
	s21nz_f_text( 'font_size', __( 'Base font size (px)', 's21nz-universal' ), 'number', '', 'min="12" max="24"' );
	echo '</table><h2>' . esc_html__( 'Extras', 's21nz-universal' ) . '</h2><table class="form-table" role="presentation">';
	s21nz_f_check( 'scroll_top', __( 'Scroll-to-top button', 's21nz-universal' ) );
	s21nz_f_check( 'narrow_content', __( 'Narrow reading width', 's21nz-universal' ), __( 'Limit no-sidebar posts/pages to 820px (off = full container width)', 's21nz-universal' ) );
	echo '</table>';
}

/**
 * Drag & drop builder markup. JS (assets/js/admin.js) only moves chips and
 * serializes them into the hidden JSON field; the server re-validates.
 *
 * @param string $area     desktop | mobile | footer.
 * @param array  $layout   Current layout.
 * @param string $json_key Group key used by admin.js.
 */
function s21nz_admin_builder( $area, $layout ) {
	$zones    = s21nz_builder_zones();
	$elements = s21nz_builder_elements();
	$labels   = s21nz_element_labels();
	$used     = array();
	foreach ( $layout as $items ) {
		foreach ( (array) $items as $el ) {
			$used[ $el ] = true;
		}
	}
	$zone_names = array();
	foreach ( $zones[ $area ] as $z ) {
		$zone_names[ $z ] = ucwords( str_replace( '_', ' · ', $z ) );
	}
	$zone_names['_pool'] = __( 'Not used', 's21nz-universal' );

	$chip = function ( $el, $zone ) use ( $labels, $zone_names ) {
		$out  = '<li class="s21b-chip" draggable="true" data-el="' . esc_attr( $el ) . '"><span class="s21b-grip" aria-hidden="true">⋮⋮</span><span class="s21b-label">' . esc_html( $labels[ $el ] ) . '</span>';
		/* translators: %s: element name */
		$out .= '<select class="s21b-move" aria-label="' . esc_attr( sprintf( __( 'Move %s to', 's21nz-universal' ), $labels[ $el ] ) ) . '">';
		foreach ( $zone_names as $z => $zl ) {
			$out .= '<option value="' . esc_attr( $z ) . '"' . selected( $z, $zone, false ) . '>' . esc_html( $zl ) . '</option>';
		}
		return $out . '</select></li>';
	};

	echo '<div class="s21b-area" data-area="' . esc_attr( $area ) . '">';
	$rows = array();
	foreach ( $zones[ $area ] as $z ) {
		$row            = 'drawer' === $z ? 'drawer' : strtok( $z, '_' );
		$rows[ $row ][] = $z;
	}
	foreach ( $rows as $row => $row_zones ) {
		echo '<div class="s21b-row s21b-row--' . esc_attr( $row ) . '">';
		foreach ( $row_zones as $z ) {
			echo '<div class="s21b-zone" data-zone="' . esc_attr( $z ) . '"><span class="s21b-zone-label">' . esc_html( $zone_names[ $z ] ) . '</span><ul class="s21b-list">';
			foreach ( isset( $layout[ $z ] ) ? (array) $layout[ $z ] : array() as $el ) {
				echo $chip( $el, $z ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in closure.
			}
			echo '</ul></div>';
		}
		echo '</div>';
	}
	echo '<div class="s21b-zone s21b-pool" data-zone="_pool"><span class="s21b-zone-label">' . esc_html__( 'Available elements (drag into a zone above)', 's21nz-universal' ) . '</span><ul class="s21b-list">';
	foreach ( $elements[ $area ] as $el ) {
		if ( empty( $used[ $el ] ) ) {
			echo $chip( $el, '_pool' ); // phpcs:ignore WordPress.Security.EscapeOutput
		}
	}
	echo '</ul></div></div>';
}

function s21nz_admin_tab_header() {
	$layout = s21nz_opt( 'header_layout' );
	echo '<p>' . esc_html__( 'Drag elements between zones (or use each element\'s "Move to" list). Empty rows are not output on the site. This builder loads only here in the admin; the site gets plain PHP-rendered HTML.', 's21nz-universal' ) . '</p>';
	if ( s21nz_elementor_pro_active() || defined( 'HFE_VER' ) ) {
		echo '<div class="notice notice-info inline"><p>' . esc_html__( 'An Elementor header/footer template, when one applies to a page, replaces this native header there (Integrations → Elementor controls this). There is never more than one header.', 's21nz-universal' ) . '</p></div>';
	}
	echo '<h2>' . esc_html__( 'Desktop', 's21nz-universal' ) . '</h2>';
	s21nz_admin_builder( 'desktop', $layout['desktop'] );
	echo '<h2>' . esc_html__( 'Mobile', 's21nz-universal' ) . '</h2>';
	echo '<p class="description">' . esc_html__( 'The "Drawer" is the slide-out panel opened by the Menu Toggle.', 's21nz-universal' ) . '</p>';
	s21nz_admin_builder( 'mobile', $layout['mobile'] );
	echo '<input type="hidden" class="s21b-json" data-group="header" name="' . esc_attr( s21nz_name( 'header_layout_json' ) ) . '" value="' . esc_attr( wp_json_encode( $layout ) ) . '">';

	echo '<h2>' . esc_html__( 'Header settings', 's21nz-universal' ) . '</h2><table class="form-table" role="presentation">';
	s21nz_f_select(
		'tablet_layout',
		__( 'Tablet (768–1024px) uses', 's21nz-universal' ),
		array(
			'mobile'  => __( 'Mobile layout', 's21nz-universal' ),
			'desktop' => __( 'Desktop layout', 's21nz-universal' ),
		),
		__( 'Breakpoints match Elementor defaults (767px / 1024px).', 's21nz-universal' )
	);
	s21nz_f_select(
		'sticky',
		__( 'Sticky header', 's21nz-universal' ),
		array(
			'off'     => __( 'Off', 's21nz-universal' ),
			'desktop' => __( 'Desktop only', 's21nz-universal' ),
			'mobile'  => __( 'Mobile only', 's21nz-universal' ),
			'both'    => __( 'Desktop and mobile', 's21nz-universal' ),
		)
	);
	s21nz_f_select(
		'transparent',
		__( 'Transparent header', 's21nz-universal' ),
		array(
			'off'   => __( 'Off', 's21nz-universal' ),
			'front' => __( 'Front page only', 's21nz-universal' ),
			'all'   => __( 'All pages', 's21nz-universal' ),
		),
		__( 'Overlays the first section of the page. Can be changed per page in the S21NZ Layout box.', 's21nz-universal' )
	);
	s21nz_f_color( 'header_bg', __( 'Background', 's21nz-universal' ) );
	s21nz_f_color( 'header_text', __( 'Text', 's21nz-universal' ) );
	s21nz_f_text( 'logo_width', __( 'Logo width, desktop (px)', 's21nz-universal' ), 'number' );
	s21nz_f_text( 'logo_width_mobile', __( 'Logo width, mobile (px)', 's21nz-universal' ), 'number' );
	s21nz_f_check( 'header_full_width', __( 'Header width', 's21nz-universal' ), __( 'Full window width (instead of the content container width)', 's21nz-universal' ) );
	s21nz_f_check( 'logo_title', __( 'Site title', 's21nz-universal' ), __( 'Show the site title next to the logo image', 's21nz-universal' ) );
	echo '</table>';

	echo '<h2>' . esc_html__( 'Menu style', 's21nz-universal' ) . '</h2>';
	if ( wp_style_is( 'arsb-primary-menu', 'registered' ) || s21nz_is_plugin_active( 'arsb-primary-menu' ) ) {
		echo '<p class="description">' . esc_html__( 'ARSB Primary Menu is active: its icons, thumbnails and fonts are kept; the effects and colors below apply on top.', 's21nz-universal' ) . '</p>';
	}
	echo '<table class="form-table" role="presentation">';
	s21nz_extra_fields( 'header', 'menu' );
	echo '</table>';
	echo '<h2>' . esc_html__( 'Search', 's21nz-universal' ) . '</h2>';
	echo '<p class="description">' . esc_html__( 'Applies to the "Search" element in the builder above. Instant results use WordPress\'s own search (posts, pages and other public content); nothing is sent to other services.', 's21nz-universal' ) . '</p>';
	echo '<table class="form-table" role="presentation">';
	s21nz_extra_fields( 'header', 'search' );
	echo '</table>';
	echo '<h2>' . esc_html__( 'Buttons', 's21nz-universal' ) . '</h2><table class="form-table" role="presentation">';
	$styles = array(
		'solid'   => __( 'Solid', 's21nz-universal' ),
		'outline' => __( 'Outline', 's21nz-universal' ),
		'link'    => __( 'Text link', 's21nz-universal' ),
	);
	foreach ( array( 1, 2 ) as $n ) {
		/* translators: %d: button number */
		s21nz_f_text( 'button' . $n . '_text', sprintf( __( 'Button %d text', 's21nz-universal' ), $n ) );
		/* translators: %d: button number */
		s21nz_f_text( 'button' . $n . '_url', sprintf( __( 'Button %d link', 's21nz-universal' ), $n ), 'url' );
		/* translators: %d: button number */
		s21nz_f_select( 'button' . $n . '_style', sprintf( __( 'Button %d style', 's21nz-universal' ), $n ), $styles );
		/* translators: %d: button number */
		s21nz_f_check( 'button' . $n . '_new_tab', sprintf( __( 'Button %d', 's21nz-universal' ), $n ), __( 'Open in new tab', 's21nz-universal' ) );
	}
	echo '</table>';

	echo '<h2>' . esc_html__( 'Social icons & HTML', 's21nz-universal' ) . '</h2><table class="form-table" role="presentation">';
	$social = s21nz_opt( 'social' );
	foreach ( s21nz_social_networks() as $net => $label ) {
		echo '<tr><th scope="row"><label for="s21-social-' . esc_attr( $net ) . '">' . esc_html( $label ) . '</label></th><td><input class="regular-text" type="' . ( 'email' === $net ? 'email' : 'url' ) . '" id="s21-social-' . esc_attr( $net ) . '" name="' . esc_attr( s21nz_name( 'social', $net ) ) . '" value="' . esc_attr( $social[ $net ] ) . '"></td></tr>';
	}
	s21nz_f_check( 'social_labels', __( 'Social labels', 's21nz-universal' ), __( 'Show the network name next to each icon (e.g. Facebook)', 's21nz-universal' ) );
	s21nz_f_check( 'social_new_tab', __( 'Social links', 's21nz-universal' ), __( 'Open in new tab', 's21nz-universal' ) );
	s21nz_f_select( 'social_style', __( 'Social icon style', 's21nz-universal' ), array( 'outline' => __( 'Outline — simple line icons in one colour', 's21nz-universal' ), 'brand' => __( 'Brand — official colours (Facebook blue, YouTube red, WhatsApp green…)', 's21nz-universal' ) ), __( 'Used in the header, the top bar and the ARSB Homepage footer.', 's21nz-universal' ) );
	s21nz_f_check( 'topbar', __( 'Top bar', 's21nz-universal' ), __( 'Show a thin bar above the header with the text below and the social icons (only the links filled in above). It scrolls away with the page.', 's21nz-universal' ) );
	s21nz_f_text( 'topbar_text', __( 'Top bar text', 's21nz-universal' ), 'text', __( 'Left side of the top bar, e.g. club call sign and city. Hidden on phones.', 's21nz-universal' ) );
	s21nz_f_textarea( 'header_html', __( 'Header HTML / Text', 's21nz-universal' ), __( 'Basic HTML and shortcodes allowed (e.g. a phone number or notice).', 's21nz-universal' ) );
	echo '</table>';
	echo '<p class="description">' . esc_html__( 'Mega menu: list the item in "Mega menu items" above, or add the CSS class s21-mega to a top-level item (Appearance → Menus → Screen Options → CSS Classes). Its sub-items are shown in columns. Optional classes on sub-items: s21-mega-heading starts a new column with that heading (use a Custom Link with # as the URL), s21-mega-feature makes a highlighted card. Compact style: add s21-keep to items that should stay visible next to the Menu button.', 's21nz-universal' ) . '</p>';
}

function s21nz_admin_tab_footer() {
	echo '<table class="form-table" role="presentation">';
	s21nz_f_check( 'footer_on', __( 'Theme footer', 's21nz-universal' ), __( 'Show the theme footer (untick when pages already have their own footer, e.g. from the ARSB Homepage plugin or Elementor)', 's21nz-universal' ) );
	s21nz_extra_fields( 'footer', 'footer' );
	echo '</table>';
	echo '<h2>' . esc_html__( 'Ready-made footer columns', 's21nz-universal' ) . '</h2>';
	echo '<p class="description">' . esc_html__( 'Column 1: logo, about text and the social icons from Header Builder. Columns 2–3: menus assigned to "Footer Menu" and "Footer Menu 2" (Appearance → Menus → Manage Locations). Column 4: contact details. Empty columns are skipped.', 's21nz-universal' ) . '</p>';
	echo '<table class="form-table" role="presentation">';
	s21nz_extra_fields( 'footer', 'simple' );
	echo '</table>';
	echo '<h2>' . esc_html__( 'Footer widgets (when "Widgets" is selected above)', 's21nz-universal' ) . '</h2><table class="form-table" role="presentation">';
	s21nz_f_select(
		'footer_widget_cols',
		__( 'Widget columns', 's21nz-universal' ),
		array(
			0 => __( 'None', 's21nz-universal' ),
			1 => '1',
			2 => '2',
			3 => '3',
			4 => '4',
		),
		__( 'Add widgets under Appearance → Widgets → Footer Column 1–4. Columns stack on tablet and mobile.', 's21nz-universal' )
	);
	echo '</table><h2>' . esc_html__( 'Footer bar', 's21nz-universal' ) . '</h2>';
	$layout = s21nz_opt( 'footer_layout' );
	s21nz_admin_builder( 'footer', $layout );
	echo '<input type="hidden" class="s21b-json" data-group="footer" name="' . esc_attr( s21nz_name( 'footer_layout_json' ) ) . '" value="' . esc_attr( wp_json_encode( $layout ) ) . '">';
	echo '<table class="form-table" role="presentation">';
	s21nz_f_textarea( 'copyright', __( 'Copyright text', 's21nz-universal' ), __( 'Placeholders: {year} {site}', 's21nz-universal' ) );
	s21nz_f_check( 'show_credit', __( 'Theme credit', 's21nz-universal' ), __( 'Show "Theme by S21NZ" in the footer', 's21nz-universal' ) );
	s21nz_f_textarea( 'footer_html', __( 'Footer HTML / Text', 's21nz-universal' ) );
	s21nz_f_color( 'footer_bg', __( 'Background', 's21nz-universal' ) );
	s21nz_f_color( 'footer_text', __( 'Text', 's21nz-universal' ) );
	echo '</table>';
}

function s21nz_admin_tab_blog() {
	echo '<h2>' . esc_html__( 'Blog & archive pages', 's21nz-universal' ) . '</h2>';
	echo '<p class="description">' . esc_html__( 'Used where the theme lists posts (blog, categories, tags, search). Archives designed with an Elementor Pro template keep that design.', 's21nz-universal' ) . '</p>';
	echo '<table class="form-table" role="presentation">';
	s21nz_extra_fields( 'blog', 'archive' );
	echo '</table><h2>' . esc_html__( 'Single posts', 's21nz-universal' ) . '</h2><table class="form-table" role="presentation">';
	s21nz_extra_fields( 'blog', 'single' );
	echo '</table>';
}

/**
 * Is a plugin (by folder name) active? Admin-only helper.
 *
 * @param string $folder Plugin folder.
 * @return bool
 */
function s21nz_is_plugin_active( $folder ) {
	foreach ( (array) get_option( 'active_plugins', array() ) as $file ) {
		if ( 0 === strpos( $file, $folder . '/' ) ) {
			return true;
		}
	}
	return false;
}

function s21nz_admin_tab_integrations() {
	$mode = s21nz_opt( 'elementor_mode' );
	echo '<h2>' . esc_html__( 'Elementor', 's21nz-universal' ) . '</h2>';
	if ( s21nz_elementor_active() ) {
		echo '<p>' . esc_html( sprintf( 'Elementor %s', ELEMENTOR_VERSION ) . ( s21nz_elementor_pro_active() ? sprintf( ' · Elementor Pro %s', ELEMENTOR_PRO_VERSION ) : '' ) . ( defined( 'HFE_VER' ) ? sprintf( ' · Header Footer Elementor %s', HFE_VER ) : '' ) ) . '</p>';
	} else {
		echo '<p>' . esc_html__( 'Elementor is not active. No Elementor integration code is loaded; this setting takes effect if Elementor is activated later.', 's21nz-universal' ) . '</p>';
	}

	$modes = array(
		'auto'    => array( __( 'Auto Detect (recommended, default)', 's21nz-universal' ), __( 'Uses an Elementor Pro / addon header, footer, single or archive template wherever its display conditions match, and the theme\'s own layout everywhere else. Pages built with Elementor are shown full width.', 's21nz-universal' ) ),
		'native'  => array( __( 'Native Theme Layout', 's21nz-universal' ), __( 'Always uses this theme\'s header, footer, single and archive layouts. Elementor templates are NOT deleted or edited — the theme just does not output them, and switching back restores them. Elementor page content still renders normally.', 's21nz-universal' ) ),
		'builder' => array( __( 'Elementor Theme Builder Integration', 's21nz-universal' ), __( 'Like Auto Detect, and pages built with Elementor are rendered edge-to-edge without the theme title, for sites designed entirely in Elementor.', 's21nz-universal' ) ),
	);
	echo '<fieldset class="s21-modes" data-current="' . esc_attr( $mode ) . '">';
	foreach ( $modes as $k => $m ) {
		echo '<label class="s21-mode"><input type="radio" name="' . esc_attr( s21nz_name( 'elementor_mode' ) ) . '" value="' . esc_attr( $k ) . '"' . checked( $mode, $k, false ) . '> <strong>' . esc_html( $m[0] ) . '</strong><span>' . esc_html( $m[1] ) . '</span></label>';
	}
	echo '</fieldset>';

	$conditions = get_option( 'elementor_pro_theme_builder_conditions', array() );
	$active     = array();
	if ( is_array( $conditions ) ) {
		foreach ( $conditions as $loc => $tpls ) {
			if ( is_array( $tpls ) && $tpls ) {
				$active[] = $loc . ' (' . count( $tpls ) . ')';
			}
		}
	}
	echo '<div class="notice notice-warning inline s21-mode-warning"><p><strong>' . esc_html__( 'Before changing the mode:', 's21nz-universal' ) . '</strong> ';
	echo esc_html__( 'switching to Native stops the theme from showing Elementor Theme Builder / addon headers, footers and single/archive templates, so affected pages will look different. Nothing is deleted. Try the change on a staging copy first.', 's21nz-universal' );
	if ( $active ) {
		echo '<br>' . esc_html__( 'Theme Builder templates with display conditions on this site:', 's21nz-universal' ) . ' <code>' . esc_html( implode( ', ', $active ) ) . '</code>';
	}
	echo '</p></div>';

	echo '<h2>' . esc_html__( 'Theme migration bridge', 's21nz-universal' ) . '</h2><table class="form-table" role="presentation">';
	s21nz_f_check( 'theme_bridge', __( 'Migration bridge', 's21nz-universal' ), __( 'Keep the previous theme\'s saved colors and fonts available to existing Elementor content, and honor its per-page settings (title, header, footer, sidebar, full width). Read-only.', 's21nz-universal' ) );
	echo '</table>';
	$palette = s21nz_bridge_palette();
	if ( $palette ) {
		echo '<p>' . esc_html__( 'Saved colors from the previous theme:', 's21nz-universal' ) . ' ';
		foreach ( $palette as $i => $c ) {
			echo '<span class="s21-swatch" style="background:' . esc_attr( $c ) . '" title="' . esc_attr( sprintf( 'Color %d: %s', $i + 1, $c ) ) . '"></span>';
		}
		echo '</p>';
	} else {
		echo '<p class="description">' . esc_html__( 'No saved colors from a previous theme (nothing to bridge).', 's21nz-universal' ) . '</p>';
	}
}

function s21nz_status_badge( $status ) {
	$labels = array(
		'compatible'   => __( 'Compatible', 's21nz-universal' ),
		'not-tested'   => __( 'Not Tested', 's21nz-universal' ),
		'incompatible' => __( 'Incompatible', 's21nz-universal' ),
		'inactive'     => __( 'Not active', 's21nz-universal' ),
		'ok'           => __( 'OK', 's21nz-universal' ),
		'warn'         => __( 'Check', 's21nz-universal' ),
		'info'         => __( 'Info', 's21nz-universal' ),
	);
	return '<span class="s21-badge s21-badge--' . esc_attr( $status ) . '">' . esc_html( isset( $labels[ $status ] ) ? $labels[ $status ] : $status ) . '</span>';
}

function s21nz_admin_tab_compatibility() {
	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- display flags only.
	if ( isset( $_GET['recorded'] ) ) {
		echo '<div class="notice notice-success"><p>' . esc_html__( 'This environment has been recorded as tested.', 's21nz-universal' ) . '</p></div>';
	}
	if ( isset( $_GET['imported'] ) ) {
		echo '<div class="notice notice-success"><p>' . esc_html__( 'Imported. The previous theme\'s own data was not changed.', 's21nz-universal' ) . '</p></div>';
	}
	// phpcs:enable

	s21nz_transfer_box();
	echo '<h2>' . esc_html__( 'Versions', 's21nz-universal' ) . '</h2>';
	echo '<p class="description">' . esc_html__( '"Compatible" is shown only for versions that were actually tested. Everything else is "Not Tested" until verified.', 's21nz-universal' ) . '</p>';
	echo '<table class="widefat striped s21-compat"><thead><tr><th>' . esc_html__( 'Component', 's21nz-universal' ) . '</th><th>' . esc_html__( 'Installed', 's21nz-universal' ) . '</th><th>' . esc_html__( 'Status', 's21nz-universal' ) . '</th><th>' . esc_html__( 'Notes', 's21nz-universal' ) . '</th></tr></thead><tbody>';
	echo '<tr><td>S21NZ Universal</td><td>' . esc_html( S21NZ_VERSION ) . '</td><td>—</td><td>' . esc_html__( 'This theme.', 's21nz-universal' ) . '</td></tr>';
	$matrix = s21nz_compat_matrix();
	foreach ( s21nz_compat_versions() as $key => $version ) {
		$s = s21nz_compat_status( $key, $version );
		echo '<tr><td>' . esc_html( $matrix[ $key ]['label'] ) . '</td><td>' . esc_html( null === $version ? '—' : $version ) . '</td><td>' . s21nz_status_badge( $s['status'] ) . '</td><td>' . esc_html( $s['note'] ) . '</td></tr>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
	foreach ( s21nz_compat_extra_checks() as $c ) {
		echo '<tr><td>' . esc_html( $c['label'] ) . '</td><td>—</td><td>' . s21nz_status_badge( $c['status'] ) . '</td><td>' . esc_html( $c['note'] ) . '</td></tr>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
	echo '</tbody></table>';

	if ( current_user_can( 'manage_options' ) ) {
		echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" class="s21-inline-form" data-confirm="' . esc_attr__( 'Only record this after testing every page type, Elementor pages, menus, mobile view and plugins on this exact environment. Continue?', 's21nz-universal' ) . '">';
		wp_nonce_field( 's21nz_record_tested' );
		echo '<input type="hidden" name="action" value="s21nz_record_tested">';
		submit_button( __( 'I completed the testing checklist here — record these versions as tested', 's21nz-universal' ), 'secondary', 'submit', false );
		echo '</form> ';
		echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" class="s21-inline-form">';
		wp_nonce_field( 's21nz_clear_tested' );
		echo '<input type="hidden" name="action" value="s21nz_clear_tested">';
		submit_button( __( 'Clear recorded tests', 's21nz-universal' ), 'link', 'submit', false );
		echo '</form>';
	}

	/* Theme-switch report */
	echo '<h2 id="s21-scan">' . esc_html__( 'Theme switch report', 's21nz-universal' ) . '</h2>';
	$prev = s21nz_previous_theme();
	echo '<p>' . ( $prev
		/* translators: 1: theme name, 2: version */
		? esc_html( sprintf( __( 'Previous theme: %1$s %2$s.', 's21nz-universal' ), $prev['name'], $prev['version'] ) )
		: esc_html__( 'No previous theme recorded.', 's21nz-universal' ) ) . ' ' . esc_html__( 'The scan only reads data. It looks for shortcodes, page templates, menus, widgets, Additional CSS and plugins that depended on the previous theme.', 's21nz-universal' ) . '</p>';

	if ( current_user_can( 'manage_options' ) ) {
		echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
		wp_nonce_field( 's21nz_scan' );
		echo '<input type="hidden" name="action" value="s21nz_scan">';
		submit_button( __( 'Run scan now', 's21nz-universal' ), 'primary', 'submit', false );
		echo '</form>';
	}

	$scan = get_option( 's21nz_universal_scan' );
	if ( ! is_array( $scan ) ) {
		return;
	}
	/* translators: 1: date, 2: number of posts, 3: seconds */
	echo '<p class="description">' . esc_html( sprintf( __( 'Last scan: %1$s · %2$d items with brackets scanned · %3$s s', 's21nz-universal' ), wp_date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), $scan['time'] ), $scan['scanned'], $scan['seconds'] ) ) . ( $scan['truncated'] ? ' · ' . esc_html__( 'limit reached (5,000) — results are partial', 's21nz-universal' ) : '' ) . '</p>';

	echo '<div class="s21-report">';

	// Shortcodes.
	echo '<h3>' . esc_html__( 'Unregistered shortcodes found in content', 's21nz-universal' ) . '</h3>';
	if ( $scan['shortcodes'] ) {
		echo '<p class="description">' . esc_html__( 'These appear as [tag] in content but nothing currently registers them. They may come from the previous theme, an inactive plugin — or just be bracketed text. Check the example pages.', 's21nz-universal' ) . '</p><table class="widefat striped"><thead><tr><th>Tag</th><th>' . esc_html__( 'Items', 's21nz-universal' ) . '</th><th>' . esc_html__( 'Examples', 's21nz-universal' ) . '</th></tr></thead><tbody>';
		foreach ( array_slice( $scan['shortcodes'], 0, 50, true ) as $tag => $info ) {
			$links = array();
			foreach ( $info['posts'] as $pid ) {
				$links[] = '<a href="' . esc_url( get_edit_post_link( $pid, 'url' ) ? get_edit_post_link( $pid, 'url' ) : get_permalink( $pid ) ) . '">#' . (int) $pid . '</a>';
			}
			echo '<tr><td><code>[' . esc_html( $tag ) . ']</code></td><td>' . (int) $info['count'] . '</td><td>' . implode( ' ', $links ) . '</td></tr>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		echo '</tbody></table>';
	} else {
		echo '<p>' . s21nz_status_badge( 'ok' ) . ' ' . esc_html__( 'None.', 's21nz-universal' ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}

	// Templates.
	echo '<h3>' . esc_html__( 'Page templates not provided by this theme', 's21nz-universal' ) . '</h3>';
	if ( $scan['templates'] ) {
		echo '<p class="description">' . esc_html__( 'These items use the default template now (content is intact, layout may differ). Elementor Canvas / Full Width templates are provided by Elementor and are fine.', 's21nz-universal' ) . '</p><ul>';
		foreach ( $scan['templates'] as $t ) {
			/* translators: 1: template file, 2: count */
			echo '<li><code>' . esc_html( $t['template'] ) . '</code> — ' . esc_html( sprintf( _n( '%d item', '%d items', $t['count'], 's21nz-universal' ), $t['count'] ) ) . ' (<a href="' . esc_url( get_permalink( $t['example'] ) ) . '">' . esc_html__( 'example', 's21nz-universal' ) . '</a>)</li>';
		}
		echo '</ul>';
	} else {
		echo '<p>' . s21nz_status_badge( 'ok' ) . ' ' . esc_html__( 'None.', 's21nz-universal' ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}

	if ( $prev ) {
		// Additional CSS.
		echo '<h3>' . esc_html__( 'Additional CSS', 's21nz-universal' ) . '</h3>';
		if ( $scan['css'] && $scan['css']['old_bytes'] ) {
			/* translators: 1: theme name, 2: bytes, 3: bytes */
			echo '<p>' . s21nz_status_badge( 'warn' ) . ' ' . esc_html( sprintf( __( 'WordPress stores Additional CSS per theme. %1$s has %2$s bytes that no longer apply; this theme has %3$s bytes.', 's21nz-universal' ), $prev['name'], number_format_i18n( $scan['css']['old_bytes'] ), number_format_i18n( $scan['css']['new_bytes'] ) ) ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput
			if ( current_user_can( 'edit_css' ) ) {
				echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" data-confirm="' . esc_attr__( 'Copy the previous theme\'s Additional CSS into this theme? It is appended to any CSS this theme already has. The previous theme keeps its copy.', 's21nz-universal' ) . '">';
				wp_nonce_field( 's21nz_import_css' );
				echo '<input type="hidden" name="action" value="s21nz_import_css">';
				submit_button( __( 'Copy previous Additional CSS into this theme', 's21nz-universal' ), 'secondary', 'submit', false );
				echo '</form>';
				echo '<p class="description">' . esc_html__( 'Review it afterwards in Appearance → Customize → Additional CSS: rules that target the old theme\'s markup (e.g. .ast-*) will simply not match anything.', 's21nz-universal' ) . '</p>';
			}
		} else {
			echo '<p>' . s21nz_status_badge( 'ok' ) . ' ' . esc_html__( 'The previous theme had no Additional CSS.', 's21nz-universal' ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}

		// Logo.
		echo '<h3>' . esc_html__( 'Logo', 's21nz-universal' ) . '</h3>';
		if ( $scan['logo'] && $scan['logo']['old'] && ! $scan['logo']['new'] ) {
			echo '<p>' . s21nz_status_badge( 'warn' ) . ' ' . esc_html__( 'The previous theme had a logo; this theme has none yet.', 's21nz-universal' ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput
			echo wp_get_attachment_image( $scan['logo']['old'], 'medium', false, array( 'style' => 'max-height:60px;width:auto' ) );
			echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
			wp_nonce_field( 's21nz_import_logo' );
			echo '<input type="hidden" name="action" value="s21nz_import_logo">';
			submit_button( __( 'Use the same logo', 's21nz-universal' ), 'secondary', 'submit', false );
			echo '</form>';
		} else {
			echo '<p>' . s21nz_status_badge( 'ok' ) . ' ' . esc_html__( 'Nothing to do.', 's21nz-universal' ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}

		// Menus.
		echo '<h3>' . esc_html__( 'Menus', 's21nz-universal' ) . '</h3>';
		$current = get_nav_menu_locations();
		echo '<p class="description">' . esc_html__( 'Menus themselves are untouched. Check that each one is assigned to a location of this theme.', 's21nz-universal' ) . '</p><table class="widefat striped"><thead><tr><th>' . esc_html__( 'Previous location', 's21nz-universal' ) . '</th><th>' . esc_html__( 'Menu', 's21nz-universal' ) . '</th><th>' . esc_html__( 'Used here', 's21nz-universal' ) . '</th></tr></thead><tbody>';
		foreach ( $scan['menus'] as $m ) {
			$here = array_keys( $current, $m['menu_id'] ); // phpcs:ignore WordPress.PHP.StrictInArray
			echo '<tr><td><code>' . esc_html( $m['location'] ) . '</code></td><td>' . esc_html( $m['menu'] ) . '</td><td>' . ( $here ? s21nz_status_badge( 'ok' ) . ' ' . esc_html( implode( ', ', $here ) ) : s21nz_status_badge( 'warn' ) . ' ' . esc_html__( 'not assigned', 's21nz-universal' ) ) . '</td></tr>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		echo '</tbody></table><p><a class="button" href="' . esc_url( admin_url( 'nav-menus.php?action=locations' ) ) . '">' . esc_html__( 'Manage menu locations', 's21nz-universal' ) . '</a></p>';

		// Plugins.
		echo '<h3>' . esc_html__( 'Active plugins that call the previous theme\'s functions or hooks', 's21nz-universal' ) . '</h3>';
		if ( $scan['plugins'] ) {
			echo '<ul>';
			foreach ( $scan['plugins'] as $p ) {
				/* translators: %d: number of files */
				echo '<li>' . s21nz_status_badge( 'warn' ) . ' <strong>' . esc_html( $p['plugin'] ) . '</strong> — ' . esc_html( sprintf( _n( '%d file', '%d files', $p['files'], 's21nz-universal' ), $p['files'] ) ) . ( $p['addon'] ? ' · ' . esc_html__( 'add-on of the previous theme; its features (custom layouts, hooks, mega menu…) stop working without that theme', 's21nz-universal' ) : ' · ' . esc_html__( 'check that its output still appears', 's21nz-universal' ) ) . '</li>'; // phpcs:ignore WordPress.Security.EscapeOutput
			}
			echo '</ul>';
		} else {
			echo '<p>' . s21nz_status_badge( 'ok' ) . ' ' . esc_html__( 'None found.', 's21nz-universal' ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
	}

	// Widgets.
	echo '<h3>' . esc_html__( 'Widgets', 's21nz-universal' ) . '</h3>';
	if ( $scan['widgets'] ) {
		echo '<p>' . s21nz_status_badge( 'warn' ) . ' ';
		foreach ( $scan['widgets'] as $area => $n ) {
			/* translators: 1: area, 2: count */
			echo esc_html( sprintf( __( '%1$s: %2$d widget(s)', 's21nz-universal' ), $area, $n ) ) . ' ';
		}
		echo esc_html__( '— not shown on the site. Move them in Appearance → Widgets (they are kept, not deleted).', 's21nz-universal' ) . '</p>';
	} else {
		echo '<p>' . s21nz_status_badge( 'ok' ) . ' ' . esc_html__( 'No inactive or orphaned widgets.', 's21nz-universal' ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
	echo '</div>';
}

/**
 * About / credit box shown at the bottom of every theme settings screen.
 */
function s21nz_admin_about() {
	echo '<div class="s21-about">';
	echo '<p class="s21-about__free">' . esc_html__( 'S21NZ Universal is free and open source, made for amateur radio organizations, clubs and HAMs. Anyone may use, change and share it under the GPL.', 's21nz-universal' ) . '</p>';
	echo '<p>' . esc_html__( 'Design by Nazrul Islam (S21NZ), Amateur Radio Society of Bangladesh (ARSB)', 's21nz-universal' ) . ' — <a href="https://arsb.org.bd" target="_blank" rel="noopener">arsb.org.bd</a></p>';
	echo '<p class="s21-about__ver">' . esc_html( sprintf( 'S21NZ Universal %s · GPLv2 or later', S21NZ_VERSION ) ) . '</p>';
	echo '</div>';
}
