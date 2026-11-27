<?php
/**
 * Performance metrics for benchmarking (off by default).
 *
 * Prints an HTML comment at the very end of the page with PHP time, peak
 * memory and query count. Shown only when:
 *   - a logged-in administrator adds ?s21nz_metrics=1 to a URL, or
 *   - wp-config.php on a STAGING site defines S21NZ_METRICS as true
 *     (used by tools/benchmark.ps1 for anonymous, cache-free runs).
 *
 * Nothing is stored, logged or sent anywhere.
 *
 * @package S21NZ_Universal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function s21nz_metrics_enabled() {
	if ( defined( 'S21NZ_METRICS' ) && S21NZ_METRICS ) {
		return true;
	}
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only flag.
	return isset( $_GET['s21nz_metrics'] ) && is_user_logged_in() && current_user_can( 'manage_options' );
}

function s21nz_metrics_output() {
	if ( ! s21nz_metrics_enabled() ) {
		return;
	}
	$start = isset( $_SERVER['REQUEST_TIME_FLOAT'] ) ? (float) $_SERVER['REQUEST_TIME_FLOAT'] : 0;
	$time  = $start ? ( microtime( true ) - $start ) * 1000 : 0;
	printf(
		"\n<!-- s21nz-metrics time_ms=%.1f peak_mem_kb=%d queries=%d theme=%s elementor=%s -->\n",
		(float) $time,
		(int) ( memory_get_peak_usage() / 1024 ),
		(int) get_num_queries(),
		esc_html( S21NZ_VERSION ),
		defined( 'ELEMENTOR_VERSION' ) ? esc_html( ELEMENTOR_VERSION ) : 'none'
	);
}
// wp_footer (last) — only HTML pages, never AJAX/REST/feeds.
add_action( 'wp_footer', 's21nz_metrics_output', PHP_INT_MAX );
