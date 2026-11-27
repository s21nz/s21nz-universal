<?php
/**
 * Comments.
 *
 * @package S21NZ_Universal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( post_password_required() ) {
	return;
}
?>
<section id="comments" class="s21-comments">
	<?php if ( have_comments() ) : ?>
		<h2 class="s21-comments__title">
			<?php
			printf(
				/* translators: %s: number of comments */
				esc_html( _n( '%s comment', '%s comments', get_comments_number(), 's21nz-universal' ) ),
				esc_html( number_format_i18n( get_comments_number() ) )
			);
			?>
		</h2>
		<ol class="comment-list">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 48,
				)
			);
			?>
		</ol>
		<?php
		the_comments_navigation();
	endif;

	if ( ! comments_open() && get_comments_number() && post_type_supports( get_post_type(), 'comments' ) ) :
		echo '<p class="no-comments">' . esc_html__( 'Comments are closed.', 's21nz-universal' ) . '</p>';
	endif;

	comment_form();
	?>
</section>
