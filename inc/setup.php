<?php
/**
 * Theme supports, menus, widget areas, theme-switch bookkeeping.
 *
 * @package S21NZ_Universal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function s21nz_setup() {
	load_theme_textdomain( 's21nz-universal', S21NZ_DIR . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 120,
			'width'       => 400,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	// Block editor (Gutenberg).
	add_theme_support( 'align-wide' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/editor-style.css' );

	/*
	 * Menu location slugs chosen to match the most common theme slugs so
	 * WordPress can remap existing menus automatically on theme switch.
	 */
	register_nav_menus(
		array(
			'primary'   => __( 'Primary Menu', 's21nz-universal' ),
			'secondary' => __( 'Secondary Menu', 's21nz-universal' ),
			'mobile'    => __( 'Mobile Menu (optional, defaults to Primary)', 's21nz-universal' ),
			'footer'    => __( 'Footer Menu', 's21nz-universal' ),
			'footer-2'  => __( 'Footer Menu 2', 's21nz-universal' ),
		)
	);
}
add_action( 'after_setup_theme', 's21nz_setup' );

/**
 * Content width for embeds; filterable.
 */
function s21nz_content_width() {
	$GLOBALS['content_width'] = apply_filters( 's21nz_content_width', 800 );
}
add_action( 'after_setup_theme', 's21nz_content_width', 0 );

function s21nz_widgets_init() {
	$common = array(
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h2 class="widget-title">',
		'after_title'   => '</h2>',
	);
	register_sidebar(
		array_merge(
			$common,
			array(
				'name'        => __( 'Sidebar', 's21nz-universal' ),
				'id'          => 'sidebar-1',
				'description' => __( 'Shown on posts, pages and archives that use a sidebar layout.', 's21nz-universal' ),
			)
		)
	);
	register_sidebar(
		array_merge(
			$common,
			array(
				'name'        => __( 'Header', 's21nz-universal' ),
				'id'          => 'header-widget',
				'description' => __( 'Shown where the "Header Widget Area" element is placed in the Header Builder (e.g. a language switcher).', 's21nz-universal' ),
			)
		)
	);
	for ( $i = 1; $i <= 4; $i++ ) {
		register_sidebar(
			array_merge(
				$common,
				array(
					/* translators: %d: column number */
					'name' => sprintf( __( 'Footer Column %d', 's21nz-universal' ), $i ),
					'id'   => 'footer-' . $i,
				)
			)
		);
	}
}
add_action( 'widgets_init', 's21nz_widgets_init' );

/**
 * Remember which theme was active before this one (theme-owned option only;
 * no content is migrated or changed). Used by the compatibility report.
 *
 * @param string   $old_name  Old theme name.
 * @param WP_Theme $old_theme Old theme object.
 */
function s21nz_after_switch_theme( $old_name, $old_theme = null ) {
	if ( $old_theme instanceof WP_Theme && $old_theme->get_stylesheet() !== get_stylesheet() ) {
		update_option(
			's21nz_universal_previous_theme',
			array(
				'stylesheet' => $old_theme->get_stylesheet(),
				'template'   => $old_theme->get_template(),
				'name'       => $old_theme->get( 'Name' ),
				'version'    => $old_theme->get( 'Version' ),
				'switched'   => time(),
			),
			false
		);
	}
	update_option( 's21nz_universal_show_welcome', 1, false );
}
add_action( 'after_switch_theme', 's21nz_after_switch_theme', 10, 2 );
