<?php
/**
 * Archive / search / blog heading.
 *
 * @package S21NZ_Universal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

s21nz_breadcrumbs();

if ( is_search() ) {
	echo '<header class="s21-archive-header"><h1 class="entry-title">';
	/* translators: %s: search query */
	printf( esc_html__( 'Search results for: %s', 's21nz-universal' ), '<span>' . esc_html( get_search_query() ) . '</span>' );
	echo '</h1></header>';
} elseif ( is_archive() ) {
	echo '<header class="s21-archive-header">';
	the_archive_title( '<h1 class="entry-title">', '</h1>' );
	the_archive_description( '<div class="s21-archive-description">', '</div>' );
	echo '</header>';
} elseif ( is_home() && ! is_front_page() ) {
	echo '<header class="s21-archive-header"><h1 class="entry-title">' . esc_html( single_post_title( '', false ) ) . '</h1></header>';
}
