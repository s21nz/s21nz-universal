<?php
/**
 * Post card in archives (grid, list or classic — see Blog settings).
 *
 * @package S21NZ_Universal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 's21-card' ); ?>>
	<?php s21nz_post_thumbnail(); ?>
	<div class="s21-card__body">
		<header class="s21-entry-header">
			<?php
			s21nz_entry_title();
			if ( s21nz_opt( 'blog_meta' ) ) {
				s21nz_entry_meta();
			}
			?>
		</header>
		<?php s21nz_card_excerpt(); ?>
	</div>
</article>
