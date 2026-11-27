<?php
/**
 * Theme-switch report: finds functionality that depended on the previous
 * theme. READ-ONLY scan, run on demand by an administrator.
 *
 * Two optional, explicit, non-destructive import actions are offered:
 *   - copy the previous theme's Additional CSS into this theme
 *   - reuse the previous theme's custom logo
 * Both only write THIS theme's own data; the previous theme's data is kept,
 * so switching back restores everything exactly.
 *
 * @package S21NZ_Universal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function s21nz_previous_theme() {
	$prev = get_option( 's21nz_universal_previous_theme' );
	if ( is_array( $prev ) && ! empty( $prev['stylesheet'] ) ) {
		return $prev;
	}
	return null;
}

/**
 * Run the scan. Bounded: batches of 200 rows, at most 5,000 items per source.
 *
 * @return array
 */
function s21nz_run_site_scan() {
	global $wpdb;
	$started = microtime( true );
	$result  = array(
		'time'       => time(),
		'shortcodes' => array(),
		'templates'  => array(),
		'css'        => null,
		'logo'       => null,
		'menus'      => array(),
		'widgets'    => array(),
		'plugins'    => array(),
		'scanned'    => 0,
		'truncated'  => false,
	);

	/* 1. Shortcodes used in content (post_content and Elementor data) that are not registered now. */
	$excluded_types = array( 'revision', 'nav_menu_item', 'customize_changeset', 'oembed_cache', 'wp_global_styles', 'user_request' );
	$type_in        = implode( ',', array_fill( 0, count( $excluded_types ), '%s' ) );
	$found          = array();
	$limit          = 200;
	$max            = 5000;
	$pattern        = '/\[([A-Za-z][A-Za-z0-9_\-]{1,40})(?=[\s\]\/])/';

	for ( $offset = 0; $offset < $max; $offset += $limit ) {
		// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared,WordPress.DB.DirectDatabaseQuery -- placeholders built above; read-only admin scan.
		$rows = $wpdb->get_results( $wpdb->prepare( "SELECT ID, post_content FROM {$wpdb->posts} WHERE post_status IN ('publish','private','draft','future','pending') AND post_type NOT IN ($type_in) AND post_content LIKE %s ORDER BY ID LIMIT %d OFFSET %d", array_merge( $excluded_types, array( '%[%', $limit, $offset ) ) ) );
		if ( ! $rows ) {
			break;
		}
		foreach ( $rows as $row ) {
			s21nz_scan_collect( $pattern, $row->post_content, (int) $row->ID, $found );
		}
		$result['scanned'] += count( $rows );
		if ( count( $rows ) < $limit ) {
			break;
		}
		if ( $offset + $limit >= $max ) {
			$result['truncated'] = true;
		}
	}
	for ( $offset = 0; $offset < $max; $offset += $limit ) {
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$rows = $wpdb->get_results( $wpdb->prepare( "SELECT post_id, meta_value FROM {$wpdb->postmeta} WHERE meta_key = '_elementor_data' AND meta_value LIKE %s ORDER BY meta_id LIMIT %d OFFSET %d", '%[%', $limit, $offset ) );
		if ( ! $rows ) {
			break;
		}
		foreach ( $rows as $row ) {
			s21nz_scan_collect( $pattern, $row->meta_value, (int) $row->post_id, $found );
		}
		if ( count( $rows ) < $limit ) {
			break;
		}
	}
	foreach ( $found as $tag => $info ) {
		if ( ! shortcode_exists( $tag ) ) {
			$result['shortcodes'][ $tag ] = $info;
		}
	}
	uasort(
		$result['shortcodes'],
		function ( $a, $b ) {
			return $b['count'] - $a['count'];
		}
	);

	/* 2. Page templates that do not exist in this theme. */
	$known = array( 'default', '', 'elementor_canvas', 'elementor_header_footer', 'elementor_theme' );
	$theme_templates = array_keys( wp_get_theme()->get_page_templates( null, 'page' ) + wp_get_theme()->get_page_templates( null, 'post' ) );
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery
	$rows = $wpdb->get_results( "SELECT pm.meta_value AS tpl, COUNT(*) AS n, MIN(pm.post_id) AS example FROM {$wpdb->postmeta} pm INNER JOIN {$wpdb->posts} p ON p.ID = pm.post_id WHERE pm.meta_key = '_wp_page_template' AND p.post_status IN ('publish','private','draft','future') GROUP BY pm.meta_value LIMIT 200" );
	foreach ( (array) $rows as $row ) {
		if ( in_array( $row->tpl, $known, true ) || in_array( $row->tpl, $theme_templates, true ) ) {
			continue;
		}
		$result['templates'][] = array(
			'template' => $row->tpl,
			'count'    => (int) $row->n,
			'example'  => (int) $row->example,
		);
	}

	/* 3–6. Previous theme data. */
	$prev = s21nz_previous_theme();
	if ( $prev ) {
		$old_css = wp_get_custom_css_post( $prev['stylesheet'] );
		$new_css = wp_get_custom_css_post( get_stylesheet() );
		$result['css'] = array(
			'old_bytes' => $old_css ? strlen( $old_css->post_content ) : 0,
			'new_bytes' => $new_css ? strlen( $new_css->post_content ) : 0,
		);

		$old_mods = get_option( 'theme_mods_' . $prev['stylesheet'], array() );
		$old_mods = is_array( $old_mods ) ? $old_mods : array();
		$result['logo'] = array(
			'old' => isset( $old_mods['custom_logo'] ) ? (int) $old_mods['custom_logo'] : 0,
			'new' => (int) get_theme_mod( 'custom_logo' ),
		);

		$old_locations = isset( $old_mods['nav_menu_locations'] ) && is_array( $old_mods['nav_menu_locations'] ) ? $old_mods['nav_menu_locations'] : array();
		foreach ( $old_locations as $loc => $menu_id ) {
			$menu = $menu_id ? wp_get_nav_menu_object( $menu_id ) : false;
			if ( $menu ) {
				$result['menus'][] = array(
					'location' => $loc,
					'menu'     => $menu->name,
					'menu_id'  => (int) $menu_id,
				);
			}
		}

		/* Active plugins that call the previous theme's hooks/functions. */
		$prefix = str_replace( '-', '_', sanitize_key( $prev['template'] ) ) . '_';
		if ( strlen( $prefix ) > 3 ) {
			$result['plugins'] = s21nz_scan_plugins_for_prefix( $prefix, $prev['template'] );
		}
	}

	$sidebars = wp_get_sidebars_widgets();
	foreach ( (array) $sidebars as $sidebar => $widgets ) {
		if ( ( 'wp_inactive_widgets' === $sidebar || 0 === strpos( $sidebar, 'orphaned_widgets' ) ) && is_array( $widgets ) && $widgets ) {
			$result['widgets'][ $sidebar ] = count( $widgets );
		}
	}

	$result['seconds'] = round( microtime( true ) - $started, 2 );
	update_option( 's21nz_universal_scan', $result, false );
	return $result;
}

