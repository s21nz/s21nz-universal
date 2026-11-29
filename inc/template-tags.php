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
/**
 * Social icon in the chosen style (Header → Social icon style):
 * "outline" = the theme's line icons in the current text colour,
 * "brand"   = solid brand-coloured badges (Facebook blue, YouTube red, ...).
 */
function s21nz_social_icon( $net ) {
	return 'brand' === s21nz_opt( 'social_style' ) ? s21nz_brand_icon( $net ) : s21nz_icon( $net );
}

/** Solid brand badge: coloured shape with a white glyph (24x24 viewBox). */
function s21nz_brand_icon( $net ) {
	$circle = '<circle cx="12" cy="12" r="12" fill="%s"/>';
	$square = '<rect width="24" height="24" rx="6" fill="%s"/>';
	$w      = 'fill="#fff"';
	$icons  = array(
		'facebook'  => sprintf( $circle, '#1877F2' ) . '<path ' . $w . ' d="M13.4 24v-8.6h2.9l.45-3.4H13.4V9.9c0-1 .3-1.6 1.7-1.6h1.8V5.3c-.3 0-1.4-.13-2.6-.13-2.6 0-4.4 1.6-4.4 4.5V12H7v3.4h2.9V24z"/>',
		'x'         => sprintf( $circle, '#000000' ) . '<path ' . $w . ' d="M6.2 6h3.6l2.7 3.8L15.7 6h1.8l-4.2 4.9L18 18h-3.6l-2.9-4.1L8 18H6.2l4.5-5.2z"/>',
		'instagram' => '<defs><linearGradient id="s21-ig" x1="0" y1="1" x2="1" y2="0"><stop offset="0" stop-color="#FEDA75"/><stop offset=".35" stop-color="#FA7E1E"/><stop offset=".6" stop-color="#D62976"/><stop offset=".85" stop-color="#962FBF"/><stop offset="1" stop-color="#4F5BD5"/></linearGradient></defs><rect width="24" height="24" rx="6" fill="url(#s21-ig)"/><rect x="5.5" y="5.5" width="13" height="13" rx="4" fill="none" stroke="#fff" stroke-width="1.8"/><circle cx="12" cy="12" r="3.1" fill="none" stroke="#fff" stroke-width="1.8"/><circle cx="16.1" cy="7.9" r="1" ' . $w . '/>',
		'youtube'   => sprintf( $square, '#FF0000' ) . '<path ' . $w . ' d="M10 8.3v7.4l6-3.7z"/>',
		'linkedin'  => sprintf( $square, '#0A66C2' ) . '<path ' . $w . ' d="M6.3 9.5h2.6V18H6.3zM7.6 5.6a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3zM10.6 9.5h2.5v1.2c.4-.7 1.3-1.4 2.6-1.4 2.7 0 3.2 1.8 3.2 4.1V18h-2.6v-4.1c0-1 0-2.2-1.4-2.2s-1.6 1.1-1.6 2.2V18h-2.7z"/>',
		'whatsapp'  => sprintf( $circle, '#25D366' ) . '<path ' . $w . ' d="M12 4.8a7.2 7.2 0 0 0-6.2 10.9L4.8 19.2l3.6-1a7.2 7.2 0 1 0 3.6-13.4zm0 1.5a5.7 5.7 0 1 1-2.9 10.6l-.2-.1-2 .5.6-2-.2-.2A5.7 5.7 0 0 1 12 6.3zm-2.4 3c-.2 0-.4 0-.6.3-.2.2-.8.8-.8 1.9s.8 2.2.9 2.3c.1.2 1.6 2.5 3.9 3.4 1.9.8 2.3.6 2.7.6.4 0 1.4-.6 1.6-1.1.2-.6.2-1 .1-1.1l-.4-.3-1.4-.7c-.2-.1-.3-.1-.5.1l-.6.8c-.1.1-.2.2-.5.1-.2-.1-1-.4-1.8-1.1-.7-.6-1.1-1.3-1.3-1.5-.1-.2 0-.3.1-.4l.3-.4.2-.4v-.4l-.6-1.5c-.2-.4-.3-.4-.5-.4z"/>',
		'telegram'  => sprintf( $circle, '#26A5E4' ) . '<path ' . $w . ' d="M5.3 11.7l11.9-4.6c.6-.2 1 .1.8 1l-2 9.5c-.1.7-.6.8-1.1.5l-3-2.2-1.5 1.4c-.2.2-.3.3-.6.3l.2-3.1 5.6-5.1c.2-.2 0-.3-.4-.1l-6.9 4.3-3-.9c-.6-.2-.6-.6.1-.9z"/>',
		'tiktok'    => sprintf( $circle, '#000000' ) . '<path fill="#25F4EE" d="M10.3 10.6v.8a3.3 3.3 0 1 0 2.9 3.3V6.2h1.6a3.6 3.6 0 0 0 2.6 2.6v1.6a5 5 0 0 1-2.6-.8v5.1a4.6 4.6 0 1 1-4.5-4.6z" transform="translate(-.5 -.4)"/><path ' . $w . ' d="M10.3 10.6v.8a3.3 3.3 0 1 0 2.9 3.3V6.2h1.6a3.6 3.6 0 0 0 2.6 2.6v1.6a5 5 0 0 1-2.6-.8v5.1a4.6 4.6 0 1 1-4.5-4.6z"/>',
		'email'     => sprintf( $circle, '#475569' ) . '<path ' . $w . ' d="M6 8h12a1 1 0 0 1 1 1v.3l-7 4.4-7-4.4V9a1 1 0 0 1 1-1zm-1 3.1 7 4.3 7-4.3V16a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1z"/>',
	);
	if ( ! isset( $icons[ $net ] ) ) {
		return s21nz_icon( $net );
	}
	return '<svg class="s21-icon s21-icon--brand" width="24" height="24" viewBox="0 0 24 24" aria-hidden="true" focusable="false">' . $icons[ $net ] . '</svg>';
}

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
