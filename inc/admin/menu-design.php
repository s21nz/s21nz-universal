<?php
/**
 * Header tab: "Menu design" card (since 1.6.0).
 *
 * Replaces the long "Menu style" table with three steps — a ready-made look,
 * a visual layout picker and a few basics — and keeps every other menu option
 * under "More options". Same option keys as before, so nothing is migrated.
 *
 * @package S21NZ_Universal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Ready-made looks: label, short text, and the values they set.
 * Only keys present on the Header tab form are changed (plus font_preset,
 * which the Header tab also accepts since 1.6.0).
 */
function s21nz_menu_looks() {
	return array(
		'professional' => array(
			'label'  => __( 'ARSB Professional', 's21nz-universal' ),
			'desc'   => __( 'Icons, mega menu, Contact button, two-line name, Inter + Hind Siliguri', 's21nz-universal' ),
			'values' => array(
				'menu_layout'    => 'clean',
				'menu_top_icons' => 1,
				'menu_cta_last'  => 1,
				'brand_style'    => 'stack',
				'menu_mega'      => 'Resources',
				'menu_desc'      => 'list',
				'menu_hover'     => 'soft',
				'menu_active'    => 'underline',
				'dropdown_style' => 'card',
				'menu_weight'    => '600',
				'menu_font_size' => 15,
				'menu_uppercase' => 0,
				'font_preset'    => 'pro',
				'sticky'         => 'desktop',
				'sticky_shrink'  => 1,
			),
		),
		'simple'       => array(
			'label'  => __( 'Simple', 's21nz-universal' ),
			'desc'   => __( 'Text only, plain dropdowns, one-line name', 's21nz-universal' ),
			'values' => array(
				'menu_layout'    => 'clean',
				'menu_top_icons' => 0,
				'menu_cta_last'  => 0,
				'brand_style'    => 'single',
				'menu_mega'      => '',
				'menu_desc'      => 'list',
				'menu_hover'     => 'color',
				'menu_active'    => 'color',
				'dropdown_style' => 'flat',
				'menu_weight'    => '500',
				'menu_font_size' => 15,
				'menu_uppercase' => 0,
			),
		),
		'bold'         => array(
			'label'  => __( 'Bold bar', 's21nz-universal' ),
			'desc'   => __( 'Logo on top, menu in a navy bar, mega menu, Contact button', 's21nz-universal' ),
			'values' => array(
				'menu_layout'    => 'bar',
				'menu_bar_bg'    => '#0b2540',
				'menu_top_icons' => 1,
				'menu_cta_last'  => 1,
				'brand_style'    => 'stack',
				'menu_mega'      => 'Resources',
				'menu_desc'      => 'list',
				'menu_hover'     => 'soft',
				'menu_active'    => 'underline',
				'dropdown_style' => 'card',
				'menu_weight'    => '600',
				'menu_font_size' => 15,
				'menu_uppercase' => 0,
				'font_preset'    => 'pro',
			),
		),
	);
}

/**
 * Which ready-made look matches the saved settings (or '' when customised).
 */
function s21nz_menu_look_current() {
	foreach ( s21nz_menu_looks() as $key => $look ) {
		$match = true;
		foreach ( $look['values'] as $k => $v ) {
			if ( (string) s21nz_opt( $k ) !== (string) $v ) {
				$match = false;
				break;
			}
		}
		if ( $match ) {
			return $key;
		}
	}
	return '';
}

/**
 * Top-level items of the menu in the Primary location (for the mega menu picker).
 *
 * @return string[]
 */
function s21nz_primary_top_items() {
	$locations = get_nav_menu_locations();
	if ( empty( $locations['primary'] ) ) {
		return array();
	}
	$items = wp_get_nav_menu_items( $locations['primary'] );
	$out   = array();
	foreach ( (array) $items as $item ) {
		if ( empty( $item->menu_item_parent ) ) {
			$out[] = trim( wp_strip_all_tags( (string) $item->title ) );
		}
	}
	return array_values( array_unique( array_filter( $out ) ) );
}

/**
 * One schema option as a form-table row.
 *
 * @param string $key Option key.
 */
function s21nz_extra_field_row( $key ) {
	$schema = s21nz_extra_schema();
	if ( ! isset( $schema[ $key ] ) ) {
		return;
	}
	$s    = $schema[ $key ];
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
		default:
			s21nz_f_text( $key, $s['label'], 'text', $desc );
	}
}

/**
 * The card.
 */
