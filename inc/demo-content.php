<?php
/**
 * Sample content shown only while Demo mode is on and the client has not
 * added their own entries. All names are invented.
 *
 * @package Selph_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * @return array<int, array{title: string, text: string, kicker: string, url: string, icon: string, tone: string}>
 */
function selph_demo_cards( string $group ): array {
	$card = static fn( string $title, string $text, string $icon = '', string $tone = 'mint', string $url = '', string $kicker = '' ): array => [
		'title'  => $title,
		'text'   => $text,
		'kicker' => $kicker,
		'url'    => $url,
		'icon'   => $icon,
		'tone'   => $tone,
	];

	switch ( $group ) {
		case 'quick-link':
			return [
				$card( __( 'Network', 'selph-theme' ), __( 'Mixers, luncheons, and after hours', 'selph-theme' ), 'network', 'mint', '#events' ),
				$card( __( 'Promote', 'selph-theme' ), __( 'Spotlights, sponsorships, and ribbon cuttings', 'selph-theme' ), 'promote', 'teal', '#news' ),
				$card( __( 'Grow', 'selph-theme' ), __( 'Leadership and training for owners', 'selph-theme' ), 'grow', 'lime', '#leadership' ),
				$card( __( 'Find a business', 'selph-theme' ), __( 'Search the member directory', 'selph-theme' ), 'search', 'mint', '#directory' ),
				$card( __( 'Event calendar', 'selph-theme' ), __( 'See what is happening this month', 'selph-theme' ), 'calendar', 'teal', '#events' ),
				$card( __( 'Community guide', 'selph-theme' ), __( 'Our towns, economy, and members', 'selph-theme' ), 'book', 'lime', '#guide' ),
				$card( __( 'Economic development', 'selph-theme' ), __( 'Regional insight and resources', 'selph-theme' ), 'building', 'mint', '#economic-development' ),
				$card( __( 'Relocate here', 'selph-theme' ), __( 'Explore the area and plan your move', 'selph-theme' ), 'home', 'teal', '#economic-development' ),
			];
		case 'benefit':
			return [
				$card( __( 'Be found by neighbors', 'selph-theme' ), __( 'Your business listing appears in a searchable directory that customers use to find local help.', 'selph-theme' ), 'pin', 'lime' ),
				$card( __( 'Meet people who buy local', 'selph-theme' ), __( 'Monthly mixers, ribbon cuttings, and a yearly gala put you in the room with other owners.', 'selph-theme' ), 'people', 'teal' ),
				$card( __( 'Get seen all year', 'selph-theme' ), __( 'Sponsor placements rotate fairly across the site, so every tier gets real exposure.', 'selph-theme' ), 'star', 'mint' ),
			];
		case 'reason':
			return [
				$card( __( 'Connections', 'selph-theme' ), __( 'The owners you meet here become customers, partners, and friends.', 'selph-theme' ) ),
				$card( __( 'Credibility', 'selph-theme' ), __( 'Our name on your door tells shoppers that you are invested here.', 'selph-theme' ) ),
				$card( __( 'Resources', 'selph-theme' ), __( 'Get answers from peers who have faced the same problems you have.', 'selph-theme' ) ),
				$card( __( 'A voice', 'selph-theme' ), __( 'We follow local and state issues and speak up for business at city hall.', 'selph-theme' ) ),
				$card( __( 'Visibility', 'selph-theme' ), __( 'Ribbon cuttings, sponsorships, and events put your name in front of the public.', 'selph-theme' ) ),
				$card( __( 'Giving back', 'selph-theme' ), __( 'Scholarships and service projects strengthen the town your business depends on.', 'selph-theme' ) ),
				$card( __( 'Business intelligence', 'selph-theme' ), __( 'Stay informed about local issues, regional opportunities, and changes that may affect your business.', 'selph-theme' ) ),
			];
		case 'econ':
			return [
				$card( __( 'Community profiles', 'selph-theme' ), __( 'Get to know the towns we serve.', 'selph-theme' ) ),
				$card( __( 'Business connections', 'selph-theme' ), __( 'Meet local owners and service providers.', 'selph-theme' ) ),
				$card( __( 'Regional resources', 'selph-theme' ), __( 'Find useful local and economic information.', 'selph-theme' ) ),
				$card( __( 'Chamber support', 'selph-theme' ), __( 'Connect with a team member for next steps.', 'selph-theme' ) ),
			];
		case 'pillar':
			return [
				$card( __( 'Build your network', 'selph-theme' ), __( 'Member directory, introductions, and networking opportunities.', 'selph-theme' ), '', 'mint', '', __( 'Connect', 'selph-theme' ) ),
				$card( __( 'Increase visibility', 'selph-theme' ), __( 'Member spotlights, business listings, and event exposure.', 'selph-theme' ), '', 'mint', '', __( 'Promote', 'selph-theme' ) ),
				$card( __( 'Develop your skills', 'selph-theme' ), __( 'Leadership programs, training, and peer learning.', 'selph-theme' ), '', 'mint', '', __( 'Lead', 'selph-theme' ) ),
				$card( __( 'Have a stronger voice', 'selph-theme' ), __( 'Connect with community leaders and local business initiatives.', 'selph-theme' ), '', 'mint', '', __( 'Advocate', 'selph-theme' ) ),
			];
	}
	return [];
}

