<?php
/**
 * Registers the "Chamber Content" Customizer panel from the schema.
 *
 * @package Selph_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Sanitizer for a schema field.
 *
 * @param array<string, mixed> $field Field definition.
 */
function selph_sanitizer( array $field ): callable {
	switch ( $field['type'] ) {
		case 'textarea':
			return 'sanitize_textarea_field';
		case 'url':
			return 'esc_url_raw';
		case 'email':
			return 'sanitize_email';
		case 'checkbox':
			return 'wp_validate_boolean';
		case 'image':
			return 'absint';
		case 'embed':
			return 'selph_sanitize_embed';
		case 'select':
			$allowed = array_keys( $field['choices'] ?? [] );
			return static fn( $value ) => in_array( $value, $allowed, true ) ? $value : (string) ( $field['default'] ?? '' );
		default:
			return 'sanitize_text_field';
	}
}