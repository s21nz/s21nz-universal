<?php
/**
 * Declarative schema for the 1.1 options (menu style, site layout, blog,
 * footer presets, breadcrumbs, share, related posts).
 *
 * Each option: tab, group, type, default, label, and type-specific keys
 * (choices / min / max / desc). Defaults, tab membership, sanitizing and
 * admin fields are all generated from this one list.
 *
 * @package S21NZ_Universal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function s21nz_extra_schema() {
	static $schema = null;
	if ( null !== $schema ) {
		return $schema;
	}
	$show_hide = array(
		'show'         => __( 'Show', 's21nz-universal' ),
		'hide_builder' => __( 'Hide on items built with Elementor', 's21nz-universal' ),
		'hide'         => __( 'Hide on all', 's21nz-universal' ),
	);
	$schema    = array(
		/* ---- General: site layout ---- */
		'site_layout'        => array( 'general', 'site', 'choice', 'wide', __( 'Site layout', 's21nz-universal' ), array( 'choices' => array( 'wide' => __( 'Wide (full width)', 's21nz-universal' ), 'boxed' => __( 'Boxed (site in a centered box)', 's21nz-universal' ) ), 'desc' => __( 'Boxed: Elementor sections set to "Stretch section" stay inside the box.', 's21nz-universal' ) ) ),
		'boxed_bg'           => array( 'general', 'site', 'color', '#eef1f5', __( 'Boxed: outside background', 's21nz-universal' ), array() ),
		'content_style'      => array( 'general', 'site', 'choice', 'plain', __( 'Content style', 's21nz-universal' ), array( 'choices' => array( 'plain' => __( 'Plain', 's21nz-universal' ), 'card' => __( 'Cards (content and sidebar in white boxes on a light background)', 's21nz-universal' ) ), 'desc' => __( 'Applies to posts, pages and archives made without Elementor.', 's21nz-universal' ) ) ),
		'post_title'         => array( 'general', 'site', 'choice', 'show', __( 'Post titles', 's21nz-universal' ), array( 'choices' => $show_hide, 'desc' => __( 'Single posts. Use "Hide on items built with Elementor" when the Elementor design already shows the title.', 's21nz-universal' ) ) ),

		/* ---- General: typography preset ---- */
		'font_preset'        => array( 'general', 'type', 'choice', 'site', __( 'Font style', 's21nz-universal' ), array( 'choices' => array(
			'site'     => __( 'Site default (fonts already used by the site; no extra download)', 's21nz-universal' ),
			'pro'      => __( 'Professional — Inter + Hind Siliguri (English and Bangla, recommended)', 's21nz-universal' ),
			'modern'   => __( 'Modern — Inter (clean, very readable)', 's21nz-universal' ),
			'classic'  => __( 'Classic — Roboto + Roboto Slab headings', 's21nz-universal' ),
			'friendly' => __( 'Friendly — Poppins + Hind Siliguri (good with Bangla)', 's21nz-universal' ),
			'bangla'   => __( 'Bangla first — Hind Siliguri', 's21nz-universal' ),
			'elegant'  => __( 'Elegant — Source Sans 3 + Playfair Display headings', 's21nz-universal' ),
		), 'desc' => __( 'Presets other than "Site default" load the fonts from Google Fonts. Custom font families below override the preset.', 's21nz-universal' ) ) ),

		/* ---- Header: menu style ---- */
		'menu_layout'        => array( 'header', 'menu', 'choice', 'clean', __( 'Menu style', 's21nz-universal' ), array( 'choices' => array(
			'clean'   => __( 'Clean underline — logo left, menu right (recommended)', 's21nz-universal' ),
			'pill'    => __( 'Soft pill — rounded highlight on hover and current page', 's21nz-universal' ),
			'bar'     => __( 'Two rows — logo on top, menu in a dark bar below', 's21nz-universal' ),
			'center'  => __( 'Centered — logo in the middle, menu centered below', 's21nz-universal' ),
			'compact' => __( 'Compact — a "Menu" button opens the full menu (keep a few links with the class s21-keep)', 's21nz-universal' ),
		), 'desc' => __( 'Desktop header. Phones always use the mobile menu.', 's21nz-universal' ) ) ),
		'menu_bar_bg'        => array( 'header', 'menu', 'color', '#0b2540', __( 'Two rows: bar color', 's21nz-universal' ), array() ),
		'menu_desc'          => array( 'header', 'menu', 'choice', 'list', __( 'Dropdown descriptions', 's21nz-universal' ), array( 'choices' => array( 'list' => __( 'Hide — links only (recommended)', 's21nz-universal' ), 'text' => __( 'Show the menu item Description under each link', 's21nz-universal' ) ), 'desc' => __( 'WordPress fills a page\'s Description from its excerpt when the page is added to a menu, so only turn this on after checking the texts in Appearance → Menus (Screen Options → Description). The mega menu "feature" card always shows its text.', 's21nz-universal' ) ) ),
		'menu_mega'          => array( 'header', 'menu', 'text', 'Resources', __( 'Mega menu items', 's21nz-universal' ), array( 'desc' => __( 'Top-level menu items (by name, comma-separated) whose dropdown opens as a wide panel with columns, e.g. Resources. Empty = none. In the menu, a sub-item with the CSS class s21-mega-heading starts a new column; s21-mega-feature makes a highlighted card.', 's21nz-universal' ) ) ),
		'brand_style'      => array( 'header', 'menu', 'choice', 'stack', __( 'Site name next to the logo', 's21nz-universal' ), array( 'choices' => array( 'stack' => __( 'Two lines — short name (e.g. ARSB) in large letters, full name below', 's21nz-universal' ), 'single' => __( 'One line — full name', 's21nz-universal' ) ), 'desc' => __( 'Shown when "Site title" is ticked (or when there is no logo image).', 's21nz-universal' ) ) ),
		'brand_short'        => array( 'header', 'menu', 'text', '', __( 'Short name', 's21nz-universal' ), array( 'desc' => __( 'Empty = initials of the site name (Amateur Radio Society of Bangladesh → ARSB).', 's21nz-universal' ) ) ),
		'menu_top_icons'     => array( 'header', 'menu', 'check', 1, __( 'Top menu icons', 's21nz-universal' ), array( 'desc' => __( 'Show the ARSB Primary Menu icons on top-level items (dropdowns always keep their icons)', 's21nz-universal' ) ) ),
		'menu_cta_last'      => array( 'header', 'menu', 'check', 1, __( 'Last item as a button', 's21nz-universal' ), array( 'desc' => __( 'Show the last top-level menu item (e.g. Contact or Join ARSB) as a colored button', 's21nz-universal' ) ) ),
		'menu_hover'         => array( 'header', 'menu', 'choice', 'soft', __( 'Menu hover effect', 's21nz-universal' ), array( 'choices' => array( 'soft' => __( 'Soft background', 's21nz-universal' ), 'underline' => __( 'Animated underline', 's21nz-universal' ), 'color' => __( 'Color only', 's21nz-universal' ) ) ) ),
		'menu_active'        => array( 'header', 'menu', 'choice', 'underline', __( 'Current page indicator', 's21nz-universal' ), array( 'choices' => array( 'underline' => __( 'Underline bar', 's21nz-universal' ), 'pill' => __( 'Filled pill', 's21nz-universal' ), 'color' => __( 'Color only', 's21nz-universal' ) ) ) ),
		'dropdown_style'     => array( 'header', 'menu', 'choice', 'card', __( 'Dropdown style', 's21nz-universal' ), array( 'choices' => array( 'card' => __( 'Card (rounded, shadow)', 's21nz-universal' ), 'flat' => __( 'Flat with accent top line', 's21nz-universal' ), 'dark' => __( 'Dark', 's21nz-universal' ) ) ) ),
		'menu_weight'        => array( 'header', 'menu', 'choice', '600', __( 'Menu font weight', 's21nz-universal' ), array( 'choices' => array( '500' => __( 'Medium', 's21nz-universal' ), '600' => __( 'Semi-bold (recommended)', 's21nz-universal' ), '700' => __( 'Bold', 's21nz-universal' ) ) ) ),
		'menu_font_size'     => array( 'header', 'menu', 'int', 15, __( 'Menu font size (px)', 's21nz-universal' ), array( 'min' => 12, 'max' => 20 ) ),
		'menu_uppercase'     => array( 'header', 'menu', 'check', 0, __( 'Uppercase menu', 's21nz-universal' ), array( 'desc' => __( 'Top-level items in capitals', 's21nz-universal' ) ) ),
		'menu_custom_colors' => array( 'header', 'menu', 'check', 0, __( 'Custom menu colors', 's21nz-universal' ), array( 'desc' => __( 'Use the two colors below (otherwise the ARSB Primary Menu plugin colors, or the theme primary color, are used)', 's21nz-universal' ) ) ),
		'menu_text'          => array( 'header', 'menu', 'color', '#17231c', __( 'Menu text color', 's21nz-universal' ), array() ),
		'menu_accent'        => array( 'header', 'menu', 'color', '#087443', __( 'Menu accent color', 's21nz-universal' ), array() ),
		'sticky_shrink'      => array( 'header', 'menu', 'check', 1, __( 'Sticky header shrink', 's21nz-universal' ), array( 'desc' => __( 'When the sticky header is on: shrink it and hide the top row after scrolling', 's21nz-universal' ) ) ),

		/* ---- Header: power search ---- */
		'search_style'        => array( 'header', 'search', 'choice', 'power', __( 'Search style', 's21nz-universal' ), array( 'choices' => array( 'power' => __( 'Power search: search bar that opens a panel with instant results (Ctrl+K)', 's21nz-universal' ), 'dropdown' => __( 'Simple: icon with a small dropdown form', 's21nz-universal' ) ) ) ),
		'search_placeholder'  => array( 'header', 'search', 'text', __( 'Search news, pages, call signs…', 's21nz-universal' ), __( 'Search placeholder', 's21nz-universal' ), array() ),
		'search_callsign_url' => array( 'header', 'search', 'text', '', __( 'Call sign page', 's21nz-universal' ), array( 'desc' => __( 'Typing a call sign such as S21NZ offers "Check call sign", linking here with ?callsign=. Empty = /s21-call-sign-database/ on this site.', 's21nz-universal' ) ) ),

		/* ---- Blog ---- */
		'blog_style'         => array( 'blog', 'archive', 'choice', 'grid', __( 'Blog / archive style', 's21nz-universal' ), array( 'choices' => array( 'grid' => __( 'Grid of cards', 's21nz-universal' ), 'list' => __( 'List (image left, text right)', 's21nz-universal' ), 'classic' => __( 'Classic (large image, one column)', 's21nz-universal' ) ) ) ),
		'blog_columns'       => array( 'blog', 'archive', 'int', 3, __( 'Grid columns (desktop)', 's21nz-universal' ), array( 'min' => 1, 'max' => 4, 'desc' => __( 'Tablet shows at most 2, mobile 1.', 's21nz-universal' ) ) ),
		'excerpt_words'      => array( 'blog', 'archive', 'int', 25, __( 'Excerpt length (words)', 's21nz-universal' ), array( 'min' => 0, 'max' => 100, 'desc' => __( '0 hides the excerpt.', 's21nz-universal' ) ) ),
		'blog_meta'          => array( 'blog', 'archive', 'check', 1, __( 'Post meta in lists', 's21nz-universal' ), array( 'desc' => __( 'Date, author and categories', 's21nz-universal' ) ) ),
		'read_more'          => array( 'blog', 'archive', 'text', __( 'Read more', 's21nz-universal' ), __( 'Read more text', 's21nz-universal' ), array( 'desc' => __( 'Empty hides the link.', 's21nz-universal' ) ) ),
		'breadcrumbs'        => array( 'blog', 'single', 'choice', 'off', __( 'Breadcrumbs', 's21nz-universal' ), array( 'choices' => array( 'off' => __( 'Off', 's21nz-universal' ), 'posts' => __( 'Posts only', 's21nz-universal' ), 'all' => __( 'Posts, pages and archives', 's21nz-universal' ) ), 'desc' => __( 'Uses Rank Math breadcrumbs when they are enabled in Rank Math, otherwise a simple built-in trail.', 's21nz-universal' ) ) ),
		'share'              => array( 'blog', 'single', 'check', 0, __( 'Share buttons', 's21nz-universal' ), array( 'desc' => __( 'Facebook, WhatsApp, X, LinkedIn, Telegram, Email and Copy link under posts (plain links, no tracking scripts)', 's21nz-universal' ) ) ),
		'related_posts'      => array( 'blog', 'single', 'check', 1, __( 'More posts under each post', 's21nz-universal' ), array( 'desc' => __( 'Picture cards of other posts (title below)', 's21nz-universal' ) ) ),
		'related_title'      => array( 'blog', 'single', 'text', __( 'More from ARSB', 's21nz-universal' ), __( 'More posts: title', 's21nz-universal' ), array() ),
		'related_source'     => array( 'blog', 'single', 'choice', 'category', __( 'More posts: which posts', 's21nz-universal' ), array( 'choices' => array( 'category' => __( 'Same category (falls back to latest)', 's21nz-universal' ), 'latest' => __( 'Latest posts', 's21nz-universal' ) ) ) ),
		'related_count'      => array( 'blog', 'single', 'int', 3, __( 'Related posts count', 's21nz-universal' ), array( 'min' => 2, 'max' => 6 ) ),
		'post_nav'           => array( 'blog', 'single', 'check', 1, __( 'Previous / next post links', 's21nz-universal' ), array( 'desc' => __( 'Shown as cards with the post\'s Featured image (or an ARSB-colored box when a post has none)', 's21nz-universal' ) ) ),
		'post_views_bar'     => array( 'blog', 'single', 'check', 1, __( 'View count next to Share', 's21nz-universal' ), array( 'desc' => __( 'Moves the Post Views Counter number into the Share bar (when that plugin is active)', 's21nz-universal' ) ) ),

		/* ---- Footer: easy professional footer ---- */
		'footer_style'       => array( 'footer', 'footer', 'choice', 'simple', __( 'Footer columns', 's21nz-universal' ), array( 'choices' => array( 'simple' => __( 'Ready-made (filled from the fields below, no widgets needed)', 's21nz-universal' ), 'widgets' => __( 'Widgets (Appearance → Widgets → Footer Column 1–4)', 's21nz-universal' ), 'none' => __( 'None (bottom bar only)', 's21nz-universal' ) ) ) ),
		'footer_hide_front'  => array( 'footer', 'footer', 'check', 0, __( 'Front page', 's21nz-universal' ), array( 'desc' => __( 'Hide the theme footer on the front page (when the homepage already has its own footer, e.g. the ARSB Homepage plugin)', 's21nz-universal' ) ) ),
		'footer_logo'        => array( 'footer', 'simple', 'check', 1, __( 'Logo in footer', 's21nz-universal' ), array( 'desc' => __( 'Show the site logo and name in the first column', 's21nz-universal' ) ) ),
		'footer_about'       => array( 'footer', 'simple', 'html', '', __( 'About text', 's21nz-universal' ), array( 'desc' => __( 'First column. Empty uses the site tagline.', 's21nz-universal' ) ) ),
		'footer_col2_title'  => array( 'footer', 'simple', 'text', __( 'Quick Links', 's21nz-universal' ), __( 'Column 2 title', 's21nz-universal' ), array( 'desc' => __( 'Shows the menu assigned to "Footer Menu".', 's21nz-universal' ) ) ),
		'footer_col3_title'  => array( 'footer', 'simple', 'text', __( 'Resources', 's21nz-universal' ), __( 'Column 3 title', 's21nz-universal' ), array( 'desc' => __( 'Shows the menu assigned to "Footer Menu 2".', 's21nz-universal' ) ) ),
		'footer_col4_title'  => array( 'footer', 'simple', 'text', __( 'Contact', 's21nz-universal' ), __( 'Column 4 title', 's21nz-universal' ), array() ),
		'footer_address'     => array( 'footer', 'simple', 'text', '', __( 'Address', 's21nz-universal' ), array() ),
		'footer_phone'       => array( 'footer', 'simple', 'text', '', __( 'Phone', 's21nz-universal' ), array() ),
		'footer_email'       => array( 'footer', 'simple', 'email', '', __( 'Email', 's21nz-universal' ), array() ),
		'footer_map'         => array( 'footer', 'simple', 'text', '', __( 'Office map', 's21nz-universal' ), array( 'desc' => __( 'Shows a Google map in the footer. Enter coordinates (e.g. 23.7892254,90.4035919), an address, or a Google Maps embed link. Empty = no map. The map loads from Google only when a visitor scrolls to it.', 's21nz-universal' ) ) ),
		'footer_map_title'   => array( 'footer', 'simple', 'text', __( 'Our office', 's21nz-universal' ), __( 'Map title', 's21nz-universal' ), array() ),
	);
	// Expand positional entries into named keys.
	foreach ( $schema as $key => $s ) {
		$schema[ $key ] = array_merge(
			array(
				'tab'     => $s[0],
				'group'   => $s[1],
				'type'    => $s[2],
				'default' => $s[3],
				'label'   => $s[4],
			),
			$s[5]
		);
	}
	return $schema;
}

