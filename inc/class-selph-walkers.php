<?php
/**
 * Navigation walkers.
 *
 * Selph_Walker_Primary outputs the markup assets/js/main.js expects:
 *   li[data-sub] > button[aria-expanded][aria-controls] + ul.nav-panel#sub-{id}
 * Top-level items WITH children become buttons (not links), which is the
 * accessible disclosure pattern. If such an item also has a real URL, it is
 * offered as the first link inside its panel.
 *
 * @package Selph_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Selph_Walker_Primary extends Walker_Nav_Menu {

	public const ROOT_CLASS  = 'flex flex-col text-base font-semibold lg:flex-row lg:items-center lg:gap-x-3 xl:gap-x-5 lg:text-[15px]';
	private const PANEL      = 'nav-panel mb-3 ml-1 hidden border-l-4 border-mint pl-2 font-medium group-data-[open=true]:block lg:absolute lg:left-0 lg:top-full lg:z-30 lg:mb-0 lg:ml-0 lg:mt-0 lg:block lg:min-w-[250px] lg:translate-y-2 lg:rounded-xl lg:border-0 lg:p-2 lg:opacity-0 lg:shadow-lg lg:ring-1 lg:ring-ink/15 lg:invisible lg:transition lg:duration-200 lg:ease-out lg:group-data-[open=true]:visible lg:group-data-[open=true]:translate-y-0 lg:group-data-[open=true]:opacity-100';
	private const SUB_LINK   = 'block rounded-lg px-3 py-2.5 transition-all duration-150 hover:translate-x-1 hover:bg-mint/60 hover:underline hover:underline-offset-4';
	private const TOP_LINK   = 'nav-link flex min-h-[48px] items-center rounded-lg px-1 py-3 transition-colors hover:underline hover:underline-offset-4 lg:min-h-[44px] lg:py-2';
	private const TOP_BUTTON = 'nav-link flex min-h-[48px] w-full items-center justify-between gap-2 rounded-lg px-1 py-3 transition-colors hover:underline hover:underline-offset-4 lg:min-h-[44px] lg:w-auto lg:py-2';
	private const CHEVRON    = '<svg aria-hidden="true" viewBox="0 0 20 20" class="h-4 w-4 shrink-0 transition-transform duration-200 group-data-[open=true]:rotate-180" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 8l5 5 5-5"/></svg>';

	private string $parent_id    = '';
	private string $parent_title = '';
	private string $parent_url   = '';

	/* ---------- Markup builders (also used by the fallback menu) ---------- */

	public static function top_link( string $title, string $url, bool $current = false ): string {
		return '<li class="border-b border-ink/10 lg:border-0"><a class="' . self::TOP_LINK . '" href="' . esc_url( $url ) . '"' . ( $current ? ' aria-current="page"' : '' ) . '>' . esc_html( $title ) . '</a>';
	}

	public static function top_button( string $title, string $id ): string {
		return '<li class="group relative border-b border-ink/10 lg:border-0" data-sub><button type="button" class="' . self::TOP_BUTTON . '" aria-expanded="false" aria-controls="sub-' . esc_attr( $id ) . '">' . esc_html( $title ) . ' ' . self::CHEVRON . '</button>';
	}

	public static function panel_open( string $id ): string {
		return '<ul id="sub-' . esc_attr( $id ) . '" class="' . self::PANEL . '">';
	}

	public static function sub_link( string $title, string $url, bool $current = false ): string {
		return '<li><a class="' . self::SUB_LINK . '" href="' . esc_url( $url ) . '"' . ( $current ? ' aria-current="page"' : '' ) . '>' . esc_html( $title ) . '</a>';
	}

	/* ---------- Walker API ---------- */

	public function start_lvl( &$output, $depth = 0, $args = null ) {
		$output .= self::panel_open( $this->parent_id );
		if ( '' !== $this->parent_url && '#' !== $this->parent_url ) {
			/* translators: %s: menu item title. */
			$output .= self::sub_link( sprintf( __( '%s overview', 'selph-theme' ), $this->parent_title ), $this->parent_url ) . '</li>';
		}
	}

	public function end_lvl( &$output, $depth = 0, $args = null ) {
		$output .= '</ul>';
	}

	public function start_el( &$output, $data_object, $depth = 0, $args = null, $current_object_id = 0 ) {
		$classes      = (array) $data_object->classes;
		$has_children = in_array( 'menu-item-has-children', $classes, true );
		$current      = in_array( 'current-menu-item', $classes, true );

		if ( 0 === $depth && $has_children ) {
			$this->parent_id    = (string) $data_object->ID;
			$this->parent_title = $data_object->title;
			$this->parent_url   = (string) $data_object->url;
			$output            .= self::top_button( $data_object->title, $this->parent_id );
			return;
		}

		$output .= 0 === $depth
			? self::top_link( $data_object->title, (string) $data_object->url, $current )
			: self::sub_link( $data_object->title, (string) $data_object->url, $current );
	}

	public function end_el( &$output, $data_object, $depth = 0, $args = null ) {
		$output .= '</li>';
	}
}

