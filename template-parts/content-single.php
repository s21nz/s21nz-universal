<?php
/**
 * Single post / page / CPT content.
 *
 * The content is printed with the_content() untouched, so Elementor,
 * Gutenberg blocks and shortcodes render exactly as they would in any theme.
 *
 * @package S21NZ_Universal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$s21nz_builder = s21nz_is_builder_page();
s21nz_breadcrumbs( 'stretched' === s21nz_layout() );
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 's21-article' ); ?>>
	<?php if ( s21nz_title_enabled() || ( ! $s21nz_builder && 'post' === get_post_type() ) ) : ?>
		<header class="s21-entry-header">
			<?php
			s21nz_entry_title();
			if ( ! $s21nz_builder ) {
				s21nz_entry_meta();
			}
			?>
		</header>
	<?php endif; ?>
	<?php
	if ( ! $s21nz_builder ) {
		s21nz_post_thumbnail();
	}
	?>
	<div class="s21-entry-content entry-content">
		<?php
		the_content();
		wp_link_pages(
			array(
				'before' => '<nav class="page-links">' . esc_html__( 'Pages:', 's21nz-universal' ),
				'after'  => '</nav>',
			)
		);
		?>
	</div>
	<?php s21nz_entry_footer(); ?>
</article>
<?php
s21nz_after_post_content();
