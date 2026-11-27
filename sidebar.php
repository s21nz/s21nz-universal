<?php
/**
 * Sidebar.
 *
 * @package S21NZ_Universal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! is_active_sidebar( 'sidebar-1' ) ) {
	return;
}
?>
<aside id="secondary" class="s21-sidebar widget-area" aria-label="<?php esc_attr_e( 'Sidebar', 's21nz-universal' ); ?>">
	<?php dynamic_sidebar( 'sidebar-1' ); ?>
</aside>
