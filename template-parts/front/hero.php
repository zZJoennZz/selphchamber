<?php
/**
 * Hero. Content comes from Customizer > Front Page: Hero (class-selph-customizer-hero.php).
 *
 * @package Selph_Theme
 */

$img_id  = (int) get_theme_mod( 'selph_hero_image_id', 0 );
$img_alt = (string) get_theme_mod( 'selph_hero_image_alt', '' );
$overlay = max( 0, min( 100, (int) get_theme_mod( 'selph_hero_overlay', 85 ) ) );
$eyebrow = (string) get_theme_mod( 'selph_hero_eyebrow', __( 'Your business community', 'selph-theme' ) );
$title   = (string) get_theme_mod( 'selph_hero_title', __( 'Where local businesses grow together.', 'selph-theme' ) );
$desc    = (string) get_theme_mod( 'selph_hero_description', '' );

$btn1 = [
	'label' => (string) get_theme_mod( 'selph_hero_btn1_label', __( 'Join the chamber', 'selph-theme' ) ),
	'url'   => (string) selph_hero_button_url( 1 ),
	'style' => (string) get_theme_mod( 'selph_hero_btn1_style', 'primary' ),
];
$btn2 = [
	'label' => (string) get_theme_mod( 'selph_hero_btn2_label', __( 'See upcoming events', 'selph-theme' ) ),
	'url'   => (string) selph_hero_button_url( 2 ),
	'style' => (string) get_theme_mod( 'selph_hero_btn2_style', 'light' ),
];

$image = selph_image(
	$img_id,
	'full',
	[
		'class'         => 'h-full w-full object-cover object-center',
		'alt'           => $img_alt,
		'loading'       => 'eager',
		'fetchpriority' => 'high',
	]
);
$overlay_css = sprintf( '--hero-a-start:%d%%;--hero-a-end:%d%%;', $overlay, max( 0, $overlay - 20 ) );
?>
<section id="hero" class="relative min-h-[70vh] overflow-hidden" aria-labelledby="hero-title">
	<div class="absolute inset-0">
		<?php if ( '' !== $image ) : ?>
			<?php echo $image; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image output. ?>
			<div class="hero-overlay absolute inset-0" style="<?php echo esc_attr( $overlay_css ); ?>"></div>
		<?php else : ?>
			<div class="absolute inset-0 bg-linear-to-br from-deep to-ink"></div>
		<?php endif; ?>
		<div class="absolute inset-0 bg-linear-to-t from-ink/50 via-transparent to-ink/30"></div>
	</div>

	<div class="hero-inner wrap relative grid items-center gap-10 pb-20 lg:grid-cols-[1.15fr_1fr] lg:pb-28">
		<div>
			<?php if ( '' !== trim( $eyebrow ) ) : ?>
				<p class="hero-in d1 text-sm font-semibold uppercase tracking-[0.18em] text-teal"><?php echo esc_html( $eyebrow ); ?></p>
			<?php endif; ?>

			<h1 id="hero-title" class="hero-in d1 mt-3 max-w-[16ch] text-4xl font-extrabold leading-[1.05] text-white sm:text-5xl lg:text-6xl"><?php echo esc_html( $title ); ?></h1>

			<?php if ( '' !== trim( $desc ) ) : ?>
				<div class="hero-in d2 mt-6 max-w-[56ch] text-lg text-white/90"><?php echo wp_kses_post( $desc ); ?></div>
			<?php endif; ?>

			<div class="hero-in d3 mt-8 flex flex-wrap gap-4">
				<?php
				echo selph_btn( $btn1['label'], $btn1['url'], 'btn btn-' . sanitize_html_class( $btn1['style'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				echo selph_btn( $btn2['label'], $btn2['url'], 'btn btn-' . sanitize_html_class( $btn2['style'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				?>
			</div>
		</div>

		<?php selph_render_hero_panel(); ?>
	</div>
</section>
