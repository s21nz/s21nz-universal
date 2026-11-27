<?php
/**
 * No results.
 *
 * @package S21NZ_Universal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="s21-no-results">
	<p><?php echo is_search() ? esc_html__( 'Nothing matched your search. Try different keywords.', 's21nz-universal' ) : esc_html__( 'Nothing to show here yet.', 's21nz-universal' ); ?></p>
	<?php get_search_form(); ?>
</section>
