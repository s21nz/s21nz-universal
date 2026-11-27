<?php
/**
 * Minimal core-only template used when the environment is unsupported.
 * Uses only WordPress core functions so it cannot fatal.
 *
 * @package S21NZ_Universal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
<style>body{margin:0;font:17px/1.6 system-ui,-apple-system,"Segoe UI",Roboto,Arial,sans-serif;color:#1f2933}.wrap{max-width:1100px;margin:0 auto;padding:24px 16px}img{max-width:100%;height:auto}</style>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div class="wrap">
	<p><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><strong><?php bloginfo( 'name' ); ?></strong></a></p>
	<?php
	if ( have_posts() ) {
		while ( have_posts() ) {
			the_post();
			echo '<article>';
			if ( ! is_singular() ) {
				echo '<h2><a href="' . esc_url( get_permalink() ) . '">' . esc_html( get_the_title() ) . '</a></h2>';
				the_excerpt();
			} else {
				echo '<h1>' . esc_html( get_the_title() ) . '</h1>';
				the_content();
			}
			echo '</article>';
		}
		the_posts_pagination();
	}
	?>
</div>
<?php wp_footer(); ?>
</body>
</html>
