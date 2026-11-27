<?php
/**
 * Template helpers used by template files.
 *
 * @package S21NZ_Universal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Entry title. Keeps the `entry-title` class so Elementor's per-page
 * "Hide Title" setting (default selector h1.entry-title) keeps working.
 */
function s21nz_entry_title() {
	if ( is_singular() ) {
		if ( s21nz_title_enabled() ) {
			the_title( '<h1 class="entry-title">', '</h1>' );
		}
		return;
	}
	the_title( '<h2 class="entry-title"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">', '</a></h2>' );
}

function s21nz_entry_meta() {
	if ( 'post' !== get_post_type() ) {
		return;
	}
	$time = sprintf(
		'<time class="published" datetime="%1$s">%2$s</time>',
		esc_attr( get_the_date( DATE_W3C ) ),
		esc_html( get_the_date() )
	);
	echo '<div class="s21-entry-meta">';
	echo '<span class="posted-on">' . $time . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above.
	echo '<span class="byline"><a href="' . esc_url( get_author_posts_url( (int) get_the_author_meta( 'ID' ) ) ) . '">' . esc_html( get_the_author() ) . '</a></span>';
	$cats = get_the_category_list( ', ' );
	if ( $cats ) {
		echo '<span class="cat-links">' . $cats . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput -- core-generated links.
	}
	echo '</div>';
}

function s21nz_entry_footer() {
	if ( 'post' !== get_post_type() || ! is_singular() ) {
		return;
	}
	$tags = get_the_tag_list( '', ', ' );
	if ( $tags ) {
		echo '<footer class="s21-entry-footer"><span class="tags-links">' . $tags . '</span></footer>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
}

function s21nz_post_thumbnail() {
	if ( post_password_required() || is_attachment() || ! has_post_thumbnail() ) {
		return;
	}
	if ( is_singular() ) {
		echo '<figure class="s21-post-thumbnail">';
		the_post_thumbnail( 'large', array( 'loading' => false ) );
		echo '</figure>';
		return;
	}
	echo '<a class="s21-post-thumbnail" href="' . esc_url( get_permalink() ) . '" aria-hidden="true" tabindex="-1">';
	the_post_thumbnail( 'medium_large', array( 'alt' => the_title_attribute( array( 'echo' => false ) ) ) );
	echo '</a>';
}

/**
 * Inline SVG icons (no icon font, no external requests).
 *
 * @param string $name Icon name.
 * @return string SVG markup.
 */
function s21nz_icon( $name ) {
	$paths = array(
		'search'    => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
		'menu'      => '<path d="M3 6h18M3 12h18M3 18h18"/>',
		'close'     => '<path d="M6 6l12 12M18 6 6 18"/>',
		'chevron'   => '<path d="m6 9 6 6 6-6"/>',
		'up'        => '<path d="m6 15 6-6 6 6"/>',
		'facebook'  => '<path d="M15 8h3V4h-3a4 4 0 0 0-4 4v3H8v4h3v7h4v-7h3l1-4h-4V8.5a.5.5 0 0 1 .5-.5z"/>',
		'x'         => '<path d="M4 4l16 16M20 4 4 20"/>',
		'instagram' => '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r=".8"/>',
		'youtube'   => '<rect x="2" y="5" width="20" height="14" rx="4"/><path d="m10 9 5 3-5 3z"/>',
		'linkedin'  => '<rect x="3" y="3" width="18" height="18" rx="3"/><path d="M8 10v7M8 7v.01M12 17v-4a2 2 0 0 1 4 0v4M12 10v7"/>',
		'whatsapp'  => '<path d="M4 20l1.3-4A8 8 0 1 1 8 18.7z"/><path d="M9 9.5c0 3 2.5 5.5 5.5 5.5l1-1.5-2-1-1 1c-1 0-2.5-1.5-2.5-2.5l1-1-1-2z"/>',
		'telegram'  => '<path d="M21 4 3 11l6 2 2 6 3-4 5 4z"/><path d="m9 13 12-9"/>',
		'tiktok'    => '<path d="M14 3v11a4 4 0 1 1-4-4"/><path d="M14 3c.5 2.5 2.5 4.5 5 5"/>',
		'email'     => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
		'link'      => '<path d="M10 14a4 4 0 0 0 5.7 0l3-3a4 4 0 0 0-5.7-5.7l-1 1"/><path d="M14 10a4 4 0 0 0-5.7 0l-3 3a4 4 0 0 0 5.7 5.7l1-1"/>',
		'phone'     => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/>',
		'pin'       => '<path d="M12 21s-7-6.2-7-12a7 7 0 0 1 14 0c0 5.8-7 12-7 12z"/><circle cx="12" cy="9" r="2.5"/>',
	);
	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}
	return '<svg class="s21-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $paths[ $name ] . '</svg>';
}

/**
 * Archive/blog pagination.
 */
function s21nz_pagination() {
	the_posts_pagination(
		array(
			'mid_size'  => 1,
			'prev_text' => __( 'Previous', 's21nz-universal' ),
			'next_text' => __( 'Next', 's21nz-universal' ),
		)
	);
}
