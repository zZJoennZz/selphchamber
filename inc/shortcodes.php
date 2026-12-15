<?php
/**
 * Reusable homepage sections for testimonials and upcoming events.
 *
 * @package Selph_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the public-facing content shortcodes.
 */
add_action(
	'init',
	static function (): void {
		add_shortcode( 'selph_testimonials', 'selph_testimonials_shortcode' );
		add_shortcode( 'selph_month_events', 'selph_month_events_shortcode' );
	}
);

/**
 * Render member testimonials using the theme's accessible carousel behavior.
 *
 * @param array<string, mixed> $atts Shortcode attributes.
 */
function selph_testimonials_shortcode( $atts = [] ): string {
	$atts = shortcode_atts(
		[
			'title' => __( 'What members say', 'selph-theme' ),
			'limit' => 6,
		],
		(array) $atts,
		'selph_testimonials'
	);

	$limit = max( 1, min( 12, absint( $atts['limit'] ) ) );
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
		$quote = trim( (string) get_post_meta( $post->ID, '_selph_quote', true ) );
		if ( '' === $quote ) {
			continue;
		}
		$items[] = [
			'quote'    => $quote,
			'name'     => get_the_title( $post ),
			'business' => (string) get_post_meta( $post->ID, '_selph_business', true ),
		];
	}
	wp_reset_postdata();

	if ( ! $items ) {
		return '';
	}

	$scope_id  = wp_unique_id( 'selph-testimonials-' );
	$title_id  = $scope_id . 'title';
	$title     = trim( (string) $atts['title'] );
	$aria      = '' !== $title ? ' aria-labelledby="' . esc_attr( $title_id ) . '"' : ' aria-label="' . esc_attr__( 'Testimonials', 'selph-theme' ) . '"';
	ob_start();
	?>
	<section class="bg-lime py-16 lg:py-20"<?php echo $aria; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
		<div class="wrap max-w-4xl" data-carousel-scope>
			<?php if ( '' !== $title ) : ?>
				<h2 id="<?php echo esc_attr( $title_id ); ?>" data-reveal class="text-3xl font-extrabold sm:text-4xl"><?php echo esc_html( $title ); ?></h2>
			<?php endif; ?>

			<div data-carousel role="group" aria-roledescription="carousel" aria-label="<?php esc_attr_e( 'Member testimonials', 'selph-theme' ); ?>" aria-live="polite" class="mt-8 min-h-[13rem]">
				<?php foreach ( $items as $item ) : ?>
					<figure data-slide class="hero-in">
						<blockquote class="font-display text-2xl font-bold leading-snug sm:text-3xl">&ldquo;<?php echo esc_html( $item['quote'] ); ?>&rdquo;</blockquote>
						<figcaption class="mt-5 text-lg"><strong><?php echo esc_html( $item['name'] ); ?></strong><?php echo '' !== $item['business'] ? ', ' . esc_html( $item['business'] ) : ''; ?></figcaption>
					</figure>
				<?php endforeach; ?>
			</div>

			<?php if ( count( $items ) > 1 ) : ?>
				<div data-carousel-controls class="mt-6 flex items-center gap-2">
					<button data-carousel-prev type="button" class="grid h-11 w-11 place-items-center rounded-full border-2 border-ink transition-colors hover:bg-ink hover:text-white" aria-label="<?php esc_attr_e( 'Previous testimonial', 'selph-theme' ); ?>">
						<svg aria-hidden="true" viewBox="0 0 20 20" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M12 4l-6 6 6 6"/></svg>
					</button>
					<div data-carousel-dots data-dot-label="<?php echo esc_attr__( 'Show testimonial %d', 'selph-theme' ); ?>" class="flex text-ink"></div>
					<button data-carousel-next type="button" class="grid h-11 w-11 place-items-center rounded-full border-2 border-ink transition-colors hover:bg-ink hover:text-white" aria-label="<?php esc_attr_e( 'Next testimonial', 'selph-theme' ); ?>">
						<svg aria-hidden="true" viewBox="0 0 20 20" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M8 4l6 6-6 6"/></svg>
					</button>
				</div>
			<?php endif; ?>
		</div>
	</section>
	<?php
	return (string) ob_get_clean();
}

/**
 * Render upcoming events using the shared date-range query.
 *
 * @param array<string, mixed> $atts Shortcode attributes.
 */
