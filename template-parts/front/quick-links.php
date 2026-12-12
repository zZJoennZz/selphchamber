<?php
/**
 * Quick links: tiles from Chamber Cards > group "quick-link".
 *
 * @package Selph_Theme
 */

if ( ! selph_flag( 'show_quick' ) ) {
	return;
}
$cards = selph_get_cards( 'quick-link' );
if ( ! $cards ) {
	return;
}
$title = selph_text( 'quick_title' );
$intro = selph_text( 'quick_intro' );
?>
<section id="quick-links" class="scroll-mt-nav py-14 lg:py-16" <?php echo '' !== $title ? 'aria-labelledby="quick-title"' : 'aria-label="' . esc_attr__( 'Quick links', 'selph-theme' ) . '"'; ?>>
	<div class="wrap">
		<?php if ( '' !== $title || '' !== $intro ) : ?>
			<div class="max-w-2xl">
				<?php if ( '' !== $title ) : ?>
					<h2 id="quick-title" data-reveal class="text-3xl font-extrabold text-deep sm:text-4xl"><?php echo esc_html( $title ); ?></h2>
				<?php endif; ?>
				<?php if ( '' !== $intro ) : ?>
					<p data-reveal style="--d:.06s" class="mt-3 text-lg text-ink/80"><?php echo esc_html( $intro ); ?></p>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<ul class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
			<?php foreach ( $cards as $i => $card ) : ?>
				<?php
				$tile = 'group flex h-full flex-col rounded-2xl border border-ink/10 bg-white p-6 shadow-sm ring-1 ring-ink/5 transition duration-200';
				$tile .= '' !== $card['url'] ? ' hover:-translate-y-1 hover:border-deep/20 hover:shadow-md' : '';
				?>
				<li data-reveal style="--d:<?php echo esc_attr( number_format( ( $i % 4 ) * 0.05, 2 ) ); ?>s">
					<?php echo '' !== $card['url'] ? '<a href="' . esc_url( $card['url'] ) . '" class="' . esc_attr( $tile ) . '">' : '<div class="' . esc_attr( $tile ) . '">'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<?php if ( '' !== $card['icon'] ) : ?>
							<span class="mb-5 grid h-12 w-12 place-items-center rounded-xl text-ink transition-transform duration-300 group-hover:scale-110 <?php echo esc_attr( selph_tone_class( $card['tone'] ) ); ?>"><?php echo selph_icon( $card['icon'], 'h-6 w-6' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<?php endif; ?>
						<span class="font-display text-lg font-bold leading-tight"><?php echo esc_html( $card['title'] ); ?></span>
						<?php if ( '' !== $card['text'] ) : ?>
							<span class="mt-1.5 text-sm text-ink/75"><?php echo esc_html( $card['text'] ); ?></span>
						<?php endif; ?>
					<?php echo '' !== $card['url'] ? '</a>' : '</div>'; ?>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
