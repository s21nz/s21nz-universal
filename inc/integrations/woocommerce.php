<?php
/**
 * WooCommerce support. Loaded only when WooCommerce is active.
 * WooCommerce keeps its own templates, CSS and JS; nothing is dequeued.
 *
 * @package S21NZ_Universal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function s21nz_wc_setup() {
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
}
add_action( 'after_setup_theme', 's21nz_wc_setup' );

function s21nz_wc_is_page() {
	return ( function_exists( 'is_woocommerce' ) && is_woocommerce() )
		|| ( function_exists( 'is_cart' ) && is_cart() )
		|| ( function_exists( 'is_checkout' ) && is_checkout() )
		|| ( function_exists( 'is_account_page' ) && is_account_page() );
}

/**
 * Shop/product archives: let the Shop page's own meta (layout, title…) apply.
 *
 * @param int $id Current ID.
 * @return int
 */
function s21nz_wc_context_id( $id ) {
	if ( ! $id && function_exists( 'is_shop' ) && is_shop() ) {
		return (int) wc_get_page_id( 'shop' );
	}
	return $id;
}
add_filter( 's21nz_context_post_id', 's21nz_wc_context_id' );

/**
 * Store pages default to no sidebar unless set per page.
 *
 * @param string $layout Layout.
 * @return string
 */
function s21nz_wc_layout( $layout ) {
	if ( s21nz_wc_is_page() && ! s21nz_meta( '_s21nz_layout' ) && ( is_cart() || is_checkout() || is_account_page() || is_product() ) ) {
		return 'none';
	}
	return $layout;
}
add_filter( 's21nz_layout', 's21nz_wc_layout' );

function s21nz_wc_assets() {
	if ( s21nz_wc_is_page() ) {
		$css = s21nz_css_path( 'woocommerce' );
		wp_enqueue_style( 's21nz-woocommerce', S21NZ_URI . '/' . $css, array( 's21nz-main' ), s21nz_asset_ver( $css ) );
	}
}
add_action( 'wp_enqueue_scripts', 's21nz_wc_assets', 25 );
