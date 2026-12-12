<?php
/**
 * Accessors and small helpers used by every template.
 *
 * Rules:
 *  - selph_mod( 'key' ) returns the saved value, or the default when the
 *    client has never touched the field.
 *  - A field the client saved as empty stays empty, so the template can
 *    hide the element.
 *  - Defaults flagged "demo" only apply while Demo mode is on, so a real
 *    client site never shows invented numbers, names, or contact details.
 *
 * @package Selph_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Whether Demo mode is on. Defaults to on so a fresh install looks finished.
 */
function selph_demo_mode(): bool {
	$value = get_theme_mod( 'selph_demo_mode', null );
	return null === $value ? true : (bool) $value;
}

/**
 * Field definitions indexed by key (built once from the schema).
 *
 * @return array<string, array<string, mixed>>
 */
function selph_field_index(): array {
	static $index = null;
	if ( null === $index ) {
		$index = [];
		foreach ( selph_schema() as $section ) {
			foreach ( $section['fields'] as $field ) {
				$index[ $field['key'] ] = $field;
			}
		}
	}
	return $index;
}

/**
 * Default for a field, honouring Demo mode.
 *
 * @return mixed
 */
function selph_default( string $key ) {
	$field = selph_field_index()[ $key ] ?? null;
	if ( ! $field ) {
		return '';
	}
	if ( ! empty( $field['demo'] ) && ! selph_demo_mode() ) {
		return 'checkbox' === $field['type'] ? false : ( 'image' === $field['type'] ? 0 : '' );
	}
	return $field['default'];
}

/**
 * Saved value, or the default when never saved.
 *
 * @return mixed
 */
function selph_mod( string $key ) {
	$value = get_theme_mod( 'selph_' . $key, null );
	return null === $value ? selph_default( $key ) : $value;
}

/**
 * Boolean toggle.
 */
function selph_flag( string $key ): bool {
	return (bool) selph_mod( $key );
}

/**
 * Trimmed text value (never null).
 */
function selph_text( string $key ): string {
	return trim( (string) selph_mod( $key ) );
}

/**
 * Site phone, preferring the current setting and honoring saved legacy values.
 */
function selph_contact_phone(): string {
	$phone = get_theme_mod( 'selph_contact_phone', null );
	if ( null === $phone ) {
		$phone = get_theme_mod( 'selph_topbar_phone', null );
	}
	if ( null === $phone ) {
		$phone = selph_mod( 'contact_phone' );
	}
	return trim( (string) $phone );
}

/**
 * Link value with an on-page anchor fallback, so buttons never dead-end.
 */
function selph_link( string $key, string $anchor = '' ): string {
	$url = selph_text( $key );
	return '' !== $url ? $url : $anchor;
}

/**
 * Split a textarea into non-empty trimmed lines.
 *
 * @return string[]
 */
function selph_lines( string $text ): array {
	$lines = preg_split( '/\R/', $text ) ?: [];
	return array_values( array_filter( array_map( 'trim', $lines ), 'strlen' ) );
}

/**
 * Parse "Label | Value" lines (used for the festival schedule).
 *
 * @return array<int, array{0: string, 1: string}>
 */
function selph_pairs( string $text ): array {
	$pairs = [];
	foreach ( selph_lines( $text ) as $line ) {
		$parts   = array_map( 'trim', explode( '|', $line, 2 ) );
		$pairs[] = [ $parts[0], $parts[1] ?? '' ];
	}
	return $pairs;
}

/**
 * Responsive image from the Media Library. Returns '' when no image is set.
 *
 * @param array<string, string> $attr Extra attributes (class, alt, loading...).
 */
function selph_image( int $id, string $size = 'large', array $attr = [] ): string {
	return $id > 0 ? (string) wp_get_attachment_image( $id, $size, false, $attr ) : '';
}

/**
 * Tone map. Class names are literal so Tailwind can see them.
 *
 * @return array<string, array{label: string, bg: string}>
 */
function selph_tones(): array {
	return [
		'mint'  => [ 'label' => __( 'Mint', 'selph-theme' ), 'bg' => 'bg-mint' ],
		'teal'  => [ 'label' => __( 'Teal', 'selph-theme' ), 'bg' => 'bg-teal' ],
		'lime'  => [ 'label' => __( 'Lime', 'selph-theme' ), 'bg' => 'bg-lime' ],
		'sky'   => [ 'label' => __( 'Sky', 'selph-theme' ), 'bg' => 'bg-sky' ],
		'paper' => [ 'label' => __( 'White', 'selph-theme' ), 'bg' => 'bg-white' ],
	];
}

/**
 * Background class for a tone key (falls back to mint).
 */
function selph_tone_class( string $tone ): string {
	$tones = selph_tones();
	return $tones[ $tone ]['bg'] ?? $tones['mint']['bg'];
}

/**
 * Sanitizer for the events embed box. Only users allowed to post
 * unfiltered HTML can save script or iframe code.
 */
function selph_sanitize_embed( $value ): string {
	$value = (string) $value;
	return current_user_can( 'unfiltered_html' ) ? $value : wp_kses_post( $value );
}


/** Alert administrators when sample content is enabled. */
add_action( 'admin_notices', static function (): void {
	if ( ! current_user_can( 'manage_options' ) || ! selph_demo_mode() ) {
		return;
	}
	$url = add_query_arg( [ 'autofocus[section]' => 'selph_sec_site' ], admin_url( 'customize.php' ) );
	echo '<div class="notice notice-warning"><p><strong>' . esc_html__( 'Selph demo mode is enabled.', 'selph-theme' ) . '</strong> ' . esc_html__( 'Sample content may appear where no real content exists. Review all names, figures, contact details, events, and images before launch.', 'selph-theme' ) . ' <a href="' . esc_url( $url ) . '">' . esc_html__( 'Review website settings', 'selph-theme' ) . '</a></p></div>';
} );
