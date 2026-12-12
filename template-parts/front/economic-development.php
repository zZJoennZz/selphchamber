<?php
/**
 * Economic development band for site selectors and relocation.
 *
 * @package Selph_Theme
 */

if ( ! selph_flag( 'show_econ' ) ) {
	return;
}
$title = selph_text( 'econ_title' );
if ( '' === $title ) {
	return;
}

$cards       = selph_get_cards( 'econ' );
$panel_title = selph_text( 'econ_panel_title' );
$panel_text  = selph_text( 'econ_panel_text' );
?>
<section id="economic-development" class="scroll-mt-nav overflow-hidden bg-ink py-16 text-white lg:py-20" aria-labelledby="econ-title">
	<div class="wrap grid items-center gap-10 <?php echo $cards ? 'lg:grid-cols-[1.05fr_.95fr]' : ''; ?>">
		<div data-reveal>
			<?php if ( '' !== selph_text( 'econ_kicker' ) ) : ?>
				<p class="text-sm font-bold uppercase tracking-[.18em] text-teal"><?php echo esc_html( selph_text( 'econ_kicker' ) ); ?></p>
			<?php endif; ?>
			<h2 id="econ-title" class="mt-3 max-w-[18ch] text-3xl font-extrabold sm:text-4xl"><?php echo esc_html( $title ); ?></h2>
			<?php if ( '' !== selph_text( 'econ_text' ) ) : ?>
				<p class="mt-5 max-w-[58ch] text-lg text-white/85"><?php echo esc_html( selph_text( 'econ_text' ) ); ?></p>
			<?php endif; ?>
			<div class="mt-7 flex flex-wrap gap-3">
				<?php
				echo selph_btn( selph_text( 'econ_btn1_label' ), selph_link( 'econ_btn1_url', '#guide' ), 'btn bg-sky text-ink hover:bg-white' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				echo selph_btn( selph_text( 'econ_btn2_label' ), selph_link( 'econ_btn2_url', '#contact' ), 'btn btn-light' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				?>
			</div>
		</div>

		<?php if ( $cards ) : ?>
			<div data-reveal style="--d:.12s" class="relative rounded-3xl bg-white/10 p-6 ring-1 ring-white/20 sm:p-8">
				<div class="absolute -right-10 -top-10 h-36 w-36 rounded-full bg-sky/20 blur-2xl" aria-hidden="true"></div>
				<?php if ( '' !== $panel_title ) : ?>
					<h3 class="relative font-display text-2xl font-bold"><?php echo esc_html( $panel_title ); ?></h3>
				<?php endif; ?>
				<?php if ( '' !== $panel_text ) : ?>
					<p class="relative mt-2 max-w-[44ch] text-white/80"><?php echo esc_html( $panel_text ); ?></p>
				<?php endif; ?>
				<ul class="relative mt-6 grid gap-3 sm:grid-cols-2">
					<?php foreach ( $cards as $i => $card ) : ?>
						<li class="rounded-xl bg-white p-4 text-ink">
							<span class="block text-sm font-semibold text-deep" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
							<strong><?php echo esc_html( $card['title'] ); ?></strong>
							<?php if ( '' !== $card['text'] ) : ?>
								<span class="mt-1 block text-sm"><?php echo esc_html( $card['text'] ); ?></span>
							<?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endif; ?>
	</div>
</section>
