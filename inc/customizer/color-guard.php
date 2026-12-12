<?php
/**
 * Blocks palette choices that would fail WCAG AA (4.5:1) for the pairings
 * the theme actually uses. The Customizer shows the message and refuses the
 * value, so a client cannot save unreadable buttons or body text.
 *
 * @package Selph_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Text color first, background second.
 *
 * @return array<int, array{0: string, 1: string}>
 */
function selph_color_pairs(): array {
	return [
		[ 'ink', 'paper' ],
		[ 'ink', 'cloud' ],
		[ 'ink', 'sky' ],
		[ 'ink', 'teal' ],
		[ 'ink', 'mint' ],
		[ 'ink', 'lime' ],
		[ 'deep', 'paper' ],
	];
}

/**
 * WCAG relative luminance of a hex color.
 */
function selph_luminance( string $hex ): float {
	$hex = ltrim( $hex, '#' );
	if ( 3 === strlen( $hex ) ) {
		$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
	}
	$channels = [ hexdec( substr( $hex, 0, 2 ) ), hexdec( substr( $hex, 2, 2 ) ), hexdec( substr( $hex, 4, 2 ) ) ];
	foreach ( $channels as $i => $c ) {
		$c              = $c / 255;
		$channels[ $i ] = $c <= 0.03928 ? $c / 12.92 : pow( ( $c + 0.055 ) / 1.055, 2.4 );
	}
	return 0.2126 * $channels[0] + 0.7152 * $channels[1] + 0.0722 * $channels[2];
}

function selph_contrast_ratio( string $a, string $b ): float {
	$la = selph_luminance( $a );
	$lb = selph_luminance( $b );
	return ( max( $la, $lb ) + 0.05 ) / ( min( $la, $lb ) + 0.05 );
}

/**
 * Validator for one palette slug. Pass as 'validate_callback' when adding
 * the setting. Partner colors come from saved values (or defaults).
 */
function selph_color_validator( string $slug ): callable {
	return static function ( $validity, $value ) use ( $slug ) {
		$candidate = sanitize_hex_color( (string) $value );
		if ( ! $candidate || ! ( $validity instanceof WP_Error ) ) {
			return $validity;
		}

		$palette = selph_global_color_palette();
		$current = static function ( string $key ) use ( $palette ): string {
			$saved = sanitize_hex_color( (string) get_theme_mod( 'selph_color_' . $key, $palette[ $key ]['default'] ) );
			return $saved ?: $palette[ $key ]['default'];
		};

		foreach ( selph_color_pairs() as [ $text, $background ] ) {
			if ( $slug !== $text && $slug !== $background ) {
				continue;
			}
			$text_hex = $slug === $text ? $candidate : $current( $text );
			$bg_hex   = $slug === $background ? $candidate : $current( $background );
			$ratio    = selph_contrast_ratio( $text_hex, $bg_hex );

			if ( $ratio < 4.5 ) {
				$validity->add(
					'selph_low_contrast',
					sprintf(
						/* translators: 1: text color name, 2: background color name, 3: contrast ratio. */
						__( '%1$s text on %2$s would be only %3$s:1. Readable text needs at least 4.5:1, so this color was not saved.', 'selph-theme' ),
						$palette[ $text ]['label'],
						$palette[ $background ]['label'],
						number_format( $ratio, 1 )
					)
				);
				break;
			}
		}
		return $validity;
	};
}