function s21nz_extra_defaults() {
	$out = array();
	foreach ( s21nz_extra_schema() as $key => $s ) {
		$out[ $key ] = $s['default'];
	}
	return $out;
}

/**
 * Sanitize every schema option from $raw into $o.
 *
 * @param array $raw Raw merged values.
 * @param array $o   Sanitized output (by reference).
 */
function s21nz_extra_sanitize( $raw, &$o ) {
	foreach ( s21nz_extra_schema() as $key => $s ) {
		$v = isset( $raw[ $key ] ) ? $raw[ $key ] : $s['default'];
		switch ( $s['type'] ) {
			case 'choice':
				$o[ $key ] = s21nz_sanitize_choice( (string) $v, array_map( 'strval', array_keys( $s['choices'] ) ), $s['default'] );
				break;
			case 'check':
				$o[ $key ] = empty( $v ) ? 0 : 1;
				break;
			case 'int':
				$o[ $key ] = s21nz_sanitize_int( $v, $s['min'], $s['max'], $s['default'] );
				break;
			case 'color':
				$o[ $key ] = s21nz_sanitize_color( $v, $s['default'] );
				break;
			case 'email':
				$o[ $key ] = sanitize_email( (string) $v );
				break;
			case 'html':
				$o[ $key ] = wp_kses_post( (string) $v );
				break;
			default:
				$o[ $key ] = sanitize_text_field( (string) $v );
		}
	}
}

