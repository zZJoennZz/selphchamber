<?php
/**
 * Leadership program and president card. Each half is optional.
 *
 * @package Selph_Theme
 */

$show_program   = selph_flag( 'show_leadership' ) && '' !== selph_text( 'leadership_title' );
$president_name = selph_text( 'president_name' );
$show_president = selph_flag( 'show_president' ) && '' !== $president_name;

if ( ! $show_program && ! $show_president ) {
	return;
}

$email = selph_text( 'president_email' );
$photo = selph_image( (int) selph_mod( 'president_photo' ), 'thumbnail', [ 'class' => 'h-14 w-14 shrink-0 rounded-full object-cover', 'loading' => 'lazy' ] );
$parts = preg_split( '/\s+/', $president_name ) ?: [];
$init  = '';
foreach ( array_slice( $parts, 0, 2 ) as $part ) {
	$init .= strtoupper( mb_substr( $part, 0, 1 ) );
}
?>
<section id="leadership" class="scroll-mt-nav bg-teal py-16 lg:py-20" <?php echo $show_program ? 'aria-labelledby="lead-title"' : 'aria-label="' . esc_attr__( 'Our president', 'selph-theme' ) . '"'; ?>>
	<div class="wrap grid items-center gap-8 <?php echo ( $show_program && $show_president ) ? 'lg:grid-cols-[1.4fr_1fr]' : ''; ?>">
		<?php if ( $show_program ) : ?>
			<div data-reveal>
				<h2 id="lead-title" class="text-3xl font-extrabold sm:text-4xl"><?php echo esc_html( selph_text( 'leadership_title' ) ); ?></h2>
				<?php if ( '' !== selph_text( 'leadership_text' ) ) : ?>
					<p class="mt-4 max-w-[56ch] text-lg"><?php echo esc_html( selph_text( 'leadership_text' ) ); ?></p>
				<?php endif; ?>
				<?php echo selph_btn( selph_text( 'leadership_btn_label' ), selph_link( 'leadership_url', '#contact' ), 'btn btn-primary mt-6' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
		<?php endif; ?>

		<?php if ( $show_president ) : ?>
			<div id="president" data-reveal style="--d:.12s" class="scroll-mt-nav rounded-2xl bg-white p-6 ring-1 ring-ink/10">
				<div class="flex items-center gap-4">
					<?php if ( '' !== $photo ) : ?>
						<?php echo $photo; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<?php else : ?>
						<span aria-hidden="true" class="grid h-14 w-14 shrink-0 place-items-center rounded-full bg-deep font-display text-xl font-bold text-white"><?php echo esc_html( $init ); ?></span>
					<?php endif; ?>
					<div>
						<h3 class="font-display text-xl font-bold"><?php echo esc_html( $president_name ); ?></h3>
						<?php if ( '' !== selph_text( 'president_role' ) ) : ?>
							<p class="text-sm"><?php echo esc_html( selph_text( 'president_role' ) ); ?></p>
						<?php endif; ?>
					</div>
				</div>
				<?php if ( '' !== selph_text( 'president_text' ) ) : ?>
					<p class="mt-4 text-[15px]"><?php echo esc_html( selph_text( 'president_text' ) ); ?></p>
				<?php endif; ?>
				<?php if ( '' !== $email && is_email( $email ) && '' !== selph_text( 'president_btn_label' ) ) : ?>
					<a class="btn btn-quiet mt-4" href="mailto:<?php echo esc_attr( antispambot( $email ) ); ?>?subject=<?php echo esc_attr( rawurlencode( selph_text( 'president_btn_label' ) ) ); ?>"><?php echo esc_html( selph_text( 'president_btn_label' ) ); ?></a>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
