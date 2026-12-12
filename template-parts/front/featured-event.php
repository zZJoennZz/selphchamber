<?php
/**
 * Featured event banner.
 *
 * @package Selph_Theme
 */

if ( ! selph_flag( 'show_featured' ) ) {
	return;
}
$title = selph_text( 'featured_title' );
$date  = selph_text( 'featured_date' );
if ( '' === $title && '' === $date ) {
	return;
}

$kicker   = selph_text( 'featured_kicker' );
$text     = selph_text( 'featured_text' );
$schedule = selph_pairs( selph_text( 'featured_schedule' ) );
$image    = selph_image(
	(int) selph_mod( 'featured_image' ),
	'large',
	[
		'class'   => 'absolute inset-0 h-full w-full object-cover',
		'loading' => 'lazy',
	]
);
?>
<section id="festival" class="scroll-mt-nav py-14 lg:py-16" aria-labelledby="feat-title">
	<div class="wrap">
		<div data-reveal class="grid overflow-hidden rounded-3xl bg-lime lg:grid-cols-[1fr_1.2fr]">
			<div class="relative min-h-[220px] bg-ink lg:min-h-0">
				<?php if ( '' !== $image ) : ?>
					<?php echo $image; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<div class="absolute inset-0 bg-ink/55"></div>
				<?php endif; ?>
				<div class="relative grid h-full place-items-center p-8 text-center text-white">
					<p>
						<?php if ( '' !== $kicker ) : ?>
							<span class="block text-sm font-semibold"><?php echo esc_html( $kicker ); ?></span>
						<?php endif; ?>
						<?php if ( '' !== $date ) : ?>
							<span class="mt-1 block font-display text-5xl font-extrabold leading-none"><?php echo esc_html( $date ); ?></span>
						<?php endif; ?>
					</p>
				</div>
			</div>

			<div class="p-6 sm:p-8">
				<h2 id="feat-title" class="text-3xl font-extrabold"><?php echo esc_html( $title ); ?></h2>
				<?php if ( '' !== $text ) : ?>
					<p class="mt-2 max-w-[60ch]"><?php echo esc_html( $text ); ?></p>
				<?php endif; ?>

				<?php if ( $schedule ) : ?>
					<ul class="mt-4 grid gap-1 text-sm sm:grid-cols-3">
						<?php foreach ( $schedule as [ $day, $hours ] ) : ?>
							<li><strong><?php echo esc_html( $day ); ?></strong><?php echo '' !== $hours ? '<br>' . esc_html( $hours ) : ''; ?></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>

				<div class="mt-6 flex flex-wrap gap-3">
					<?php
					echo selph_btn( selph_text( 'featured_btn1_label' ), selph_link( 'featured_btn1_url', '#events' ), 'btn btn-primary' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					echo selph_btn( selph_text( 'featured_btn2_label' ), selph_link( 'featured_btn2_url', '#contact' ), 'btn btn-quiet' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					?>
				</div>
			</div>
		</div>
	</div>
</section>
