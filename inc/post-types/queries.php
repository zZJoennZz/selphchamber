<?php
/**
 * Query helpers. Templates call these and never touch WP_Query directly.
 *
 * Each helper returns a normalized array. If the client has not added any
 * entries, Demo mode returns sample content; otherwise the result is empty
 * and the template hides the section.
 *
 * @package Selph_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * @return array<int, array{title: string, text: string, kicker: string, url: string, icon: string, tone: string}>
 */
function selph_get_cards( string $group ): array {
	if ( ! post_type_exists( 'selph_card' ) || ! taxonomy_exists( 'selph_card_group' ) ) {
		return selph_demo_mode() ? selph_demo_cards( $group ) : [];
	}

	$query = new WP_Query(
		[
			'post_type'      => 'selph_card',
			'post_status'    => 'publish',
			'posts_per_page' => 24,
			'orderby'        => [ 'menu_order' => 'ASC', 'title' => 'ASC' ],
			'no_found_rows'  => true,
			'tax_query'      => [ // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
				[
					'taxonomy' => 'selph_card_group',
					'field'    => 'slug',
					'terms'    => $group,
				],
			],
		]
	);

	$cards = [];
	foreach ( $query->posts as $post ) {
		$icon = (string) get_post_meta( $post->ID, '_selph_icon', true );
		$tone = (string) get_post_meta( $post->ID, '_selph_tone', true );
		$cards[] = [
			'title'  => get_the_title( $post ),
			'text'   => (string) get_post_meta( $post->ID, '_selph_text', true ),
			'kicker' => (string) get_post_meta( $post->ID, '_selph_kicker', true ),
			'url'    => (string) get_post_meta( $post->ID, '_selph_url', true ),
			'icon'   => isset( selph_icons()[ $icon ] ) ? $icon : '',
			'tone'   => isset( selph_tones()[ $tone ] ) ? $tone : 'mint',
		];
	}
	wp_reset_postdata();

	if ( ! $cards && ! get_posts( [ 'post_type' => 'selph_card', 'post_status' => 'publish', 'numberposts' => 1, 'fields' => 'ids' ] ) && selph_demo_mode() ) {
		return selph_demo_cards( $group );
	}
	return $cards;
}

/**
 * @return array<int, array{content: string, name: string, person_title: string, url: string}>
 */
function selph_get_testimonials( int $limit = 6 ): array {
	$limit = max( 1, min( 12, $limit ) );
	$query = new WP_Query(
		[
			'post_type'      => 'selph_testimonial',
			'post_status'    => 'publish',
			'posts_per_page' => $limit,
			'orderby'        => [ 'menu_order' => 'ASC', 'date' => 'DESC' ],
			'no_found_rows'  => true,
		]
	);

	$items = [];
	foreach ( $query->posts as $post ) {
		$content = trim( (string) $post->post_content );
		if ( '' === $content ) {
			$content = trim( (string) get_post_meta( $post->ID, '_selph_quote', true ) );
		}
		if ( '' === $content ) {
			continue;
		}
		$items[] = [
			'content'      => $content,
			'name'         => get_the_title( $post ),
			'person_title' => (string) get_post_meta( $post->ID, '_selph_person_title', true ),
			'url'          => (string) get_post_meta( $post->ID, '_selph_url', true ),
		];
	}
	wp_reset_postdata();

	return ( ! $items && ! get_posts( [ 'post_type' => 'selph_testimonial', 'post_status' => 'publish', 'numberposts' => 1, 'fields' => 'ids' ] ) && selph_demo_mode() ) ? selph_demo_testimonials() : $items;
}

/**
 * @return array<int, array{name: string, url: string, logo_id: int}>
 */
function selph_get_communities(): array {
	if ( ! post_type_exists( 'selph_community' ) ) {
		return selph_demo_mode() ? selph_demo_communities() : [];
	}

	$query = new WP_Query(
		[
			'post_type'      => 'selph_community',
			'post_status'    => 'publish',
			'posts_per_page' => 24,
			'orderby'        => [ 'menu_order' => 'ASC', 'title' => 'ASC' ],
			'no_found_rows'  => true,
		]
	);

	$items = [];
	foreach ( $query->posts as $post ) {
		$items[] = [
			'name'    => get_the_title( $post ),
			'url'     => (string) get_post_meta( $post->ID, '_selph_url', true ),
			'logo_id' => (int) get_post_thumbnail_id( $post ),
		];
	}
	wp_reset_postdata();

	return ( ! $items && ! get_posts( [ 'post_type' => 'selph_community', 'post_status' => 'publish', 'numberposts' => 1, 'fields' => 'ids' ] ) && selph_demo_mode() ) ? selph_demo_communities() : $items;
}

/**
 * Format a clock time like "5:30 p.m.".
 */
