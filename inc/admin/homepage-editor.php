<?php
/** Dedicated admin screens for homepage content. @package Selph_Theme */
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'admin_menu', 'selph_register_homepage_editor_menu' );
function selph_register_homepage_editor_menu(): void {
	add_menu_page( __( 'Homepage Content', 'selph-theme' ), __( 'Homepage Content', 'selph-theme' ), 'edit_theme_options', 'selph-homepage-content', 'selph_render_homepage_editor', 'dashicons-edit-page', 25 );
	foreach ( selph_homepage_editor_sections() as $id => $section ) {
		add_submenu_page( 'selph-homepage-content', $section['title'], $section['title'], 'edit_theme_options', 'selph-homepage-' . $id, static function () use ( $id ): void { selph_render_homepage_editor( $id ); } );
	}
}

/** @return array<string, array<string, mixed>> */
function selph_homepage_editor_sections(): array {
	$schema = selph_schema();
	unset( $schema['site'], $schema['links'] );
	return $schema;
}

function selph_save_homepage_editor_section( string $section_id ): void {
	$sections = selph_homepage_editor_sections();
	if ( ! isset( $sections[ $section_id ] ) || ! current_user_can( 'edit_theme_options' ) ) { return; }
	$nonce = isset( $_POST['selph_homepage_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['selph_homepage_nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'selph_save_homepage_' . $section_id ) ) { return; }

	foreach ( $sections[ $section_id ]['fields'] as $field ) {
		$name = 'selph_home_' . $field['key'];
		if ( ! isset( $_POST[ $name ] ) && 'checkbox' !== $field['type'] ) { continue; }
		$raw = isset( $_POST[ $name ] ) ? wp_unslash( $_POST[ $name ] ) : '';
		if ( ! is_scalar( $raw ) ) { $raw = ''; }
		switch ( $field['type'] ) {
			case 'textarea': $value = sanitize_textarea_field( $raw ); break;
			case 'embed': $value = selph_sanitize_embed( $raw ); break;
			case 'url': $value = esc_url_raw( $raw ); break;
			case 'email': $value = sanitize_email( $raw ); break;
			case 'image': $value = absint( $raw ); break;
			case 'checkbox': $value = (bool) wp_validate_boolean( $raw ); break;
			case 'select':
				$allowed = array_keys( $field['choices'] ?? [] );
				$value = in_array( (string) $raw, $allowed, true ) ? (string) $raw : (string) ( $field['default'] ?? '' );
				break;
			default: $value = sanitize_text_field( $raw );
		}
		set_theme_mod( 'selph_' . $field['key'], $value );
	}
	add_settings_error( 'selph_homepage', 'selph_homepage_saved', __( 'Homepage content saved.', 'selph-theme' ), 'success' );
}

