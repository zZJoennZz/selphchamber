<?php
/**
 * Fixed icon set. Clients pick an icon by name; they never paste SVG.
 *
 * @package Selph_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * @return array<string, array{label: string, paths: string}>
 */
function selph_icons(): array {
	return [
		'network'   => [ 'label' => __( 'Network', 'selph-theme' ), 'paths' => '<circle cx="12" cy="12" r="3"/><circle cx="5" cy="6" r="2"/><circle cx="19" cy="6" r="2"/><circle cx="12" cy="20" r="2"/><path d="M7 7l3 3M17 7l-3 3M12 15v3"/>' ],
		'promote'   => [ 'label' => __( 'Megaphone', 'selph-theme' ), 'paths' => '<path d="M4 10v4h3l7 4V6L7 10z"/><path d="M17 9a4 4 0 0 1 0 6"/>' ],
		'grow'      => [ 'label' => __( 'Growth', 'selph-theme' ), 'paths' => '<path d="M4 19h16M6 15l4-4 3 3 5-6"/><path d="M15 8h3v3"/>' ],
		'search'    => [ 'label' => __( 'Search', 'selph-theme' ), 'paths' => '<circle cx="11" cy="11" r="6"/><path d="M20 20l-4-4"/>' ],
		'calendar'  => [ 'label' => __( 'Calendar', 'selph-theme' ), 'paths' => '<rect x="4" y="5" width="16" height="15" rx="2"/><path d="M4 10h16M9 3v4M15 3v4"/>' ],
		'book'      => [ 'label' => __( 'Guide book', 'selph-theme' ), 'paths' => '<path d="M5 4h10a3 3 0 0 1 3 3v13H8a3 3 0 0 1-3-3z"/><path d="M8 17h10"/>' ],
		'building'  => [ 'label' => __( 'Building', 'selph-theme' ), 'paths' => '<path d="M3 21h18M5 21V8l7-4 7 4v13M9 21v-6h6v6M9 10h.01M15 10h.01"/>' ],
		'home'      => [ 'label' => __( 'Home', 'selph-theme' ), 'paths' => '<path d="M3 10.5 12 4l9 6.5M5 9v11h14V9M9 20v-6h6v6"/>' ],
		'pin'       => [ 'label' => __( 'Map pin', 'selph-theme' ), 'paths' => '<path d="M12 21s7-6.2 7-12a7 7 0 0 0-14 0c0 5.8 7 12 7 12z"/><circle cx="12" cy="9" r="2.5"/>' ],
		'people'    => [ 'label' => __( 'People', 'selph-theme' ), 'paths' => '<circle cx="9" cy="8" r="3"/><circle cx="17" cy="9" r="2.5"/><path d="M3 20c0-3.3 2.7-6 6-6s6 2.7 6 6M15 14.3c.6-.2 1.3-.3 2-.3 2.2 0 4 1.8 4 4"/>' ],
		'star'      => [ 'label' => __( 'Star', 'selph-theme' ), 'paths' => '<path d="M12 3l2.8 5.7 6.2.9-4.5 4.4 1.1 6.2-5.6-3-5.6 3 1.1-6.2L3 9.6l6.2-.9z"/>' ],
		'heart'     => [ 'label' => __( 'Heart', 'selph-theme' ), 'paths' => '<path d="M12 20s-7-4.5-7-10a4 4 0 0 1 7-2.5A4 4 0 0 1 19 10c0 5.5-7 10-7 10z"/>' ],
		'briefcase' => [ 'label' => __( 'Briefcase', 'selph-theme' ), 'paths' => '<rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V5a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2M3 13h18"/>' ],
		'check'     => [ 'label' => __( 'Check', 'selph-theme' ), 'paths' => '<circle cx="12" cy="12" r="9"/><path d="M8 12.5l2.8 2.8L16 9.5"/>' ],
		'mail'      => [ 'label' => __( 'Mail', 'selph-theme' ), 'paths' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/>' ],
		'phone'     => [ 'label' => __( 'Phone', 'selph-theme' ), 'paths' => '<path d="M6 3h3l2 5-2.5 1.5a11 11 0 0 0 6 6L16 13l5 2v3a2 2 0 0 1-2 2A16 16 0 0 1 4 5a2 2 0 0 1 2-2z"/>' ],
		'flag'      => [ 'label' => __( 'Flag', 'selph-theme' ), 'paths' => '<path d="M5 21V4M5 5h11l-2 4 2 4H5"/>' ],
		'shield'    => [ 'label' => __( 'Shield', 'selph-theme' ), 'paths' => '<path d="M12 3l8 3v6c0 4.5-3.4 8-8 9-4.6-1-8-4.5-8-9V6z"/>' ],
		'idea'      => [ 'label' => __( 'Light bulb', 'selph-theme' ), 'paths' => '<path d="M9 18h6M10 21h4M12 3a6 6 0 0 0-3.5 10.9c.6.5 1 1.2 1 2.1h5c0-.9.4-1.6 1-2.1A6 6 0 0 0 12 3z"/>' ],
	];
}

/**
 * Icon choices for dropdowns.
 *
 * @return array<string, string>
 */
function selph_icon_choices(): array {
	$choices = [];
	foreach ( selph_icons() as $key => $icon ) {
		$choices[ $key ] = $icon['label'];
	}
	return $choices;
}

/**
 * Decorative inline SVG. Path data is a theme constant, so it is safe to print.
 */
function selph_icon( string $key, string $class = 'h-6 w-6' ): string {
	$icons = selph_icons();
	$icon  = $icons[ $key ] ?? $icons['star'];
	return sprintf(
		'<svg aria-hidden="true" focusable="false" viewBox="0 0 24 24" class="%s" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">%s</svg>',
		esc_attr( $class ),
		$icon['paths']
	);
}
