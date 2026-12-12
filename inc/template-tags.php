<?php
/**
 * Template tags shared by header.php, footer.php and the front-page parts.
 *
 * @package Selph_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Front-page section order. Filterable, so a child theme or plugin can
 * reorder, remove, or add sections without touching front-page.php.
 *
 * @return string[] Slugs of files in template-parts/front/.
 */
function selph_front_sections(): array {
	return (array) apply_filters(
		'selph_front_sections',
		[
			'hero',
			'quick-links',
			'stats',
			'featured-event',
			'why-join',
			'events',
			'testimonials',
			'directory',
			'news',
			'guide',
			'communities',
			'economic-development',
			'leadership',
			'sponsors',
			'join',
		]
	);
}

/**
 * On-page anchors work on the front page; elsewhere they point back to it.
 */
function selph_anchor( string $hash ): string {
	return is_front_page() ? $hash : home_url( '/' . $hash );
}

/**
 * Escaped link button. Returns '' when the label or URL is empty.
 */
function selph_btn( string $label, string $url, string $class = 'btn btn-primary' ): string {
	if ( '' === trim( $label ) || '' === trim( $url ) ) {
		return '';
	}
	return sprintf( '<a class="%s" href="%s">%s</a>', esc_attr( $class ), esc_url( $url ), esc_html( $label ) );
}

/**
 * Border color classes for tones (literal so Tailwind sees them).
 */
function selph_tone_border( string $tone ): string {
	$map = [
		'mint'  => 'border-mint',
		'teal'  => 'border-teal',
		'lime'  => 'border-lime',
		'sky'   => 'border-sky',
		'paper' => 'border-ink/15',
	];
	return $map[ $tone ] ?? 'border-mint';
}

/**
 * Site logo from the selected source, falling back to the site title.
 */
function selph_site_logo(): string {
	$home = esc_url( home_url( '/' ) );
	$logo_type = get_theme_mod( 'selph_logo_type', 'site_identity' );

	if ( 'site_identity' === $logo_type && has_custom_logo() ) {
		return get_custom_logo();
	}

	if ( 'site_identity' === $logo_type ) {
		$text = get_bloginfo( 'name' );
	} else {
		$text = (string) get_theme_mod( 'selph_logo_text', get_bloginfo( 'name' ) );
	}

	if ( 'image' === $logo_type ) {
		$id = (int) get_theme_mod( 'selph_logo_image_id', 0 );
		if ( $id > 0 ) {
			$alt = (string) get_theme_mod( 'selph_logo_alt', get_bloginfo( 'name' ) );
			return '<a href="' . $home . '" class="inline-flex items-center">' . wp_get_attachment_image( $id, 'medium', false, [ 'class' => 'h-10 w-auto', 'alt' => $alt ] ) . '</a>';
		}
	}

	return sprintf( '<a href="%s" class="logo-text font-display text-lg font-extrabold leading-tight sm:text-xl">%s</a>', $home, esc_html( $text ) );
}

add_filter(
	'get_custom_logo_image_attributes',
	static function ( array $attr ): array {
		$attr['class'] = trim( ( $attr['class'] ?? '' ) . ' h-10 w-auto' );
		return $attr;
	}
);

/**
 * Header call-to-action buttons configured in Customizer > Header.
 *
 * @return array{label: string, url: string, class: string}|null
 */
function selph_header_cta( int $i ): ?array {
	if ( get_theme_mod( "selph_cta{$i}_hide", false ) ) {
		return null;
	}

	$label = trim( (string) get_theme_mod( "selph_cta{$i}_text", '' ) );
	$url   = '';
	if ( 'url' === get_theme_mod( "selph_cta{$i}_type", 'page' ) ) {
		$url = (string) get_theme_mod( "selph_cta{$i}_url", '' );
	} else {
		$page = (int) get_theme_mod( "selph_cta{$i}_page", 0 );
		$url  = $page ? (string) get_permalink( $page ) : '';
	}

	// Demo mode gives an unconfigured first button a sensible default.
	if ( '' === $label && 1 === $i && selph_demo_mode() ) {
		$label = __( 'Join the chamber', 'selph-theme' );
		$url   = selph_link( 'join_url', selph_anchor( '#join' ) );
	}

	if ( '' === $label || '' === $url ) {
		return null;
	}

	$style = 'secondary' === get_theme_mod( "selph_cta{$i}_style", 'primary' ) ? 'nav-btn-outline' : 'nav-btn-solid';
	return [ 'label' => $label, 'url' => $url, 'class' => 'nav-btn ' . $style ];
}

/**
 * Social profile links that have a URL. In Demo mode, empty ones show as placeholders.
 *
 * @return array<int, array{label: string, url: string, svg: string}>
 */
function selph_social_links(): array {
	$defs = [
		'facebook'  => [ 'Facebook', '<path d="M14 8h2V5h-2a3 3 0 0 0-3 3v2H9v3h2v6h3v-6h2l1-3h-3V8z"/>' ],
		'linkedin'  => [ 'LinkedIn', '<path d="M6 10v8M6 6.5v.01M10 18v-5a3 3 0 0 1 6 0v5M10 10v8"/>' ],
		'instagram' => [ 'Instagram', '<rect x="4" y="4" width="16" height="16" rx="5"/><circle cx="12" cy="12" r="3.5"/><circle cx="17" cy="7" r=".6"/>' ],
		'youtube'   => [ 'YouTube', '<rect x="3" y="6" width="18" height="12" rx="3"/><path d="M10 9.5v5l4.5-2.5z"/>' ],
	];

	$links = [];
	foreach ( $defs as $key => [ $label, $svg ] ) {
		$url = selph_text( 'social_' . $key );
		if ( '' !== $url ) {
			$links[] = [ 'label' => $label, 'url' => $url, 'svg' => $svg ];
		}
	}

	if ( ! $links && selph_demo_mode() ) {
		foreach ( [ 'facebook', 'linkedin', 'instagram' ] as $key ) {
			$links[] = [ 'label' => $defs[ $key ][0], 'url' => '#', 'svg' => $defs[ $key ][1] ];
		}
	}
	return $links;
}

/**
 * Flat (one level) menu from a registered location, with an optional fallback list.
 *
 * @param array<int, array{0: string, 1: string}> $fallback Label and URL pairs, used when no menu is assigned.
 */
function selph_flat_menu( string $location, string $link_class, array $fallback = [], string $ul_class = '' ): void {
	if ( has_nav_menu( $location ) ) {
		wp_nav_menu(
			[
				'theme_location' => $location,
				'container'      => false,
				'depth'          => 1,
				'items_wrap'     => '<ul class="' . esc_attr( $ul_class ) . '">%3$s</ul>',
				'walker'         => new Selph_Walker_Flat( $link_class ),
			]
		);
		return;
	}

	$items = array_filter( $fallback, static fn( array $item ): bool => '' !== (string) $item[1] );
	if ( ! $items ) {
		return;
	}
	echo '<ul class="' . esc_attr( $ul_class ) . '">';
	foreach ( $items as [ $label, $url ] ) {
		printf( '<li><a class="%s" href="%s">%s</a></li>', esc_attr( $link_class ), esc_url( $url ), esc_html( $label ) );
	}
	echo '</ul>';
}
