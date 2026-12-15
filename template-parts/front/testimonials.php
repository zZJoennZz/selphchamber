<?php
/**
 * Testimonials carousel. Dots are generated in main.js from the real slides,
 * and the controls hide when there is only one testimonial.
 *
 * @package Selph_Theme
 */

if ( ! selph_flag( 'show_testimonials' ) ) {
	return;
}
$items = selph_get_testimonials();
if ( ! $items ) {
	return;
}
$title = selph_text( 'testimonials_title' );
?>
<section class="bg-lime py-16 lg:py-20" <?php echo '' !== $title ? 'aria-labelledby="quote-title"' : 'aria-label="' . esc_attr__( 'Testimonials', 'selph-theme' ) . '"'; ?>>
	<div class="wrap max-w-4xl" data-carousel-scope>
		<?php if ( '' !== $title ) : ?>
			<h2 id="quote-title" data-reveal class="text-3xl font-extrabold sm:text-4xl"><?php echo esc_html( $title ); ?></h2>
		<?php endif; ?>

		<div data-carousel role="group" aria-roledescription="carousel" aria-label="<?php esc_attr_e( 'Member testimonials', 'selph-theme' ); ?>" aria-live="polite" class="mt-8 min-h-[13rem]">
			<?php foreach ( $items as $item ) : ?>
				<figure data-slide class="hero-in">
					<blockquote class="font-display text-2xl font-bold leading-snug sm:text-3xl"><?php echo wp_kses_post( wpautop( $item['content'] ) ); ?></blockquote>
					<figcaption class="mt-5 text-lg">
						<strong><?php if ( '' !== $item['url'] ) : ?><a class="link" href="<?php echo esc_url( $item['url'] ); ?>"><?php endif; ?><?php echo esc_html( $item['name'] ); ?><?php if ( '' !== $item['url'] ) : ?></a><?php endif; ?></strong><?php echo '' !== $item['person_title'] ? ', ' . esc_html( $item['person_title'] ) : ''; ?>
					</figcaption>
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