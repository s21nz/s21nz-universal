<?php
/**
 * Per-page layout meta box (works in both the block and classic editors).
 * Writes only this theme's own `_s21nz_*` meta keys, and only when the
 * editor saves the post. An empty choice deletes the theme's own key.
 *
 * @package S21NZ_Universal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function s21nz_meta_box_add() {
	$types = get_post_types(
		array(
			'public'  => true,
			'show_ui' => true,
		)
	);
	unset( $types['attachment'], $types['elementor_library'] );
	foreach ( $types as $type ) {
		add_meta_box( 's21nz-layout', __( 'S21NZ Layout', 's21nz-universal' ), 's21nz_meta_box_render', $type, 'side', 'low' );
	}
}
add_action( 'add_meta_boxes', 's21nz_meta_box_add' );

function s21nz_meta_box_render( $post ) {
	wp_nonce_field( 's21nz_meta_save', 's21nz_meta_nonce' );
	$fields = array(
		'_s21nz_layout'      => array(
			'label'   => __( 'Content layout', 's21nz-universal' ),
			'choices' => array(
				''          => __( 'Default', 's21nz-universal' ),
				'right'     => __( 'Right sidebar', 's21nz-universal' ),
				'left'      => __( 'Left sidebar', 's21nz-universal' ),
				'none'      => __( 'No sidebar (contained)', 's21nz-universal' ),
				'stretched' => __( 'Stretched (full width)', 's21nz-universal' ),
			),
		),
		'_s21nz_title'       => array(
			'label'   => __( 'Title', 's21nz-universal' ),
			'choices' => array(
				''     => __( 'Default', 's21nz-universal' ),
				'hide' => __( 'Hide', 's21nz-universal' ),
			),
		),
		'_s21nz_header'      => array(
			'label'   => __( 'Header', 's21nz-universal' ),
			'choices' => array(
				''     => __( 'Default', 's21nz-universal' ),
				'hide' => __( 'Hide', 's21nz-universal' ),
			),
		),
		'_s21nz_footer'      => array(
			'label'   => __( 'Footer', 's21nz-universal' ),
			'choices' => array(
				''     => __( 'Default', 's21nz-universal' ),
				'hide' => __( 'Hide', 's21nz-universal' ),
			),
		),
		'_s21nz_transparent' => array(
			'label'   => __( 'Transparent header', 's21nz-universal' ),
			'choices' => array(
				''    => __( 'Default', 's21nz-universal' ),
				'on'  => __( 'On', 's21nz-universal' ),
				'off' => __( 'Off', 's21nz-universal' ),
			),
		),
	);
	foreach ( $fields as $key => $f ) {
		$val = get_post_meta( $post->ID, $key, true );
		echo '<p><label for="' . esc_attr( $key ) . '"><strong>' . esc_html( $f['label'] ) . '</strong></label><br>';
		echo '<select style="width:100%" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '">';
		foreach ( $f['choices'] as $v => $l ) {
			echo '<option value="' . esc_attr( $v ) . '"' . selected( $val, $v, false ) . '>' . esc_html( $l ) . '</option>';
		}
		echo '</select></p>';
	}
	echo '<p class="description">' . esc_html__( '"Default" follows the global settings (and, for pages built with Elementor, a full-width layout).', 's21nz-universal' ) . '</p>';
}

function s21nz_meta_box_save( $post_id ) {
	if ( ! isset( $_POST['s21nz_meta_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['s21nz_meta_nonce'] ) ), 's21nz_meta_save' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	foreach ( s21nz_meta_keys() as $key => $choices ) {
		if ( ! isset( $_POST[ $key ] ) ) {
			continue;
		}
		$val = sanitize_key( wp_unslash( $_POST[ $key ] ) );
		$val = in_array( $val, $choices, true ) ? $val : '';
		if ( '' === $val ) {
			delete_post_meta( $post_id, $key );
		} else {
			update_post_meta( $post_id, $key, $val );
		}
	}
}
add_action( 'save_post', 's21nz_meta_box_save' );
