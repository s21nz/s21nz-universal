<?php
/**
 * Appearance → Customize: "S21NZ Universal" panel with live preview
 * (since 1.4.0).
 *
 * Every control edits the same theme option as the settings screen
 * (s21nz_universal_options[...]) and goes through the same sanitizer, so the
 * two places always agree. Colors, sizes and widths update instantly
 * (postMessage); other changes refresh the preview. The header and footer
 * builders are available here too, with drag & drop and live preview.
 *
 * @package S21NZ_Universal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Controls: key => [ section, type, label, transport, choices|null ].
 */
function s21nz_customizer_fields() {
	$schema = s21nz_extra_schema();
	$ch     = function ( $key ) use ( $schema ) {
		return isset( $schema[ $key ]['choices'] ) ? $schema[ $key ]['choices'] : array();
	};
	$sidebar = array(
		'right' => __( 'Right sidebar', 's21nz-universal' ),
		'left'  => __( 'Left sidebar', 's21nz-universal' ),
		'none'  => __( 'No sidebar', 's21nz-universal' ),
	);
	return array(
		// Colors & typography.
		'color_primary'      => array( 's21nz_colors', 'color', __( 'Primary / links', 's21nz-universal' ), 'postMessage' ),
		'color_text'         => array( 's21nz_colors', 'color', __( 'Text', 's21nz-universal' ), 'postMessage' ),
		'color_heading'      => array( 's21nz_colors', 'color', __( 'Headings', 's21nz-universal' ), 'postMessage' ),
		'color_bg'           => array( 's21nz_colors', 'color', __( 'Background', 's21nz-universal' ), 'postMessage' ),
		'color_border'       => array( 's21nz_colors', 'color', __( 'Borders', 's21nz-universal' ), 'postMessage' ),
		'font_size'          => array( 's21nz_colors', 'number', __( 'Base font size (px)', 's21nz-universal' ), 'postMessage' ),
		'font_preset'        => array( 's21nz_colors', 'select', __( 'Font style', 's21nz-universal' ), 'refresh', $ch( 'font_preset' ) ),
		'font_body'          => array( 's21nz_colors', 'text', __( 'Body font family (empty = default)', 's21nz-universal' ), 'refresh' ),
		'font_heading'       => array( 's21nz_colors', 'text', __( 'Heading font family (empty = default)', 's21nz-universal' ), 'refresh' ),
		// Layout.
		'site_layout'        => array( 's21nz_layout', 'select', __( 'Site layout', 's21nz-universal' ), 'refresh', $ch( 'site_layout' ) ),
		'boxed_bg'           => array( 's21nz_layout', 'color', __( 'Boxed: outside background', 's21nz-universal' ), 'postMessage' ),
		'container_width'    => array( 's21nz_layout', 'number', __( 'Container width (px)', 's21nz-universal' ), 'postMessage' ),
		'content_style'      => array( 's21nz_layout', 'select', __( 'Content style', 's21nz-universal' ), 'refresh', $ch( 'content_style' ) ),
		'page_layout'        => array( 's21nz_layout', 'select', __( 'Pages', 's21nz-universal' ), 'refresh', $sidebar ),
		'post_layout'        => array( 's21nz_layout', 'select', __( 'Posts', 's21nz-universal' ), 'refresh', $sidebar ),
		'archive_layout'     => array( 's21nz_layout', 'select', __( 'Blog & archives', 's21nz-universal' ), 'refresh', $sidebar ),
		'page_title'         => array( 's21nz_layout', 'select', __( 'Page titles', 's21nz-universal' ), 'refresh', array( 'show' => __( 'Show', 's21nz-universal' ), 'hide_builder' => __( 'Hide on pages built with Elementor', 's21nz-universal' ), 'hide' => __( 'Hide on all pages', 's21nz-universal' ) ) ),
		'post_title'         => array( 's21nz_layout', 'select', __( 'Post titles', 's21nz-universal' ), 'refresh', $ch( 'post_title' ) ),
		// Header.
		'header_bg'          => array( 's21nz_header', 'color', __( 'Header background', 's21nz-universal' ), 'postMessage' ),
		'header_text'        => array( 's21nz_header', 'color', __( 'Header text', 's21nz-universal' ), 'postMessage' ),
		'logo_width'         => array( 's21nz_header', 'number', __( 'Logo width, desktop (px)', 's21nz-universal' ), 'postMessage' ),
		'logo_width_mobile'  => array( 's21nz_header', 'number', __( 'Logo width, mobile (px)', 's21nz-universal' ), 'postMessage' ),
		'logo_title'         => array( 's21nz_header', 'checkbox', __( 'Show site title next to the logo', 's21nz-universal' ), 'refresh' ),
		'header_full_width'  => array( 's21nz_header', 'checkbox', __( 'Full window width header', 's21nz-universal' ), 'refresh' ),
		'sticky'             => array( 's21nz_header', 'select', __( 'Sticky header', 's21nz-universal' ), 'refresh', array( 'off' => __( 'Off', 's21nz-universal' ), 'desktop' => __( 'Desktop only', 's21nz-universal' ), 'mobile' => __( 'Mobile only', 's21nz-universal' ), 'both' => __( 'Desktop and mobile', 's21nz-universal' ) ) ),
		'sticky_shrink'      => array( 's21nz_header', 'checkbox', __( 'Shrink sticky header when scrolling', 's21nz-universal' ), 'refresh' ),
		'transparent'        => array( 's21nz_header', 'select', __( 'Transparent header', 's21nz-universal' ), 'refresh', array( 'off' => __( 'Off', 's21nz-universal' ), 'front' => __( 'Front page only', 's21nz-universal' ), 'all' => __( 'All pages', 's21nz-universal' ) ) ),
		'search_style'       => array( 's21nz_header', 'select', __( 'Search style', 's21nz-universal' ), 'refresh', array( 'power' => __( 'Power search (instant results, Ctrl+K)', 's21nz-universal' ), 'dropdown' => __( 'Simple dropdown', 's21nz-universal' ) ) ),
		// Menu style.
		'menu_layout'        => array( 's21nz_menu', 'select', __( 'Menu style', 's21nz-universal' ), 'refresh', $ch( 'menu_layout' ) ),
		'menu_bar_bg'        => array( 's21nz_menu', 'color', __( 'Two rows: bar color', 's21nz-universal' ), 'refresh' ),
		'menu_desc'          => array( 's21nz_menu', 'select', __( 'Dropdown descriptions', 's21nz-universal' ), 'refresh', $ch( 'menu_desc' ) ),
		'menu_mega'          => array( 's21nz_menu', 'text', __( 'Mega menu items (names, comma-separated)', 's21nz-universal' ), 'refresh' ),
		'brand_style'        => array( 's21nz_menu', 'select', __( 'Site name next to the logo', 's21nz-universal' ), 'refresh', $ch( 'brand_style' ) ),
		'brand_short'        => array( 's21nz_menu', 'text', __( 'Short name (empty = initials)', 's21nz-universal' ), 'refresh' ),
		'menu_top_icons'     => array( 's21nz_menu', 'checkbox', __( 'Icons on top menu items', 's21nz-universal' ), 'refresh' ),
		'menu_cta_last'      => array( 's21nz_menu', 'checkbox', __( 'Last menu item as a button', 's21nz-universal' ), 'refresh' ),
		'menu_hover'       => array( 's21nz_menu', 'select', __( 'Hover effect', 's21nz-universal' ), 'refresh', $ch( 'menu_hover' ) ),
		'menu_active'        => array( 's21nz_menu', 'select', __( 'Current page indicator', 's21nz-universal' ), 'refresh', $ch( 'menu_active' ) ),
		'dropdown_style'     => array( 's21nz_menu', 'select', __( 'Dropdown style', 's21nz-universal' ), 'refresh', $ch( 'dropdown_style' ) ),
		'menu_weight'        => array( 's21nz_menu', 'select', __( 'Menu font weight', 's21nz-universal' ), 'refresh', $ch( 'menu_weight' ) ),
		'menu_font_size'     => array( 's21nz_menu', 'number', __( 'Menu font size (px)', 's21nz-universal' ), 'postMessage' ),
		'menu_uppercase'     => array( 's21nz_menu', 'checkbox', __( 'Uppercase menu', 's21nz-universal' ), 'refresh' ),
		'menu_custom_colors' => array( 's21nz_menu', 'checkbox', __( 'Use the custom menu colors below', 's21nz-universal' ), 'refresh' ),
		'menu_text'          => array( 's21nz_menu', 'color', __( 'Menu text', 's21nz-universal' ), 'refresh' ),
		'menu_accent'        => array( 's21nz_menu', 'color', __( 'Menu accent', 's21nz-universal' ), 'refresh' ),
		// Footer.
		'footer_on'          => array( 's21nz_footer', 'checkbox', __( 'Show the theme footer', 's21nz-universal' ), 'refresh' ),
		'footer_style'       => array( 's21nz_footer', 'select', __( 'Footer columns', 's21nz-universal' ), 'refresh', $ch( 'footer_style' ) ),
		'footer_hide_front'  => array( 's21nz_footer', 'checkbox', __( 'Hide the theme footer on the front page', 's21nz-universal' ), 'refresh' ),
		'footer_bg'          => array( 's21nz_footer', 'color', __( 'Footer background', 's21nz-universal' ), 'postMessage' ),
		'footer_text'        => array( 's21nz_footer', 'color', __( 'Footer text', 's21nz-universal' ), 'postMessage' ),
		'copyright'          => array( 's21nz_footer', 'textarea', __( 'Copyright ({year} {site})', 's21nz-universal' ), 'refresh' ),
		'show_credit'        => array( 's21nz_footer', 'checkbox', __( 'Show "Theme by S21NZ"', 's21nz-universal' ), 'refresh' ),
		// Blog.
		'blog_style'         => array( 's21nz_blog', 'select', __( 'Blog / archive style', 's21nz-universal' ), 'refresh', $ch( 'blog_style' ) ),
		'blog_columns'       => array( 's21nz_blog', 'number', __( 'Grid columns', 's21nz-universal' ), 'refresh' ),
		'excerpt_words'      => array( 's21nz_blog', 'number', __( 'Excerpt length (words)', 's21nz-universal' ), 'refresh' ),
		'breadcrumbs'        => array( 's21nz_blog', 'select', __( 'Breadcrumbs', 's21nz-universal' ), 'refresh', $ch( 'breadcrumbs' ) ),
		'share'              => array( 's21nz_blog', 'checkbox', __( 'Share buttons under posts', 's21nz-universal' ), 'refresh' ),
		'related_posts'      => array( 's21nz_blog', 'checkbox', __( 'More posts under each post', 's21nz-universal' ), 'refresh' ),
	);
}

