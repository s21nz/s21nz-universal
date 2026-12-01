<?php
/**
 * S21NZ Universal — bootstrap.
 *
 * This file must stay parseable on old PHP versions so the version guard can
 * run: no PHP 7+ syntax before the guard below.
 *
 * @package S21NZ_Universal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'S21NZ_VERSION', '1.6.0' );
define( 'S21NZ_MIN_PHP', '7.4' );
define( 'S21NZ_MIN_WP', '6.0' );
define( 'S21NZ_DIR', get_template_directory() );
define( 'S21NZ_URI', get_template_directory_uri() );
define( 'S21NZ_OPTION', 's21nz_universal_options' );

// Unsupported environment: load only the safety net, never the full theme.
if ( version_compare( PHP_VERSION, S21NZ_MIN_PHP, '<' ) || version_compare( $GLOBALS['wp_version'], S21NZ_MIN_WP, '<' ) ) {
	require S21NZ_DIR . '/inc/back-compat.php';
	return;
}

require S21NZ_DIR . '/inc/helpers.php';
require S21NZ_DIR . '/inc/options-extra.php';
require S21NZ_DIR . '/inc/setup.php';
require S21NZ_DIR . '/inc/layout.php';
require S21NZ_DIR . '/inc/assets.php';
require S21NZ_DIR . '/inc/template-tags.php';
require S21NZ_DIR . '/inc/features.php';
require S21NZ_DIR . '/inc/power-search.php';
require S21NZ_DIR . '/inc/customizer.php';
require S21NZ_DIR . '/inc/builder/elements.php';
require S21NZ_DIR . '/inc/builder/render.php';
require S21NZ_DIR . '/inc/integrations/migration-bridge.php';
require S21NZ_DIR . '/inc/integrations/arsb-primary-menu.php';
require S21NZ_DIR . '/inc/integrations/adsb-feed.php';
require S21NZ_DIR . '/inc/debug-metrics.php';

/*
 * Elementor integration code is loaded only when Elementor is actually
 * active. Plugins load before the theme, so the constant is reliable here.
 */
if ( defined( 'ELEMENTOR_VERSION' ) ) {
	require S21NZ_DIR . '/inc/integrations/elementor.php';
}

if ( class_exists( 'WooCommerce' ) ) {
	require S21NZ_DIR . '/inc/integrations/woocommerce.php';
}

if ( is_admin() ) {
	require S21NZ_DIR . '/inc/admin/compat-matrix.php';
	require S21NZ_DIR . '/inc/admin/compat-checker.php';
	require S21NZ_DIR . '/inc/admin/site-scan.php';
	require S21NZ_DIR . '/inc/admin/transfer.php';
	require S21NZ_DIR . '/inc/admin/templates.php';
	require S21NZ_DIR . '/inc/admin/meta-box.php';
	require S21NZ_DIR . '/inc/admin/admin-page.php';
	require S21NZ_DIR . '/inc/admin/menu-design.php';
}
