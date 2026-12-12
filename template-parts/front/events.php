<?php
/**
 * Events: upcoming list from Events (past events hide automatically),
 * plus an optional membership-system calendar embed.
 *
 * @package Selph_Theme
 */

if ( ! selph_flag( 'show_events' ) ) {
	return;
}

$events = selph_get_events( 4 );
$embed  = trim( (string) selph_mod( 'events_embed' ) );
if ( ! $events && '' === $embed ) {
	return;
}

$title = selph_text( 'events_title' );
$image = selph_image(
	(int) selph_mod( 'events_image' ),
	'large',
	[
		'class'   => 'aspect-[16/10] w-full object-cover',
		'loading' => 'lazy',
	]
);
?>
<section id="events" class="scroll-mt-nav bg-teal py-16 lg:py-20" <?php echo '' !== $title ? 'aria-labelledby="events-title"' : 'aria-label="' . esc_attr__( 'Events', 'selph-theme' ) . '"'; ?>>
	<div class="wrap grid gap-10 lg:grid-cols-[1fr_1.4fr]">
		<div data-reveal>
			<?php if ( '' !== $title ) : ?>
				<h2 id="events-title" class="text-3xl font-extrabold sm:text-4xl"><?php echo esc_html( $title ); ?></h2>
			<?php endif; ?>
			<?php if ( '' !== selph_text( 'events_intro' ) ) : ?>
				<p class="mt-4 max-w-[48ch] text-lg"><?php echo esc_html( selph_text( 'events_intro' ) ); ?></p>
			<?php endif; ?>
			<?php echo selph_btn( selph_text( 'events_btn_label' ), selph_link( 'calendar_url', '#this-month' ), 'btn btn-primary mt-6' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php if ( '' !== $image ) : ?>
				<div class="mt-8 overflow-hidden rounded-2xl shadow-md ring-1 ring-ink/10"><?php echo $image; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
			<?php endif; ?>
		</div>

		<div id="this-month" data-reveal style="--d:.12s" class="scroll-mt-nav rounded-2xl bg-white p-6 shadow-sm ring-1 ring-ink/10">
			<?php if ( '' !== selph_text( 'events_list_title' ) ) : ?>
				<h3 class="text-xl font-extrabold text-deep"><?php echo esc_html( selph_text( 'events_list_title' ) ); ?></h3>
			<?php endif; ?>

			<?php if ( $events ) : ?>
				<ul class="mt-4 divide-y divide-ink/10">
					<?php foreach ( $events as $event ) : ?>
						<li class="-mx-2 flex items-center gap-4 rounded-lg px-2 py-3 transition-colors duration-200 hover:bg-lime/70">
							<div class="w-14 shrink-0 rounded-lg bg-lime py-2 text-center" aria-hidden="true">
								<div class="text-xs font-semibold"><?php echo esc_html( $event['month'] ); ?></div>
								<div class="font-display text-2xl font-extrabold leading-none"><?php echo esc_html( $event['day'] ); ?></div>
							</div>
							<div class="min-w-0 flex-1">
								<p class="font-semibold"><?php echo esc_html( $event['title'] ); ?></p>
								<p class="text-sm">
									<?php
									$when = trim( $event['date_label'] . ( '' !== $event['time_label'] ? ', ' . $event['time_label'] : '' ) . ( '' !== $event['place'] ? ', ' . $event['place'] : '' ) );
									echo esc_html( $when );
									?>
								</p>
							</div>
							<?php if ( '' !== $event['url'] ) : ?>
								<a class="link shrink-0 text-sm" href="<?php echo esc_url( $event['url'] ); ?>"><?php echo esc_html( $event['link_label'] ); ?><span class="sr-only"> <?php echo esc_html( sprintf( /* translators: %s: event title. */ __( 'for %s', 'selph-theme' ), $event['title'] ) ); ?></span></a>
							<?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>

			<?php if ( '' !== $embed ) : ?>
				<div class="<?php echo $events ? 'mt-6 border-t border-ink/10 pt-6' : 'mt-4'; ?>">
					<?php echo do_shortcode( $embed ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Saved sanitized by capability in Customizer (selph_sanitize_embed). ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
