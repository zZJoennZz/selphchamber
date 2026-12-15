<?php
/**
 * Theme-managed content types: events and testimonials.
 *
 * Sponsors, spotlights and the site alert live in the helper plugin and are
 * intentionally NOT registered here.
 *
 * Content stays in the database if the theme is switched, but these menus
 * disappear until a theme (or plugin) registers the types again.
 *
 * @package Selph_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Shared registration arguments. These types have no public pages.
 *
 * @param array<string, mixed> $labels Labels.
 * @param string[]             $supports Supports.
 * @return array<string, mixed>
 */
function selph_cpt_args( array $labels, string $icon, int $position, array $supports ): array {
	return [
		'labels'              => $labels,
		'public'              => false,
		'show_ui'             => true,
		'show_in_menu'        => true,
		'show_in_rest'        => true,
		'exclude_from_search' => true,
		'publicly_queryable'  => false,
		'has_archive'         => false,
		'rewrite'             => false,
		'menu_icon'           => $icon,
		'menu_position'       => $position,
		'supports'            => $supports,
	];
}

add_action( 'init', 'selph_register_content_types' );
function selph_register_content_types(): void {

	if ( ! post_type_exists( 'selph_event' ) ) {
		register_post_type(
			'selph_event',
			selph_cpt_args(
				[
					'name'          => __( 'Events', 'selph-theme' ),
					'singular_name' => __( 'Event', 'selph-theme' ),
					'add_new_item'  => __( 'Add new event', 'selph-theme' ),
					'edit_item'     => __( 'Edit event', 'selph-theme' ),
					'menu_name'     => __( 'Events', 'selph-theme' ),
				],
				'dashicons-calendar-alt',
				27,
				[ 'title' ]
			)
		);
	}

	if ( ! post_type_exists( 'selph_testimonial' ) ) {
		register_post_type(
			'selph_testimonial',
			selph_cpt_args(
				[
					'name'          => __( 'Testimonials', 'selph-theme' ),
					'singular_name' => __( 'Testimonial', 'selph-theme' ),
					'add_new_item'  => __( 'Add new testimonial', 'selph-theme' ),
					'edit_item'     => __( 'Edit testimonial', 'selph-theme' ),
					'menu_name'     => __( 'Testimonials', 'selph-theme' ),
				],
				'dashicons-format-quote',
				28,
				[ 'title', 'thumbnail', 'page-attributes' ]
			)
		);
	}

}

/* ------------------------------------------------------------------
 * Meta boxes
 * ------------------------------------------------------------------ */
add_action( 'init', 'selph_register_meta_boxes', 20 );
function selph_register_meta_boxes(): void {
	if ( ! is_admin() || ! class_exists( 'Selph_Chamber_Meta_Box' ) ) {
		return;
	}

	new Selph_Chamber_Meta_Box(
		'selph_event',
		__( 'Event details', 'selph-theme' ),
		[
			[ 'key' => 'date', 'label' => __( 'Start date', 'selph-theme' ), 'type' => 'date', 'required' => true, 'help' => __( 'Required. Use the same date for a single-day event.', 'selph-theme' ) ],
			[ 'key' => 'end_date', 'label' => __( 'End date', 'selph-theme' ), 'type' => 'date', 'required' => true, 'help' => __( 'Required. Use the same date as the start date for a single-day event. The end date cannot be earlier than the start date.', 'selph-theme' ) ],
			[ 'key' => 'start', 'label' => __( 'Start time', 'selph-theme' ), 'type' => 'time', 'help' => __( 'Optional. Uses the website timezone.', 'selph-theme' ) ],
			[ 'key' => 'end', 'label' => __( 'End time', 'selph-theme' ), 'type' => 'time', 'help' => __( 'Optional. Leave blank if there is no fixed end time.', 'selph-theme' ) ],
			[ 'key' => 'place', 'label' => __( 'Venue / location', 'selph-theme' ), 'type' => 'text', 'help' => __( 'Optional. Example: Chamber Conference Room or 123 Main Street.', 'selph-theme' ) ],
			[ 'key' => 'url', 'label' => __( 'Link URL', 'selph-theme' ), 'type' => 'url', 'help' => __( 'Optional. Enter the registration page or event details URL.', 'selph-theme' ) ],
			[ 'key' => 'link_label', 'label' => __( 'Link text', 'selph-theme' ), 'type' => 'text', 'help' => __( 'For example "Register", "Get tickets", or "Details".', 'selph-theme' ) ],
		]
	);

	new Selph_Chamber_Meta_Box(
		'selph_testimonial',
		__( 'Testimonial details', 'selph-theme' ),
		[
			[ 'key' => 'quote', 'label' => __( 'Quote', 'selph-theme' ), 'type' => 'textarea', 'help' => __( 'Keep it under about 40 words. Use the featured image for an optional photo. The post title is the person\'s name.', 'selph-theme' ) ],
			[ 'key' => 'business', 'label' => __( 'Business', 'selph-theme' ), 'type' => 'text' ],
		]
	);

}