/**
 * Sanitize one Customizer value through the theme's normal sanitizer.
 *
 * @param mixed                $value   Value.
 * @param WP_Customize_Setting $setting Setting.
 * @return mixed
 */
function s21nz_customizer_sanitize( $value, $setting ) {
	if ( ! preg_match( '/\[([a-z0-9_]+)\]$/', $setting->id, $m ) ) {
		return null;
	}
	$key = $m[1];
	// Start from defaults, NOT s21nz_options(): during preview get_option()
	// calls this sanitizer, so reading the option here would recurse forever.
	// Every key is validated on its own, so defaults give the same result.
	$raw = s21nz_defaults();
	if ( in_array( $key, array( 'header_layout', 'footer_layout' ), true ) ) {
		$decoded = is_array( $value ) ? $value : json_decode( (string) $value, true );
		if ( ! is_array( $decoded ) ) {
			return null;
		}
		$value = $decoded;
	}
	$raw[ $key ] = $value;
	$clean       = s21nz_sanitize_options( $raw );
	return isset( $clean[ $key ] ) ? $clean[ $key ] : null;
}

function s21nz_customize_register( $wp_customize ) {
	$wp_customize->add_panel(
		's21nz_panel',
		array(
			'title'       => __( 'S21NZ Universal', 's21nz-universal' ),
			'description' => __( 'Changes show in the preview right away. Nothing is public until you press Publish.', 's21nz-universal' ),
			'priority'    => 1,
		)
	);
	$sections = array(
		's21nz_colors'   => __( 'Colors & Fonts', 's21nz-universal' ),
		's21nz_layout'   => __( 'Layout', 's21nz-universal' ),
		's21nz_header'   => __( 'Header', 's21nz-universal' ),
		's21nz_hbuilder' => __( 'Header Builder (drag & drop)', 's21nz-universal' ),
		's21nz_menu'     => __( 'Menu Style', 's21nz-universal' ),
		's21nz_menus'    => __( 'Menus (drag & drop items)', 's21nz-universal' ),
		's21nz_footer'   => __( 'Footer', 's21nz-universal' ),
		's21nz_fbuilder' => __( 'Footer Builder (drag & drop)', 's21nz-universal' ),
		's21nz_blog'     => __( 'Blog & Posts', 's21nz-universal' ),
	);
	$p = 10;
	foreach ( $sections as $id => $title ) {
		$wp_customize->add_section(
			$id,
			array(
				'title'    => $title,
				'panel'    => 's21nz_panel',
				'priority' => $p,
			)
		);
		$p += 10;
	}

	$defaults = s21nz_defaults();
	foreach ( s21nz_customizer_fields() as $key => $f ) {
		$id = S21NZ_OPTION . '[' . $key . ']';
		$wp_customize->add_setting(
			$id,
			array(
				'type'              => 'option',
				'capability'        => 'edit_theme_options',
				'default'           => $defaults[ $key ],
				'transport'         => $f[3],
				'sanitize_callback' => 's21nz_customizer_sanitize',
			)
		);
		if ( 'color' === $f[1] ) {
			$wp_customize->add_control(
				new WP_Customize_Color_Control(
					$wp_customize,
					$id,
					array(
						'label'   => $f[2],
						'section' => $f[0],
					)
				)
			);
			continue;
		}
		$args = array(
			'label'   => $f[2],
			'section' => $f[0],
			'type'    => $f[1],
		);
		if ( 'select' === $f[1] ) {
			$args['choices'] = $f[4];
		}
		$wp_customize->add_control( $id, $args );
	}

	// Drag & drop builders (same builder as the settings screen).
	if ( ! class_exists( 'S21NZ_Builder_Control' ) ) {
		/**
		 * Builder control: renders the drag & drop builder; the hidden JSON
		 * field is linked to the Customizer setting.
		 */
		class S21NZ_Builder_Control extends WP_Customize_Control {
			/** @var string header | footer */
			public $type = 's21nz_builder';
			/** @var string */
			public $group = 'header';
			public function render_content() {
				if ( ! function_exists( 's21nz_admin_builder' ) ) {
					return;
				}
				echo '<span class="customize-control-title">' . esc_html( $this->label ) . '</span>';
				echo '<p class="description">' . esc_html__( 'Drag items between zones (or use each item\'s "Move to" list). The preview updates after each change.', 's21nz-universal' ) . '</p>';
				$layout = s21nz_opt( 'header' === $this->group ? 'header_layout' : 'footer_layout' );
				if ( 'header' === $this->group ) {
					echo '<h4>' . esc_html__( 'Desktop', 's21nz-universal' ) . '</h4>';
					s21nz_admin_builder( 'desktop', $layout['desktop'] );
					echo '<h4>' . esc_html__( 'Mobile', 's21nz-universal' ) . '</h4>';
					s21nz_admin_builder( 'mobile', $layout['mobile'] );
				} else {
					s21nz_admin_builder( 'footer', $layout );
				}
				echo '<input type="hidden" class="s21b-json" data-group="' . esc_attr( $this->group ) . '" value="' . esc_attr( wp_json_encode( $layout ) ) . '" ';
				$this->link();
				echo '>';
			}
		}
	}
	foreach ( array( 'header' => 's21nz_hbuilder', 'footer' => 's21nz_fbuilder' ) as $group => $section ) {
		$id = S21NZ_OPTION . '[' . $group . '_layout]';
		$wp_customize->add_setting(
			$id,
			array(
				'type'              => 'option',
				'capability'        => 'edit_theme_options',
				'default'           => $defaults[ $group . '_layout' ],
				'transport'         => 'refresh',
				'sanitize_callback' => 's21nz_customizer_sanitize',
			)
		);
		$wp_customize->add_control(
			new S21NZ_Builder_Control(
				$wp_customize,
				$id,
				array(
					'label'   => 'header' === $group ? __( 'Header layout', 's21nz-universal' ) : __( 'Footer bar layout', 's21nz-universal' ),
					'section' => $section,
					'group'   => $group,
				)
			)
		);
	}

	// Which template is in use (set by a template preview; saved on Publish).
	$wp_customize->add_setting(
		's21nz_universal_template',
		array(
			'type'              => 'option',
			'capability'        => 'edit_theme_options',
			'default'           => '',
			'transport'         => 'postMessage',
			'sanitize_callback' => function ( $v ) {
				return function_exists( 's21nz_templates' ) && isset( s21nz_templates()[ $v ] ) ? $v : '';
			},
		)
	);

	// Menus: WordPress's own menu editor already has drag & drop with live preview.
	$wp_customize->add_setting( 's21nz_menus_link', array( 'sanitize_callback' => '__return_empty_string' ) );
	$wp_customize->add_control(
		's21nz_menus_link',
		array(
			'section'     => 's21nz_menus',
			'type'        => 'hidden',
			'description' => '<p>' . esc_html__( 'Drag menu items to reorder or nest them, add pages, posts or links — with live preview — in WordPress\'s menu editor:', 's21nz-universal' ) . '</p><p><button type="button" class="button button-primary" data-s21-open-menus>' . esc_html__( 'Open Menus (drag & drop)', 's21nz-universal' ) . '</button></p><p class="description">' . esc_html__( 'Menu icons, thumbnails and "New" badges come from the ARSB Primary Menu plugin settings.', 's21nz-universal' ) . '</p>',
		)
	);
}
add_action( 'customize_register', 's21nz_customize_register' );