/**
 * @return array<int, array{content: string, name: string, person_title: string, url: string}>
 */
function selph_demo_testimonials(): array {
	return [
		[ 'content' => __( 'We found our first three wholesale customers at one morning mixer. The staff remembers your name and your business.', 'selph-theme' ), 'name' => 'Maria Delgado', 'person_title' => 'Owner, Delgado Family Bakery', 'url' => '' ],
		[ 'content' => __( 'The ribbon cutting brought in more people in one afternoon than a month of ads. I would join again tomorrow.', 'selph-theme' ), 'name' => 'Daniel Ortiz', 'person_title' => 'Community Bank Manager', 'url' => '' ],
		[ 'content' => __( 'The leadership program changed how I think about my town and my team. Every owner should take the class.', 'selph-theme' ), 'name' => 'Priya Nair', 'person_title' => 'Director, Sunrise Medical Clinic', 'url' => '' ],
	];
}

/**
 * @return array<int, array{name: string, url: string, logo_id: int}>
 */
function selph_demo_communities(): array {
	$items = [];
	foreach ( [ 'Cedar Hollow', 'Larkspur', 'Oak Ridge', 'Prairie Creek', 'Sage Meadow', 'Willow Lane' ] as $name ) {
		$items[] = [ 'name' => $name, 'url' => '#economic-development', 'logo_id' => 0 ];
	}
	return $items;
}

/**
 * Demo events use dates relative to today, so they never look stale.
 *
 * @return array<int, array{title: string, month: string, day: string, date_label: string, time_label: string, place: string, url: string, link_label: string}>
 */
function selph_demo_events(): array {
	$rows = [
		[ 7, '17:30', __( 'Business after hours', 'selph-theme' ), __( 'Details', 'selph-theme' ) ],
		[ 14, '10:00', __( 'Ribbon cutting at Cedar and Sage Cafe', 'selph-theme' ), __( 'Details', 'selph-theme' ) ],
		[ 28, '07:30', __( 'State of the community breakfast', 'selph-theme' ), __( 'Register', 'selph-theme' ) ],
		[ 45, '18:30', __( 'Annual awards gala', 'selph-theme' ), __( 'Get tickets', 'selph-theme' ) ],
	];

	$events = [];
	foreach ( $rows as [ $days, $time, $title, $label ] ) {
		$stamp = time() + ( $days * DAY_IN_SECONDS );
		$date  = wp_date( 'Y-m-d', $stamp );
		$when  = date_create_immutable( $date . ' ' . $time, wp_timezone() );
		if ( ! $when ) {
			continue;
		}
		$events[] = [
			'title'      => $title,
			'month'      => wp_date( 'M', $when->getTimestamp() ),
			'day'        => wp_date( 'd', $when->getTimestamp() ),
			'date_label' => wp_date( 'l, F j', $when->getTimestamp() ),
			'time_label' => selph_format_time( $when->getTimestamp() ),
			'place'      => '',
			'url'        => '#events',
			'link_label' => $label,
		];
	}
	return $events;
}
