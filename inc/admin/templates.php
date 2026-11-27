<?php
/**
 * Design templates (since 1.3.0): one-click starting designs.
 *
 * A template only changes design settings (colors, menu style, layout,
 * header/footer style). It never touches content, menus, widgets, the
 * header/footer builder element positions, Elementor or plugin data.
 * Export your settings first if you may want to go back.
 *
 * @package S21NZ_Universal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function s21nz_templates() {
	return apply_filters(
		's21nz_templates',
		array(
			'arsb-green' => array(
				'name'   => 'ARSB Green',
				'desc'   => __( 'White header, green accents, deep navy footer. Matches arsb.org.bd.', 's21nz-universal' ),
				'values' => array(
					'color_primary' => '#087443', 'header_bg' => '#ffffff', 'header_text' => '#17231c',
					'footer_bg' => '#071a2e', 'footer_text' => '#b9c8d6',
					'menu_custom_colors' => 1, 'menu_text' => '#17231c', 'menu_accent' => '#087443',
					'menu_hover' => 'soft', 'menu_active' => 'underline', 'dropdown_style' => 'card', 'menu_uppercase' => 0, 'menu_font_size' => 15,
					'sticky' => 'both', 'sticky_shrink' => 1, 'site_layout' => 'wide', 'content_style' => 'plain',
					'header_full_width' => 0, 'logo_title' => 1, 'search_style' => 'power',
					'footer_style' => 'simple', 'blog_style' => 'grid', 'blog_columns' => 3, 'font_preset' => 'site', 'menu_weight' => '600',
				),
			),
			'ham-night'  => array(
				'name'   => 'Ham Night',
				'desc'   => __( 'Dark navy header with amber accents, dark dropdowns, card content. Bold and modern.', 's21nz-universal' ),
				'values' => array(
					'color_primary' => '#d97706', 'header_bg' => '#0b1f33', 'header_text' => '#e6eef6',
					'footer_bg' => '#050f1a', 'footer_text' => '#a8b8c8',
					'menu_custom_colors' => 1, 'menu_text' => '#e6eef6', 'menu_accent' => '#fbbf24',
					'menu_hover' => 'underline', 'menu_active' => 'color', 'dropdown_style' => 'dark', 'menu_uppercase' => 0, 'menu_font_size' => 15,
					'sticky' => 'both', 'sticky_shrink' => 1, 'site_layout' => 'wide', 'content_style' => 'card',
					'header_full_width' => 1, 'logo_title' => 1, 'search_style' => 'power',
					'footer_style' => 'simple', 'blog_style' => 'list', 'blog_columns' => 2, 'font_preset' => 'modern', 'menu_weight' => '600',
				),
			),
			'clean-club' => array(
				'name'   => 'Clean Club',
				'desc'   => __( 'Minimal white and blue, uppercase menu, flat dropdowns, boxed site. Calm and simple for clubs.', 's21nz-universal' ),
				'values' => array(
					'color_primary' => '#1d4ed8', 'header_bg' => '#ffffff', 'header_text' => '#0f172a',
					'footer_bg' => '#0f172a', 'footer_text' => '#cbd5e1',
					'menu_custom_colors' => 1, 'menu_text' => '#0f172a', 'menu_accent' => '#1d4ed8',
					'menu_hover' => 'underline', 'menu_active' => 'color', 'dropdown_style' => 'flat', 'menu_uppercase' => 1, 'menu_font_size' => 14,
					'sticky' => 'desktop', 'sticky_shrink' => 1, 'site_layout' => 'boxed', 'boxed_bg' => '#eef2f7', 'content_style' => 'plain',
					'header_full_width' => 0, 'logo_title' => 1, 'search_style' => 'power',
					'footer_style' => 'simple', 'blog_style' => 'classic', 'blog_columns' => 1, 'font_preset' => 'friendly', 'menu_weight' => '500',
				),
			),
		)
	);
}

function s21nz_template_apply() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		wp_die( esc_html__( 'Not allowed.', 's21nz-universal' ) );
	}
	check_admin_referer( 's21nz_template' );
	$key       = isset( $_POST['template'] ) ? sanitize_key( wp_unslash( $_POST['template'] ) ) : '';
	$templates = s21nz_templates();
	if ( isset( $templates[ $key ] ) ) {
		$merged = array_merge( s21nz_options( true ), $templates[ $key ]['values'] );
		update_option( S21NZ_OPTION, s21nz_sanitize_options( $merged ) );
		update_option( 's21nz_universal_template', $key, false );
	}
	wp_safe_redirect( admin_url( 'admin.php?page=s21nz-universal&tab=templates&applied=' . $key ) );
	exit;
}
add_action( 'admin_post_s21nz_template', 's21nz_template_apply' );

/**
 * Small visual preview drawn with the template's own colors.
 *
 * @param array $v Template values.
 * @return string
 */
