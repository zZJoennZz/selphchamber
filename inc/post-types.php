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
				[ 'title', 'editor', 'thumbnail', 'page-attributes' ]
			)
		);
	}

}

/* ------------------------------------------------------------------
 * Meta boxes
 * ------------------------------------------------------------------ */
add_action( 'add_meta_boxes', 'selph_register_meta_boxes', 10, 2 );
function selph_register_meta_boxes( string $post_type, WP_Post $post ): void {
	if ( ! is_admin() || ! in_array( $post_type, [ 'selph_event', 'selph_testimonial' ], true ) ) {
		return;
	}

	if ( class_exists( 'Selph_Chamber_Meta_Box' ) ) {
		new Selph_Chamber_Meta_Box(
			'selph_event',
			__( 'Event details', 'selph-theme' ),
			[
				[ 'key' => 'date', 'label' => __( 'Start date', 'selph-theme' ), 'type' => 'date', 'required' => true ],
				[ 'key' => 'end_date', 'label' => __( 'End date', 'selph-theme' ), 'type' => 'date', 'required' => true, 'help' => __( 'Use the same date as the start date for a single-day event.', 'selph-theme' ) ],
				[ 'key' => 'url', 'label' => __( 'Link URL', 'selph-theme' ), 'type' => 'url' ],
				[ 'key' => 'link_label', 'label' => __( 'Link text', 'selph-theme' ), 'type' => 'text' ],
			]
		);

		new Selph_Chamber_Meta_Box(
			'selph_testimonial',
			__( 'Testimonial details', 'selph-theme' ),
			[
				[ 'key' => 'person_title', 'label' => __( 'Person title', 'selph-theme' ), 'type' => 'text' ],
				[ 'key' => 'url', 'label' => __( 'Link URL (optional)', 'selph-theme' ), 'type' => 'url' ],
			]
		);
		return;
	}

	// Keep the Events editor usable when the optional helper plugin is inactive.
	add_meta_box(
		'selph-event-details',
		__( 'Event details', 'selph-theme' ),
		'selph_render_event_details_meta_box',
		'selph_event',
		'normal',
		'high'
	);
	add_meta_box(
		'selph-testimonial-details',
		__( 'Testimonial details', 'selph-theme' ),
		'selph_render_testimonial_details_meta_box',
		'selph_testimonial',
		'normal',
		'high'
	);
}

/**
 * Render event fields when the helper plugin's meta-box class is unavailable.
 */
function selph_render_event_details_meta_box( WP_Post $post ): void {
	wp_nonce_field( 'selph_save_event_details', 'selph_event_details_nonce' );
	$fields = [
		'date'       => [ __( 'Start date', 'selph-theme' ), 'date' ],
		'end_date'   => [ __( 'End date', 'selph-theme' ), 'date' ],
		'url'        => [ __( 'Link URL', 'selph-theme' ), 'url' ],
		'link_label' => [ __( 'Link text', 'selph-theme' ), 'text' ],
	];
	echo '<div class="selph-event-fields">';
	foreach ( $fields as $key => $field ) {
		$value = (string) get_post_meta( $post->ID, '_selph_' . $key, true );
		printf(
			'<p><label for="selph-event-%1$s"><strong>%2$s</strong></label><br><input class="widefat" id="selph-event-%1$s" name="selph_event[%1$s]" type="%3$s" value="%4$s"%5$s></p>',
			esc_attr( $key ),
			esc_html( $field[0] ),
			esc_attr( $field[1] ),
			esc_attr( $value ),
			'date' === $field[1] && 'date' === $key ? ' required' : ''
		);
		if ( 'end_date' === $key ) {
			echo '<p class="description">' . esc_html__( 'For a single-day event, use the same date for both fields. For a multi-day event, enter its final date.', 'selph-theme' ) . '</p>';
		}
	}
	echo '</div>';
}

/**
 * Render testimonial fields when the helper plugin's meta-box class is unavailable.
 */