/**
 * @param string $pattern Regex.
 * @param string $text    Content.
 * @param int    $id      Post ID.
 * @param array  $found   Accumulator.
 */
function s21nz_scan_collect( $pattern, $text, $id, &$found ) {
	if ( ! preg_match_all( $pattern, $text, $m ) ) {
		return;
	}
	foreach ( array_unique( $m[1] ) as $tag ) {
		$tag = strtolower( $tag );
		if ( ! isset( $found[ $tag ] ) ) {
			$found[ $tag ] = array(
				'count' => 0,
				'posts' => array(),
			);
		}
		++$found[ $tag ]['count'];
		if ( count( $found[ $tag ]['posts'] ) < 5 && ! in_array( $id, $found[ $tag ]['posts'], true ) ) {
			$found[ $tag ]['posts'][] = $id;
		}
	}
}

/**
 * Look for the previous theme's function/hook prefix in active plugins.
 * Bounded: PHP files only, ≤ 1 MB each, ≤ 600 files per plugin.
 *
 * @param string $prefix   Function prefix of the previous theme.
 * @param string $template Previous theme template slug (its own add-on is reported too).
 * @return array plugin name => [files matched]
 */
function s21nz_scan_plugins_for_prefix( $prefix, $template ) {
	$out     = array();
	$plugins = (array) get_option( 'active_plugins', array() );
	foreach ( $plugins as $plugin_file ) {
		$dir = WP_PLUGIN_DIR . '/' . dirname( $plugin_file );
		if ( '.' === dirname( $plugin_file ) ) {
			$files = array( WP_PLUGIN_DIR . '/' . $plugin_file );
		} else {
			$files = array();
			$it    = new RecursiveIteratorIterator( new RecursiveDirectoryIterator( $dir, FilesystemIterator::SKIP_DOTS ) );
			foreach ( $it as $f ) {
				if ( count( $files ) >= 600 ) {
					break;
				}
				if ( 'php' === strtolower( $f->getExtension() ) && $f->getSize() < 1048576 && false === strpos( $f->getPathname(), DIRECTORY_SEPARATOR . 'vendor' . DIRECTORY_SEPARATOR ) ) {
					$files[] = $f->getPathname();
				}
			}
		}
		$hits = 0;
		foreach ( $files as $file ) {
			// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- local file read.
			$src = @file_get_contents( $file );
			if ( $src && preg_match( '/[\'"]' . preg_quote( $prefix, '/' ) . '[a-z0-9_]+[\'"]|\b' . preg_quote( $prefix, '/' ) . '[a-z0-9_]+\s*\(/i', $src ) ) {
				++$hits;
			}
		}
		if ( $hits ) {
			$data  = get_file_data( WP_PLUGIN_DIR . '/' . $plugin_file, array( 'Name' => 'Plugin Name' ) );
			$out[] = array(
				'plugin' => $data['Name'] ? $data['Name'] : $plugin_file,
				'files'  => $hits,
				'addon'  => false !== stripos( $plugin_file, $template ),
			);
		}
	}
	return $out;
}

