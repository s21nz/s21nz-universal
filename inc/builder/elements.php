<?php
/**
 * Header/footer builder elements (front-end rendering).
 * Pure PHP output; the only JS involved is the small navigation.js.
 *
 * @package S21NZ_Universal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Render one element.
 *
 * @param string $el  Element id.
 * @param string $ctx desktop | mobile | drawer | footer.
 */
function s21nz_render_element( $el, $ctx ) {
	$fn = 's21nz_el_' . $el;
	if ( function_exists( $fn ) ) {
		echo '<div class="s21-el s21-el--' . esc_attr( $el ) . '">';
		call_user_func( $fn, $ctx );
		echo '</div>';
	}
}

/**
 * Short site name for small phones: the capital initials of the site name
 * ("Amateur Radio Society of Bangladesh" -> "ARSB"). Empty when the name is
 * already short or has no usable initials. Filter: s21nz_short_site_name.
 */
function s21nz_short_site_name( $name ) {
	$short = '';
	if ( preg_match_all( '/./u', $name ) > 18 ) {
		foreach ( preg_split( '/\s+/u', trim( $name ) ) as $word ) {
			if ( preg_match( '/^(\p{Lu})/u', $word, $m ) ) {
				$short .= $m[1];
			}
		}
		if ( preg_match_all( '/./u', $short ) < 2 ) {
			$short = '';
		}
	}
	return (string) apply_filters( 's21nz_short_site_name', $short, $name );
}

function s21nz_el_logo( $ctx ) {
	if ( has_custom_logo() ) {
		the_custom_logo();
		if ( ! s21nz_opt( 'logo_title' ) ) {
			return;
		}
	}
	$name  = get_bloginfo( 'name' );
	if ( 'stack' === s21nz_opt( 'brand_style' ) ) {
		// Two lines: short name large, full name small below (since 1.5.9).
		$short = trim( (string) s21nz_opt( 'brand_short' ) );
		if ( '' === $short ) {
			$short = s21nz_short_site_name( $name );
		}
		if ( '' !== $short && $short !== $name ) {
			echo '<p class="site-title s21-title--stack"><a href="' . esc_url( home_url( '/' ) ) . '" rel="home"><span class="s21-brand-short">' . esc_html( $short ) . '</span><span class="s21-brand-full">' . esc_html( $name ) . '</span></a></p>';
			return;
		}
	}
	$short = 'mobile' === $ctx ? s21nz_short_site_name( $name ) : '';
	if ( '' !== $short ) {
		// Phones show the short name (e.g. "ARSB"); the full name stays for screen readers and wider screens.
		echo '<p class="site-title s21-title--split"><a href="' . esc_url( home_url( '/' ) ) . '" rel="home"><span class="s21-title-full">' . esc_html( $name ) . '</span><span class="s21-title-short" aria-hidden="true">' . esc_html( $short ) . '</span></a></p>';
	} else {
		echo '<p class="site-title"><a href="' . esc_url( home_url( '/' ) ) . '" rel="home">' . esc_html( $name ) . '</a></p>';
	}
	$desc = get_bloginfo( 'description', 'display' );
	// Tagline only when there is no logo image (avoids repeating the name).
	if ( $desc && 'desktop' === $ctx && ! has_custom_logo() ) {
		echo '<p class="site-description">' . esc_html( $desc ) . '</p>';
	}
}

/**
 * Menu output shared by all menu elements.
 *
 * @param string $location Menu location.
 * @param string $ctx      Context.
 * @param string $label    Accessible label.
 * @param int    $depth    Max depth.
 */
function s21nz_menu( $location, $ctx, $label, $depth = 0 ) {
	if ( ! has_nav_menu( $location ) ) {
		if ( current_user_can( 'edit_theme_options' ) ) {
			echo '<a class="s21-assign-menu" href="' . esc_url( admin_url( 'nav-menus.php?action=locations' ) ) . '">' . esc_html__( 'Assign a menu', 's21nz-universal' ) . '</a>';
		}
		return;
	}
	$vertical = in_array( $ctx, array( 'drawer' ), true );
	wp_nav_menu(
		array(
			'theme_location'  => $location,
			'container'       => 'nav',
			'container_class' => 's21-nav s21-nav--' . $ctx,
			'container_aria_label' => $label,
			'menu_id'         => $location . '-menu-' . $ctx,
			'menu_class'      => 's21-menu' . ( $vertical ? ' s21-menu--vertical' : '' ),
			'fallback_cb'     => false,
			'depth'           => $depth,
		)
	);
}

function s21nz_el_menu_primary( $ctx ) {
	$location = ( 'drawer' === $ctx && has_nav_menu( 'mobile' ) ) ? 'mobile' : 'primary';
	s21nz_menu( $location, $ctx, __( 'Primary', 's21nz-universal' ) );
	// Compact menu style: a "Menu" button on desktop opens the same drawer as on phones.
	if ( 'desktop' === $ctx && 'compact' === s21nz_opt( 'menu_layout' ) ) {
		echo '<button type="button" class="s21-menu-toggle s21-menu-toggle--desktop" aria-controls="s21-drawer" aria-expanded="false">'
			. s21nz_icon( 'menu' ) // phpcs:ignore WordPress.Security.EscapeOutput
			. '<span>' . esc_html__( 'Menu', 's21nz-universal' ) . '</span></button>';
	}
}

