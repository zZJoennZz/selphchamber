<?php
/**
 * Template for standard WordPress pages.
 *
 * The theme owns the page hero and breadcrumb navigation. The page body is
 * rendered through the_content() so Gutenberg, Elementor, and other
 * compatible page builders can control the main content area.
 *
 * @package Selph_Theme
 */

get_header();

if ( have_posts() ) :
	while ( have_posts() ) :
		the_post();

		$page_id       = get_the_ID();
		$thumbnail_id  = get_post_thumbnail_id( $page_id );
		$hero_image    = selph_image(
			$thumbnail_id,
			'full',
			[
				'class'         => 'page-hero__image',
				'alt'           => '',
				'loading'       => 'eager',
				'fetchpriority' => 'high',
				'decoding'      => 'async',
			]
		);
		$page_title    = get_the_title( $page_id );
		$custom_header = get_post_meta( $page_id, '_selph_page_header', true );
		$hero_heading  = is_string( $custom_header ) && '' !== trim( $custom_header )
			? $custom_header
			: $page_title;
		$page_subheader = get_post_meta( $page_id, '_selph_page_subheader', true );
		$ancestor_ids   = array_reverse( get_post_ancestors( $page_id ) );
		?>
		<main id="main" class="selph-page">
			<section class="page-hero" aria-labelledby="page-title">
				<div class="page-hero__media" aria-hidden="true">
					<?php if ( '' !== $hero_image ) : ?>
						<?php echo $hero_image; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- WordPress attachment markup. ?>
						<div class="page-hero__overlay"></div>
					<?php else : ?>
						<div class="page-hero__fallback"></div>
					<?php endif; ?>
				</div>

				<div class="wrap page-hero__inner">
					<nav class="breadcrumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'selph-theme' ); ?>">
						<ol class="breadcrumbs__list">
							<li class="breadcrumbs__item">
								<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'selph-theme' ); ?></a>
							</li>

							<?php foreach ( $ancestor_ids as $ancestor_id ) : ?>
								<li class="breadcrumbs__item">
									<a href="<?php echo esc_url( get_permalink( $ancestor_id ) ); ?>"><?php echo esc_html( get_the_title( $ancestor_id ) ); ?></a>
								</li>
							<?php endforeach; ?>

							<li class="breadcrumbs__item breadcrumbs__item--current" aria-current="page">
								<span><?php echo esc_html( $page_title ); ?></span>
							</li>
						</ol>
					</nav>

					<h1 id="page-title" class="page-hero__title"><?php echo esc_html( $hero_heading ); ?></h1>

					<?php if ( is_string( $page_subheader ) && '' !== trim( $page_subheader ) ) : ?>
						<p class="page-hero__subheader"><?php echo esc_html( $page_subheader ); ?></p>
					<?php endif; ?>
				</div>
			</section>

			<div class="page-content">
				<?php
				// Keep the standard content pipeline for Gutenberg and page builders.
				the_content();

				wp_link_pages(
					[
						'before' => '<nav class="page-links" aria-label="' . esc_attr__( 'Page sections', 'selph-theme' ) . '"><span>' . esc_html__( 'Pages:', 'selph-theme' ) . '</span>',
						'after'  => '</nav>',
					]
				);
				?>
			</div>
		</main>
		<?php
	endwhile;
endif;

get_footer();
