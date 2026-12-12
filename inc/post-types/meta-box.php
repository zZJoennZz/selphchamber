<?php
/**
 * Small, safe meta box builder for the theme's content types.
 *
 * Each field is stored as post meta "_selph_{key}". Every save is nonce
 * checked, capability checked, and sanitized by field type.
 *
 * @package Selph_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Selph_Meta_Box {

	private string $post_type;
	private string $title;

	/** @var array<int, array<string, mixed>> */
	private array $fields;

	/**
	 * @param array<int, array<string, mixed>> $fields key, label, type (text|textarea|url|date|time|select), help, choices.
	 */
	public function __construct( string $post_type, string $title, array $fields ) {
		$this->post_type = $post_type;
		$this->title     = $title;
		$this->fields    = $fields;

		add_action( 'add_meta_boxes', [ $this, 'register' ] );
		add_action( 'save_post_' . $post_type, [ $this, 'save' ], 10, 2 );
	}

	public function register(): void {
		add_meta_box( 'selph_' . $this->post_type . '_fields', $this->title, [ $this, 'render' ], $this->post_type, 'normal', 'high' );
	}

	public function render( WP_Post $post ): void {
		wp_nonce_field( 'selph_save_' . $this->post_type, 'selph_nonce_' . $this->post_type );
		echo '<table class="form-table" role="presentation"><tbody>';

		foreach ( $this->fields as $field ) {
			$name  = 'selph_f_' . $field['key'];
			$value = (string) get_post_meta( $post->ID, '_selph_' . $field['key'], true );

			echo '<tr><th scope="row"><label for="' . esc_attr( $name ) . '">' . esc_html( $field['label'] ) . '</label></th><td>';

			switch ( $field['type'] ) {
				case 'textarea':
					printf( '<textarea id="%1$s" name="%1$s" rows="3" class="large-text">%2$s</textarea>', esc_attr( $name ), esc_textarea( $value ) );
					break;
				case 'select':
					printf( '<select id="%1$s" name="%1$s">', esc_attr( $name ) );
					foreach ( (array) $field['choices'] as $key => $label ) {
						printf( '<option value="%s"%s>%s</option>', esc_attr( (string) $key ), selected( $value, (string) $key, false ), esc_html( $label ) );
					}
					echo '</select>';
					break;
				default:
					$input_type = in_array( $field['type'], [ 'url', 'date', 'time' ], true ) ? $field['type'] : 'text';
					printf( '<input type="%1$s" id="%2$s" name="%2$s" value="%3$s" class="regular-text">', esc_attr( $input_type ), esc_attr( $name ), esc_attr( $value ) );
			}

			if ( ! empty( $field['help'] ) ) {
				echo '<p class="description">' . esc_html( $field['help'] ) . '</p>';
			}
			echo '</td></tr>';
		}

		echo '</tbody></table>';
	}

	public function save( int $post_id, WP_Post $post ): void {
		$nonce = isset( $_POST[ 'selph_nonce_' . $this->post_type ] ) ? sanitize_text_field( wp_unslash( $_POST[ 'selph_nonce_' . $this->post_type ] ) ) : '';
		if ( ! wp_verify_nonce( $nonce, 'selph_save_' . $this->post_type ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) ) {
			return;
		}
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		foreach ( $this->fields as $field ) {
			$name = 'selph_f_' . $field['key'];
			if ( ! isset( $_POST[ $name ] ) ) {
				continue;
			}
			$raw   = wp_unslash( $_POST[ $name ] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Sanitized by type below.
			$clean = $this->sanitize( $field, $raw );

			if ( '' === $clean ) {
				delete_post_meta( $post_id, '_selph_' . $field['key'] );
			} else {
				update_post_meta( $post_id, '_selph_' . $field['key'], $clean );
			}
		}
	}

	/**
	 * @param array<string, mixed> $field Field definition.
	 * @param mixed                $raw   Submitted value.
	 */
	private function sanitize( array $field, $raw ): string {
		$raw = is_scalar( $raw ) ? (string) $raw : '';

		switch ( $field['type'] ) {
			case 'textarea':
				return sanitize_textarea_field( $raw );
			case 'url':
				return esc_url_raw( $raw );
			case 'date':
				return preg_match( '/^\d{4}-\d{2}-\d{2}$/', $raw ) ? $raw : '';
			case 'time':
				return preg_match( '/^\d{2}:\d{2}$/', $raw ) ? $raw : '';
			case 'select':
				return array_key_exists( $raw, (array) $field['choices'] ) ? $raw : '';
			default:
				return sanitize_text_field( $raw );
		}
	}
}