function selph_render_homepage_editor( ?string $requested_section = null ): void {
	if ( ! current_user_can( 'edit_theme_options' ) ) { wp_die( esc_html__( 'You do not have permission to edit homepage content.', 'selph-theme' ) ); }
	$sections = selph_homepage_editor_sections();
	$section_id = $requested_section ?: ( isset( $_GET['page'] ) ? str_replace( 'selph-homepage-', '', sanitize_key( wp_unslash( $_GET['page'] ) ) ) : '' );
	if ( ! isset( $sections[ $section_id ] ) ) { $section_id = (string) array_key_first( $sections ); }
	if ( isset( $_POST['selph_homepage_submit'] ) ) { selph_save_homepage_editor_section( $section_id ); }
	$section = $sections[ $section_id ];

	wp_enqueue_media();
	$script_path = get_template_directory() . '/assets/js/homepage-editor.js';
	wp_enqueue_script( 'selph-homepage-editor', get_template_directory_uri() . '/assets/js/homepage-editor.js', [ 'jquery' ], file_exists( $script_path ) ? (string) filemtime( $script_path ) : wp_get_theme()->get( 'Version' ), true );
	?>
	<div class="wrap selph-homepage-editor">
		<h1><?php esc_html_e( 'Homepage Content', 'selph-theme' ); ?></h1>
		<p><?php esc_html_e( 'Edit the copy, images, and visibility for each homepage section. Events, cards, testimonials, and communities have their own editing menus.', 'selph-theme' ); ?></p>
		<?php settings_errors( 'selph_homepage' ); ?>
		<nav class="nav-tab-wrapper" aria-label="<?php esc_attr_e( 'Homepage sections', 'selph-theme' ); ?>">
			<?php foreach ( $sections as $id => $item ) : ?><a class="nav-tab <?php echo $id === $section_id ? 'nav-tab-active' : ''; ?>" href="<?php echo esc_url( admin_url( 'admin.php?page=selph-homepage-' . $id ) ); ?>"><?php echo esc_html( $item['title'] ); ?></a><?php endforeach; ?>
		</nav>
		<div class="selph-homepage-editor__panel">
			<h2><?php echo esc_html( $section['title'] ); ?></h2>
			<?php if ( ! empty( $section['desc'] ) ) : ?><p class="description"><?php echo esc_html( $section['desc'] ); ?></p><?php endif; ?>
			<form method="post">
				<?php wp_nonce_field( 'selph_save_homepage_' . $section_id, 'selph_homepage_nonce' ); ?>
				<table class="form-table" role="presentation"><tbody>
				<?php foreach ( $section['fields'] as $field ) :
					$name = 'selph_home_' . $field['key'];
					$value = get_theme_mod( 'selph_' . $field['key'], selph_default( $field['key'] ) );
				?>
				<tr><th scope="row"><label for="<?php echo esc_attr( $name ); ?>"><?php echo esc_html( $field['label'] ); ?></label></th><td>
				<?php if ( 'checkbox' === $field['type'] ) : ?>
					<label><input type="checkbox" id="<?php echo esc_attr( $name ); ?>" name="<?php echo esc_attr( $name ); ?>" value="1" <?php checked( (bool) $value ); ?>> <?php esc_html_e( 'Enabled', 'selph-theme' ); ?></label>
				<?php elseif ( 'image' === $field['type'] ) : $image_url = $value ? wp_get_attachment_image_url( absint( $value ), 'medium' ) : ''; ?>
					<div class="selph-image-control"><input type="hidden" id="<?php echo esc_attr( $name ); ?>" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( (string) absint( $value ) ); ?>"><div class="selph-image-control__preview"><?php if ( $image_url ) : ?><img src="<?php echo esc_url( $image_url ); ?>" alt="" style="max-width:240px;height:auto;display:block;margin-bottom:8px;"><?php endif; ?></div><button type="button" class="button selph-select-image"><?php esc_html_e( 'Choose image', 'selph-theme' ); ?></button> <button type="button" class="button-link-delete selph-remove-image" <?php disabled( ! $value ); ?>><?php esc_html_e( 'Remove image', 'selph-theme' ); ?></button></div>
				<?php elseif ( in_array( $field['type'], [ 'textarea', 'embed' ], true ) ) : ?>
					<textarea class="large-text" rows="5" id="<?php echo esc_attr( $name ); ?>" name="<?php echo esc_attr( $name ); ?>"><?php echo esc_textarea( (string) $value ); ?></textarea>
				<?php elseif ( 'select' === $field['type'] ) : ?>
					<select id="<?php echo esc_attr( $name ); ?>" name="<?php echo esc_attr( $name ); ?>"><?php foreach ( $field['choices'] ?? [] as $choice => $label ) : ?><option value="<?php echo esc_attr( (string) $choice ); ?>" <?php selected( (string) $value, (string) $choice ); ?>><?php echo esc_html( $label ); ?></option><?php endforeach; ?></select>
				<?php else : ?>
					<input class="regular-text" type="<?php echo esc_attr( in_array( $field['type'], [ 'url', 'email' ], true ) ? $field['type'] : 'text' ); ?>" id="<?php echo esc_attr( $name ); ?>" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( (string) $value ); ?>" <?php echo ! empty( $field['max'] ) ? 'maxlength="' . esc_attr( (string) absint( $field['max'] ) ) . '"' : ''; ?>>
				<?php endif; ?>
				<?php if ( ! empty( $field['desc'] ) ) : ?><p class="description"><?php echo esc_html( $field['desc'] ); ?></p><?php endif; ?>
				</td></tr>
				<?php endforeach; ?>
				</tbody></table>
				<?php submit_button( __( 'Save section', 'selph-theme' ), 'primary', 'selph_homepage_submit' ); ?>
			</form>
		</div>
	</div>
	<?php
}
