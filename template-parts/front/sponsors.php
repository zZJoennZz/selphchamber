<?php
/**
 * Partners by tier. Sponsor data and markup come from the helper plugin's
 * [selph_sponsors] shortcode. The tier list is filterable so it can follow
 * whatever tiers a chamber uses:
 *
 *   add_filter( 'selph_sponsor_tiers', fn() => [ 'presenting' => 'Presenting partner', ... ] );
 *
 * Without the plugin, sample tiers appear in Demo mode only.
 *
 * @package Selph_Theme
 */

if ( ! selph_flag( 'show_sponsors' ) ) {
	return;
}

/**
 * Tier slug => heading, in display order.
 *
 * @var array<string, string> $tiers
 */
$tiers = (array) apply_filters(
	'selph_sponsor_tiers',
	[
		'chairmans-circle' => __( 'Chairman’s Circle', 'selph-theme' ),
		'gold'             => __( 'Event partners: Gold', 'selph-theme' ),
		'silver'           => __( 'Silver', 'selph-theme' ),
		'bronze'           => __( 'Bronze', 'selph-theme' ),
	]
);

$rendered = [];
if ( selph_has_helpers() && shortcode_exists( 'selph_sponsors' ) ) {
	foreach ( $tiers as $slug => $heading ) {
		/**
		 * Maximum sponsors shown for a tier.
		 *
		 * @param int    $limit Default 12.
		 * @param string $slug  Tier slug.
		 */
		$limit = (int) apply_filters( 'selph_sponsor_tier_limit', 12, $slug );
		$html  = trim( do_shortcode( sprintf( '[selph_sponsors tier="%s" limit="%d"]', esc_attr( $slug ), $limit ) ) );
		if ( '' !== $html ) {
			$rendered[ $slug ] = [ $heading, $html ];
		}
	}
}

$demo_tiers = [];
if ( ! selph_has_helpers() && selph_demo_mode() ) {
	$demo_tiers = [
		[ __( 'Chairman’s Circle', 'selph-theme' ), 'large', [ 'Harper Hardware', 'Prairie Savings Bank', 'Lone Oak Dental', 'Cedar and Sage Cafe' ] ],
		[ __( 'Event partners: Gold', 'selph-theme' ), 'tile', [ 'Redbud Insurance Group', 'Hill Country Electric', 'First Prairie Credit Union', 'Sunrise Medical Clinic' ] ],
		[ __( 'Silver', 'selph-theme' ), 'text', [ 'Larkspur Fine Jewelry', 'Kids First Tutoring', 'Oak Ridge Realty', 'Stillwater Print Shop' ] ],
		[ __( 'Bronze', 'selph-theme' ), 'text', [ 'Sage Meadow Landscaping', 'Cedar Hollow Auto', 'Willow Lane Florist', 'Prairie Creek Title' ] ],
	];
}

if ( ! $rendered && ! $demo_tiers ) {
	return;
}
$title = selph_text( 'sponsors_title' );
?>
<section id="sponsors" class="scroll-mt-nav border-y border-ink/10 py-16 lg:py-20" <?php echo '' !== $title ? 'aria-labelledby="sp-title"' : 'aria-label="' . esc_attr__( 'Partners', 'selph-theme' ) . '"'; ?>>
	<div class="wrap">
		<?php if ( '' !== $title ) : ?>
			<h2 id="sp-title" data-reveal class="text-3xl font-extrabold text-deep sm:text-4xl"><?php echo esc_html( $title ); ?></h2>
		<?php endif; ?>
		<?php if ( '' !== selph_text( 'sponsors_intro' ) ) : ?>
			<p data-reveal style="--d:.08s" class="mt-3 max-w-[60ch] text-lg"><?php echo esc_html( selph_text( 'sponsors_intro' ) ); ?></p>
		<?php endif; ?>

		<?php foreach ( $rendered as [ $heading, $html ] ) : ?>
			<h3 class="mt-10 font-display text-xl font-bold"><?php echo esc_html( $heading ); ?></h3>
			<div data-reveal class="mt-4"><?php echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Helper plugin shortcode output. ?></div>
		<?php endforeach; ?>

		<?php foreach ( $demo_tiers as [ $heading, $style, $names ] ) : ?>
			<h3 class="mt-10 font-display text-xl font-bold"><?php echo esc_html( $heading ); ?></h3>
			<?php if ( 'text' === $style ) : ?>
				<ul data-reveal class="mt-4 flex flex-wrap gap-x-8 gap-y-2">
					<?php foreach ( $names as $name ) : ?>
						<li><span class="font-semibold"><?php echo esc_html( $name ); ?></span></li>
					<?php endforeach; ?>
				</ul>
			<?php else : ?>
				<ul data-reveal class="mt-4 grid grid-cols-2 gap-4 sm:grid-cols-4">
					<?php foreach ( $names as $name ) : ?>
						<li class="grid place-items-center rounded-xl px-3 text-center font-semibold <?php echo 'large' === $style ? 'h-24 bg-mint/60 font-display text-lg font-bold' : 'h-16 border-2 border-ink/15'; ?>"><?php echo esc_html( $name ); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		<?php endforeach; ?>
	</div>
</section>
