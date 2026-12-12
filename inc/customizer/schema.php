<?php
/**
 * Single source of truth for every client-editable field.
 *
 * The Customizer registers controls from this list, and selph_mod() reads
 * defaults from it. Adding a field here is all it takes to add a setting.
 *
 * Field keys: key, type (text|textarea|url|email|checkbox|image|select|embed),
 * label, default, demo (true = default only applies in Demo mode),
 * desc, max (max length), choices (select).
 *
 * @package Selph_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * @return array<string, array{title: string, desc?: string, fields: array<int, array<string, mixed>>}>
 */
function selph_schema(): array {
	static $schema = null;
	if ( null !== $schema ) {
		return $schema;
	}

	$f = static function ( string $key, string $type, string $label, $default = '', bool $demo = false, array $extra = [] ): array {
		return array_merge(
			[
				'key'     => $key,
				'type'    => $type,
				'label'   => $label,
				'default' => $default,
				'demo'    => $demo,
			],
			$extra
		);
	};
	$show = static fn( string $key, string $label ): array => $f( $key, 'checkbox', $label, true );

	$schema = [

		'site'        => [
			'title'  => __( 'Site Settings', 'selph-theme' ),
			'desc'   => __( 'Contact details and social links used in the header, footer, and buttons. Leave a field empty to hide it.', 'selph-theme' ),
			'fields' => [
				$f( 'demo_mode', 'checkbox', __( 'Demo mode', 'selph-theme' ), true, false, [ 'desc' => __( 'On: sample numbers, names, and contact details fill any empty field. Turn this OFF before launch so only real content appears.', 'selph-theme' ) ] ),
				$f( 'concept_banner_text', 'text', __( 'Concept banner text', 'selph-theme' ), __( 'Concept site created by Selph Marketing. Not a client project.', 'selph-theme' ), true, [ 'desc' => __( 'Shown above the header. Empty hides the banner.', 'selph-theme' ) ] ),
				$f( 'contact_phone', 'text', __( 'Phone number', 'selph-theme' ), '(555) 555-0100', true, [ 'desc' => __( 'Used in the top bar and footer. Leave empty to hide it.', 'selph-theme' ) ] ),
				$f( 'contact_email', 'email', __( 'Public email', 'selph-theme' ), 'info@example.com', true ),
				$f( 'contact_address', 'textarea', __( 'Address', 'selph-theme' ), "100 Main Street\nAnytown, Texas 75000", true, [ 'desc' => __( 'One line per row.', 'selph-theme' ) ] ),
				$f( 'contact_hours', 'textarea', __( 'Office hours', 'selph-theme' ), "Monday to Friday\n8:30 a.m. to 5:00 p.m.", true ),
				$f( 'social_facebook', 'url', __( 'Facebook URL', 'selph-theme' ) ),
				$f( 'social_linkedin', 'url', __( 'LinkedIn URL', 'selph-theme' ) ),
				$f( 'social_instagram', 'url', __( 'Instagram URL', 'selph-theme' ) ),
				$f( 'social_youtube', 'url', __( 'YouTube URL', 'selph-theme' ) ),
			],
		],

		'links'       => [
			'title'  => __( 'Key Links', 'selph-theme' ),
			'desc'   => __( 'Where the main buttons go. Many chambers send these to their membership software. Empty links fall back to the matching section on this page.', 'selph-theme' ),
			'fields' => [
				$f( 'join_url', 'url', __( 'Join / membership application', 'selph-theme' ) ),
				$f( 'login_url', 'url', __( 'Member login', 'selph-theme' ) ),
				$f( 'calendar_url', 'url', __( 'Full event calendar', 'selph-theme' ) ),
				$f( 'directory_url', 'url', __( 'Member directory', 'selph-theme' ), '', false, [ 'desc' => __( 'The directory search form sends visitors here.', 'selph-theme' ) ] ),
				$f( 'jobs_url', 'url', __( 'Job board', 'selph-theme' ) ),
				$f( 'deals_url', 'url', __( 'Hot deals', 'selph-theme' ) ),
			],
		],

		'quick'       => [
			'title'  => __( 'Quick Links', 'selph-theme' ),
			'desc'   => __( 'The tiles under the hero. Edit the tiles themselves under Quick Links in the admin menu.', 'selph-theme' ),
			'fields' => [
				$show( 'show_quick', __( 'Show this section', 'selph-theme' ) ),
				$f( 'quick_title', 'text', __( 'Heading', 'selph-theme' ), __( 'Find what you need', 'selph-theme' ), false, [ 'max' => 60 ] ),
				$f( 'quick_intro', 'text', __( 'Intro line', 'selph-theme' ), __( 'Quick paths to networking, promotion, growth, and community resources.', 'selph-theme' ), false, [ 'max' => 140 ] ),
			],
		],

		'stats'       => [
			'title'  => __( 'Numbers Strip', 'selph-theme' ),
			'desc'   => __( 'Use only figures you can stand behind. A pair with an empty number is hidden, and the strip disappears if all four are empty.', 'selph-theme' ),
			'fields' => [
				$show( 'show_stats', __( 'Show this section', 'selph-theme' ) ),
				$f( 'stat_1_value', 'text', __( 'Number 1', 'selph-theme' ), '430+', true, [ 'max' => 12 ] ),
				$f( 'stat_1_label', 'text', __( 'Label 1', 'selph-theme' ), __( 'Member businesses', 'selph-theme' ), false, [ 'max' => 40 ] ),
				$f( 'stat_2_value', 'text', __( 'Number 2', 'selph-theme' ), '60', true, [ 'max' => 12 ] ),
				$f( 'stat_2_label', 'text', __( 'Label 2', 'selph-theme' ), __( 'Events each year', 'selph-theme' ), false, [ 'max' => 40 ] ),
				$f( 'stat_3_value', 'text', __( 'Number 3', 'selph-theme' ), '6', true, [ 'max' => 12 ] ),
				$f( 'stat_3_label', 'text', __( 'Label 3', 'selph-theme' ), __( 'Communities served', 'selph-theme' ), false, [ 'max' => 40 ] ),
				$f( 'stat_4_value', 'text', __( 'Number 4', 'selph-theme' ), '1974', true, [ 'max' => 12 ] ),
				$f( 'stat_4_label', 'text', __( 'Label 4', 'selph-theme' ), __( 'Serving business since', 'selph-theme' ), false, [ 'max' => 40 ] ),
			],
		],

		'featured'    => [
			'title'  => __( 'Featured Event', 'selph-theme' ),
			'desc'   => __( 'The big banner for your signature event.', 'selph-theme' ),
			'fields' => [
				$show( 'show_featured', __( 'Show this section', 'selph-theme' ) ),
				$f( 'featured_kicker', 'text', __( 'Small label', 'selph-theme' ), __( 'Featured event', 'selph-theme' ), false, [ 'max' => 40 ] ),
				$f( 'featured_date', 'text', __( 'Date line', 'selph-theme' ), 'Apr 17 to 19', true, [ 'max' => 30 ] ),
				$f( 'featured_title', 'text', __( 'Event name', 'selph-theme' ), __( 'Community Festival', 'selph-theme' ), true, [ 'max' => 60 ] ),
				$f( 'featured_text', 'textarea', __( 'Description', 'selph-theme' ), __( 'Three days of live music, local food, and a market with member vendors up and down Main Street.', 'selph-theme' ), true ),
				$f( 'featured_schedule', 'textarea', __( 'Schedule', 'selph-theme' ), "Friday | 4 to 10 p.m.\nSaturday | 10 a.m. to 10 p.m.\nSunday | Noon to 6 p.m.", true, [ 'desc' => __( 'One row per line: Label | Time', 'selph-theme' ) ] ),
				$f( 'featured_btn1_label', 'text', __( 'Button 1 label', 'selph-theme' ), __( 'Learn more', 'selph-theme' ) ),
				$f( 'featured_btn1_url', 'url', __( 'Button 1 link', 'selph-theme' ) ),
				$f( 'featured_btn2_label', 'text', __( 'Button 2 label', 'selph-theme' ), __( 'Volunteer to help', 'selph-theme' ) ),
				$f( 'featured_btn2_url', 'url', __( 'Button 2 link', 'selph-theme' ) ),
				$f( 'featured_image', 'image', __( 'Photo', 'selph-theme' ), 0, false, [ 'desc' => __( 'Optional. Describe the photo in the Media Library alt text field.', 'selph-theme' ) ] ),
			],
		],

		'why'         => [
			'title'  => __( 'Why Join', 'selph-theme' ),
			'desc'   => __( 'The three benefit cards and the reasons list are edited under Chamber Cards in the admin menu.', 'selph-theme' ),
			'fields' => [
				$show( 'show_why', __( 'Show this section', 'selph-theme' ) ),
				$f( 'why_title', 'text', __( 'Heading', 'selph-theme' ), __( 'What membership gets your business', 'selph-theme' ), false, [ 'max' => 70 ] ),
				$f( 'why_intro', 'text', __( 'Intro line', 'selph-theme' ), __( 'Our members get connections, customers, and a stronger voice in the community.', 'selph-theme' ), false, [ 'max' => 160 ] ),
				$f( 'reasons_title', 'text', __( 'Reasons list heading', 'selph-theme' ), __( 'Why members stay', 'selph-theme' ), false, [ 'max' => 60 ] ),
				$show( 'newcomer_show', __( 'Show the "new to the area" callout', 'selph-theme' ) ),
				$f( 'newcomer_title', 'text', __( 'Callout heading', 'selph-theme' ), __( 'New to the area?', 'selph-theme' ) ),
				$f( 'newcomer_text', 'textarea', __( 'Callout text', 'selph-theme' ), __( 'Join us at the next new member event. Guests are welcome.', 'selph-theme' ) ),
				$f( 'newcomer_link_label', 'text', __( 'Callout link label', 'selph-theme' ), __( 'See upcoming events', 'selph-theme' ) ),
				$f( 'newcomer_link_url', 'url', __( 'Callout link', 'selph-theme' ) ),
				$f( 'newcomer_image', 'image', __( 'Callout photo', 'selph-theme' ), 0 ),
			],
		],

		'events'      => [
			'title'  => __( 'Events and Testimonials', 'selph-theme' ),
			'desc'   => __( 'Add events under Events in the admin menu. Past events hide automatically.', 'selph-theme' ),
			'fields' => [
				$show( 'show_events', __( 'Show the events section', 'selph-theme' ) ),
				$f( 'events_title', 'text', __( 'Heading', 'selph-theme' ), __( 'Events all year long', 'selph-theme' ), false, [ 'max' => 60 ] ),
				$f( 'events_intro', 'textarea', __( 'Intro text', 'selph-theme' ), __( 'From morning mixers to the holiday parade, there is always a reason to get together.', 'selph-theme' ) ),
				$f( 'events_btn_label', 'text', __( 'Calendar button label', 'selph-theme' ), __( 'View the full calendar', 'selph-theme' ) ),
				$f( 'events_list_title', 'text', __( 'Event list heading', 'selph-theme' ), __( 'Looking ahead', 'selph-theme' ) ),
				$f( 'events_image', 'image', __( 'Photo', 'selph-theme' ), 0 ),
				$f( 'events_embed', 'embed', __( 'Membership system calendar embed', 'selph-theme' ), '', false, [ 'desc' => __( 'Optional. Paste the widget code from your membership software. Only administrators can save script code.', 'selph-theme' ) ] ),
				$show( 'show_testimonials', __( 'Show the testimonials section', 'selph-theme' ) ),
				$f( 'testimonials_title', 'text', __( 'Testimonials heading', 'selph-theme' ), __( 'What members say', 'selph-theme' ) ),
			],
		],

		'directory'   => [
			'title'  => __( 'Directory and News', 'selph-theme' ),
			'desc'   => __( 'Spotlights come from the helper plugin. News comes from regular Posts.', 'selph-theme' ),
			'fields' => [
				$show( 'show_directory', __( 'Show the directory search', 'selph-theme' ) ),
				$f( 'directory_title', 'text', __( 'Directory heading', 'selph-theme' ), __( 'Find a local member business', 'selph-theme' ) ),
				$f( 'directory_label', 'text', __( 'Search box label', 'selph-theme' ), __( 'Business name or category', 'selph-theme' ) ),
				$f( 'directory_categories', 'textarea', __( 'Popular categories', 'selph-theme' ), "Restaurants\nHome services\nHealth and wellness\nProfessional services", true, [ 'desc' => __( 'One per line. Optional link: Label | https://... Empty hides the chips.', 'selph-theme' ) ] ),
				$show( 'show_news', __( 'Show news and spotlights', 'selph-theme' ) ),
				$f( 'news_title', 'text', __( 'News heading', 'selph-theme' ), __( 'News and spotlights', 'selph-theme' ) ),
				$f( 'news_posts_title', 'text', __( 'Latest news card heading', 'selph-theme' ), __( 'Latest news', 'selph-theme' ) ),
				$f( 'news_new_members_title', 'text', __( 'New members card heading', 'selph-theme' ), __( 'Welcome new members', 'selph-theme' ) ),
				$f( 'news_new_members', 'textarea', __( 'New members', 'selph-theme' ), "Redbud Insurance Group\nLarkspur Fine Jewelry\nHill Country Electric\nKids First Tutoring\nSunrise Medical Clinic", true, [ 'desc' => __( 'One business per line. Empty hides the card.', 'selph-theme' ) ] ),
			],
		],

		'guide'       => [
			'title'  => __( 'Guide and Communities', 'selph-theme' ),
			'desc'   => __( 'Add towns under Communities in the admin menu.', 'selph-theme' ),
			'fields' => [
				$show( 'show_guide', __( 'Show the guide promo', 'selph-theme' ) ),
				$f( 'guide_title', 'text', __( 'Heading', 'selph-theme' ), __( 'The business and community guide', 'selph-theme' ) ),
				$f( 'guide_text', 'textarea', __( 'Text', 'selph-theme' ), __( 'Thinking about opening or moving a business here? The guide covers our local economy, member resources, and the towns we serve.', 'selph-theme' ) ),
				$f( 'guide_btn_label', 'text', __( 'Button label', 'selph-theme' ), __( 'Explore the guide', 'selph-theme' ) ),
				$f( 'guide_url', 'url', __( 'Button link', 'selph-theme' ), '', false, [ 'desc' => __( 'A PDF or page. Empty falls back to the economic development section.', 'selph-theme' ) ] ),
				$f( 'guide_cover_title', 'text', __( 'Cover title', 'selph-theme' ), '2027 Community Guide', true, [ 'desc' => __( 'Shown on the drawn cover when no cover image is set.', 'selph-theme' ) ] ),
				$f( 'guide_image', 'image', __( 'Cover image', 'selph-theme' ), 0 ),
				$show( 'show_communities', __( 'Show communities', 'selph-theme' ) ),
				$f( 'communities_title', 'text', __( 'Communities heading', 'selph-theme' ), __( 'Communities we serve', 'selph-theme' ) ),
			],
		],

		'econ'        => [
			'title'  => __( 'Economic Development', 'selph-theme' ),
			'desc'   => __( 'The dark band for site selectors and relocation. Cards are edited under Chamber Cards.', 'selph-theme' ),
			'fields' => [
				$show( 'show_econ', __( 'Show this section', 'selph-theme' ) ),
				$f( 'econ_kicker', 'text', __( 'Small label', 'selph-theme' ), __( 'Business and community growth', 'selph-theme' ) ),
				$f( 'econ_title', 'text', __( 'Heading', 'selph-theme' ), __( 'A stronger region starts with informed decisions.', 'selph-theme' ), false, [ 'max' => 80 ] ),
				$f( 'econ_text', 'textarea', __( 'Text', 'selph-theme' ), __( 'Explore local business resources, community profiles, workforce connections, and regional information for businesses considering a move or expansion.', 'selph-theme' ) ),
				$f( 'econ_btn1_label', 'text', __( 'Button 1 label', 'selph-theme' ), __( 'Explore the community guide', 'selph-theme' ) ),
				$f( 'econ_btn1_url', 'url', __( 'Button 1 link', 'selph-theme' ) ),
				$f( 'econ_btn2_label', 'text', __( 'Button 2 label', 'selph-theme' ), __( 'Talk with the chamber', 'selph-theme' ) ),
				$f( 'econ_btn2_url', 'url', __( 'Button 2 link', 'selph-theme' ) ),
				$f( 'econ_panel_title', 'text', __( 'Panel heading', 'selph-theme' ), __( 'Considering our area?', 'selph-theme' ) ),
				$f( 'econ_panel_text', 'textarea', __( 'Panel text', 'selph-theme' ), __( 'A starting point for site selectors, employers, entrepreneurs, and families exploring the area.', 'selph-theme' ) ),
			],
		],

		'leadership'  => [
			'title'  => __( 'Leadership and President', 'selph-theme' ),
			'fields' => [
				$show( 'show_leadership', __( 'Show this section', 'selph-theme' ) ),
				$f( 'leadership_title', 'text', __( 'Program name', 'selph-theme' ), __( 'Leadership Program', 'selph-theme' ) ),
				$f( 'leadership_text', 'textarea', __( 'Program text', 'selph-theme' ), __( 'A nine month program that prepares established leaders for their next step in serving the community. Classes meet one morning a month.', 'selph-theme' ), true ),
				$f( 'leadership_btn_label', 'text', __( 'Button label', 'selph-theme' ), __( 'Apply now', 'selph-theme' ) ),
				$f( 'leadership_url', 'url', __( 'Button link', 'selph-theme' ) ),
				$show( 'show_president', __( 'Show the president card', 'selph-theme' ) ),
				$f( 'president_name', 'text', __( 'Name', 'selph-theme' ), 'Rosa Martinez', true ),
				$f( 'president_role', 'text', __( 'Title', 'selph-theme' ), __( 'President and CEO', 'selph-theme' ) ),
				$f( 'president_text', 'textarea', __( 'Short bio', 'selph-theme' ), __( 'Stop by, call, or set up a visit to talk about your business.', 'selph-theme' ) ),
				$f( 'president_email', 'email', __( 'Visit request email', 'selph-theme' ), 'info@example.com', true ),
				$f( 'president_btn_label', 'text', __( 'Button label', 'selph-theme' ), __( 'Schedule a visit', 'selph-theme' ) ),
				$f( 'president_photo', 'image', __( 'Photo', 'selph-theme' ), 0 ),
			],
		],

		'partners'    => [
			'title'  => __( 'Partners and Join Band', 'selph-theme' ),
			'desc'   => __( 'Sponsors are managed by the helper plugin.', 'selph-theme' ),
			'fields' => [
				$show( 'show_sponsors', __( 'Show the partners section', 'selph-theme' ) ),
				$f( 'sponsors_title', 'text', __( 'Partners heading', 'selph-theme' ), __( 'Our partners', 'selph-theme' ) ),
				$f( 'sponsors_intro', 'text', __( 'Partners intro', 'selph-theme' ), __( 'Thank you to the businesses that make our events and programs possible.', 'selph-theme' ) ),
				$show( 'show_join', __( 'Show the join band', 'selph-theme' ) ),
				$f( 'join_title', 'text', __( 'Join heading', 'selph-theme' ), __( 'Ready to join your neighbors?', 'selph-theme' ) ),
				$f( 'join_text', 'textarea', __( 'Join text', 'selph-theme' ), __( 'Applying takes about a minute. Our team will follow up to welcome you.', 'selph-theme' ) ),
				$f( 'join_btn1_label', 'text', __( 'Button 1 label', 'selph-theme' ), __( 'Start your membership application', 'selph-theme' ) ),
				$f( 'join_btn2_label', 'text', __( 'Button 2 label', 'selph-theme' ), __( 'Talk with our team', 'selph-theme' ) ),
				$f( 'join_btn2_url', 'url', __( 'Button 2 link', 'selph-theme' ) ),
				$f( 'join_image', 'image', __( 'Background photo', 'selph-theme' ), 0 ),
			],
		],

	];

	return $schema;
}
