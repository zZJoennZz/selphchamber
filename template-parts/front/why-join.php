<?php
/**
 * Why join: benefit cards, numbered reasons, and the newcomer callout.
 *
 * @package Selph_Theme
 */

if ( ! selph_flag( 'show_why' ) ) {
	return;
}

$title    = selph_text( 'why_title' );
$intro    = selph_text( 'why_intro' );
$benefits = selph_get_cards( 'benefit' );
$reasons  = selph_get_cards( 'reason' );
$show_new = selph_flag( 'newcomer_show' ) && '' !== selph_text( 'newcomer_title' );

if ( '' === $title && ! $benefits && ! $reasons && ! $show_new ) {
	return;
}

$new_image = selph_image(
	(int) selph_mod( 'newcomer_image' ),
	'medium_large',
	[
		'class'   => 'h-full w-full object-cover',
		'loading' => 'lazy',
	]
);
?>
<section id="why-join" class="scroll-mt-nav py-16 lg:py-20" <?php echo '' !== $title ? 'aria-labelledby="why-title"' : 'aria-label="' . esc_attr__( 'Why join', 'selph-theme' ) . '"'; ?>>
	<div class="wrap">
		<?php if ( '' !== $title ) : ?>
			<h2 data-reveal id="why-title" class="max-w-[24ch] text-3xl font-extrabold text-deep sm:text-4xl"><?php echo esc_html( $title ); ?></h2>
		<?php endif; ?>
		<?php if ( '' !== $intro ) : ?>
			<p data-reveal style="--d:.08s" class="mt-4 max-w-[60ch] text-lg"><?php echo esc_html( $intro ); ?></p>
		<?php endif; ?>

		<?php if ( $benefits ) : ?>
			<div class="mt-10 grid gap-x-10 gap-y-10 md:grid-cols-3">
				<?php foreach ( $benefits as $i => $card ) : ?>
					<article data-reveal style="--d:<?php echo esc_attr( number_format( $i * 0.12, 2 ) ); ?>s" class="group border-t-4 pt-5 <?php echo esc_attr( selph_tone_border( $card['tone'] ) ); ?>">
						<?php if ( '' !== $card['icon'] ) : ?>
							<div aria-hidden="true" class="mb-4 grid h-16 w-16 place-items-center rounded-2xl text-ink transition-transform duration-300 group-hover:-rotate-6 group-hover:scale-110 <?php echo esc_attr( selph_tone_class( $card['tone'] ) ); ?>"><?php echo selph_icon( $card['icon'], 'h-9 w-9' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
						<?php endif; ?>
						<h3 class="text-xl font-bold"><?php echo esc_html( $card['title'] ); ?></h3>
						<?php if ( '' !== $card['text'] ) : ?>
							<p class="mt-2"><?php echo esc_html( $card['text'] ); ?></p>
						<?php endif; ?>
					</article>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<?php if ( $reasons ) : ?>
			<?php if ( '' !== selph_text( 'reasons_title' ) ) : ?>
				<h3 data-reveal class="mt-14 text-2xl font-extrabold"><?php echo esc_html( selph_text( 'reasons_title' ) ); ?></h3>
			<?php endif; ?>
			<ol class="mt-6 grid gap-x-10 gap-y-8 md:grid-cols-2 lg:grid-cols-3">
				<?php foreach ( $reasons as $i => $card ) : ?>
					<li data-reveal style="--d:<?php echo esc_attr( number_format( ( $i % 3 ) * 0.1, 2 ) ); ?>s" class="flex gap-4">
						<span aria-hidden="true" class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-deep font-display text-lg font-bold text-white"><?php echo esc_html( (string) ( $i + 1 ) ); ?></span>
						<div>
							<h4 class="font-bold"><?php echo esc_html( $card['title'] ); ?></h4>
							<?php if ( '' !== $card['text'] ) : ?>
								<p class="text-[15px]"><?php echo esc_html( $card['text'] ); ?></p>
							<?php endif; ?>
						</div>
					</li>
				<?php endforeach; ?>
			</ol>
		<?php endif; ?>

		<?php if ( $show_new ) : ?>
			<aside data-reveal class="mt-12 overflow-hidden rounded-2xl bg-lime sm:flex" aria-labelledby="new-title">
				<?php if ( '' !== $new_image ) : ?>
					<div class="hidden w-48 shrink-0 sm:block lg:w-56"><?php echo $new_image; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
				<?php endif; ?>
				<div class="p-6 sm:p-8">
					<h3 id="new-title" class="text-xl font-bold"><?php echo esc_html( selph_text( 'newcomer_title' ) ); ?></h3>
					<?php if ( '' !== selph_text( 'newcomer_text' ) ) : ?>
						<p class="mt-2 max-w-[70ch]"><?php echo esc_html( selph_text( 'newcomer_text' ) ); ?></p>
					<?php endif; ?>
					<?php
					$new_label = selph_text( 'newcomer_link_label' );
					$new_url   = selph_link( 'newcomer_link_url', '#events' );
					if ( '' !== $new_label ) {
						echo '<a class="link mt-3 inline-block" href="' . esc_url( $new_url ) . '">' . esc_html( $new_label ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					}
					?>
				</div>
			</aside>
		<?php endif; ?>
	</div>
</section>
