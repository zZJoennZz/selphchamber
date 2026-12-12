<?php
/**
 * Member directory search. The membership system owns the real directory, so
 * the form sends visitors to its URL (Customizer > Key Links).
 *
 * @package Selph_Theme
 */

if ( ! selph_flag( 'show_directory' ) ) {
	return;
}

$dir_url = selph_text( 'directory_url' );
if ( '' === $dir_url && ! selph_demo_mode() ) {
	return; // Nowhere real to send the search.
}

$action = '' !== $dir_url ? $dir_url : home_url( '/' );
/**
 * Query parameter the directory expects. Varies by membership software.
 *
 * @param string $param Default "q" for an external directory, "s" for WordPress search.
 */
$param      = (string) apply_filters( 'selph_directory_search_param', '' !== $dir_url ? 'q' : 's' );
$title      = selph_text( 'directory_title' );
$categories = selph_pairs( selph_text( 'directory_categories' ) );
?>
<section id="directory" class="scroll-mt-nav py-16 lg:py-20" <?php echo '' !== $title ? 'aria-labelledby="dir-title"' : 'aria-label="' . esc_attr__( 'Member directory', 'selph-theme' ) . '"'; ?>>
	<div class="wrap">
		<?php if ( '' !== $title ) : ?>
			<h2 data-reveal id="dir-title" class="text-3xl font-extrabold text-deep sm:text-4xl"><?php echo esc_html( $title ); ?></h2>
		<?php endif; ?>

		<form data-reveal style="--d:.08s" role="search" action="<?php echo esc_url( $action ); ?>" method="get" class="mt-6 flex max-w-2xl flex-col gap-3 sm:flex-row sm:items-end">
			<div class="flex-1">
				<label for="dir-q" class="block font-semibold"><?php echo esc_html( selph_text( 'directory_label' ) ?: __( 'Search the directory', 'selph-theme' ) ); ?></label>
				<input id="dir-q" name="<?php echo esc_attr( $param ); ?>" type="search" placeholder="<?php esc_attr_e( 'For example, plumber or bakery', 'selph-theme' ); ?>" class="mt-1 min-h-[48px] w-full rounded-lg border-2 border-ink/60 bg-white px-4 text-base transition-colors placeholder:text-ink/60 focus:border-deep">
			</div>
			<button type="submit" class="btn btn-primary"><?php esc_html_e( 'Search the directory', 'selph-theme' ); ?></button>
		</form>

		<?php if ( $categories ) : ?>
			<ul data-reveal style="--d:.16s" id="categories" class="scroll-mt-nav mt-8 flex flex-wrap gap-3" aria-label="<?php esc_attr_e( 'Popular categories', 'selph-theme' ); ?>">
				<?php foreach ( $categories as [ $label, $url ] ) : ?>
					<li><a class="inline-flex min-h-[44px] items-center rounded-full border-2 border-ink/30 px-4 font-semibold transition duration-200 hover:-translate-y-0.5 hover:border-ink hover:bg-mint" href="<?php echo esc_url( '' !== $url ? $url : ( '' !== $dir_url ? $dir_url : '#directory' ) ); ?>"><?php echo esc_html( $label ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>
</section>