/* ------------------------------------------------------------------
 * Admin list columns
 * ------------------------------------------------------------------ */
add_filter( 'manage_selph_event_posts_columns', static function ( array $cols ): array {
	return [
		'cb'          => $cols['cb'] ?? '',
		'title'       => __( 'Event', 'selph-theme' ),
		'selph_date'  => __( 'Date', 'selph-theme' ),
		'selph_place' => __( 'Place', 'selph-theme' ),
	];
} );
add_action( 'manage_selph_event_posts_custom_column', static function ( string $col, int $post_id ): void {
	if ( 'selph_date' === $col ) {
		$date     = (string) get_post_meta( $post_id, '_selph_date', true );
		$end_date = (string) get_post_meta( $post_id, '_selph_end_date', true );
		$label    = selph_format_event_date_range( $date, $end_date );
		echo '' !== $label ? esc_html( $label ) : '&mdash;';
	}
	if ( 'selph_place' === $col ) {
		$place = (string) get_post_meta( $post_id, '_selph_place', true );
		echo $place ? esc_html( $place ) : '&mdash;';
	}
}, 10, 2 );

add_filter( 'manage_edit-selph_event_sortable_columns', static function ( array $columns ): array {
	$columns['selph_date'] = 'selph_date';
	return $columns;
} );
add_action( 'pre_get_posts', static function ( WP_Query $query ): void {
	if ( ! is_admin() || ! $query->is_main_query() || 'selph_event' !== $query->get( 'post_type' ) || 'selph_date' !== $query->get( 'orderby' ) ) {
		return;
	}
	$query->set( 'meta_key', '_selph_date' );
	$query->set( 'orderby', 'meta_value' );
	$query->set( 'meta_type', 'DATE' );
} );

add_filter( 'enter_title_here', static function ( string $title, WP_Post $post ): string {
	return 'selph_event' === $post->post_type ? __( 'Enter event name', 'selph-theme' ) : $title;
}, 10, 2 );

add_filter( 'manage_selph_testimonial_posts_columns', static function ( array $cols ): array {
	return [
		'cb'            => $cols['cb'] ?? '',
		'title'         => __( 'Name', 'selph-theme' ),
		'selph_company' => __( 'Business', 'selph-theme' ),
	];
} );
add_action( 'manage_selph_testimonial_posts_custom_column', static function ( string $col, int $post_id ): void {
	if ( 'selph_company' === $col ) {
		$business = (string) get_post_meta( $post_id, '_selph_business', true );
		echo $business ? esc_html( $business ) : '&mdash;';
	}
}, 10, 2 );


add_action( 'save_post_selph_event', 'selph_normalize_event_date_range', 20, 2 );
function selph_normalize_event_date_range( int $post_id, WP_Post $post ): void {
	if ( 'selph_event' !== $post->post_type || wp_is_post_revision( $post_id ) || ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) ) {
		return;
	}

	$start_date = (string) get_post_meta( $post_id, '_selph_date', true );
	$end_date   = (string) get_post_meta( $post_id, '_selph_end_date', true );

	if ( preg_match( '/^\\d{4}-\\d{2}-\\d{2}$/', $start_date ) && preg_match( '/^\\d{4}-\\d{2}-\\d{2}$/', $end_date ) && $end_date < $start_date ) {
		update_post_meta( $post_id, '_selph_end_date', $start_date );
	}
}

/** Register REST-visible metadata with explicit sanitization and authorization. */
add_action( 'init', 'selph_chamber_register_meta', 30 );
function selph_chamber_register_meta(): void {
	$fields = [
		'selph_event' => [ 'date' => 'date', 'end_date' => 'date', 'start' => 'time', 'end' => 'time', 'place' => 'string', 'url' => 'url', 'link_label' => 'string' ],
		'selph_testimonial' => [ 'quote' => 'string', 'business' => 'string' ],
	];
	foreach ( $fields as $post_type => $meta_fields ) {
		foreach ( $meta_fields as $key => $type ) {
			register_post_meta( $post_type, '_selph_' . $key, [
				'type' => 'string',
				'single' => true,
				'show_in_rest' => true,
				'sanitize_callback' => static function ( $value ) use ( $type ) {
					$value = is_scalar( $value ) ? (string) $value : '';
					if ( 'url' === $type ) { return esc_url_raw( $value ); }
					if ( 'date' === $type ) {
						$date = DateTimeImmutable::createFromFormat( '!Y-m-d', $value );
						return $date && $date->format( 'Y-m-d' ) === $value ? $value : '';
					}
					if ( 'time' === $type ) {
						$time = DateTimeImmutable::createFromFormat( '!H:i', $value );
						return $time && $time->format( 'H:i' ) === $value ? $value : '';
					}
					return 'quote' === $type ? sanitize_textarea_field( $value ) : sanitize_text_field( $value );
				},
				'auth_callback' => static function () { return current_user_can( 'edit_posts' ); },
			] );
		}
	}
}
