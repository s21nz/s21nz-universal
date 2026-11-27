<?php
/**
 * Search form.
 *
 * @package S21NZ_Universal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$s21nz_id = wp_unique_id( 's21-search-' );
?>
<form role="search" method="get" class="search-form s21-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $s21nz_id ); ?>"><?php esc_html_e( 'Search for:', 's21nz-universal' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $s21nz_id ); ?>" class="search-field" placeholder="<?php esc_attr_e( 'Search&hellip;', 's21nz-universal' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>" name="s">
	<button type="submit" class="search-submit"><?php echo s21nz_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span class="screen-reader-text"><?php esc_html_e( 'Search', 's21nz-universal' ); ?></span></button>
</form>
