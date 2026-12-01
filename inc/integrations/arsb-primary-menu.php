<?php
/**
 * ARSB Primary Menu plugin compatibility.
 *
 * That plugin adds icons, submenu thumbnails, "new" badges and a CTA class
 * to menu items, but its stylesheet only targets another theme's header markup
 * (#ast-desktop-header .main-header-menu .menu-link). This applies the same
 * look to this theme's menus, reusing the plugin's own --arsb-pm-* settings,
 * so changes made in the plugin's settings still take effect.
 *
 * Output only when the plugin's stylesheet is enqueued. Read-only: nothing
 * in the plugin is changed.
 *
 * @package S21NZ_Universal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function s21nz_arsb_pm_css() {
	if ( ! wp_style_is( 'arsb-primary-menu', 'enqueued' ) || ! s21nz_native_header_active() ) {
		return;
	}
	$p   = '.arsb-primary-menu-active';
	$d   = $p . ' .s21-nav--desktop';
	$dr  = $p . ' .s21-nav--drawer';
	$css = ''
		// Header bar uses the plugin's height/background.
		. $p . ' .s21-header-desktop .s21-row--main .s21-row__inner{min-height:var(--arsb-pm-height,82px)}'
		. $p . ' .s21-header{background:var(--arsb-pm-header,var(--s21-header-bg))}'
		// Top-level links.
		. $d . ' .s21-menu>li{padding-inline:0}'
		. $d . ' .s21-submenu-toggle{margin-left:-10px;padding:4px 2px}'
		. $d . ' .s21-menu>li>a{display:inline-flex;align-items:center;position:relative;min-height:48px;padding:0 12px;border-radius:8px;color:var(--s21-menu-text);font-family:var(--s21-menu-font,var(--arsb-pm-font));font-size:var(--s21-menu-size);font-weight:var(--arsb-pm-font-weight);letter-spacing:var(--arsb-pm-letter-spacing);white-space:nowrap}'
		// CTA item.
		. $p . ' .s21-nav .arsb-menu-cta>a{background:var(--arsb-pm-accent);color:var(--arsb-pm-cta-text);border-radius:var(--arsb-pm-button-radius);padding:0 20px;min-height:44px}'
		. $p . ' .s21-nav .arsb-menu-cta>a:hover{filter:brightness(.9);color:var(--arsb-pm-cta-text)}'
		// Dropdowns.
		. $d . ' .sub-menu{min-width:280px;padding:10px;border:1px solid rgba(13,76,45,.1);border-radius:13px;background:var(--arsb-pm-dropdown);box-shadow:0 18px 45px rgba(15,48,31,.14)}'
		. $d . ' .sub-menu a{display:flex;align-items:center;padding:9px 14px;border-radius:8px;color:var(--s21-menu-text);font-family:var(--s21-menu-font,var(--arsb-pm-font));font-size:var(--arsb-pm-dropdown-font-size);font-weight:var(--arsb-pm-font-weight);line-height:1.35;border-bottom:1px solid color-mix(in srgb,var(--arsb-pm-accent) 9%,transparent)}'
		. $d . ' .sub-menu>li:last-child>a{border-bottom:0}'
		// Icons and thumbnails.
		. $p . ' .s21-nav .arsb-menu-icon{display:inline-flex;align-items:center;justify-content:center;flex:0 0 auto;box-sizing:content-box;width:var(--arsb-pm-icon-size,17px);height:var(--arsb-pm-icon-size,17px);margin-right:8px;color:var(--arsb-pm-icon-color);line-height:0}'
		. $p . ' .s21-nav .arsb-menu-icon svg{display:block;width:100%;height:100%}'
		. $p . ' .s21-nav .arsb-menu-cta .arsb-menu-icon{color:inherit}'
		. $p . ' .s21-nav .sub-menu .arsb-menu-icon{box-sizing:border-box;width:44px;height:44px;margin-right:12px;padding:12px;border-radius:9px;background:color-mix(in srgb,var(--arsb-pm-accent) 9%,transparent)}'
		. $dr . ' .sub-menu .arsb-menu-icon{width:38px;height:38px;padding:10px}'
		. $p . ' .s21-nav .arsb-menu-thumb{padding:0!important;overflow:hidden;box-shadow:0 0 0 1px color-mix(in srgb,var(--arsb-pm-accent) 14%,transparent)}'
		. $p . ' .s21-nav .arsb-menu-thumb img{display:block;width:100%;height:100%;max-width:none;object-fit:cover;transition:transform .25s ease}'
		. $p . ' .s21-nav .sub-menu a:hover .arsb-menu-thumb img{transform:scale(1.08)}'
		. $p . ' .s21-footer .arsb-menu-icon{width:15px;height:15px;margin-right:6px}'
		// "New" badges.
		. $p . ' .s21-nav .arsb-menu-new>a>.arsb-menu-new-badge,' . $p . ' .s21-footer .arsb-menu-new>a>.arsb-menu-new-badge{display:inline-flex;align-items:center;justify-content:center;min-width:30px;margin-left:7px;padding:3px 6px;border-radius:999px;background:var(--arsb-pm-badge);color:var(--arsb-pm-badge-text);font-size:10px;font-weight:700;line-height:1}'
		// Drawer (mobile) links.
		. $dr . ' a{display:flex;align-items:center;color:var(--s21-menu-text);font-family:var(--s21-menu-font,var(--arsb-pm-font));font-size:var(--arsb-pm-font-size);font-weight:var(--arsb-pm-font-weight)}'
		. $p . ' .s21-menu-toggle{color:var(--s21-menu-accent)}'
		// Narrower desktops: tighten spacing so the menu stays on one line.
		. '@media (max-width:1280px){' . $d . ' .s21-menu>li>a{padding:0 9px;font-size:max(14px,calc(var(--s21-menu-size) - 1px))}}'
		. '@media (max-width:1140px){' . $d . ' .s21-menu>li:not(.arsb-menu-cta)>a .arsb-menu-icon{display:none}}';

	wp_add_inline_style( 's21nz-main', $css );
}
add_action( 'wp_enqueue_scripts', 's21nz_arsb_pm_css', 99 );
