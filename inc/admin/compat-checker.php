<?php
/**
 * Admin-only compatibility checker. Runs only when the Compatibility tab is
 * opened; nothing runs on the public site.
 *
 * @package S21NZ_Universal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Installed versions of the components we check (null = not active).
 */
function s21nz_compat_versions() {
	return array(
		'php'           => PHP_VERSION,
		'wordpress'     => $GLOBALS['wp_version'],
		'elementor'     => defined( 'ELEMENTOR_VERSION' ) ? ELEMENTOR_VERSION : null,
		'elementor_pro' => defined( 'ELEMENTOR_PRO_VERSION' ) ? ELEMENTOR_PRO_VERSION : null,
		'woocommerce'   => defined( 'WC_VERSION' ) ? WC_VERSION : null,
	);
}

function s21nz_version_branch( $version ) {
	$parts = explode( '.', preg_replace( '/[^0-9.].*$/', '', (string) $version ) );
	return ( isset( $parts[0] ) ? $parts[0] : '0' ) . '.' . ( isset( $parts[1] ) ? $parts[1] : '0' );
}

/**
 * Status for one component.
 *
 * @param string      $key     Component key.
 * @param string|null $version Installed version.
 * @return array{status:string,note:string}
 */
function s21nz_compat_status( $key, $version ) {
	$matrix = s21nz_compat_matrix();
	$m      = $matrix[ $key ];
	if ( null === $version ) {
		return array(
			'status' => 'inactive',
			'note'   => __( 'Not active — nothing to check.', 's21nz-universal' ),
		);
	}
	$branch = s21nz_version_branch( $version );
	if ( version_compare( $version, $m['min'], '<' ) ) {
		return array(
			'status' => 'incompatible',
			/* translators: %s: minimum version */
			'note'   => sprintf( __( 'Below the minimum supported version (%s).', 's21nz-universal' ), $m['min'] ),
		);
	}
	if ( in_array( $branch, $m['incompatible'], true ) ) {
		return array(
			'status' => 'incompatible',
			'note'   => __( 'Known problems with this version branch.', 's21nz-universal' ),
		);
	}
	if ( in_array( $branch, $m['tested'], true ) ) {
		return array(
			'status' => 'compatible',
			'note'   => __( 'Verified by the theme developer.', 's21nz-universal' ),
		);
	}
	$recorded = get_option( 's21nz_universal_tested', array() );
	if ( is_array( $recorded ) && isset( $recorded[ $key ][ $branch ] ) ) {
		$r = $recorded[ $key ][ $branch ];
		return array(
			'status' => 'compatible',
			/* translators: 1: user, 2: date */
			'note'   => sprintf( __( 'Tested on this site by %1$s on %2$s.', 's21nz-universal' ), $r['user'], wp_date( get_option( 'date_format' ), $r['time'] ) ),
		);
	}
	return array(
		'status' => 'not-tested',
		'note'   => __( 'Not tested yet. Run the testing checklist on a staging copy before relying on it.', 's21nz-universal' ),
	);
}

/**
 * Extra environment checks (informational).
 *
 * @return array[] Each: label, status (ok|warn|info), note.
 */
function s21nz_compat_extra_checks() {
	$out = array();

	if ( defined( 'ELEMENTOR_PRO_VERSION' ) && ! defined( 'ELEMENTOR_VERSION' ) ) {
		$out[] = array(
			'label'  => 'Elementor Pro',
			'status' => 'warn',
			'note'   => __( 'Elementor Pro is active without Elementor. Pro content will not render until Elementor is activated.', 's21nz-universal' ),
		);
	}
	if ( defined( 'ELEMENTOR_VERSION' ) ) {
		$conditions = get_option( 'elementor_pro_theme_builder_conditions', array() );
		$counts     = array();
		if ( is_array( $conditions ) ) {
			foreach ( $conditions as $location => $templates ) {
				if ( is_array( $templates ) && $templates ) {
					$counts[] = $location . ': ' . count( $templates );
				}
			}
		}
		$out[] = array(
			'label'  => __( 'Elementor Theme Builder templates with display conditions', 's21nz-universal' ),
			'status' => 'info',
			'note'   => $counts ? implode( ', ', $counts ) : __( 'None', 's21nz-universal' ),
		);
		$out[] = array(
			'label'  => __( 'Elementor mode', 's21nz-universal' ),
			'status' => 'info',
			'note'   => s21nz_opt( 'elementor_mode' ),
		);
	}
	if ( defined( 'HFE_VER' ) ) {
		$out[] = array(
			'label'  => 'Elementor Header & Footer Builder',
			'status' => 'ok',
			/* translators: %s: version */
			'note'   => sprintf( __( 'Detected (%s). Supported through its theme-support API.', 's21nz-universal' ), HFE_VER ),
		);
	}
	$palette = function_exists( 's21nz_bridge_palette' ) ? s21nz_bridge_palette() : array();
	if ( $palette ) {
		$out[] = array(
			'label'  => __( 'Previous theme colors (bridge)', 's21nz-universal' ),
			'status' => s21nz_opt( 'theme_bridge' ) ? 'ok' : 'warn',
			'note'   => s21nz_opt( 'theme_bridge' )
				/* translators: %d: number of colors */
				? sprintf( __( '%d saved colors from the previous theme are kept available for existing Elementor content.', 's21nz-universal' ), count( $palette ) )
				: __( 'Saved colors from the previous theme were found but the bridge is OFF — Elementor content that used them will lose those colors.', 's21nz-universal' ),
		);
	}
	if ( ! function_exists( 'wp_get_environment_type' ) || 'production' === wp_get_environment_type() ) {
		$out[] = array(
			'label'  => __( 'Environment', 's21nz-universal' ),
			'status' => 'info',
			'note'   => __( 'This site reports itself as production. Test theme changes on a staging copy first.', 's21nz-universal' ),
		);
	}
	return $out;
}

/**
 * Record the current environment as tested (admin attestation after running
 * the checklist). Stored in a theme-owned option.
 */
function s21nz_compat_record_tested() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Not allowed.', 's21nz-universal' ) );
	}
	check_admin_referer( 's21nz_record_tested' );
	$recorded = get_option( 's21nz_universal_tested', array() );
	$recorded = is_array( $recorded ) ? $recorded : array();
	$user     = wp_get_current_user();
	foreach ( s21nz_compat_versions() as $key => $version ) {
		if ( null === $version ) {
			continue;
		}
		$recorded[ $key ][ s21nz_version_branch( $version ) ] = array(
			'version' => $version,
			'user'    => $user->user_login,
			'time'    => time(),
		);
	}
	update_option( 's21nz_universal_tested', $recorded, false );
	wp_safe_redirect( admin_url( 'admin.php?page=s21nz-universal&tab=compatibility&recorded=1' ) );
	exit;
}
add_action( 'admin_post_s21nz_record_tested', 's21nz_compat_record_tested' );

function s21nz_compat_clear_tested() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Not allowed.', 's21nz-universal' ) );
	}
	check_admin_referer( 's21nz_clear_tested' );
	delete_option( 's21nz_universal_tested' );
	wp_safe_redirect( admin_url( 'admin.php?page=s21nz-universal&tab=compatibility' ) );
	exit;
}
add_action( 'admin_post_s21nz_clear_tested', 's21nz_compat_clear_tested' );
