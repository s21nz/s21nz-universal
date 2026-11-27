<?php
/**
 * 404. Elementor Pro "single" location covers custom 404 templates.
 *
 * @package S21NZ_Universal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

if ( ! ( function_exists( 's21nz_elementor_do_location' ) && s21nz_elementor_do_location( 'single' ) ) ) {
	s21nz_layout_open();
	?>
	<section class="s21-404">
		<header class="s21-entry-header"><h1 class="entry-title"><?php esc_html_e( 'Page not found', 's21nz-universal' ); ?></h1></header>
		<div class="s21-entry-content">
			<p><?php esc_html_e( 'The page you were looking for could not be found. Try a search:', 's21nz-universal' ); ?></p>
			<?php get_search_form(); ?>
		</div>
	</section>
	<?php
	s21nz_layout_close();
}

get_footer();
