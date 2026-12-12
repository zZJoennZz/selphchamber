
<?php
/**
 * Template Name: Selph Homepage
 * Template Post Type: page
 *
 * Custom homepage template.
 * The Hero remains theme-managed.
 * All content below the Hero is Elementor-managed.
 *
 * @package Selph_Theme
 */

get_header();
?>

<main id="main" class="selph-homepage">

	<?php
	// Preserve the existing theme-managed Hero.
	get_template_part( 'template-parts/front/hero' );

	// Render Elementor-managed page content.
	if ( have_posts() ) :
		while ( have_posts() ) :
			the_post();

			the_content();

		endwhile;
	endif;
	?>

</main>

<?php
get_footer();
