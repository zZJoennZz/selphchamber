<?php
/**
 * Plugin-owned content types: cards, events, testimonials, communities.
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

	if ( ! post_type_exists( 'selph_card' ) ) {
		register_post_type(
			'selph_card',
			selph_cpt_args(
				[
					'name'          => __( 'Chamber Cards', 'selph-theme' ),
					'singular_name' => __( 'Chamber Card', 'selph-theme' ),
					'add_new_item'  => __( 'Add new card', 'selph-theme' ),
					'edit_item'     => __( 'Edit card', 'selph-theme' ),
					'menu_name'     => __( 'Chamber Cards', 'selph-theme' ),
					'all_items'     => __( 'All cards', 'selph-theme' ),
				],
				'dashicons-screenoptions',
				26,
				[ 'title', 'page-attributes' ]
			)
		);
	}

	if ( ! taxonomy_exists( 'selph_card_group' ) ) {
		register_taxonomy(
			'selph_card_group',
			'selph_card',
			[
				'labels'            => [
					'name'          => __( 'Card groups', 'selph-theme' ),
					'singular_name' => __( 'Card group', 'selph-theme' ),
				],
				'hierarchical'      => true,
				'public'            => false,
				'show_ui'           => true,
				'show_admin_column' => true,
				'show_in_rest'      => true,
				'rewrite'           => false,
				'meta_box_cb'       => 'post_categories_meta_box',
			]
		);
	}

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

	if ( ! post_type_exists( 'selph_community' ) ) {
		register_post_type(
			'selph_community',
			selph_cpt_args(
				[
					'name'          => __( 'Communities', 'selph-theme' ),
					'singular_name' => __( 'Community', 'selph-theme' ),
					'add_new_item'  => __( 'Add new community', 'selph-theme' ),
					'edit_item'     => __( 'Edit community', 'selph-theme' ),
					'menu_name'     => __( 'Communities', 'selph-theme' ),
				],
				'dashicons-location-alt',
				29,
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
		'selph_card',
		__( 'Card details', 'selph-theme' ),
		[
			[ 'key' => 'kicker', 'label' => __( 'Small label', 'selph-theme' ), 'type' => 'text', 'help' => __( 'Optional. A short word above the title, such as "Connect".', 'selph-theme' ) ],
			[ 'key' => 'text', 'label' => __( 'Short text', 'selph-theme' ), 'type' => 'textarea', 'help' => __( 'One or two sentences.', 'selph-theme' ) ],
			[ 'key' => 'url', 'label' => __( 'Link', 'selph-theme' ), 'type' => 'url', 'help' => __( 'Optional. Leave empty for a card that does not link.', 'selph-theme' ) ],
			[ 'key' => 'icon', 'label' => __( 'Icon', 'selph-theme' ), 'type' => 'select', 'choices' => [ '' => __( 'None', 'selph-theme' ) ] + selph_chamber_icon_choices() ],
			[ 'key' => 'tone', 'label' => __( 'Color', 'selph-theme' ), 'type' => 'select', 'choices' => wp_list_pluck( selph_chamber_tones(), 'label' ) ],
		]
	);

	new Selph_Chamber_Meta_Box(
		'selph_event',
		__( 'Event details', 'selph-theme' ),
		[
			[ 'key' => 'date', 'label' => __( 'Event date', 'selph-theme' ), 'type' => 'date', 'required' => true, 'help' => __( 'Required. Events are listed in date order and disappear from the upcoming list after the event date.', 'selph-theme' ) ],
			[ 'key' => 'start', 'label' => __( 'Start time', 'selph-theme' ), 'type' => 'time', 'help' => __( 'Optional. Uses the website timezone.', 'selph-theme' ) ],
			[ 'key' => 'end', 'label' => __( 'End time', 'selph-theme' ), 'type' => 'time', 'help' => __( 'Optional. Leave blank if there is no fixed end time.', 'selph-theme' ) ],
			[ 'key' => 'place', 'label' => __( 'Venue / location', 'selph-theme' ), 'type' => 'text', 'help' => __( 'Example: Chamber Conference Room or 123 Main Street.', 'selph-theme' ) ],
			[ 'key' => 'url', 'label' => __( 'Registration or details URL', 'selph-theme' ), 'type' => 'url', 'help' => __( 'Optional. Use the registration page or event details page.', 'selph-theme' ) ],
			[ 'key' => 'link_label', 'label' => __( 'Link label', 'selph-theme' ), 'type' => 'text', 'help' => __( 'For example "Register" or "Get tickets". Defaults to "Details".', 'selph-theme' ) ],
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

	new Selph_Chamber_Meta_Box(
		'selph_community',
		__( 'Community details', 'selph-theme' ),
		[
			[ 'key' => 'url', 'label' => __( 'Website', 'selph-theme' ), 'type' => 'url', 'help' => __( 'Use the featured image for a logo or seal.', 'selph-theme' ) ],
		]
	);
}

/* ------------------------------------------------------------------
 * Card groups: created once, so every card has an obvious home.
 * ------------------------------------------------------------------ */
function selph_card_groups(): array {
	return [
		'quick-link' => __( 'Quick links (tiles under the hero)', 'selph-theme' ),
		'benefit'    => __( 'Why join (three benefit cards)', 'selph-theme' ),
		'reason'     => __( 'Reasons members stay (numbered list)', 'selph-theme' ),
		'econ'       => __( 'Economic development cards', 'selph-theme' ),
		'pillar'     => __( 'Join band pillars', 'selph-theme' ),
	];
}

add_action( 'after_switch_theme', 'selph_seed_card_groups' );
add_action( 'admin_init', static function (): void {
	if ( ! get_option( 'selph_card_groups_seeded_v1' ) ) {
		selph_seed_card_groups();
		update_option( 'selph_card_groups_seeded_v1', 1, false );
	}
} );

function selph_seed_card_groups(): void {
	if ( ! taxonomy_exists( 'selph_card_group' ) ) {
		return;
	}
	foreach ( selph_card_groups() as $slug => $name ) {
		if ( ! term_exists( $slug, 'selph_card_group' ) ) {
			wp_insert_term( $name, 'selph_card_group', [ 'slug' => $slug ] );
		}
	}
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
		$date = (string) get_post_meta( $post_id, '_selph_date', true );
		echo $date ? esc_html( wp_date( get_option( 'date_format' ), strtotime( $date . ' 12:00' ) ) ) : '&mdash;';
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


/** Register REST-visible metadata with explicit sanitization and authorization. */
add_action( 'init', 'selph_chamber_register_meta', 30 );
function selph_chamber_register_meta(): void {
	$fields = [
		'selph_card' => [ 'kicker' => 'string', 'text' => 'string', 'url' => 'url', 'icon' => 'string', 'tone' => 'string' ],
		'selph_event' => [ 'date' => 'date', 'start' => 'time', 'end' => 'time', 'place' => 'string', 'url' => 'url', 'link_label' => 'string' ],
		'selph_testimonial' => [ 'quote' => 'string', 'business' => 'string' ],
		'selph_community' => [ 'url' => 'url' ],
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