/**
 * Add schema options to the tab field lists used by the sanitizer.
 *
 * @param array $tabs Tab => fields/checkboxes.
 * @return array
 */
function s21nz_extra_tab_fields( $tabs ) {
	foreach ( s21nz_extra_schema() as $key => $s ) {
		if ( ! isset( $tabs[ $s['tab'] ] ) ) {
			$tabs[ $s['tab'] ] = array(
				'fields'     => array(),
				'checkboxes' => array(),
			);
		}
		$tabs[ $s['tab'] ][ 'check' === $s['type'] ? 'checkboxes' : 'fields' ][] = $key;
	}
	// Font preset can also be picked in the Header tab's Menu design card.
	if ( isset( $tabs['header'] ) ) {
		$tabs['header']['fields'][] = 'font_preset';
	}
	return $tabs;
}

/**
 * Admin: print one schema group as form-table rows (admin only).
 *
 * @param string $tab   Tab.
 * @param string $group Group.
 */
function s21nz_extra_fields( $tab, $group ) {
	foreach ( s21nz_extra_schema() as $key => $s ) {
		if ( $s['tab'] !== $tab || $s['group'] !== $group ) {
			continue;
		}
		$desc = isset( $s['desc'] ) ? $s['desc'] : '';
		switch ( $s['type'] ) {
			case 'choice':
				s21nz_f_select( $key, $s['label'], $s['choices'], $desc );
				break;
			case 'check':
				s21nz_f_check( $key, $s['label'], $desc );
				break;
			case 'int':
				s21nz_f_text( $key, $s['label'], 'number', $desc, 'min="' . (int) $s['min'] . '" max="' . (int) $s['max'] . '"' );
				break;
			case 'color':
				s21nz_f_color( $key, $s['label'] );
				break;
			case 'html':
				s21nz_f_textarea( $key, $s['label'], $desc );
				break;
			case 'email':
				s21nz_f_text( $key, $s['label'], 'email', $desc );
				break;
			default:
				s21nz_f_text( $key, $s['label'], 'text', $desc );
		}
	}
}
