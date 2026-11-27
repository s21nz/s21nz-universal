<?php
/**
 * Export / import theme settings (since 1.2.0) — e.g. staging → live.
 *
 * Export: one JSON file with this theme's settings, the menu assigned to
 * each menu location (by menu name) and the logo (attachment ID).
 * Import: settings are re-sanitized exactly like a normal save; menu
 * locations and logo are applied only when matching items exist on this
 * site. Only this theme's own option and theme_mods are written.
 *
 * @package S21NZ_Universal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function s21nz_transfer_export() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Not allowed.', 's21nz-universal' ) );
	}
	check_admin_referer( 's21nz_export' );
	$locations = array();
	foreach ( get_nav_menu_locations() as $loc => $menu_id ) {
		$menu = $menu_id ? wp_get_nav_menu_object( $menu_id ) : false;
		if ( $menu ) {
			$locations[ $loc ] = $menu->name;
		}
	}
	$data = array(
		'theme'     => 's21nz-universal',
		'version'   => S21NZ_VERSION,
		'exported'  => gmdate( 'c' ),
		'site'      => home_url( '/' ),
		'options'   => get_option( S21NZ_OPTION, array() ),
		'menus'     => $locations,
		'logo'      => (int) get_theme_mod( 'custom_logo' ),
	);
	nocache_headers();
	header( 'Content-Type: application/json; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename="s21nz-universal-settings-' . gmdate( 'Y-m-d' ) . '.json"' );
	echo wp_json_encode( $data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE );
	exit;
}
add_action( 'admin_post_s21nz_export', 's21nz_transfer_export' );

function s21nz_transfer_import() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Not allowed.', 's21nz-universal' ) );
	}
	check_admin_referer( 's21nz_import' );
	$back = admin_url( 'admin.php?page=s21nz-universal&tab=compatibility' );
	// phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- file upload is validated below.
	$file = isset( $_FILES['s21nz_file']['tmp_name'] ) ? $_FILES['s21nz_file']['tmp_name'] : '';
	if ( ! $file || ! is_uploaded_file( $file ) || filesize( $file ) > 512000 ) {
		wp_safe_redirect( add_query_arg( 'transfer', 'nofile', $back ) );
		exit;
	}
	// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- uploaded temp file.
	$data = json_decode( (string) file_get_contents( $file ), true );
	if ( ! is_array( $data ) || ( $data['theme'] ?? '' ) !== 's21nz-universal' || ! isset( $data['options'] ) || ! is_array( $data['options'] ) ) {
		wp_safe_redirect( add_query_arg( 'transfer', 'invalid', $back ) );
		exit;
	}

	// Same sanitizing as a normal save (no "_tab": the whole set is validated).
	unset( $data['options']['_tab'] );
	update_option( S21NZ_OPTION, s21nz_sanitize_options( $data['options'] ) );

	$applied = array();
	if ( ! empty( $_POST['s21nz_menus'] ) && ! empty( $data['menus'] ) && is_array( $data['menus'] ) ) {
		$locations = get_nav_menu_locations();
		$registered = get_registered_nav_menus();
		foreach ( $data['menus'] as $loc => $name ) {
			$menu = wp_get_nav_menu_object( sanitize_text_field( (string) $name ) );
			if ( $menu && isset( $registered[ $loc ] ) ) {
				$locations[ $loc ] = (int) $menu->term_id;
				$applied[]         = $loc;
			}
		}
		set_theme_mod( 'nav_menu_locations', $locations );
	}
	if ( ! empty( $_POST['s21nz_logo'] ) && ! empty( $data['logo'] ) && wp_attachment_is_image( (int) $data['logo'] ) ) {
		set_theme_mod( 'custom_logo', (int) $data['logo'] );
		$applied[] = 'logo';
	}
	wp_safe_redirect( add_query_arg( array( 'transfer' => 'done', 'applied' => count( $applied ) ), $back ) );
	exit;
}
add_action( 'admin_post_s21nz_import', 's21nz_transfer_import' );

/**
 * Admin box (Compatibility tab).
 */
function s21nz_transfer_box() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- display only.
	$state = isset( $_GET['transfer'] ) ? sanitize_key( wp_unslash( $_GET['transfer'] ) ) : '';
	$msgs  = array(
		'done'    => array( 'success', __( 'Settings imported. Check the header, footer and homepage.', 's21nz-universal' ) ),
		'invalid' => array( 'error', __( 'That file is not an S21NZ Universal settings export.', 's21nz-universal' ) ),
		'nofile'  => array( 'error', __( 'Choose the exported .json file first.', 's21nz-universal' ) ),
	);
	// phpcs:enable
	echo '<h2 id="s21-transfer">' . esc_html__( 'Move settings (e.g. staging → live)', 's21nz-universal' ) . '</h2>';
	if ( isset( $msgs[ $state ] ) ) {
		echo '<div class="notice notice-' . esc_attr( $msgs[ $state ][0] ) . ' inline"><p>' . esc_html( $msgs[ $state ][1] ) . '</p></div>';
	}
	echo '<p class="description">' . esc_html__( 'Export on the site where everything is set up, then import on the other site. Only this theme\'s settings, menu locations and logo are included — no posts, pages, plugins or users.', 's21nz-universal' ) . '</p>';
	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" class="s21-inline-form">';
	wp_nonce_field( 's21nz_export' );
	echo '<input type="hidden" name="action" value="s21nz_export">';
	submit_button( __( 'Export settings (.json)', 's21nz-universal' ), 'secondary', 'submit', false );
	echo '</form>';
	echo '<form method="post" enctype="multipart/form-data" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" style="margin-top:14px;padding:14px;background:#fff;border:1px solid #dcdcde;max-width:760px" data-confirm="' . esc_attr__( 'Replace this site\'s S21NZ Universal settings with the imported file?', 's21nz-universal' ) . '">';
	wp_nonce_field( 's21nz_import' );
	echo '<input type="hidden" name="action" value="s21nz_import">';
	echo '<p><input type="file" name="s21nz_file" accept=".json,application/json"></p>';
	echo '<p><label><input type="checkbox" name="s21nz_menus" value="1" checked> ' . esc_html__( 'Also assign menus to the same locations (matched by menu name)', 's21nz-universal' ) . '</label><br>';
	echo '<label><input type="checkbox" name="s21nz_logo" value="1" checked> ' . esc_html__( 'Also use the same logo (if that image exists here)', 's21nz-universal' ) . '</label></p>';
	submit_button( __( 'Import settings', 's21nz-universal' ), 'primary', 'submit', false );
	echo '</form>';
}
