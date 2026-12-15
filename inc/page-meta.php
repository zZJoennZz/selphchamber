<?php
/**
 * Page-specific editing fields.
 *
 * @package Selph_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the page hero text meta boxes.
 */
function selph_register_page_hero_meta_boxes(): void {
	add_meta_box(
		'selph-theme-page-hero-header',
		__( 'Page Hero Header', 'selph-theme' ),
		'selph_render_page_header_meta_box',
		'page',
		'normal',
		'high'
	);

	add_meta_box(
		'selph-page-subheader',
		__( 'Page Hero Subheader', 'selph-theme' ),
		'selph_render_page_subheader_meta_box',
		'page',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes_page', 'selph_register_page_hero_meta_boxes' );

/**
 * Render the custom page hero header field.
 *
 * @param WP_Post $post Current page.
 */
function selph_render_page_header_meta_box( WP_Post $post ): void {
	$value = get_post_meta( $post->ID, '_selph_page_header', true );

	wp_nonce_field( 'selph_save_page_header', 'selph_page_header_nonce' );
	?>
	<p>
		<label for="selph-page-header-input">
			<?php esc_html_e( 'Header text', 'selph-theme' ); ?>
		</label>
	</p>
	<input
		type="text"
		id="selph-page-header-input"
		name="selph_page_header"
		class="widefat"
		value="<?php echo esc_attr( $value ); ?>"
		aria-describedby="selph-page-header-description"
	/>
	<p class="description" id="selph-page-header-description">
		<?php esc_html_e( 'Optional custom heading displayed in the page hero. Leave blank to use the page title. Breadcrumbs will always use the page title.', 'selph-theme' ); ?>
	</p>
	<?php
}

/**
 * Render the page subheader field.
 *
 * @param WP_Post $post Current page.
 */
function selph_render_page_subheader_meta_box( WP_Post $post ): void {
	$value = get_post_meta( $post->ID, '_selph_page_subheader', true );

	wp_nonce_field( 'selph_save_page_subheader', 'selph_page_subheader_nonce' );
	?>
	<p>
		<label for="selph-page-subheader">
			<?php esc_html_e( 'Subheader text', 'selph-theme' ); ?>
		</label>
	</p>
	<input
		type="text"
		id="selph-page-subheader"
		name="selph_page_subheader"
		class="widefat"
		value="<?php echo esc_attr( $value ); ?>"
		aria-describedby="selph-page-subheader-description"
	/>
	<p class="description" id="selph-page-subheader-description">
		<?php esc_html_e( 'Optional supporting text displayed directly below the hero heading. Leave blank to hide it.', 'selph-theme' ); ?>
	</p>
	<?php
}

/**
 * Save the page hero header.
 *
 * @param int $post_id Page ID.
 */
function selph_save_page_header( int $post_id ): void {
	if (
		! isset( $_POST['selph_page_header_nonce'] ) ||
		! wp_verify_nonce(
			sanitize_text_field( wp_unslash( $_POST['selph_page_header_nonce'] ) ),
			'selph_save_page_header'
		)
	) {
		return;
	}

	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) ) {
		return;
	}

	if ( ! current_user_can( 'edit_page', $post_id ) ) {
		return;
	}

	$header = isset( $_POST['selph_page_header'] )
		? sanitize_text_field( wp_unslash( $_POST['selph_page_header'] ) )
		: '';

	if ( '' === trim( $header ) ) {
		delete_post_meta( $post_id, '_selph_page_header' );
		return;
	}

	update_post_meta( $post_id, '_selph_page_header', $header );
}
add_action( 'save_post_page', 'selph_save_page_header' );

/**
 * Save the page subheader.
 *
 * @param int $post_id Page ID.
 */
function selph_save_page_subheader( int $post_id ): void {
	if (
		! isset( $_POST['selph_page_subheader_nonce'] ) ||
		! wp_verify_nonce(
			sanitize_text_field( wp_unslash( $_POST['selph_page_subheader_nonce'] ) ),
			'selph_save_page_subheader'
		)
	) {
		return;
	}

	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) ) {
		return;
	}

	if ( ! current_user_can( 'edit_page', $post_id ) ) {
		return;
	}

	$subheader = isset( $_POST['selph_page_subheader'] )
		? sanitize_text_field( wp_unslash( $_POST['selph_page_subheader'] ) )
		: '';

	if ( '' === $subheader ) {
		delete_post_meta( $post_id, '_selph_page_subheader' );
		return;
	}

	update_post_meta( $post_id, '_selph_page_subheader', $subheader );
}
add_action( 'save_post_page', 'selph_save_page_subheader' );