function s21nz_customize_controls_assets() {
	wp_enqueue_style( 's21nz-admin', S21NZ_URI . '/assets/css/admin.css', array(), s21nz_asset_ver( 'assets/css/admin.css' ) );
	wp_add_inline_style( 's21nz-admin', '.customize-control-s21nz_builder .s21b-area{padding:8px}.customize-control-s21nz_builder .s21b-row{grid-template-columns:1fr}.customize-control-s21nz_builder .s21b-zone{min-height:48px}.customize-control-s21nz_builder .s21b-move{max-width:96px}.customize-control-s21nz_builder h4{margin:14px 0 6px}' );
	wp_enqueue_script( 's21nz-admin', S21NZ_URI . '/assets/js/admin.js', array(), s21nz_asset_ver( 'assets/js/admin.js' ), true );
	wp_add_inline_script( 's21nz-admin', 'document.addEventListener("click",function(e){if(e.target.closest("[data-s21-open-menus]")&&window.wp&&wp.customize&&wp.customize.panel("nav_menus")){wp.customize.panel("nav_menus").focus();}});' );
}
add_action( 'customize_controls_enqueue_scripts', 's21nz_customize_controls_assets' );

/**
 * Template preview: customize.php?s21nz_template=KEY loads the template's
 * values into the Customizer as unsaved changes. The preview shows them;
 * nothing is stored until Publish.
 */