function selph_render_testimonial_details_meta_box( WP_Post $post ): void {
	wp_nonce_field( 'selph_save_testimonial_details', 'selph_testimonial_details_nonce' );
	$title = (string) get_post_meta( $post->ID, '_selph_person_title', true );
	$url   = (string) get_post_meta( $post->ID, '_selph_url', true );
	?>
	<p>
		<label for="selph-testimonial-person-title"><strong><?php esc_html_e( 'Person title', 'selph-theme' ); ?></strong></label>
		<input class="widefat" id="selph-testimonial-person-title" name="selph_testimonial[person_title]" type="text" value="<?php echo esc_attr( $title ); ?>">
	</p>
	<p>
		<label for="selph-testimonial-url"><strong><?php esc_html_e( 'Link URL (optional)', 'selph-theme' ); ?></strong></label>
		<input class="widefat" id="selph-testimonial-url" name="selph_testimonial[url]" type="url" value="<?php echo esc_attr( $url ); ?>">
	</p>
	<?php
}

/**
 * Save testimonial fields rendered by the theme fallback meta box.
 */
add_action( 'save_post_selph_testimonial', 'selph_save_testimonial_details_meta_box', 10, 2 );
function selph_save_testimonial_details_meta_box( int $post_id, WP_Post $post ): void {
	if (
		! isset( $_POST['selph_testimonial_details_nonce'] )
		|| ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['selph_testimonial_details_nonce'] ) ), 'selph_save_testimonial_details' )
		|| ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE )
		|| wp_is_post_revision( $post_id )
		|| ! current_user_can( 'edit_post', $post_id )
		|| ! isset( $_POST['selph_testimonial'] )
		|| ! is_array( $_POST['selph_testimonial'] )
	) {
		return;
	}

	$input = wp_unslash( $_POST['selph_testimonial'] );
	update_post_meta( $post_id, '_selph_person_title', isset( $input['person_title'] ) ? sanitize_text_field( $input['person_title'] ) : '' );
	update_post_meta( $post_id, '_selph_url', isset( $input['url'] ) ? esc_url_raw( $input['url'] ) : '' );
}

/**
 * Save event fields rendered by the theme fallback meta box.
 */
add_action( 'save_post_selph_event', 'selph_save_event_details_meta_box', 10, 2 );
function selph_save_event_details_meta_box( int $post_id, WP_Post $post ): void {
	if (
		! isset( $_POST['selph_event_details_nonce'] )
		|| ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['selph_event_details_nonce'] ) ), 'selph_save_event_details' )
		|| ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE )
		|| wp_is_post_revision( $post_id )
		|| ! current_user_can( 'edit_post', $post_id )
		|| ! isset( $_POST['selph_event'] )
		|| ! is_array( $_POST['selph_event'] )
	) {
		return;
	}

	$input = wp_unslash( $_POST['selph_event'] );
	$date  = isset( $input['date'] ) ? sanitize_text_field( $input['date'] ) : '';
	$end   = isset( $input['end_date'] ) ? sanitize_text_field( $input['end_date'] ) : '';

	$valid_date = static function ( string $value ): bool {
		$date_object = DateTimeImmutable::createFromFormat( '!Y-m-d', $value );
		return $date_object && $date_object->format( 'Y-m-d' ) === $value;
	};

	if ( ! $valid_date( $date ) ) {
		$date = '';
	}
	if ( ! $valid_date( $end ) || ( '' !== $date && $end < $date ) ) {
		$end = $date;
	}

	update_post_meta( $post_id, '_selph_date', $date );
	update_post_meta( $post_id, '_selph_end_date', $end );
	update_post_meta( $post_id, '_selph_url', isset( $input['url'] ) ? esc_url_raw( $input['url'] ) : '' );
	update_post_meta( $post_id, '_selph_link_label', isset( $input['link_label'] ) ? sanitize_text_field( $input['link_label'] ) : '' );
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
	if ( 'selph_event' === $post->post_type ) { return __( 'Enter event name', 'selph-theme' ); }
	if ( 'selph_testimonial' === $post->post_type ) { return __( 'Enter person name', 'selph-theme' ); }
	return $title;
}, 10, 2 );

add_filter( 'manage_selph_testimonial_posts_columns', static function ( array $cols ): array {
	return [
		'cb'                 => $cols['cb'] ?? '',
		'title'              => __( 'Person', 'selph-theme' ),
		'selph_person_title' => __( 'Title', 'selph-theme' ),
	];
} );
add_action( 'manage_selph_testimonial_posts_custom_column', static function ( string $col, int $post_id ): void {
	if ( 'selph_person_title' === $col ) {
		$title = (string) get_post_meta( $post_id, '_selph_person_title', true );
		echo $title ? esc_html( $title ) : '&mdash;';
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
		'selph_testimonial' => [ 'quote' => 'string', 'business' => 'string', 'person_title' => 'string', 'url' => 'url' ],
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
