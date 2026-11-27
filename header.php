<?php
/**
 * Header. Opens #page and #content; the content layout itself is opened by
 * each template so Elementor Canvas / Full Width content is never boxed in.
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
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#content"><?php esc_html_e( 'Skip to content', 's21nz-universal' ); ?></a>
<div id="page" class="site">
<?php s21nz_do_header(); ?>
<div id="content" class="site-content">