function s21nz_el_menu_secondary( $ctx ) {
	s21nz_menu( 'secondary', $ctx, __( 'Secondary', 's21nz-universal' ) );
}

function s21nz_el_footer_menu( $ctx ) {
	s21nz_menu( 'footer', $ctx, __( 'Footer', 's21nz-universal' ), 1 );
}

function s21nz_el_search( $ctx ) {
	if ( 'footer' !== $ctx && function_exists( 's21nz_power_search_on' ) && s21nz_power_search_on() ) {
		s21nz_power_search_trigger( $ctx );
		return;
	}
	if ( 'drawer' === $ctx || 'footer' === $ctx ) {
		get_search_form();
		return;
	}
	// <details> needs no JavaScript to open/close.
	echo '<details class="s21-search-toggle"><summary aria-label="' . esc_attr__( 'Search', 's21nz-universal' ) . '">' . s21nz_icon( 'search' ) . '</summary><div class="s21-search-panel">'; // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG.
	get_search_form();
	echo '</div></details>';
}

function s21nz_button( $n ) {
	$o    = s21nz_options();
	$text = $o[ 'button' . $n . '_text' ];
	$url  = $o[ 'button' . $n . '_url' ];
	if ( '' === $text || '' === $url ) {
		return;
	}
	$target = $o[ 'button' . $n . '_new_tab' ] ? ' target="_blank" rel="noopener"' : '';
	printf(
		'<a class="s21-button s21-button--%1$s" href="%2$s"%3$s>%4$s</a>',
		esc_attr( $o[ 'button' . $n . '_style' ] ),
		esc_url( $url ),
		$target, // phpcs:ignore WordPress.Security.EscapeOutput -- static string.
		esc_html( $text )
	);
}

function s21nz_el_button1( $ctx ) {
	s21nz_button( 1 );
}

function s21nz_el_button2( $ctx ) {
	s21nz_button( 2 );
}

function s21nz_el_social( $ctx ) {
	$o     = s21nz_options();
	$items = '';
	foreach ( s21nz_social_networks() as $net => $label ) {
		$val = isset( $o['social'][ $net ] ) ? $o['social'][ $net ] : '';
		if ( ! $val ) {
			continue;
		}
		$href   = 'email' === $net ? 'mailto:' . antispambot( $val ) : $val;
		$target = ( 'email' !== $net && $o['social_new_tab'] ) ? ' target="_blank" rel="noopener me"' : '';
		$text   = $o['social_labels'] ? '<span class="s21-social__label">' . esc_html( $label ) . '</span>' : '';
		$items .= '<li><a href="' . esc_url( $href, array( 'http', 'https', 'mailto' ) ) . '"' . $target . ' aria-label="' . esc_attr( $label ) . '">' . s21nz_social_icon( $net ) . $text . '</a></li>';
	}
	if ( $items ) {
		echo '<ul class="s21-social' . ( 'brand' === s21nz_opt( 'social_style' ) ? ' s21-social--brand' : '' ) . '">' . $items . '</ul>'; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above.
	}
}

function s21nz_el_html( $ctx ) {
	$html = s21nz_opt( 'header_html' );
	if ( $html ) {
		echo '<div class="s21-html">' . do_shortcode( wp_kses_post( $html ) ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
}

function s21nz_el_footer_html( $ctx ) {
	$html = s21nz_opt( 'footer_html' );
	if ( $html ) {
		echo '<div class="s21-html">' . do_shortcode( wp_kses_post( $html ) ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
}

function s21nz_el_widget( $ctx ) {
	if ( is_active_sidebar( 'header-widget' ) ) {
		echo '<div class="s21-header-widgets">';
		dynamic_sidebar( 'header-widget' );
		echo '</div>';
	} elseif ( current_user_can( 'edit_theme_options' ) ) {
		echo '<a class="s21-assign-menu" href="' . esc_url( admin_url( 'widgets.php' ) ) . '">' . esc_html__( 'Add widgets to "Header"', 's21nz-universal' ) . '</a>';
	}
}

function s21nz_el_toggle( $ctx ) {
	echo '<button type="button" class="s21-menu-toggle" aria-controls="s21-drawer" aria-expanded="false">'
		. s21nz_icon( 'menu' ) // phpcs:ignore WordPress.Security.EscapeOutput
		. '<span class="screen-reader-text">' . esc_html__( 'Menu', 's21nz-universal' ) . '</span></button>';
}

function s21nz_el_copyright( $ctx ) {
	$text = strtr(
		s21nz_opt( 'copyright' ),
		array(
			'{year}' => gmdate( 'Y' ),
			'{site}' => get_bloginfo( 'name' ),
		)
	);
	echo '<div class="s21-copyright">' . wp_kses_post( $text );
	if ( s21nz_opt( 'show_credit' ) ) {
		echo ' <span class="s21-credit">' . esc_html__( 'Theme by', 's21nz-universal' ) . ' <a href="https://arsb.org.bd" target="_blank" rel="noopener">S21NZ (ARSB)</a></span>';
	}
	echo '</div>';
}
