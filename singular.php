<?php
/**
 * Single posts, pages and custom post types.
 *
 * @package S21NZ_Universal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

if ( ! ( function_exists( 's21nz_elementor_do_location' ) && s21nz_elementor_do_location( 'single' ) ) ) {
	s21nz_layout_open();
	while ( have_posts() ) {
		the_post();
		get_template_part( 'template-parts/content', 'single' );
		if ( comments_open() || get_comments_number() ) {
			comments_template();
		}
	}
	s21nz_layout_close();
}

get_footer();
