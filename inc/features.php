<?php
/**
 * 1.1 features: menu style, site layout, blog styles, breadcrumbs, share
 * buttons, related posts, post titles, front-page footer switch.
 * Everything is plain PHP/CSS; the only JS is the copy-link button.
 *
 * @package S21NZ_Universal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* --------------------------------------------------------------------------
 * Body classes and CSS variables
 * ----------------------------------------------------------------------- */

function s21nz_features_body_classes( $classes ) {
	$o         = s21nz_options();
	$classes[] = 's21-mh-' . $o['menu_hover'];
	$classes[] = 's21-ma-' . $o['menu_active'];
	$classes[] = 's21-dd-' . $o['dropdown_style'];
	if ( $o['menu_uppercase'] ) {
		$classes[] = 's21-menu-upper';
	}
	$classes[] = 's21-ml-' . $o['menu_layout'];
	$classes[] = 's21-ddi-' . $o['menu_desc'];
	if ( ! $o['menu_top_icons'] ) {
		$classes[] = 's21-menu-noicons';
	}
	if ( 'boxed' === $o['site_layout'] ) {
		$classes[] = 's21-boxed';
	}
	if ( 'card' === $o['content_style'] && ! s21nz_is_builder_page() ) {
		$classes[] = 's21-content-card';
	}
	if ( $o['sticky_shrink'] && 'off' !== $o['sticky'] ) {
		$classes[] = 's21-sticky-shrink';
	}
	return $classes;
}
add_filter( 'body_class', 's21nz_features_body_classes' );

function s21nz_features_css( $css ) {
	$o     = s21nz_options();
	$vars  = '--s21-menu-size:' . (int) $o['menu_font_size'] . 'px;';
	$vars .= '--s21-menu-weight:' . (int) $o['menu_weight'] . ';';
	$preset = s21nz_font_preset();
	if ( $preset && '' === $o['font_body'] && '' === $o['font_heading'] ) {
		$vars .= '--s21-font:' . $preset['body'] . ';--s21-font-heading:' . $preset['heading'] . ';--s21-heading-weight:' . $preset['weight'] . ';--s21-menu-font:' . $preset['body'] . ';';
	}
	$vars .= '--s21-boxed-bg:' . $o['boxed_bg'] . ';--s21-bar-bg:' . $o['menu_bar_bg'] . ';';
	if ( $o['menu_custom_colors'] ) {
		$vars .= '--s21-menu-text:' . $o['menu_text'] . ';--s21-menu-accent:' . $o['menu_accent'] . ';';
	} else {
		// Follow the ARSB Primary Menu plugin colors when present, else the theme.
		$vars .= '--s21-menu-text:var(--arsb-pm-text,var(--s21-header-text));--s21-menu-accent:var(--arsb-pm-accent,var(--s21-primary));';
	}
	return $css . ':root{' . $vars . '}';
}
add_filter( 's21nz_inline_css', 's21nz_features_css' );

/* --------------------------------------------------------------------------
 * Titles and footer visibility
 * ----------------------------------------------------------------------- */

function s21nz_features_post_title( $show ) {
	if ( ! $show || ! is_singular( 'post' ) ) {
		return $show;
	}
	$mode = s21nz_opt( 'post_title' );
	if ( 'hide' === $mode || ( 'hide_builder' === $mode && s21nz_is_builder_page() ) ) {
		return false;
	}
	return $show;
}
add_filter( 's21nz_title_enabled', 's21nz_features_post_title' );

function s21nz_features_footer_front( $show ) {
	if ( $show && is_front_page() && s21nz_opt( 'footer_hide_front' ) ) {
		return false;
	}
	return $show;
}
add_filter( 's21nz_footer_enabled', 's21nz_features_footer_front' );

/* --------------------------------------------------------------------------
 * Blog / archives
 * ----------------------------------------------------------------------- */

function s21nz_posts_class() {
	$o    = s21nz_options();
	$cols = 'grid' === $o['blog_style'] ? (int) $o['blog_columns'] : 1;
	return 's21-posts s21-posts--' . $o['blog_style'] . ' s21-pcols-' . $cols;
}

/**
 * Excerpt for cards with the configured length (no global filter, so
 * excerpts in Elementor widgets and plugins are not affected).
 */
function s21nz_card_excerpt() {
	$words = (int) s21nz_opt( 'excerpt_words' );
	if ( $words > 0 ) {
		echo '<p class="s21-entry-summary">' . esc_html( wp_trim_words( get_the_excerpt(), $words, '…' ) ) . '</p>';
	}
	$more = s21nz_opt( 'read_more' );
	if ( '' !== $more ) {
		echo '<a class="s21-read-more" href="' . esc_url( get_permalink() ) . '">' . esc_html( $more ) . ' <span aria-hidden="true">→</span><span class="screen-reader-text"> ' . esc_html( get_the_title() ) . '</span></a>';
	}
}

