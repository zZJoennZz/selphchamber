<?php
/**
 * Numbers strip. A pair with an empty number is skipped.
 *
 * @package Selph_Theme
 */

if ( ! selph_flag( 'show_stats' ) ) {
	return;
}

$stats = [];
for ( $n = 1; $n <= 4; $n++ ) {
	$value = selph_text( "stat_{$n}_value" );
	if ( '' !== $value ) {
		$stats[] = [ $value, selph_text( "stat_{$n}_label" ) ];
	}
}
if ( ! $stats ) {
	return;
}

$cols = [ 1 => 'lg:grid-cols-1', 2 => 'lg:grid-cols-2', 3 => 'lg:grid-cols-3', 4 => 'lg:grid-cols-4' ][ count( $stats ) ];
?>
<section class="bg-deep py-12 text-white" aria-label="<?php esc_attr_e( 'The chamber at a glance', 'selph-theme' ); ?>">
	<dl class="wrap grid grid-cols-2 gap-8 text-center <?php echo esc_attr( $cols ); ?>">
		<?php foreach ( $stats as $i => [ $value, $label ] ) : ?>
			<div data-reveal style="--d:<?php echo esc_attr( number_format( $i * 0.08, 2 ) ); ?>s" class="flex flex-col-reverse">
				<dt class="mt-1"><?php echo esc_html( $label ); ?></dt>
				<dd class="font-display text-5xl font-extrabold"><?php echo esc_html( $value ); ?></dd>
			</div>
		<?php endforeach; ?>
	</dl>
</section>