function s21nz_admin_menu_design() {
	$looks   = s21nz_menu_looks();
	$current = s21nz_menu_look_current();
	$schema  = s21nz_extra_schema();
	$layout  = (string) s21nz_opt( 'menu_layout' );
	$mega    = array_filter( array_map( 'trim', explode( ',', (string) s21nz_opt( 'menu_mega' ) ) ) );
	$items   = s21nz_primary_top_items();

	$data = array();
	foreach ( $looks as $k => $look ) {
		$data[ $k ] = $look['values'];
	}

	echo '<h2>' . esc_html__( 'Menu design', 's21nz-universal' ) . '</h2>';
	echo '<div class="s21md" data-looks="' . esc_attr( wp_json_encode( $data ) ) . '">';
	echo '<div class="s21md__top"><p class="description">' . esc_html__( 'Pick a ready-made look, then adjust. Nothing changes on the site until you press Save.', 's21nz-universal' ) . '</p>';
	echo '<a class="button" href="' . esc_url( admin_url( 'customize.php?autofocus[section]=s21nz_menu' ) ) . '">' . esc_html__( 'Live preview', 's21nz-universal' ) . ' →</a></div>';
	if ( wp_style_is( 'arsb-primary-menu', 'registered' ) || s21nz_is_plugin_active( 'arsb-primary-menu' ) ) {
		echo '<p class="s21md__note">' . esc_html__( 'ARSB Primary Menu is active: the menu icons and dropdown pictures come from that plugin; this card controls how they are shown.', 's21nz-universal' ) . '</p>';
	}

	// 1. Ready-made looks.
	echo '<h3 class="s21md__step"><span>1</span>' . esc_html__( 'Ready-made look', 's21nz-universal' ) . '</h3>';
	echo '<div class="s21md__looks">';
	foreach ( $looks as $k => $look ) {
		echo '<button type="button" class="s21md__look' . ( $k === $current ? ' is-current' : '' ) . '" data-look="' . esc_attr( $k ) . '"><strong>' . esc_html( $look['label'] ) . '</strong><span>' . esc_html( $look['desc'] ) . '</span>' . ( $k === $current ? '<em>' . esc_html__( 'In use', 's21nz-universal' ) . '</em>' : '' ) . '</button>';
	}
	echo '</div>';
	echo '<p class="s21md__applied" hidden>' . esc_html__( 'Look applied below — press Save to use it on the site.', 's21nz-universal' ) . '</p>';

	// 2. Layout picker.
	echo '<h3 class="s21md__step"><span>2</span>' . esc_html__( 'Layout', 's21nz-universal' ) . '</h3>';
	echo '<div class="s21md__layouts" role="radiogroup" aria-label="' . esc_attr__( 'Menu layout', 's21nz-universal' ) . '">';
	$short = array(
		'clean'   => __( 'Clean', 's21nz-universal' ),
		'pill'    => __( 'Soft pill', 's21nz-universal' ),
		'bar'     => __( 'Two rows', 's21nz-universal' ),
		'center'  => __( 'Centered', 's21nz-universal' ),
		'compact' => __( 'Compact', 's21nz-universal' ),
	);
	foreach ( $schema['menu_layout']['choices'] as $v => $label ) {
		echo '<label class="s21md__layout" title="' . esc_attr( $label ) . '"><input type="radio" name="' . esc_attr( s21nz_name( 'menu_layout' ) ) . '" value="' . esc_attr( $v ) . '"' . checked( $layout, $v, false ) . '><span class="s21md__thumb s21md__thumb--' . esc_attr( $v ) . '" aria-hidden="true"><i></i><b></b><b></b><b></b></span><span class="s21md__lname">' . esc_html( isset( $short[ $v ] ) ? $short[ $v ] : $v ) . '</span></label>';
	}
	echo '</div>';
	echo '<p class="description s21md__ldesc"></p>';

	// 3. Basics.
	echo '<h3 class="s21md__step"><span>3</span>' . esc_html__( 'Basics', 's21nz-universal' ) . '</h3>';
	echo '<div class="s21md__basics">';
	echo '<label><input type="checkbox" name="' . esc_attr( s21nz_name( 'menu_top_icons' ) ) . '" value="1"' . checked( (int) s21nz_opt( 'menu_top_icons' ), 1, false ) . '> ' . esc_html__( 'Icons in the top menu', 's21nz-universal' ) . '</label>';
	echo '<label><input type="checkbox" name="' . esc_attr( s21nz_name( 'menu_cta_last' ) ) . '" value="1"' . checked( (int) s21nz_opt( 'menu_cta_last' ), 1, false ) . '> ' . esc_html__( 'Last menu item as a button (e.g. Contact)', 's21nz-universal' ) . '</label>';
	echo '<input type="hidden" name="' . esc_attr( s21nz_name( 'brand_style' ) ) . '" value="single">';
	echo '<label><input type="checkbox" name="' . esc_attr( s21nz_name( 'brand_style' ) ) . '" value="stack"' . checked( (string) s21nz_opt( 'brand_style' ), 'stack', false ) . '> ' . esc_html__( 'Site name in two lines (ARSB + full name)', 's21nz-universal' ) . '</label>';
	echo '<label class="s21md__font">' . esc_html__( 'Font', 's21nz-universal' ) . ' <select name="' . esc_attr( s21nz_name( 'font_preset' ) ) . '">';
	foreach ( $schema['font_preset']['choices'] as $v => $l ) {
		echo '<option value="' . esc_attr( $v ) . '"' . selected( (string) s21nz_opt( 'font_preset' ), (string) $v, false ) . '>' . esc_html( $l ) . '</option>';
	}
	echo '</select></label>';
	if ( '' !== (string) s21nz_opt( 'font_body' ) || '' !== (string) s21nz_opt( 'font_heading' ) ) {
		echo '<p class="s21md__warn">' . esc_html__( 'A custom font family is set on the General tab, so the font above is not used. Empty those fields to use it.', 's21nz-universal' ) . '</p>';
	}
	echo '</div>';

	// Mega menu picker (writes into the menu_mega text field).
	echo '<div class="s21md__mega"><span class="s21md__label">' . esc_html__( 'Mega menu (wide panel with columns) for', 's21nz-universal' ) . '</span>';
	if ( $items ) {
		echo '<span class="s21md__chips">';
		foreach ( $items as $name ) {
			$on = in_array( strtolower( $name ), array_map( 'strtolower', $mega ), true );
			echo '<label class="s21md__chip"><input type="checkbox" data-mega-item="' . esc_attr( $name ) . '"' . checked( $on, true, false ) . '> ' . esc_html( $name ) . '</label>';
		}
		echo '</span>';
	}
	echo '<input type="text" class="regular-text s21md__megatext" name="' . esc_attr( s21nz_name( 'menu_mega' ) ) . '" value="' . esc_attr( implode( ', ', $mega ) ) . '"' . ( $items ? ' hidden' : '' ) . ' placeholder="Resources">';
	echo '</div>';
	echo '<details class="s21md__help"><summary>' . esc_html__( 'How to add column headings and a highlighted card to a mega menu', 's21nz-universal' ) . '</summary><ol>'
		. '<li>' . sprintf( /* translators: %s: link to the menu editor */ esc_html__( 'Open %s and select your main menu.', 's21nz-universal' ), '<a href="' . esc_url( admin_url( 'nav-menus.php' ) ) . '">' . esc_html__( 'Appearance → Menus', 's21nz-universal' ) . '</a>' ) . '</li>'
		. '<li>' . esc_html__( 'Screen Options (top right): tick "CSS Classes" and "Description".', 's21nz-universal' ) . '</li>'
		. '<li>' . esc_html__( 'Column heading: add a Custom Link with the URL # and the heading as its text, put it under the mega item, and give it the CSS class s21-mega-heading. The links after it form that column.', 's21nz-universal' ) . '</li>'
		. '<li>' . esc_html__( 'Highlighted card: give one link the CSS class s21-mega-feature and write a short Description.', 's21nz-universal' ) . '</li>'
		. '<li>' . esc_html__( 'No headings? The links are split into up to three even columns automatically.', 's21nz-universal' ) . '</li>'
		. '</ol></details>';

	// More options.
	echo '<details class="s21md__more"><summary>' . esc_html__( 'More options: hover effect, current page, dropdown look, font size, colors, descriptions', 's21nz-universal' ) . '</summary>';
	echo '<table class="form-table" role="presentation">';
	foreach ( array( 'menu_bar_bg', 'brand_short', 'menu_hover', 'menu_active', 'dropdown_style', 'menu_desc', 'menu_weight', 'menu_font_size', 'menu_uppercase', 'menu_custom_colors', 'menu_text', 'menu_accent', 'sticky_shrink' ) as $key ) {
		s21nz_extra_field_row( $key );
	}
	echo '</table></details>';
	echo '</div>';
}