function s21nz_template_thumb( $v ) {
	$boxed = 'boxed' === ( $v['site_layout'] ?? 'wide' );
	$card  = 'card' === ( $v['content_style'] ?? 'plain' );
	$h     = esc_attr( $v['header_bg'] );
	$a     = esc_attr( $v['menu_accent'] );
	$t     = esc_attr( $v['menu_text'] );
	$f     = esc_attr( $v['footer_bg'] );
	$out   = '<div class="s21-tpl-thumb" style="background:' . ( $boxed ? esc_attr( $v['boxed_bg'] ?? '#eef1f5' ) : '#fff' ) . '"><div class="s21-tpl-page" style="' . ( $boxed ? 'margin:0 14px;' : '' ) . 'background:' . ( $card ? '#f4f6f9' : '#fff' ) . '">';
	$out  .= '<div class="s21-tpl-head" style="background:' . $h . '"><i style="background:' . $t . '"></i><span>';
	for ( $i = 0; $i < 5; $i++ ) {
		$out .= '<b style="background:' . ( 0 === $i ? $a : $t ) . ';opacity:' . ( 0 === $i ? 1 : .55 ) . '"></b>';
	}
	$out .= '</span><em style="border-color:' . $a . '"></em></div>';
	$out .= '<div class="s21-tpl-hero" style="background:' . $a . '"></div><div class="s21-tpl-cards">';
	for ( $i = 0; $i < 3; $i++ ) {
		$out .= '<div style="background:#fff;border-color:#e5e7eb"><u style="background:' . $a . '"></u></div>';
	}
	$out .= '</div><div class="s21-tpl-foot" style="background:' . $f . '"></div></div></div>';
	return $out;
}

function s21nz_admin_tab_templates() {
	$current = get_option( 's21nz_universal_template', '' );
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- display only.
	if ( ! empty( $_GET['applied'] ) ) {
		echo '<div class="notice notice-success"><p>' . esc_html__( 'Template applied. Open the site to see it; fine-tune anything in the other tabs.', 's21nz-universal' ) . ' <a href="' . esc_url( home_url( '/' ) ) . '" target="_blank">' . esc_html__( 'View site', 's21nz-universal' ) . ' ↗</a></p></div>';
	}
	echo '<p>' . esc_html__( 'Start from a ready-made design. A template changes colors, menu style, layout and header/footer style only — your content, menus, widgets, logo and builder layout stay as they are.', 's21nz-universal' ) . '</p>';
	echo '<p class="description">' . esc_html__( '"Preview on your site" opens the Customizer with the design applied only in the preview — press Publish there to keep it, or close it to cancel. Tip: Compatibility & Tools → Export settings first, so you can always return to your current design.', 's21nz-universal' ) . '</p>';
	echo '<div class="s21-tpls">';
	foreach ( s21nz_templates() as $key => $tpl ) {
		echo '<div class="s21-tpl' . ( $key === $current ? ' is-current' : '' ) . '">';
		echo s21nz_template_thumb( $tpl['values'] ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside.
		echo '<div class="s21-tpl-body"><h3>' . esc_html( $tpl['name'] ) . ( $key === $current ? ' <span class="s21-badge s21-badge--ok">' . esc_html__( 'In use', 's21nz-universal' ) . '</span>' : '' ) . '</h3><p>' . esc_html( $tpl['desc'] ) . '</p>';
		$preview = add_query_arg(
			array(
				's21nz_template'    => $key,
				'autofocus[panel]' => 's21nz_panel',
				'return'           => rawurlencode( admin_url( 'admin.php?page=s21nz-universal&tab=templates' ) ),
			),
			admin_url( 'customize.php' )
		);
		echo '<div class="s21-tpl-actions"><a class="button" href="' . esc_url( $preview ) . '">' . esc_html__( 'Preview on your site', 's21nz-universal' ) . '</a> ';
		echo '<form style="display:inline" method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" data-confirm="' . esc_attr( sprintf( /* translators: %s: template name */ __( 'Apply the "%s" design? Colors, menu style and layout settings will change. Content is not touched.', 's21nz-universal' ), $tpl['name'] ) ) . '">';
		wp_nonce_field( 's21nz_template' );
		echo '<input type="hidden" name="action" value="s21nz_template"><input type="hidden" name="template" value="' . esc_attr( $key ) . '">';
		submit_button( $key === $current ? __( 'Apply again', 's21nz-universal' ) : __( 'Apply this design', 's21nz-universal' ), $key === $current ? 'secondary' : 'primary', 'submit', false );
		echo '</form></div></div></div>';
	}
	echo '</div>';
	echo '<p class="description">' . esc_html__( 'Page templates for single pages are also available in the page editor: "S21NZ – No Sidebar", "S21NZ – Stretched" and "S21NZ – Blank (no header or footer)".', 's21nz-universal' ) . '</p>';
}