function selph_format_time( int $timestamp ): string {
	return str_replace( [ 'am', 'pm' ], [ 'a.m.', 'p.m.' ], strtolower( wp_date( 'g:i a', $timestamp ) ) );
}

/**
 * Format an event's date or date range for display.
 * A matching start and end date is shown once.
 */
function selph_format_event_date_range( string $start_date, string $end_date = '' ): string {
	if ( ! preg_match( '/^\\d{4}-\\d{2}-\\d{2}$/', $start_date ) ) {
		return '';
	}

	$start = date_create_immutable( $start_date . ' 12:00', wp_timezone() );
	if ( ! $start ) {
		return '';
	}

	if ( '' !== $end_date && ! preg_match( '/^\\d{4}-\\d{2}-\\d{2}$/', $end_date ) ) {
		$end_date = $start_date;
	}
	$end = date_create_immutable( ( '' !== $end_date ? $end_date : $start_date ) . ' 12:00', wp_timezone() );
	if ( ! $end || $end < $start ) {
		$end = $start;
	}

	if ( $start->format( 'Y-m-d' ) === $end->format( 'Y-m-d' ) ) {
		return wp_date( 'l, F j', $start->getTimestamp() );
	}

	$format = $start->format( 'Y' ) === $end->format( 'Y' ) ? 'l, F j' : 'l, F j, Y';
	return wp_date( $format, $start->getTimestamp() ) . ' ' . __( 'to', 'selph-theme' ) . ' ' . wp_date( $format, $end->getTimestamp() );
}

/**
 * Upcoming events, soonest first. Multi-day events remain visible through
 * their end date. Older records without an end date are treated as single-day.
 *
 * @return array<int, array{title: string, month: string, day: string, date_label: string, time_label: string, place: string, url: string, link_label: string}>
 */
function selph_get_events( int $limit = 4 ): array {
	$today = wp_date( 'Y-m-d' );
	$query = new WP_Query(
		[
			'post_type'      => 'selph_event',
			'post_status'    => 'publish',
			'posts_per_page' => $limit,
			'meta_key'       => '_selph_date', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'orderby'        => 'meta_value',
			'meta_type'      => 'DATE',
			'order'          => 'ASC',
			'no_found_rows'  => true,
			'meta_query'     => [ // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
				'relation' => 'OR',
				[
					'key'     => '_selph_end_date',
					'value'   => $today,
					'compare' => '>=',
					'type'    => 'DATE',
				],
				[
					'relation' => 'AND',
					[
						'relation' => 'OR',
						[ 'key' => '_selph_end_date', 'compare' => 'NOT EXISTS' ],
						[ 'key' => '_selph_end_date', 'value' => '', 'compare' => '=' ],
					],
					[
						'key'     => '_selph_date',
						'value'   => $today,
						'compare' => '>=',
						'type'    => 'DATE',
					],
				],
			],
		]
	);

	$events = [];
	foreach ( $query->posts as $post ) {
		$date      = (string) get_post_meta( $post->ID, '_selph_date', true );
		$end_date  = (string) get_post_meta( $post->ID, '_selph_end_date', true );
		$start     = (string) get_post_meta( $post->ID, '_selph_start', true );
		$end       = (string) get_post_meta( $post->ID, '_selph_end', true );
		$label     = (string) get_post_meta( $post->ID, '_selph_link_label', true );
		$base      = date_create_immutable( $date . ' 12:00', wp_timezone() );

		if ( ! $base ) {
			continue;
		}

		$begin      = $start ? date_create_immutable( $date . ' ' . $start, wp_timezone() ) : null;
		$finish     = $end ? date_create_immutable( $date . ' ' . $end, wp_timezone() ) : null;
		$time_label = '';

		if ( $begin ) {
			$time_label = selph_format_time( $begin->getTimestamp() );
			if ( $finish ) {
				$time_label .= ' ' . __( 'to', 'selph-theme' ) . ' ' . selph_format_time( $finish->getTimestamp() );
			}
		}

		$events[] = [
			'title'      => get_the_title( $post ),
			'month'      => wp_date( 'M', $base->getTimestamp() ),
			'day'        => wp_date( 'd', $base->getTimestamp() ),
			'date_label' => selph_format_event_date_range( $date, $end_date ),
			'time_label' => $time_label,
			'place'      => (string) get_post_meta( $post->ID, '_selph_place', true ),
			'url'        => (string) get_post_meta( $post->ID, '_selph_url', true ),
			'link_label' => '' !== $label ? $label : __( 'Details', 'selph-theme' ),
		];
	}
	wp_reset_postdata();

	return ( ! $events && ! get_posts( [ 'post_type' => 'selph_event', 'post_status' => 'publish', 'numberposts' => 1, 'fields' => 'ids' ] ) && selph_demo_mode() ) ? array_slice( selph_demo_events(), 0, $limit ) : $events;
}
