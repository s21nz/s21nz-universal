<?php
/**
 * Compatibility matrix.
 *
 * "Compatible" is NEVER assumed. A version branch is reported as Compatible
 * only if it is listed under `tested` here (shipped, verified by the
 * developer) or recorded on this site by an administrator after testing
 * on a staging site (Compatibility tab → "Record this environment").
 *
 * `min` is the minimum the code is written for (APIs it calls). Below `min`
 * is reported as Incompatible. Everything else is "Not Tested".
 *
 * To add verified versions: append the major.minor branch, e.g. '7.1'.
 *
 * @package S21NZ_Universal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function s21nz_compat_matrix() {
	return apply_filters(
		's21nz_compat_matrix',
		array(
			'php'           => array(
				'label'        => 'PHP',
				'min'          => S21NZ_MIN_PHP,
				'tested'       => array(),
				'incompatible' => array(),
			),
			'wordpress'     => array(
				'label'        => 'WordPress',
				'min'          => S21NZ_MIN_WP,
				'tested'       => array(),
				'incompatible' => array(),
			),
			'elementor'     => array(
				'label'        => 'Elementor',
				'min'          => '3.0',
				'tested'       => array(),
				'incompatible' => array(),
			),
			'elementor_pro' => array(
				'label'        => 'Elementor Pro',
				'min'          => '3.0',
				'tested'       => array(),
				'incompatible' => array(),
			),
			'woocommerce'   => array(
				'label'        => 'WooCommerce',
				'min'          => '7.0',
				'tested'       => array(),
				'incompatible' => array(),
			),
		)
	);
}
