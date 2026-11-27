<?php
/**
 * Main template: blog index and fallback for every archive type.
 *
 * @package S21NZ_Universal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

if ( ! ( function_exists( 's21nz_elementor_do_location' ) && s21nz_elementor_do_location( 'archive' ) ) ) {
	s21nz_layout_open();
	get_template_part( 'template-parts/archive-header' );
	if ( have_posts() ) {
		echo '<div class="' . esc_attr( s21nz_posts_class() ) . '">';
		while ( have_posts() ) {
			the_post();
			get_template_part( 'template-parts/content', get_post_type() );
		}
		echo '</div>';
		s21nz_pagination();
	} else {
		get_template_part( 'template-parts/content', 'none' );
	}
	s21nz_layout_close();
}

get_footer();
