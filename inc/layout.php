<?php
/**
 * Layout decisions (sidebar, stretched, header/footer/title visibility) and
 * body classes. All results are computed once per request.
 *
 * Resolution order for singular content:
 *   1. This theme's per-page setting (meta box)
 *   2. Page template chosen in the editor
 *   3. Previous theme's per-page setting (read-only migration bridge)
 *   4. Page built with a page builder (Elementor) → stretched
 *   5. Global defaults from S21NZ Universal (left admin menu)
 *
 * @package S21NZ_Universal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Theme-owned post meta keys (prefixed, never shared with other plugins).
 */
function s21nz_meta_keys() {
	return array(
		'_s21nz_layout'      => array( '', 'right', 'left', 'none', 'stretched' ),
		'_s21nz_title'       => array( '', 'hide' ),
		'_s21nz_header'      => array( '', 'hide' ),
		'_s21nz_footer'      => array( '', 'hide' ),
		'_s21nz_transparent' => array( '', 'on', 'off' ),
	);
}

function s21nz_register_meta() {
	foreach ( s21nz_meta_keys() as $key => $choices ) {
		register_post_meta(
			'',
			$key,
			array(
				'type'              => 'string',
				'single'            => true,
				'show_in_rest'      => false,
				'sanitize_callback' => function ( $value ) use ( $choices ) {
					return in_array( $value, $choices, true ) ? $value : '';
				},
				'auth_callback'     => function ( $allowed, $meta_key, $post_id ) {
					return current_user_can( 'edit_post', $post_id );
				},
			)
		);
	}
}
add_action( 'init', 's21nz_register_meta' );

/**
 * Current singular post ID, or 0.
 */
function s21nz_current_id() {
	if ( is_singular() ) {
		return (int) get_queried_object_id();
	}
	// Posts page and WooCommerce shop are pages too; let their meta apply.
	if ( is_home() && ! is_front_page() ) {
		return (int) get_option( 'page_for_posts' );
	}
	return (int) apply_filters( 's21nz_context_post_id', 0 );
}

function s21nz_meta( $key ) {
	$id = s21nz_current_id();
	if ( ! $id ) {
		return '';
	}
	$v = get_post_meta( $id, $key, true );
	return is_string( $v ) ? $v : '';
}

/**
 * Is the current singular content built with a page builder?
 * Integrations hook the filter; without Elementor this is always false.
 */
function s21nz_is_builder_page() {
	static $r = null;
	if ( null === $r ) {
		$id = s21nz_current_id();
		$r  = $id ? (bool) apply_filters( 's21nz_is_builder_page', false, $id ) : false;
	}
	return $r;
}

function s21nz_template_slug() {
	$id = s21nz_current_id();
	return $id ? (string) get_page_template_slug( $id ) : '';
}

/**
 * Layout for the current request: right | left | none | stretched.
 */
function s21nz_layout() {
	static $layout = null;
	if ( null !== $layout ) {
		return $layout;
	}
	$o  = s21nz_options();
	$id = s21nz_current_id();

	$layout = '';
	if ( $id ) {
		$layout = s21nz_meta( '_s21nz_layout' );
		if ( ! $layout ) {
			$tpl_map = array(
				'page-templates/no-sidebar.php' => 'none',
				'page-templates/stretched.php'  => 'stretched',
				'page-templates/blank.php'      => 'stretched',
			);
			$tpl     = s21nz_template_slug();
			$layout  = isset( $tpl_map[ $tpl ] ) ? $tpl_map[ $tpl ] : '';
		}
		if ( ! $layout ) {
			$layout = s21nz_bridge_layout( $id );
		}
		if ( ! $layout && s21nz_is_builder_page() ) {
			$layout = 'stretched';
		}
	}
	if ( ! $layout ) {
		if ( is_page() || ( is_home() && ! is_front_page() && $id ) ) {
			$layout = is_page() ? $o['page_layout'] : $o['archive_layout'];
		} elseif ( is_singular() ) {
			$layout = $o['post_layout'];
		} else {
			$layout = $o['archive_layout'];
		}
	}
	$layout = apply_filters( 's21nz_layout', $layout );

	// A sidebar layout with no widgets falls back to a single column.
	if ( in_array( $layout, array( 'left', 'right' ), true ) && ! is_active_sidebar( 'sidebar-1' ) ) {
		$layout = 'none';
	}
	return $layout;
}

