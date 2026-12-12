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

add_action( 'customize_register', 'selph_register_content_customizer' );
function selph_register_content_customizer( WP_Customize_Manager $wp_customize ): void {
	$wp_customize->add_panel(
		'selph_content',
		[
			'title'       => __( 'Website Settings', 'selph-theme' ),
			'description' => __( 'Manage site-wide contact information and important destination links. Edit homepage sections under Homepage Content in the dashboard.', 'selph-theme' ),
			'priority'    => 28,
		]
	);

	$type_map = [
		'text'     => 'text',
		'textarea' => 'textarea',
		'embed'    => 'textarea',
		'url'      => 'url',
		'email'    => 'email',
		'checkbox' => 'checkbox',
		'select'   => 'select',
	];

	// Site-wide contact details and key destination URLs stay in the Customizer.
	// Homepage section content is edited in the dedicated Homepage Content screens.
	$customizer_schema = array_intersect_key( selph_schema(), array_flip( [ 'site', 'links' ] ) );
	foreach ( $customizer_schema as $section_id => $section ) {
		$section_key = 'selph_sec_' . $section_id;
		$wp_customize->add_section(
			$section_key,
			[
				'title'       => $section['title'],
				'description' => $section['desc'] ?? '',
				'panel'       => 'selph_content',
			]
		);

		foreach ( $section['fields'] as $field ) {
			$setting_id = 'selph_' . $field['key'];

			$wp_customize->add_setting(
				$setting_id,
				[
					'default'           => selph_default( $field['key'] ),
					'sanitize_callback' => selph_sanitizer( $field ),
					'transport'         => 'refresh',
				]
			);

			$args = [
				'label'       => $field['label'],
				'description' => $field['desc'] ?? '',
				'section'     => $section_key,
			];

			if ( 'image' === $field['type'] ) {
				$wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, $setting_id, $args + [ 'mime_type' => 'image' ] ) );
				continue;
			}

			$args['type'] = $type_map[ $field['type'] ] ?? 'text';
			if ( ! empty( $field['max'] ) ) {
				$args['input_attrs'] = [ 'maxlength' => (int) $field['max'] ];
			}
			if ( 'select' === $field['type'] ) {
				$args['choices'] = $field['choices'] ?? [];
			}
			$wp_customize->add_control( $setting_id, $args );
		}
	}
}