/* --------------------------------------------------------------------------
 * Breadcrumbs
 * ----------------------------------------------------------------------- */

function s21nz_breadcrumbs_wanted() {
	$mode = s21nz_opt( 'breadcrumbs' );
	if ( 'off' === $mode || is_front_page() ) {
		return false;
	}
	if ( 'posts' === $mode ) {
		return is_singular( 'post' );
	}
	return is_singular() || is_archive() || is_search() || ( is_home() && ! is_front_page() );
}

/**
 * Print breadcrumbs. Rank Math's own trail (with its schema) is used when
 * enabled there; otherwise a simple trail without schema (no duplicates).
 *
 * @param bool $contained Wrap in a container (stretched layouts).
 */
function s21nz_breadcrumbs( $contained = false ) {
	if ( ! s21nz_breadcrumbs_wanted() ) {
		return;
	}
	$open  = $contained ? '<div class="s21-container s21-crumbs-wrap">' : '';
	$close = $contained ? '</div>' : '';

	if ( function_exists( 'rank_math_the_breadcrumbs' ) && class_exists( '\RankMath\Helper' ) && \RankMath\Helper::get_settings( 'general.breadcrumbs' ) ) {
		echo $open . '<div class="s21-breadcrumbs">'; // phpcs:ignore WordPress.Security.EscapeOutput
		rank_math_the_breadcrumbs();
		echo '</div>' . $close; // phpcs:ignore WordPress.Security.EscapeOutput
		return;
	}

	$items   = array();
	$items[] = array( home_url( '/' ), __( 'Home', 's21nz-universal' ) );
	if ( is_singular() ) {
		$id = get_queried_object_id();
		if ( is_singular( 'post' ) ) {
			$cats = get_the_category( $id );
			if ( $cats ) {
				$items[] = array( get_category_link( $cats[0]->term_id ), $cats[0]->name );
			}
		} elseif ( is_page() ) {
			foreach ( array_reverse( get_post_ancestors( $id ) ) as $anc ) {
				$items[] = array( get_permalink( $anc ), get_the_title( $anc ) );
			}
		}
		$items[] = array( '', get_the_title( $id ) );
	} elseif ( is_search() ) {
		/* translators: %s: search query */
		$items[] = array( '', sprintf( __( 'Search: %s', 's21nz-universal' ), get_search_query() ) );
	} elseif ( is_home() ) {
		$items[] = array( '', single_post_title( '', false ) );
	} else {
		$items[] = array( '', wp_strip_all_tags( get_the_archive_title() ) );
	}

	echo $open . '<nav class="s21-breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumb', 's21nz-universal' ) . '"><ol>'; // phpcs:ignore WordPress.Security.EscapeOutput
	foreach ( $items as $i => $item ) {
		echo '<li>';
		if ( $item[0] && $i < count( $items ) - 1 ) {
			echo '<a href="' . esc_url( $item[0] ) . '">' . esc_html( $item[1] ) . '</a>';
		} else {
			echo '<span aria-current="page">' . esc_html( $item[1] ) . '</span>';
		}
		echo '</li>';
	}
	echo '</ol></nav>' . $close; // phpcs:ignore WordPress.Security.EscapeOutput
}

/* --------------------------------------------------------------------------
 * Share buttons, related posts, post navigation (single posts)
 * ----------------------------------------------------------------------- */