/**
 * One-level walker for the top bar and footer menus.
 */
class Selph_Walker_Flat extends Walker_Nav_Menu {

	private string $link_class;

	public function __construct( string $link_class = '' ) {
		$this->link_class = $link_class;
	}

	public function start_lvl( &$output, $depth = 0, $args = null ) {}

	public function end_lvl( &$output, $depth = 0, $args = null ) {}

	public function start_el( &$output, $data_object, $depth = 0, $args = null, $current_object_id = 0 ) {
		$current = in_array( 'current-menu-item', (array) $data_object->classes, true );
		$output .= '<li><a class="' . esc_attr( $this->link_class ) . '" href="' . esc_url( (string) $data_object->url ) . '"' . ( $current ? ' aria-current="page"' : '' ) . '>' . esc_html( $data_object->title ) . '</a>';
	}

	public function end_el( &$output, $data_object, $depth = 0, $args = null ) {
		$output .= '</li>';
	}
}

/**
 * Menu shown until a Primary Menu is assigned. Anchors point at the
 * front-page sections, so a fresh install has a working navigation.
 */
function selph_primary_menu_fallback(): void {
	$groups = [
		'membership' => [ __( 'Membership', 'selph-theme' ), [
			[ __( 'Why join', 'selph-theme' ), '#why-join' ],
			[ __( 'Leadership program', 'selph-theme' ), '#leadership' ],
			[ __( 'Apply to join', 'selph-theme' ), '#join' ],
		] ],
		'events'     => [ __( 'Events', 'selph-theme' ), [
			[ __( 'Looking ahead', 'selph-theme' ), '#events' ],
			[ __( 'Featured event', 'selph-theme' ), '#festival' ],
		] ],
		'directory'  => [ __( 'Directory', 'selph-theme' ), [
			[ __( 'Search businesses', 'selph-theme' ), '#directory' ],
		] ],
		'community'  => [ __( 'Community', 'selph-theme' ), [
			[ __( 'Our communities', 'selph-theme' ), '#communities' ],
			[ __( 'Community guide', 'selph-theme' ), '#guide' ],
			[ __( 'News and spotlights', 'selph-theme' ), '#news' ],
			[ __( 'Our partners', 'selph-theme' ), '#sponsors' ],
		] ],
		'about'      => [ __( 'About', 'selph-theme' ), [
			[ __( 'Meet our president', 'selph-theme' ), '#president' ],
			[ __( 'Contact us', 'selph-theme' ), '#contact' ],
		] ],
	];

	echo '<ul class="' . esc_attr( Selph_Walker_Primary::ROOT_CLASS ) . '">';
	foreach ( $groups as $id => [ $title, $items ] ) {
		echo Selph_Walker_Primary::top_button( $title, $id ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Builder escapes its output.
		echo Selph_Walker_Primary::panel_open( $id ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		foreach ( $items as [ $label, $hash ] ) {
			echo Selph_Walker_Primary::sub_link( $label, selph_anchor( $hash ) ) . '</li>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		echo '</ul></li>';
	}
	echo '</ul>';
}
