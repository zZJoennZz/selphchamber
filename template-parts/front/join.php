<?php
/**
 * Join band with the four pillars.
 *
 * @package Selph_Theme
 */

if ( ! selph_flag( 'show_join' ) ) {
	return;
}
$title = selph_text( 'join_title' );
if ( '' === $title ) {
	return;
}

$email   = selph_text( 'contact_email' );
$join    = selph_link( 'join_url', ( '' !== $email && is_email( $email ) ) ? 'mailto:' . antispambot( $email ) : '#contact' );
$pillars = selph_get_cards( 'pillar' );
$bg      = selph_image(
	(int) selph_mod( 'join_image' ),
	'large',
	[
		'class'       => 'h-full w-full object-cover',
		'alt'         => '',
		'aria-hidden' => 'true',
		'loading'     => 'lazy',
	]
);
?>
<section id="join" class="scroll-mt-nav relative overflow-hidden bg-deep pb-20 pt-16 text-white lg:pt-20" aria-labelledby="join-title">
	<?php if ( '' !== $bg ) : ?>
		<div class="absolute inset-0 opacity-20"><?php echo $bg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
	<?php endif; ?>

	<div class="wrap relative grid items-center gap-8 lg:grid-cols-[1.3fr_1fr]">
		<div data-reveal>
			<h2 id="join-title" class="text-3xl font-extrabold sm:text-4xl"><?php echo esc_html( $title ); ?></h2>
			<?php if ( '' !== selph_text( 'join_text' ) ) : ?>
				<p class="mt-4 max-w-[52ch] text-lg text-white/90"><?php echo esc_html( selph_text( 'join_text' ) ); ?></p>
			<?php endif; ?>
		</div>
		<div data-reveal style="--d:.14s" class="flex flex-wrap gap-4 lg:justify-end">
			<?php
			echo selph_btn( selph_text( 'join_btn1_label' ), $join, 'btn bg-white text-ink hover:bg-lime' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			echo selph_btn( selph_text( 'join_btn2_label' ), selph_link( 'join_btn2_url', '#contact' ), 'btn btn-light' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			?>
		</div>

		<?php if ( $pillars ) : ?>
			<div class="lg:col-span-2" data-reveal style="--d:.22s">
				<ul class="grid gap-3 rounded-2xl bg-white/10 p-5 ring-1 ring-white/20 sm:grid-cols-2 lg:grid-cols-4">
					<?php foreach ( $pillars as $pillar ) : ?>
						<li>
							<?php if ( '' !== $pillar['kicker'] ) : ?>
								<p class="text-sm font-bold uppercase tracking-wide text-teal"><?php echo esc_html( $pillar['kicker'] ); ?></p>
							<?php endif; ?>
							<p class="mt-1 font-semibold"><?php echo esc_html( $pillar['title'] ); ?></p>
							<?php if ( '' !== $pillar['text'] ) : ?>
								<p class="mt-1 text-sm text-white/75"><?php echo esc_html( $pillar['text'] ); ?></p>
							<?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endif; ?>
	</div>
</section>