function s21nz_customize_template_preview() {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- preview only, nothing is saved here.
	$key = isset( $_GET['s21nz_template'] ) ? sanitize_key( wp_unslash( $_GET['s21nz_template'] ) ) : '';
	if ( ! $key || ! function_exists( 's21nz_templates' ) ) {
		return;
	}
	$templates = s21nz_templates();
	if ( ! isset( $templates[ $key ] ) ) {
		return;
	}
	$fields = s21nz_customizer_fields();
	$values = array();
	foreach ( $templates[ $key ]['values'] as $k => $v ) {
		if ( ! isset( $fields[ $k ] ) ) {
			continue;
		}
		$values[ S21NZ_OPTION . '[' . $k . ']' ] = 'checkbox' === $fields[ $k ][1] ? (bool) $v : $v;
	}
	$values['s21nz_universal_template'] = $key;
	/* translators: %s: template name */
	$message = sprintf( __( 'Previewing the "%s" design on your site. Press Publish to keep it, or close the Customizer (✕) to cancel — nothing has been saved yet.', 's21nz-universal' ), $templates[ $key ]['name'] );
	wp_add_inline_script(
		'customize-controls',
		'wp.customize.bind("ready",function(){var v=' . wp_json_encode( $values ) . ';Object.keys(v).forEach(function(id){var s=wp.customize(id);if(s){s.set(v[id]);}});if(wp.customize.Notification){wp.customize.notifications.add(new wp.customize.Notification("s21nz_template",{type:"info",dismissible:true,message:' . wp_json_encode( $message ) . '}));}});'
	);
}
add_action( 'customize_controls_enqueue_scripts', 's21nz_customize_template_preview' );

