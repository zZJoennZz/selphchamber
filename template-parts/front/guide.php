<?php
/**
 * Community guide promo.
 *
 * @package Selph_Theme
 */

if ( ! selph_flag( 'show_guide' ) ) {
	return;
}
$title = selph_text( 'guide_title' );
if ( '' === $title ) {
	return;
}

$cover_img   = selph_image( (int) selph_mod( 'guide_image' ), 'medium', [ 'class' => 'h-72 w-auto rounded-xl shadow-xl ring-1 ring-ink/20', 'loading' => 'lazy' ] );
$cover_title = selph_text( 'guide_cover_title' );
$has_cover   = '' !== $cover_img || '' !== $cover_title;
$text        = selph_text( 'guide_text' );
?>
<section id="guide" class="scroll-mt-nav py-16 lg:py-20" aria-labelledby="guide-title">
	<div class="wrap">
		<div class="grid items-center gap-10 <?php echo $has_cover ? 'lg:grid-cols-[auto_1fr]' : ''; ?>">
			<?php if ( $has_cover ) : ?>
				<div data-reveal class="mx-auto">
					<?php if ( '' !== $cover_img ) : ?>
						<?php echo $cover_img; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<?php else : ?>
						<div aria-hidden="true" class="flex h-72 w-52 flex-col justify-between rounded-l-md rounded-r-2xl bg-deep p-5 text-white shadow-xl ring-1 ring-ink/20 transition-transform duration-300 hover:-rotate-2 hover:scale-105">
							<span class="font-display text-sm font-semibold"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></span>
							<span class="font-display text-3xl font-extrabold leading-tight"><?php echo esc_html( $cover_title ); ?></span>
							<span class="h-2 w-16 rounded bg-sky"></span>
						</div>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<div data-reveal style="--d:.1s">
				<h2 id="guide-title" class="text-3xl font-extrabold text-deep sm:text-4xl"><?php echo esc_html( $title ); ?></h2>
				<?php if ( '' !== $text ) : ?>
					<p class="mt-4 max-w-[58ch] text-lg"><?php echo esc_html( $text ); ?></p>
				<?php endif; ?>
				<?php echo selph_btn( selph_text( 'guide_btn_label' ), selph_link( 'guide_url', '#economic-development' ), 'btn btn-primary mt-6' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
		</div>
	</div>
</section>