function s21nz_has_sidebar() {
	return in_array( s21nz_layout(), array( 'left', 'right' ), true );
}

/**
 * Should the theme output its header area (native, Elementor or addon)?
 */
function s21nz_header_enabled() {
	$id   = s21nz_current_id();
	$show = ! ( 'page-templates/blank.php' === s21nz_template_slug()
		|| 'hide' === s21nz_meta( '_s21nz_header' )
		|| ( $id && s21nz_bridge_hides( $id, 'header' ) ) );
	return (bool) apply_filters( 's21nz_header_enabled', $show );
}

function s21nz_footer_enabled() {
	$id   = s21nz_current_id();
	$show = ! ( ! s21nz_opt( 'footer_on' )
		|| 'page-templates/blank.php' === s21nz_template_slug()
		|| 'hide' === s21nz_meta( '_s21nz_footer' )
		|| ( $id && s21nz_bridge_hides( $id, 'footer' ) ) );
	return (bool) apply_filters( 's21nz_footer_enabled', $show );
}

function s21nz_title_enabled() {
	$id   = s21nz_current_id();
	$hide = 'hide' === s21nz_meta( '_s21nz_title' )
		|| ( $id && s21nz_bridge_hides( $id, 'title' ) )
		|| ( 'builder' === s21nz_opt( 'elementor_mode' ) && s21nz_is_builder_page() )
		|| ( is_page() && 'hide' === s21nz_opt( 'page_title' ) )
		|| ( is_page() && 'hide_builder' === s21nz_opt( 'page_title' ) && s21nz_is_builder_page() );
	return (bool) apply_filters( 's21nz_title_enabled', ! $hide );
}

/**
 * Transparent header requested for this request?
 */
function s21nz_transparent_header() {
	$meta = s21nz_meta( '_s21nz_transparent' );
	if ( 'on' === $meta ) {
		return true;
	}
	if ( 'off' === $meta ) {
		return false;
	}
	$opt = s21nz_opt( 'transparent' );
	return 'all' === $opt || ( 'front' === $opt && is_front_page() );
}

/**
 * Body classes. Element-level classes only; nothing is removed.
 *
 * @param string[] $classes Classes.
 * @return string[]
 */
function s21nz_body_classes( $classes ) {
	$classes[] = 's21-layout-' . s21nz_layout();
	if ( s21nz_opt( 'narrow_content' ) ) {
		$classes[] = 's21-narrow-content';
	}
	$classes[] = 's21-elementor-mode-' . s21nz_opt( 'elementor_mode' );
	$classes[] = 'desktop' === s21nz_opt( 'tablet_layout' ) ? 's21-tablet-desktop-header' : 's21-tablet-mobile-header';
	if ( s21nz_is_builder_page() ) {
		$classes[] = 's21-builder-page';
	}
	if ( ! s21nz_title_enabled() ) {
		$classes[] = 's21-no-title';
	}
	if ( s21nz_native_header_active() ) {
		$sticky = s21nz_opt( 'sticky' );
		if ( 'off' !== $sticky ) {
			$classes[] = 's21-sticky-' . $sticky;
		}
		if ( s21nz_opt( 'header_full_width' ) ) {
			$classes[] = 's21-header-full';
		}
		if ( s21nz_transparent_header() ) {
			$classes[] = 's21-transparent-header';
		}
	}
	return $classes;
}
add_filter( 'body_class', 's21nz_body_classes' );

/**
 * Open / close the content layout around the loop.
 */
function s21nz_layout_open() {
	$layout = s21nz_layout();
	if ( 'stretched' === $layout ) {
		echo '<main id="primary" class="site-main s21-stretched">';
		return;
	}
	echo '<div class="s21-container s21-layout s21-layout--' . esc_attr( $layout ) . '">';
	echo '<main id="primary" class="site-main">';
}

function s21nz_layout_close() {
	echo '</main>';
	if ( 'stretched' === s21nz_layout() ) {
		return;
	}
	if ( s21nz_has_sidebar() ) {
		get_sidebar();
	}
	echo '</div>';
}
