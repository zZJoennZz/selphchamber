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
 * @return array<int, array{quote: string, name: string, business: string, photo_id: int}>
 */
function selph_get_testimonials(): array {
	$query = new WP_Query(
		[
			'post_type'      => 'selph_testimonial',
			'post_status'    => 'publish',
			'posts_per_page' => 12,
			'orderby'        => [ 'menu_order' => 'ASC', 'date' => 'DESC' ],
			'no_found_rows'  => true,
		]
	);

	$items = [];
	foreach ( $query->posts as $post ) {
		$quote = (string) get_post_meta( $post->ID, '_selph_quote', true );
		if ( '' === $quote ) {
			continue;
		}
		$items[] = [
			'quote'    => $quote,
			'name'     => get_the_title( $post ),
			'business' => (string) get_post_meta( $post->ID, '_selph_business', true ),
			'photo_id' => (int) get_post_thumbnail_id( $post ),
		];
	}
	wp_reset_postdata();

	return ( ! $items && ! get_posts( [ 'post_type' => 'selph_testimonial', 'post_status' => 'publish', 'numberposts' => 1, 'fields' => 'ids' ] ) && selph_demo_mode() ) ? selph_demo_testimonials() : $items;
}

/**
 * @return array<int, array{name: string, url: string, logo_id: int}>
 */
function selph_get_communities(): array {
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
 * Upcoming events, soonest first. Past events are skipped automatically.
 *
 * @return array<int, array{title: string, month: string, day: string, date_label: string, time_label: string, place: string, url: string, link_label: string}>
 */
function selph_get_events( int $limit = 4 ): array {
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
				[
					'key'     => '_selph_date',
					'value'   => wp_date( 'Y-m-d' ),
					'compare' => '>=',
					'type'    => 'DATE',
				],
			],
		]
	);

	$events = [];
	foreach ( $query->posts as $post ) {
		$date  = (string) get_post_meta( $post->ID, '_selph_date', true );
		$start = (string) get_post_meta( $post->ID, '_selph_start', true );
		$end   = (string) get_post_meta( $post->ID, '_selph_end', true );
		$label = (string) get_post_meta( $post->ID, '_selph_link_label', true );
		$base  = date_create_immutable( $date . ' 12:00', wp_timezone() );
		if ( ! $base ) {
			continue;
		}
		$begin = $start ? date_create_immutable( $date . ' ' . $start, wp_timezone() ) : null;
		$finish = $end ? date_create_immutable( $date . ' ' . $end, wp_timezone() ) : null;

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
			'date_label' => wp_date( 'l, F j', $base->getTimestamp() ),
			'time_label' => $time_label,
			'place'      => (string) get_post_meta( $post->ID, '_selph_place', true ),
			'url'        => (string) get_post_meta( $post->ID, '_selph_url', true ),
			'link_label' => '' !== $label ? $label : __( 'Details', 'selph-theme' ),
		];
	}
	wp_reset_postdata();

	return ( ! $events && ! get_posts( [ 'post_type' => 'selph_event', 'post_status' => 'publish', 'numberposts' => 1, 'fields' => 'ids' ] ) && selph_demo_mode() ) ? array_slice( selph_demo_events(), 0, $limit ) : $events;
}