/* --------------------------------------------------------------------------
 * Admin actions
 * ----------------------------------------------------------------------- */

function s21nz_action_scan() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Not allowed.', 's21nz-universal' ) );
	}
	check_admin_referer( 's21nz_scan' );
	s21nz_run_site_scan();
	wp_safe_redirect( admin_url( 'admin.php?page=s21nz-universal&tab=compatibility#s21-scan' ) );
	exit;
}
add_action( 'admin_post_s21nz_scan', 's21nz_action_scan' );

function s21nz_action_import_css() {
	if ( ! current_user_can( 'edit_css' ) ) {
		wp_die( esc_html__( 'Not allowed.', 's21nz-universal' ) );
	}
	check_admin_referer( 's21nz_import_css' );
	$prev = s21nz_previous_theme();
	$old  = $prev ? wp_get_custom_css_post( $prev['stylesheet'] ) : null;
	if ( $old && '' !== trim( $old->post_content ) ) {
		$current = wp_get_custom_css_post( get_stylesheet() );
		$css     = $current && '' !== trim( $current->post_content )
			? $current->post_content . "\n\n/* Imported from " . $prev['name'] . " */\n" . $old->post_content
			: $old->post_content;
		// Writes ONLY this theme's Additional CSS; the previous theme's CSS is untouched.
		wp_update_custom_css_post( $css, array( 'stylesheet' => get_stylesheet() ) );
	}
	wp_safe_redirect( admin_url( 'admin.php?page=s21nz-universal&tab=compatibility&imported=css#s21-scan' ) );
	exit;
}
add_action( 'admin_post_s21nz_import_css', 's21nz_action_import_css' );

function s21nz_action_import_logo() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		wp_die( esc_html__( 'Not allowed.', 's21nz-universal' ) );
	}
	check_admin_referer( 's21nz_import_logo' );
	$prev = s21nz_previous_theme();
	if ( $prev ) {
		$mods = get_option( 'theme_mods_' . $prev['stylesheet'], array() );
		$id   = is_array( $mods ) && ! empty( $mods['custom_logo'] ) ? (int) $mods['custom_logo'] : 0;
		if ( $id && wp_attachment_is_image( $id ) ) {
			set_theme_mod( 'custom_logo', $id );
		}
	}
	wp_safe_redirect( admin_url( 'admin.php?page=s21nz-universal&tab=compatibility&imported=logo#s21-scan' ) );
	exit;
}
add_action( 'admin_post_s21nz_import_logo', 's21nz_action_import_logo' );