function s21nz_customize_preview_assets() {
	$map = array(
		'color_primary'     => array( '--s21-primary', '' ),
		'color_text'        => array( '--s21-text', '' ),
		'color_heading'     => array( '--s21-heading', '' ),
		'color_bg'          => array( '--s21-bg', '' ),
		'color_border'      => array( '--s21-border', '' ),
		'header_bg'         => array( '--s21-header-bg', '' ),
		'header_text'       => array( '--s21-header-text', '' ),
		'footer_bg'         => array( '--s21-footer-bg', '' ),
		'footer_text'       => array( '--s21-footer-text', '' ),
		'boxed_bg'          => array( '--s21-boxed-bg', '' ),
		'font_size'         => array( '--s21-font-size', 'px' ),
		'container_width'   => array( '--s21-container', 'px' ),
		'logo_width'        => array( '--s21-logo-w', 'px' ),
		'logo_width_mobile' => array( '--s21-logo-w-m', 'px' ),
		'menu_font_size'    => array( '--s21-menu-size', 'px' ),
	);
	wp_enqueue_script( 's21nz-customizer-preview', S21NZ_URI . '/assets/js/customizer-preview.js', array( 'customize-preview' ), s21nz_asset_ver( 'assets/js/customizer-preview.js' ), true );
	wp_localize_script( 's21nz-customizer-preview', 'S21NZ_PREVIEW', array( 'option' => S21NZ_OPTION, 'map' => $map ) );
}
add_action( 'customize_preview_init', 's21nz_customize_preview_assets' );