function s21nz_share_buttons() {
	if ( ! s21nz_opt( 'share' ) || ! is_singular( 'post' ) ) {
		return;
	}
	$url   = rawurlencode( get_permalink() );
	$title = rawurlencode( wp_strip_all_tags( get_the_title() ) );
	$nets  = array(
		'facebook' => array( 'Facebook', 'https://www.facebook.com/sharer/sharer.php?u=' . $url ),
		'whatsapp' => array( 'WhatsApp', 'https://wa.me/?text=' . $title . '%20' . $url ),
		'x'        => array( 'X', 'https://twitter.com/intent/tweet?url=' . $url . '&text=' . $title ),
		'linkedin' => array( 'LinkedIn', 'https://www.linkedin.com/sharing/share-offsite/?url=' . $url ),
		'telegram' => array( 'Telegram', 'https://t.me/share/url?url=' . $url . '&text=' . $title ),
		'email'    => array( __( 'Email', 's21nz-universal' ), 'mailto:?subject=' . $title . '&body=' . $url ),
	);
	echo '<div class="s21-share"><span class="s21-share__label">' . esc_html__( 'Share:', 's21nz-universal' ) . '</span><ul>';
	foreach ( $nets as $key => $n ) {
		$target = 'email' === $key ? '' : ' target="_blank" rel="noopener nofollow"';
		echo '<li><a class="s21-share__btn s21-share__btn--' . esc_attr( $key ) . '" href="' . esc_url( $n[1], array( 'http', 'https', 'mailto' ) ) . '"' . $target . ' aria-label="' . esc_attr( $n[0] ) . '">' . s21nz_icon( $key ) . '</a></li>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
	echo '<li><button type="button" class="s21-share__btn s21-share__btn--copy" data-s21-copy="' . esc_url( get_permalink() ) . '" data-s21-copied="' . esc_attr__( 'Link copied', 's21nz-universal' ) . '" aria-label="' . esc_attr__( 'Copy link', 's21nz-universal' ) . '">' . s21nz_icon( 'link' ) . '</button></li>'; // phpcs:ignore WordPress.Security.EscapeOutput
	echo '</ul></div>';
}

function s21nz_related_posts() {
	if ( ! s21nz_opt( 'related' ) || ! is_singular( 'post' ) ) {
		return;
	}
	$id   = get_queried_object_id();
	$cats = wp_get_post_categories( $id );
	if ( ! $cats ) {
		return;
	}
	$q = new WP_Query(
		array(
			'category__in'           => $cats,
			'post__not_in'           => array( $id ),
			'posts_per_page'         => (int) s21nz_opt( 'related_count' ),
			'ignore_sticky_posts'    => true,
			'no_found_rows'          => true,
			'update_post_term_cache' => false,
		)
	);
	if ( ! $q->have_posts() ) {
		return;
	}
	echo '<section class="s21-related"><h2 class="s21-related__title">' . esc_html__( 'Related posts', 's21nz-universal' ) . '</h2><div class="s21-related__grid">';
	while ( $q->have_posts() ) {
		$q->the_post();
		echo '<a class="s21-related__item" href="' . esc_url( get_permalink() ) . '">';
		if ( has_post_thumbnail() ) {
			the_post_thumbnail( 'medium_large', array( 'loading' => 'lazy', 'alt' => '' ) );
		}
		echo '<span class="s21-related__date">' . esc_html( get_the_date() ) . '</span>';
		echo '<span class="s21-related__name">' . esc_html( get_the_title() ) . '</span></a>';
	}
	echo '</div></section>';
	wp_reset_postdata();
}

function s21nz_post_navigation() {
	if ( ! s21nz_opt( 'post_nav' ) || ! is_singular( 'post' ) ) {
		return;
	}
	the_post_navigation(
		array(
			'prev_text' => '<span class="nav-subtitle">' . esc_html__( 'Previous', 's21nz-universal' ) . '</span> <span class="nav-title">%title</span>',
			'next_text' => '<span class="nav-subtitle">' . esc_html__( 'Next', 's21nz-universal' ) . '</span> <span class="nav-title">%title</span>',
		)
	);
}

/**
 * Everything printed after a single post's content.
 */
function s21nz_after_post_content() {
	if ( ! is_singular( 'post' ) ) {
		return;
	}
	$stretched = 'stretched' === s21nz_layout();
	ob_start();
	s21nz_share_buttons();
	s21nz_post_navigation();
	s21nz_related_posts();
	$html = trim( ob_get_clean() );
	if ( '' === $html ) {
		return;
	}
	echo $stretched ? '<div class="s21-container s21-after-post">' . $html . '</div>' : '<div class="s21-after-post">' . $html . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts above.
}

/**
 * Does the page need navigation.js for the copy button?
 */
function s21nz_features_need_js() {
	return s21nz_opt( 'share' ) && is_singular( 'post' );
}

/* --------------------------------------------------------------------------
 * Font presets (General → Typography → Font style)
 * ----------------------------------------------------------------------- */

function s21nz_font_presets() {
	return array(
		'pro'      => array( 'family=Inter:wght@400;500;600;700&family=Hind+Siliguri:wght@400;500;600;700', '"Inter","Hind Siliguri",system-ui,sans-serif', '"Inter","Hind Siliguri",system-ui,sans-serif', 700 ),
		'modern'   => array( 'family=Inter:wght@400;500;600;700', '"Inter",system-ui,sans-serif', '"Inter",system-ui,sans-serif', 700 ),
		'classic'  => array( 'family=Roboto:wght@400;500;700&family=Roboto+Slab:wght@500;700', '"Roboto",system-ui,sans-serif', '"Roboto Slab",Georgia,serif', 700 ),
		'friendly' => array( 'family=Poppins:wght@400;500;600&family=Hind+Siliguri:wght@400;500;600', '"Poppins","Hind Siliguri",system-ui,sans-serif', '"Poppins","Hind Siliguri",system-ui,sans-serif', 600 ),
		'bangla'   => array( 'family=Hind+Siliguri:wght@400;500;600;700', '"Hind Siliguri",system-ui,sans-serif', '"Hind Siliguri",system-ui,sans-serif', 700 ),
		'elegant'  => array( 'family=Source+Sans+3:wght@400;600;700&family=Playfair+Display:wght@600;700', '"Source Sans 3",system-ui,sans-serif', '"Playfair Display",Georgia,serif', 700 ),
	);
}

/**
 * Active preset as body/heading/weight/url, or null for "Site default".
 */
function s21nz_font_preset() {
	$key     = s21nz_opt( 'font_preset' );
	$presets = s21nz_font_presets();
	if ( ! isset( $presets[ $key ] ) ) {
		return null;
	}
	$p = $presets[ $key ];
	return array(
		'url'     => 'https://fonts.googleapis.com/css2?' . $p[0] . '&display=swap',
		'body'    => $p[1],
		'heading' => $p[2],
		'weight'  => $p[3],
	);
}

function s21nz_font_preset_enqueue() {
	$preset = s21nz_font_preset();
	if ( ! $preset || '' !== s21nz_opt( 'font_body' ) || '' !== s21nz_opt( 'font_heading' ) ) {
		return;
	}
	wp_enqueue_style( 's21nz-fonts', $preset['url'], array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- Google Fonts URL.
}
add_action( 'wp_enqueue_scripts', 's21nz_font_preset_enqueue', 5 );

function s21nz_font_preconnect( $urls, $relation ) {
	if ( 'preconnect' === $relation && s21nz_font_preset() ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 's21nz_font_preconnect', 10, 2 );

/* --------------------------------------------------------------------------
 * Menu (1.5.9): last item as a button, item descriptions
 * ----------------------------------------------------------------------- */

/**
 * Mark the last top-level item of the header menu as the call-to-action button.
 * Uses the class the ARSB Primary Menu plugin already styles (arsb-menu-cta),
 * so hover and current-page effects skip it everywhere.
 *
 * @param array    $items Menu items.
 * @param stdClass $args  wp_nav_menu() arguments.
 * @return array
 */
function s21nz_menu_cta_last( $items, $args ) {
	if ( empty( $args->theme_location ) || ! in_array( $args->theme_location, array( 'primary', 'mobile' ), true ) ) {
		return $items;
	}
	// Mega menu by item name (setting "Mega menu items"), same as adding the class s21-mega.
	$mega = array_filter( array_map( 'trim', explode( ',', strtolower( (string) s21nz_opt( 'menu_mega' ) ) ) ) );
	$last = null;
	foreach ( $items as $item ) {
		if ( empty( $item->menu_item_parent ) ) {
			$last = $item;
			if ( $mega && is_array( $item->classes ) && in_array( strtolower( trim( wp_strip_all_tags( (string) $item->title ) ) ), $mega, true ) ) {
				$item->classes[] = 's21-mega';
			}
		}
	}
	if ( ! s21nz_opt( 'menu_cta_last' ) ) {
		return $items;
	}
	if ( $last && is_array( $last->classes ) && ! in_array( 'arsb-menu-cta', $last->classes, true ) ) {
		$last->classes[] = 'arsb-menu-cta';
		$last->classes[] = 's21-menu-cta';
	}
	return $items;
}
add_filter( 'wp_nav_menu_objects', 's21nz_menu_cta_last', 10, 2 );

/**
 * Dropdown items: the menu item's Description under its title.
 * Runs early, so plugins that prepend an icon keep it outside this wrapper.
 *
 * @param string   $title Item title (HTML).
 * @param WP_Post  $item  Menu item.
 * @param stdClass $args  wp_nav_menu() arguments.
 * @param int      $depth Depth.
 * @return string
 */
function s21nz_menu_item_desc( $title, $item, $args, $depth ) {
	if ( $depth < 1 || empty( $item->description ) || empty( $args->theme_location ) || 'footer' === $args->theme_location ) {
		return $title;
	}
	$desc = trim( wp_strip_all_tags( (string) $item->description ) );
	if ( '' === $desc ) {
		return $title;
	}
	return '<span class="s21-mi"><span class="s21-mi__t">' . $title . '</span><span class="s21-menu-desc">' . esc_html( wp_trim_words( $desc, 14, '…' ) ) . '</span></span>';
}
add_filter( 'nav_menu_item_title', 's21nz_menu_item_desc', 5, 4 );
