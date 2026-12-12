<?php
/**
 * Site header: concept banner, plugin alert hook, top bar, main navigation.
 *
 * @package Selph_Theme
 */

$selph_banner = selph_text( 'concept_banner_text' );
$selph_phone  = selph_contact_phone();
$selph_show_topbar = ! get_theme_mod( 'selph_topbar_hide', false );
$selph_cta1        = selph_header_cta( 1 );
$selph_cta2        = selph_header_cta( 2 );

// Top bar fallback links when no menu is assigned: only links that have a destination.
$selph_topbar_fallback = [
	[ __( 'Member login', 'selph-theme' ), selph_text( 'login_url' ) ?: ( selph_demo_mode() ? '#' : '' ) ],
	[ __( 'Event calendar', 'selph-theme' ), selph_link( 'calendar_url', selph_anchor( '#events' ) ) ],
	[ __( 'Hot deals', 'selph-theme' ), selph_text( 'deals_url' ) ?: ( selph_demo_mode() ? '#' : '' ) ],
	[ __( 'Job board', 'selph-theme' ), selph_text( 'jobs_url' ) ?: ( selph_demo_mode() ? '#' : '' ) ],
];
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<script>document.documentElement.classList.add('js');</script>
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'bg-white' ); ?>>
<?php wp_body_open(); ?>

<a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[60] focus:rounded-lg focus:bg-ink focus:px-4 focus:py-3 focus:text-white"><?php esc_html_e( 'Skip to main content', 'selph-theme' ); ?></a>

<?php if ( '' !== $selph_banner ) : ?>
	<div class="bg-lime text-ink">
		<p class="wrap py-2 text-sm font-medium"><?php echo esc_html( $selph_banner ); ?></p>
	</div>
<?php endif; ?>

<?php
/**
 * Hook for site-wide notices. The helper plugin can print its alert here:
 * add_action( 'selph_before_header', 'my_plugin_render_alert' );
 */
do_action( 'selph_before_header' );
?>

<?php if ( $selph_show_topbar && ( '' !== $selph_phone || has_nav_menu( 'topbar_left' ) || has_nav_menu( 'topbar_right' ) || array_filter( $selph_topbar_fallback, static fn( $i ) => '' !== $i[1] ) ) ) : ?>
	<div class="bg-ink text-sm text-white">
		<div class="wrap flex flex-wrap items-center justify-between gap-x-6 gap-y-1 py-1">
			<div class="flex flex-wrap items-center gap-x-5">
				<?php if ( '' !== $selph_phone ) : ?>
					<a class="inline-block py-2 font-semibold underline-offset-4 hover:underline" href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $selph_phone ) ); ?>"><?php echo esc_html( $selph_phone ); ?></a>
				<?php endif; ?>
				<?php selph_flat_menu( 'topbar_left', 'inline-block py-2 underline-offset-4 hover:underline', [], 'flex flex-wrap items-center gap-x-5' ); ?>
			</div>
			<nav aria-label="<?php esc_attr_e( 'Utility', 'selph-theme' ); ?>">
				<?php selph_flat_menu( 'topbar_right', 'inline-block py-2 underline-offset-4 hover:underline', $selph_topbar_fallback, 'flex flex-wrap items-center gap-x-5' ); ?>
			</nav>
		</div>
	</div>
<?php endif; ?>

<header id="site-header">
	<div class="wrap flex flex-wrap items-center justify-between gap-x-4 gap-y-2 py-3 lg:py-4">
		<?php echo selph_site_logo(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Builder escapes its output. ?>

		<button id="menu-btn" type="button" class="menu-btn-border inline-flex min-h-[48px] items-center gap-3 rounded-lg border-2 px-4 font-semibold lg:hidden" aria-expanded="false" aria-controls="site-nav">
			<span class="hamburger-icon block" aria-hidden="true"><span></span><span></span><span></span></span>
			<span class="label"><?php esc_html_e( 'Menu', 'selph-theme' ); ?></span>
		</button>

		<nav id="site-nav" aria-label="<?php esc_attr_e( 'Main', 'selph-theme' ); ?>" class="hidden w-full data-[open=true]:block lg:block lg:w-auto">
			<div class="flex flex-col lg:flex-row lg:items-center lg:gap-x-4">
				<?php
				wp_nav_menu(
					[
						'theme_location' => 'primary',
						'container'      => false,
						'depth'          => 2,
						'items_wrap'     => '<ul id="%1$s" class="%2$s">%3$s</ul>',
						'menu_class'     => Selph_Walker_Primary::ROOT_CLASS,
						'menu_id'        => 'primary-menu',
						'walker'         => new Selph_Walker_Primary(),
						'fallback_cb'    => 'selph_primary_menu_fallback',
					]
				);
				?>
				<?php if ( $selph_cta1 || $selph_cta2 ) : ?>
					<ul class="flex flex-col gap-3 px-1 py-4 lg:flex-row lg:gap-2 lg:px-0 lg:py-0">
						<?php foreach ( array_filter( [ $selph_cta2, $selph_cta1 ] ) as $selph_cta ) : ?>
							<li><a class="<?php echo esc_attr( $selph_cta['class'] ); ?> w-full lg:w-auto" href="<?php echo esc_url( $selph_cta['url'] ); ?>"><?php echo esc_html( $selph_cta['label'] ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
		</nav>
	</div>
</header>
