<?php
/**
 * Site footer: contact, three menus, social links, legal line.
 *
 * @package Selph_Theme
 */

$selph_demo     = selph_demo_mode();
$selph_name     = get_bloginfo( 'name' );
$selph_address  = selph_lines( selph_text( 'contact_address' ) );
$selph_hours    = selph_lines( selph_text( 'contact_hours' ) );
$selph_phone    = selph_contact_phone();
$selph_email    = selph_text( 'contact_email' );
$selph_social   = selph_social_links();
$selph_link_cls = 'inline-block py-1 underline underline-offset-4 transition-colors hover:text-lime';

$selph_involved = $selph_demo ? [
	[ __( 'Become an ambassador', 'selph-theme' ), '#' ],
	[ __( 'Program guidelines', 'selph-theme' ), '#' ],
	[ __( 'Volunteer sign up', 'selph-theme' ), '#' ],
	[ __( 'Leadership program', 'selph-theme' ), selph_anchor( '#leadership' ) ],
] : [];

$selph_quick = [
	[ __( 'Member login', 'selph-theme' ), selph_text( 'login_url' ) ],
	[ __( 'Event calendar', 'selph-theme' ), selph_link( 'calendar_url', selph_anchor( '#events' ) ) ],
	[ __( 'Member directory', 'selph-theme' ), selph_link( 'directory_url', selph_anchor( '#directory' ) ) ],
	[ __( 'Hot deals', 'selph-theme' ), selph_text( 'deals_url' ) ],
	[ __( 'Job board', 'selph-theme' ), selph_text( 'jobs_url' ) ],
];

$selph_legal = $selph_demo ? [
	[ __( 'Accessibility statement', 'selph-theme' ), '#' ],
	[ __( 'Report a website problem', 'selph-theme' ), '#' ],
	[ __( 'Privacy policy', 'selph-theme' ), '#' ],
	[ __( 'Terms and conditions', 'selph-theme' ), '#' ],
] : [];
?>
<footer id="contact" class="scroll-mt-nav bg-ink text-white">
	<div class="wrap grid gap-10 py-12 md:grid-cols-2 lg:grid-cols-4">
		<div>
			<h2 class="font-display text-xl font-extrabold"><?php echo esc_html( $selph_name ); ?></h2>
			<address class="mt-3 not-italic">
				<?php foreach ( $selph_address as $selph_line ) : ?>
					<?php echo esc_html( $selph_line ); ?><br>
				<?php endforeach; ?>
				<?php if ( '' !== $selph_phone ) : ?>
					<a class="<?php echo esc_attr( $selph_link_cls ); ?>" href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $selph_phone ) ); ?>"><?php echo esc_html( $selph_phone ); ?></a><br>
				<?php endif; ?>
				<?php if ( '' !== $selph_email && is_email( $selph_email ) ) : ?>
					<a class="<?php echo esc_attr( $selph_link_cls ); ?>" href="mailto:<?php echo esc_attr( antispambot( $selph_email ) ); ?>"><?php echo esc_html( antispambot( $selph_email ) ); ?></a>
				<?php endif; ?>
			</address>
			<?php if ( $selph_hours ) : ?>
				<p class="mt-3 text-sm">
					<?php foreach ( $selph_hours as $selph_line ) : ?>
						<?php echo esc_html( $selph_line ); ?><br>
					<?php endforeach; ?>
				</p>
			<?php endif; ?>
		</div>

		<?php if ( has_nav_menu( 'footer_involved' ) || $selph_involved ) : ?>
			<nav aria-label="<?php esc_attr_e( 'Get involved', 'selph-theme' ); ?>">
				<h2 class="font-display text-lg font-bold"><?php esc_html_e( 'Get involved', 'selph-theme' ); ?></h2>
				<div class="mt-3"><?php selph_flat_menu( 'footer_involved', $selph_link_cls, $selph_involved ); ?></div>
			</nav>
		<?php endif; ?>

		<nav aria-label="<?php esc_attr_e( 'Quick links', 'selph-theme' ); ?>">
			<h2 class="font-display text-lg font-bold"><?php esc_html_e( 'Quick links', 'selph-theme' ); ?></h2>
			<div class="mt-3"><?php selph_flat_menu( 'footer_quick', $selph_link_cls, $selph_quick ); ?></div>
		</nav>

		<?php if ( $selph_social ) : ?>
			<div>
				<h2 class="font-display text-lg font-bold"><?php esc_html_e( 'Stay connected', 'selph-theme' ); ?></h2>
				<ul class="mt-3 flex flex-wrap gap-3">
					<?php foreach ( $selph_social as $selph_item ) : ?>
						<li>
							<a aria-label="<?php echo esc_attr( $selph_item['label'] ); ?>" href="<?php echo esc_url( $selph_item['url'] ); ?>" class="grid h-11 w-11 place-items-center rounded-full border-2 border-white/60 transition-colors hover:bg-white hover:text-ink">
								<svg aria-hidden="true" viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><?php echo $selph_item['svg']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Theme constant path data. ?></svg>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endif; ?>
	</div>

	<div class="border-t border-white/20">
		<div class="wrap flex flex-wrap items-center justify-between gap-x-6 gap-y-1 py-4 text-sm">
			<p>
				<?php
				/* translators: 1: year, 2: site name. */
				printf( esc_html__( 'Copyright %1$s %2$s. All rights reserved.', 'selph-theme' ), esc_html( wp_date( 'Y' ) ), esc_html( $selph_name ) );
				?>
			</p>
			<nav aria-label="<?php esc_attr_e( 'Legal', 'selph-theme' ); ?>">
				<?php selph_flat_menu( 'footer_legal', $selph_link_cls, $selph_legal, 'flex flex-wrap gap-x-5' ); ?>
			</nav>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
