<?php
/**
 * Communities served, from Communities in the admin menu.
 *
 * @package Selph_Theme
 */

if ( ! selph_flag( 'show_communities' ) ) {
	return;
}
$items = selph_get_communities();
if ( ! $items ) {
	return;
}
$title = selph_text( 'communities_title' );
$tile  = 'group flex h-full flex-col items-center gap-3 rounded-2xl border-2 border-ink/15 p-5 text-center font-semibold transition duration-200';
?>
<section id="communities" class="scroll-mt-nav pb-16 lg:pb-20" <?php echo '' !== $title ? 'aria-labelledby="communities-title"' : 'aria-label="' . esc_attr__( 'Communities', 'selph-theme' ) . '"'; ?>>
	<div class="wrap">
		<?php if ( '' !== $title ) : ?>
			<h2 id="communities-title" data-reveal class="text-3xl font-extrabold text-deep sm:text-4xl"><?php echo esc_html( $title ); ?></h2>
		<?php endif; ?>
		<ul data-reveal style="--d:.1s" class="mt-6 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-6">
			<?php foreach ( $items as $item ) : ?>
				<?php
				$logo    = selph_image( $item['logo_id'], 'thumbnail', [ 'class' => 'h-14 w-14 object-contain', 'alt' => '', 'loading' => 'lazy' ] );
				$classes = $tile . ( '' !== $item['url'] ? ' hover:-translate-y-1 hover:border-deep hover:bg-mint/40' : '' );
				?>
				<li>
					<?php echo '' !== $item['url'] ? '<a href="' . esc_url( $item['url'] ) . '" class="' . esc_attr( $classes ) . '">' : '<div class="' . esc_attr( $classes ) . '">'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<?php if ( '' !== $logo ) : ?>
							<?php echo $logo; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<?php else : ?>
							<span aria-hidden="true" class="grid h-14 w-14 place-items-center rounded-full bg-teal font-display text-xl font-bold transition-transform duration-300 group-hover:scale-110"><?php echo esc_html( strtoupper( mb_substr( $item['name'], 0, 1 ) ) ); ?></span>
						<?php endif; ?>
						<?php echo esc_html( $item['name'] ); ?>
					<?php echo '' !== $item['url'] ? '</a>' : '</div>'; ?>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
