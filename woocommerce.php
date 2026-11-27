<?php
/**
 * WooCommerce wrapper. WooCommerce renders its own templates inside.
 *
 * @package S21NZ_Universal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$s21nz_location = is_singular() ? 'single' : 'archive';
if ( ! ( function_exists( 's21nz_elementor_do_location' ) && s21nz_elementor_do_location( $s21nz_location ) ) ) {
	s21nz_layout_open();
	woocommerce_content();
	s21nz_layout_close();
}

get_footer();
