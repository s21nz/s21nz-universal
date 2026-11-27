<?php
/**
 * ADS-B feed proxy for the "Live Flights over Bangladesh" page snippet.
 *
 * GET /wp-json/arsb/v1/adsb returns aircraft within 250 nm of Bangladesh.
 * adsb.lol (ODbL 1.0) does not allow direct browser calls (no CORS header),
 * so the site fetches it server-side and caches one shared copy for all
 * visitors. Without a key adsb.lol allows 500 requests a day per server IP,
 * so the cache lasts 180 s; with a key (define S21NZ_ADSB_KEY in wp-config.php)
 * it lasts 20 s. Both can be changed with the s21nz_adsb_ttl filter.
 *
 * @package S21NZ_Universal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'rest_api_init', 's21nz_adsb_register_route' );

/**
 * Register the public read-only route.
 */
function s21nz_adsb_register_route() {
	register_rest_route(
		'arsb/v1',
		'/adsb',
		array(
			'methods'             => 'GET',
			'callback'            => 's21nz_adsb_feed',
			'permission_callback' => '__return_true',
		)
	);
}

/**
 * Seconds one fetched copy is shared before asking adsb.lol again.
 *
 * @return int
 */
function s21nz_adsb_ttl() {
	$ttl = ( defined( 'S21NZ_ADSB_KEY' ) && S21NZ_ADSB_KEY ) ? 20 : 180;
	return max( 10, (int) apply_filters( 's21nz_adsb_ttl', $ttl ) );
}

/**
 * Build the response, from cache when fresh.
 *
 * @return WP_REST_Response
 */
function s21nz_adsb_feed() {
	$ttl    = s21nz_adsb_ttl();
	$cached = get_transient( 's21nz_adsb_cache' );

	if ( is_array( $cached ) && ( time() - $cached['fetched'] ) < $ttl ) {
		return s21nz_adsb_response( $cached, $ttl, 200 );
	}

	// Blocked after a 429, or another request is already fetching: serve the last copy.
	if ( get_transient( 's21nz_adsb_backoff' ) || get_transient( 's21nz_adsb_lock' ) ) {
		return is_array( $cached )
			? s21nz_adsb_response( $cached, $ttl, 200 )
			: s21nz_adsb_error( get_transient( 's21nz_adsb_backoff' ) ? 429 : 503 );
	}

	set_transient( 's21nz_adsb_lock', 1, 15 );

	$args = array(
		'timeout'    => 8,
		'user-agent' => 'ARSB-ADSB-Page/1.0 (+' . home_url( '/' ) . ')',
		'headers'    => array( 'Accept' => 'application/json' ),
	);
	if ( defined( 'S21NZ_ADSB_KEY' ) && S21NZ_ADSB_KEY ) {
		$args['headers']['x-api-key'] = S21NZ_ADSB_KEY;
	}

	$res  = wp_remote_get( 'https://api.adsb.lol/v2/point/23.7/90.35/250', $args );
	$code = is_wp_error( $res ) ? 0 : (int) wp_remote_retrieve_response_code( $res );
	$data = 200 === $code ? json_decode( wp_remote_retrieve_body( $res ), true ) : null;

	delete_transient( 's21nz_adsb_lock' );

	if ( ! is_array( $data ) || ! isset( $data['ac'] ) || ! is_array( $data['ac'] ) ) {
		if ( 429 === $code ) {
			$wait = (int) wp_remote_retrieve_header( $res, 'retry-after' );
			set_transient( 's21nz_adsb_backoff', 1, $wait > 0 ? min( $wait, DAY_IN_SECONDS ) : 15 * MINUTE_IN_SECONDS );
		} else {
			set_transient( 's21nz_adsb_backoff', 1, 60 );
		}
		return is_array( $cached ) ? s21nz_adsb_response( $cached, $ttl, 200 ) : s21nz_adsb_error( 429 === $code ? 429 : 502 );
	}

	$keep = array_flip( array( 'hex', 'flight', 'r', 't', 'lat', 'lon', 'alt_baro', 'gs', 'track', 'true_heading', 'mag_heading', 'squawk', 'baro_rate', 'geom_rate', 'category', 'emergency', 'seen_pos' ) );
	$ac   = array();
	foreach ( $data['ac'] as $a ) {
		if ( ! is_array( $a ) || ! isset( $a['lat'], $a['lon'] ) ) {
			continue;
		}
		if ( isset( $a['seen_pos'] ) && $a['seen_pos'] > 60 ) {
			continue;
		}
		$ac[] = array_intersect_key( $a, $keep );
	}

	$copy = array(
		'fetched' => time(),
		'ac'      => $ac,
	);
	// Kept for a day so a stale copy can be shown if adsb.lol is down or rate-limited.
	set_transient( 's21nz_adsb_cache', $copy, DAY_IN_SECONDS );

	return s21nz_adsb_response( $copy, $ttl, 200 );
}

/**
 * JSON response with the fields the page snippet reads.
 *
 * @param array $copy   Cached copy.
 * @param int   $ttl    Shared cache lifetime.
 * @param int   $status HTTP status.
 * @return WP_REST_Response
 */
function s21nz_adsb_response( $copy, $ttl, $status ) {
	$age = max( 0, time() - (int) $copy['fetched'] );
	$res = new WP_REST_Response(
		array(
			'source'  => 'adsb.lol',
			'license' => 'ODbL-1.0',
			'fetched' => (int) $copy['fetched'],
			'age'     => $age,
			'ttl'     => $ttl,
			'ac'      => $copy['ac'],
		),
		$status
	);
	$res->header( 'Cache-Control', 'public, max-age=' . max( 5, min( $ttl - $age, $ttl ) ) );
	return $res;
}

/**
 * Error response when no copy is available at all.
 *
 * @param int $status HTTP status.
 * @return WP_REST_Response
 */
function s21nz_adsb_error( $status ) {
	$res = new WP_REST_Response( array( 'error' => 429 === $status ? 'rate_limited' : 'unavailable' ), $status );
	$res->header( 'Cache-Control', 'no-store' );
	return $res;
}