function selph_month_events_shortcode( $atts = [] ): string {
	$atts = shortcode_atts(
		[
			'title'          => selph_text( 'events_title' ),
			'intro'          => selph_text( 'events_intro' ),
			'list_title'     => selph_text( 'events_list_title' ),
			'limit'          => 4,
			'calendar_url'   => selph_link( 'calendar_url', '#events' ),
			'calendar_label' => selph_text( 'events_btn_label' ),
			'id'             => 'events',
		],
		(array) $atts,
		'selph_month_events'
	);

	$limit  = max( 1, min( 12, absint( $atts['limit'] ) ) );
	$events = selph_get_events( $limit );
	if ( ! $events ) {
		return '';
	}

	$title      = trim( (string) $atts['title'] );
	$list_title = trim( (string) $atts['list_title'] );
	$intro      = trim( (string) $atts['intro'] );
	$calendar       = esc_url( (string) $atts['calendar_url'] );
	$calendar_label = trim( (string) $atts['calendar_label'] );
	$section_id     = sanitize_html_class( (string) $atts['id'] );
	$section_id     = '' !== $section_id ? $section_id : wp_unique_id( 'selph-month-events-' );
	$title_id   = $section_id . '-title';
	$aria       = '' !== $title ? ' aria-labelledby="' . esc_attr( $title_id ) . '"' : ' aria-label="' . esc_attr__( 'Upcoming events', 'selph-theme' ) . '"';
	$image      = selph_image(
		(int) selph_mod( 'events_image' ),
		'large',
		[
			'class'   => 'aspect-[16/10] w-full object-cover',
			'loading' => 'lazy',
		]
	);

	ob_start();
	?>
	<section id="<?php echo esc_attr( $section_id ); ?>" class="scroll-mt-nav bg-teal py-16 lg:py-20"<?php echo $aria; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
		<div class="wrap grid gap-10 lg:grid-cols-[1fr_1.4fr]">
			<div data-reveal>
				<?php if ( '' !== $title ) : ?>
					<h2 id="<?php echo esc_attr( $title_id ); ?>" class="text-3xl font-extrabold sm:text-4xl"><?php echo esc_html( $title ); ?></h2>
				<?php endif; ?>
				<?php if ( '' !== $intro ) : ?>
					<p class="mt-4 max-w-[48ch] text-lg"><?php echo esc_html( $intro ); ?></p>
				<?php endif; ?>
				<?php if ( '' !== $calendar ) : ?>
					<a class="btn btn-primary mt-6" href="<?php echo esc_url( $calendar ); ?>"><?php echo esc_html( '' !== $calendar_label ? $calendar_label : __( 'View the full calendar', 'selph-theme' ) ); ?></a>
				<?php endif; ?>
				<?php if ( '' !== $image ) : ?>
					<div class="mt-8 overflow-hidden rounded-2xl shadow-md ring-1 ring-ink/10"><?php echo $image; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image output. ?></div>
				<?php endif; ?>
			</div>

			<div data-reveal style="--d:.12s">
				<?php if ( '' !== $list_title ) : ?>
					<h2 id="<?php echo esc_attr( $section_id . '-this-month' ); ?>" class="scroll-mt-nav text-xl font-extrabold text-deep"><?php echo esc_html( $list_title ); ?></h2>
				<?php endif; ?>
				<ul class="mt-4 divide-y divide-ink/10">
					<?php foreach ( $events as $event ) : ?>
						<li class="-mx-2 flex gap-4 rounded-lg px-2 py-4 transition-colors duration-200 hover:bg-lime/70">
							<div class="w-14 shrink-0 rounded-lg bg-lime py-2 text-center" aria-hidden="true">
								<div class="text-xs font-semibold"><?php echo esc_html( $event['month'] ); ?></div>
								<div class="font-display text-2xl font-extrabold leading-none"><?php echo esc_html( $event['day'] ); ?></div>
							</div>
							<div class="flex-1">
								<h3 class="font-display text-lg font-bold leading-snug"><?php echo esc_html( $event['title'] ); ?></h3>
								<p class="text-sm"><?php echo esc_html( implode( ', ', array_filter( [ $event['date_label'], $event['time_label'], $event['place'] ] ) ) ); ?></p>
								<?php if ( '' !== $event['url'] ) : ?>
									<a class="link text-sm" href="<?php echo esc_url( $event['url'] ); ?>"><?php echo esc_html( $event['link_label'] ); ?><span class="sr-only"> <?php echo esc_html( sprintf( /* translators: 1: month, 2: day. */ __( 'on %1$s %2$s', 'selph-theme' ), $event['month'], $event['day'] ) ); ?></span></a>
								<?php endif; ?>
							</div>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>
	</section>
	<?php
	return (string) ob_get_clean();
}
