<?php
/**
 * News and spotlights.
 *  - Spotlights: from the helper plugin shortcode [selph_spotlights] (demo cards only in Demo mode).
 *  - Latest news: regular Posts.
 *  - New members: one per line in Customizer.
 *
 * @package Selph_Theme
 */

if ( ! selph_flag( 'show_news' ) ) {
	return;
}

$demo      = selph_demo_mode();
$spotlight = '';
if ( selph_has_helpers() && shortcode_exists( 'selph_spotlights' ) ) {
	$spotlight = trim( do_shortcode( '[selph_spotlights limit="2"]' ) );
}

$demo_spotlights = [];
if ( '' === $spotlight && $demo ) {
	$demo_spotlights = [
		[ __( 'Member of the month', 'selph-theme' ), 'HH', 'Harper Hardware', __( 'Four generations of neighbors have bought their first hammer here.', 'selph-theme' ) ],
		[ __( 'Ambassador of the month', 'selph-theme' ), 'DO', 'Daniel Ortiz', __( 'Prairie Savings Bank. He has welcomed more than 20 new members this year.', 'selph-theme' ) ],
	];
}

$posts = get_posts(
	[
		'numberposts'         => 3,
		'ignore_sticky_posts' => true,
		'suppress_filters'    => false,
	]
);
$news = [];
foreach ( $posts as $post_item ) {
	$news[] = [ get_the_date( 'M j', $post_item ), get_the_title( $post_item ), get_permalink( $post_item ) ];
}
if ( ! $news && $demo ) {
	$news = [
		[ wp_date( 'M j', time() - ( 5 * DAY_IN_SECONDS ) ), __( 'Ribbon cutting at Cedar and Sage Cafe', 'selph-theme' ), '#events' ],
		[ wp_date( 'M j', time() - ( 11 * DAY_IN_SECONDS ) ), __( 'Holiday parade entries are now open', 'selph-theme' ), '#events' ],
		[ wp_date( 'M j', time() - ( 18 * DAY_IN_SECONDS ) ), __( 'Chamber welcomes five new members', 'selph-theme' ), '#join' ],
	];
}

$members = selph_lines( selph_text( 'news_new_members' ) );

if ( '' === $spotlight && ! $demo_spotlights && ! $news && ! $members ) {
	return;
}

$card  = 'rounded-2xl bg-white p-6 ring-1 ring-ink/10 transition duration-200 hover:-translate-y-1 hover:shadow-md';
$title = selph_text( 'news_title' );
?>
<section id="news" class="scroll-mt-nav bg-mint/50 py-16 lg:py-20" <?php echo '' !== $title ? 'aria-labelledby="news-title"' : 'aria-label="' . esc_attr__( 'News and spotlights', 'selph-theme' ) . '"'; ?>>
	<div class="wrap">
		<?php if ( '' !== $title ) : ?>
			<h2 id="news-title" data-reveal class="text-3xl font-extrabold sm:text-4xl"><?php echo esc_html( $title ); ?></h2>
		<?php endif; ?>

		<div data-reveal style="--d:.1s" class="mt-8 grid gap-5 md:grid-cols-2 lg:grid-cols-4">
			<?php if ( '' !== $spotlight ) : ?>
				<div class="md:col-span-2"><?php echo $spotlight; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Helper plugin shortcode output. ?></div>
			<?php endif; ?>

			<?php foreach ( $demo_spotlights as [ $badge, $initials, $name, $blurb ] ) : ?>
				<div class="<?php echo esc_attr( $card ); ?>">
					<p class="inline-block rounded-full bg-lime px-3 py-1 text-sm font-semibold"><?php echo esc_html( $badge ); ?></p>
					<div class="mt-4 flex items-center gap-4">
						<span aria-hidden="true" class="grid h-14 w-14 shrink-0 place-items-center rounded-full bg-deep font-display text-xl font-bold text-white"><?php echo esc_html( $initials ); ?></span>
						<h3 class="font-display text-xl font-bold leading-tight"><?php echo esc_html( $name ); ?></h3>
					</div>
					<p class="mt-3 text-[15px]"><?php echo esc_html( $blurb ); ?></p>
				</div>
			<?php endforeach; ?>

			<?php if ( $news ) : ?>
				<div class="<?php echo esc_attr( $card ); ?>">
					<h3 class="font-display text-xl font-bold"><?php echo esc_html( selph_text( 'news_posts_title' ) ?: __( 'Latest news', 'selph-theme' ) ); ?></h3>
					<ul class="mt-2 divide-y divide-ink/10">
						<?php foreach ( $news as [ $date, $headline, $url ] ) : ?>
							<li class="py-2"><span class="block text-sm"><?php echo esc_html( $date ); ?></span><a class="link" href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $headline ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endif; ?>

			<?php if ( $members ) : ?>
				<div class="<?php echo esc_attr( $card ); ?>">
					<h3 class="font-display text-xl font-bold"><?php echo esc_html( selph_text( 'news_new_members_title' ) ?: __( 'Welcome new members', 'selph-theme' ) ); ?></h3>
					<ul class="mt-2 divide-y divide-ink/10 text-[15px]">
						<?php foreach ( $members as $member ) : ?>
							<li class="py-2"><?php echo esc_html( $member ); ?></li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
