<?php
/**
 * Partners: custom post type, categories, and the [selph_partners] shortcode.
 *
 * - CPT        selph_partner            (title = name, featured image = logo)
 * - Taxonomy   selph_partner_category   (hierarchical)
 * - Roles      One category can be flagged "Chairman's Circle" and one
 *              "Featured". Flags live in term meta and are enforced unique.
 * - Shortcode  [selph_partners] (see selph_partners_shortcode() for attributes)
 *
 * @package Selph_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const SELPH_PARTNER_CPT = 'selph_partner';
const SELPH_PARTNER_TAX = 'selph_partner_category';

/* ------------------------------------------------------------------
 * Registration
 * ------------------------------------------------------------------ */
add_action( 'init', 'selph_register_partners' );
function selph_register_partners(): void {
	if ( ! post_type_exists( SELPH_PARTNER_CPT ) ) {
		register_post_type(
			SELPH_PARTNER_CPT,
			[
				'labels'              => [
					'name'               => __( 'Partners', 'selph-theme' ),
					'singular_name'      => __( 'Partner', 'selph-theme' ),
					'menu_name'          => __( 'Partners', 'selph-theme' ),
					'all_items'          => __( 'All partners', 'selph-theme' ),
					'add_new_item'       => __( 'Add new partner', 'selph-theme' ),
					'edit_item'          => __( 'Edit partner', 'selph-theme' ),
					'featured_image'     => __( 'Partner logo', 'selph-theme' ),
					'set_featured_image' => __( 'Set partner logo', 'selph-theme' ),
					'remove_featured_image' => __( 'Remove partner logo', 'selph-theme' ),
					'use_featured_image' => __( 'Use as partner logo', 'selph-theme' ),
				],
				'public'              => false,
				'show_ui'             => true,
				'show_in_menu'        => true,
				'show_in_rest'        => false, // Classic edit screen, like the other chamber types.
				'exclude_from_search' => true,
				'publicly_queryable'  => false,
				'has_archive'         => false,
				'rewrite'             => false,
				'menu_icon'           => 'dashicons-groups',
				'menu_position'       => 30,
				'supports'            => [ 'title', 'thumbnail', 'page-attributes' ],
			]
		);
	}

	if ( ! taxonomy_exists( SELPH_PARTNER_TAX ) ) {
		register_taxonomy(
			SELPH_PARTNER_TAX,
			SELPH_PARTNER_CPT,
			[
				'labels'            => [
					'name'          => __( 'Partner categories', 'selph-theme' ),
					'singular_name' => __( 'Partner category', 'selph-theme' ),
					'add_new_item'  => __( 'Add new partner category', 'selph-theme' ),
					'edit_item'     => __( 'Edit partner category', 'selph-theme' ),
					'all_items'     => __( 'All partner categories', 'selph-theme' ),
				],
				'hierarchical'      => true,
				'public'            => false,
				'show_ui'           => true,
				'show_admin_column' => true,
				'show_in_rest'      => false,
				'rewrite'           => false,
				'meta_box_cb'       => 'post_categories_meta_box',
			]
		);
	}
}

add_filter( 'enter_title_here', static function ( string $title, WP_Post $post ): string {
	return SELPH_PARTNER_CPT === $post->post_type ? __( 'Enter partner name', 'selph-theme' ) : $title;
}, 10, 2 );

/* ------------------------------------------------------------------
 * Partner fields: website link (logo = featured image)
 * ------------------------------------------------------------------ */
add_action( 'add_meta_boxes_' . SELPH_PARTNER_CPT, static function (): void {
	add_meta_box(
		'selph_partner_details',
		__( 'Partner details', 'selph-theme' ),
		'selph_partner_render_meta_box',
		SELPH_PARTNER_CPT,
		'normal',
		'high'
	);
} );

function selph_partner_render_meta_box( WP_Post $post ): void {
	wp_nonce_field( 'selph_save_partner', 'selph_partner_nonce' );
	$url = (string) get_post_meta( $post->ID, '_selph_partner_url', true );
	?>
	<table class="form-table" role="presentation"><tbody><tr>
		<th scope="row"><label for="selph_partner_url"><?php esc_html_e( 'Website', 'selph-theme' ); ?></label></th>
		<td>
			<input type="url" class="regular-text" id="selph_partner_url" name="selph_partner_url" value="<?php echo esc_attr( $url ); ?>" placeholder="https://">
			<p class="description"><?php esc_html_e( 'Optional. When set, the logo or name links to this address. Use the Partner logo box for the logo; the partner name is used as its alt text.', 'selph-theme' ); ?></p>
		</td>
	</tr></tbody></table>
	<?php
}

add_action( 'save_post_' . SELPH_PARTNER_CPT, static function ( int $post_id ): void {
	$nonce = isset( $_POST['selph_partner_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['selph_partner_nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'selph_save_partner' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$url = isset( $_POST['selph_partner_url'] ) ? esc_url_raw( wp_unslash( $_POST['selph_partner_url'] ) ) : '';
	if ( '' === $url ) {
		delete_post_meta( $post_id, '_selph_partner_url' );
	} else {
		update_post_meta( $post_id, '_selph_partner_url', $url );
	}
} );

/* Partner list columns: logo thumbnail + website. */
add_filter( 'manage_' . SELPH_PARTNER_CPT . '_posts_columns', static function ( array $cols ): array {
	$out = [];
	foreach ( $cols as $key => $label ) {
		if ( 'title' === $key ) {
			$out['selph_logo'] = __( 'Logo', 'selph-theme' );
		}
		$out[ $key ] = $label;
	}
	return $out;
} );
add_action( 'manage_' . SELPH_PARTNER_CPT . '_posts_custom_column', static function ( string $col, int $post_id ): void {
	if ( 'selph_logo' !== $col ) {
		return;
	}
	$img = get_the_post_thumbnail( $post_id, [ 80, 40 ], [ 'style' => 'max-width:80px;height:auto;', 'alt' => '' ] );
	echo $img ? wp_kses_post( $img ) : '&mdash;';
}, 10, 2 );

/* ------------------------------------------------------------------
 * Category roles: "Chairman's Circle" and "Featured" (one category each)
 * ------------------------------------------------------------------ */

/** @return array<string, array{meta: string, label: string, help: string}> */
function selph_partner_roles(): array {
	return [
		'chairmans_circle' => [
			'meta'  => '_selph_partner_chairmans_circle',
			'label' => __( 'Chairman’s Circle', 'selph-theme' ),
			'help'  => __( 'Mark this category as the Chairman’s Circle. Only one category can be the Chairman’s Circle; choosing this one removes the mark from any other.', 'selph-theme' ),
		],
		'featured'         => [
			'meta'  => '_selph_partner_featured',
			'label' => __( 'Featured', 'selph-theme' ),
			'help'  => __( 'Mark this category as the Featured category. Only one category can be featured; choosing this one removes the mark from any other.', 'selph-theme' ),
		],
	];
}

/**
 * Term ID of the category carrying a role flag, or 0.
 *
 * @param string $role chairmans_circle|featured
 */
function selph_partner_role_term_id( string $role ): int {
	$roles = selph_partner_roles();
	if ( ! isset( $roles[ $role ] ) ) {
		return 0;
	}
	$ids = get_terms(
		[
			'taxonomy'   => SELPH_PARTNER_TAX,
			'hide_empty' => false,
			'fields'     => 'ids',
			'number'     => 1,
			'meta_key'   => $roles[ $role ]['meta'], // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'meta_value' => '1', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
		]
	);
	return ( ! is_wp_error( $ids ) && $ids ) ? (int) $ids[0] : 0;
}

add_action( SELPH_PARTNER_TAX . '_add_form_fields', static function (): void {
	wp_nonce_field( 'selph_save_partner_term', 'selph_partner_term_nonce' );
	foreach ( selph_partner_roles() as $role => $def ) {
		?>
		<div class="form-field">
			<label for="selph_role_<?php echo esc_attr( $role ); ?>">
				<input type="checkbox" id="selph_role_<?php echo esc_attr( $role ); ?>" name="selph_role_<?php echo esc_attr( $role ); ?>" value="1">
				<?php echo esc_html( $def['label'] ); ?>
			</label>
			<p><?php echo esc_html( $def['help'] ); ?></p>
		</div>
		<?php
	}
} );

add_action( SELPH_PARTNER_TAX . '_edit_form_fields', static function ( WP_Term $term ): void {
	wp_nonce_field( 'selph_save_partner_term', 'selph_partner_term_nonce' );
	foreach ( selph_partner_roles() as $role => $def ) {
		?>
		<tr class="form-field">
			<th scope="row"><?php echo esc_html( $def['label'] ); ?></th>
			<td>
				<label for="selph_role_<?php echo esc_attr( $role ); ?>">
					<input type="checkbox" id="selph_role_<?php echo esc_attr( $role ); ?>" name="selph_role_<?php echo esc_attr( $role ); ?>" value="1" <?php checked( '1', (string) get_term_meta( $term->term_id, $def['meta'], true ) ); ?>>
					<?php
					/* translators: %s: role name, e.g. "Chairman's Circle". */
					echo esc_html( sprintf( __( 'This is the %s category', 'selph-theme' ), $def['label'] ) );
					?>
				</label>
				<p class="description"><?php echo esc_html( $def['help'] ); ?></p>
			</td>
		</tr>
		<?php
	}
} );

add_action( 'created_' . SELPH_PARTNER_TAX, 'selph_partner_save_term_roles' );
add_action( 'edited_' . SELPH_PARTNER_TAX, 'selph_partner_save_term_roles' );
function selph_partner_save_term_roles( int $term_id ): void {
	$nonce = isset( $_POST['selph_partner_term_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['selph_partner_term_nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'selph_save_partner_term' ) ) {
		return; // Quick edit and programmatic saves leave the flags untouched.
	}
	$tax = get_taxonomy( SELPH_PARTNER_TAX );
	if ( ! $tax || ! current_user_can( $tax->cap->edit_terms ) ) {
		return;
	}

	foreach ( selph_partner_roles() as $role => $def ) {
		if ( ! empty( $_POST[ 'selph_role_' . $role ] ) ) {
			// Enforce a single holder: clear the flag everywhere else first.
			$others = get_terms(
				[
					'taxonomy'   => SELPH_PARTNER_TAX,
					'hide_empty' => false,
					'fields'     => 'ids',
					'exclude'    => [ $term_id ],
					'meta_key'   => $def['meta'], // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
					'meta_value' => '1', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
				]
			);
			foreach ( is_wp_error( $others ) ? [] : $others as $other_id ) {
				delete_term_meta( (int) $other_id, $def['meta'] );
			}
			update_term_meta( $term_id, $def['meta'], '1' );
		} else {
			delete_term_meta( $term_id, $def['meta'] );
		}
	}
}

/* Category list: show which category holds each role. */
add_filter( 'manage_edit-' . SELPH_PARTNER_TAX . '_columns', static function ( array $cols ): array {
	$cols['selph_role'] = __( 'Role', 'selph-theme' );
	return $cols;
} );
add_filter( 'manage_' . SELPH_PARTNER_TAX . '_custom_column', static function ( string $content, string $col, int $term_id ): string {
	if ( 'selph_role' !== $col ) {
		return $content;
	}
	$labels = [];
	foreach ( selph_partner_roles() as $def ) {
		if ( '1' === (string) get_term_meta( $term_id, $def['meta'], true ) ) {
			$labels[] = esc_html( $def['label'] );
		}
	}
	return $labels ? implode( ', ', $labels ) : '&mdash;';
}, 10, 3 );

/* ------------------------------------------------------------------
 * Shortcode: [selph_partners]
 * ------------------------------------------------------------------ */

/**
 * Split a comma-separated attribute into trimmed, non-empty tokens.
 *
 * @return string[]
 */
function selph_partners_list_attr( string $value ): array {
	return array_values( array_filter( array_map( 'trim', explode( ',', $value ) ), 'strlen' ) );
}

/**
 * Render the partners list.
 *
 * Attributes:
 *   title            Optional heading for the whole block.
 *   description      Optional short paragraph shown right after the title.
 *   heading_level    Level of the block title, 2-5 (default 2). Category
 *                    headings sit one level below it; with no title they use
 *                    this level themselves.
 *   category         Comma-separated category slugs or IDs to show. The order
 *                    given is the display order. Default: all categories.
 *   exclude          Comma-separated category slugs or IDs to hide.
 *   chairmans_circle yes (default) | no | only
 *   featured         yes (default) | no | only
 *                    "only" on either (or both) limits output to those
 *                    flagged categories.
 *   layout           grouped (default, a heading per category) | flat (one list)
 *   columns          2-6 (default 4)
 *   display          logo (default; falls back to the name) | name
 *   orderby          menu_order (default) | title | date | rand
 *   order            ASC (default) | DESC
 *   limit            Max partners per category (default 50, max 200)
 *   new_tab          yes (default) | no. Links get a screen-reader warning.
 *   class            Extra CSS class(es) on the wrapper.
 *
 * Examples:
 *   [selph_partners]
 *   [selph_partners title="Our partners" description="Thank you to the businesses that make our events possible."]
 *   [selph_partners chairmans_circle="only" title="Chairman’s Circle"]
 *   [selph_partners category="gold,silver" columns="3" display="name"]
 *   [selph_partners featured="only" layout="flat" orderby="rand" limit="6"]
 *
 * @param array<string, string>|string $atts Shortcode attributes.
 */
function selph_partners_shortcode( $atts ): string {
	static $instance = 0;

	$a = shortcode_atts(
		[
			'title'            => '',
			'description'      => '',
			'heading_level'    => 2,
			'category'         => '',
			'exclude'          => '',
			'chairmans_circle' => 'yes',
			'featured'         => 'yes',
			'layout'           => 'grouped',
			'columns'          => 4,
			'display'          => 'logo',
			'orderby'          => 'menu_order',
			'order'            => 'ASC',
			'limit'            => 50,
			'new_tab'          => 'yes',
			'class'            => '',
		],
		is_array( $atts ) ? $atts : [],
		'selph_partners'
	);

	$title    = sanitize_text_field( $a['title'] );
	$desc     = sanitize_text_field( $a['description'] );
	$level    = max( 2, min( 5, (int) $a['heading_level'] ) );
	$columns  = max( 2, min( 6, (int) $a['columns'] ) );
	$layout   = 'flat' === $a['layout'] ? 'flat' : 'grouped';
	$display  = 'name' === $a['display'] ? 'name' : 'logo';
	$new_tab  = 'no' !== strtolower( (string) $a['new_tab'] );
	$limit    = max( 1, min( 200, (int) $a['limit'] ) );
	$order    = 'DESC' === strtoupper( (string) $a['order'] ) ? 'DESC' : 'ASC';
	$orderby  = in_array( $a['orderby'], [ 'menu_order', 'title', 'date', 'rand' ], true ) ? $a['orderby'] : 'menu_order';
	$cc_mode  = in_array( $a['chairmans_circle'], [ 'yes', 'no', 'only' ], true ) ? $a['chairmans_circle'] : 'yes';
	$ft_mode  = in_array( $a['featured'], [ 'yes', 'no', 'only' ], true ) ? $a['featured'] : 'yes';
	$classes  = implode( ' ', array_filter( array_map( 'sanitize_html_class', preg_split( '/\s+/', (string) $a['class'] ) ?: [] ) ) );

	$cc_id = selph_partner_role_term_id( 'chairmans_circle' );
	$ft_id = selph_partner_role_term_id( 'featured' );

	/* ---- Resolve which category groups to show, in order. ---- */
	$all_terms = get_terms( [ 'taxonomy' => SELPH_PARTNER_TAX, 'hide_empty' => true ] );
	$all_terms = is_wp_error( $all_terms ) ? [] : $all_terms;

	$find = static function ( string $token ) use ( $all_terms ): ?WP_Term {
		foreach ( $all_terms as $term ) {
			if ( ctype_digit( $token ) ? (int) $token === $term->term_id : sanitize_title( $token ) === $term->slug ) {
				return $term;
			}
		}
		return null;
	};

	$requested = selph_partners_list_attr( (string) $a['category'] );
	if ( $requested ) {
		$terms = [];
		foreach ( $requested as $token ) {
			$term = $find( $token );
			if ( $term ) {
				$terms[ $term->term_id ] = $term;
			}
		}
	} else {
		$terms = [];
		foreach ( $all_terms as $term ) {
			$terms[ $term->term_id ] = $term;
		}
		// Roles first (Chairman's Circle, then Featured), the rest alphabetical.
		uasort(
			$terms,
			static function ( WP_Term $x, WP_Term $y ) use ( $cc_id, $ft_id ): int {
				$rank = static fn( WP_Term $t ): int => $t->term_id === $cc_id ? 0 : ( $t->term_id === $ft_id ? 1 : 2 );
				return $rank( $x ) <=> $rank( $y ) ?: strcasecmp( $x->name, $y->name );
			}
		);
	}

	foreach ( selph_partners_list_attr( (string) $a['exclude'] ) as $token ) {
		$term = $find( $token );
		if ( $term ) {
			unset( $terms[ $term->term_id ] );
		}
	}
	if ( 'no' === $cc_mode ) {
		unset( $terms[ $cc_id ] );
	}
	if ( 'no' === $ft_mode ) {
		unset( $terms[ $ft_id ] );
	}

	$only = [];
	if ( 'only' === $cc_mode && $cc_id ) {
		$only[] = $cc_id;
	}
	if ( 'only' === $ft_mode && $ft_id ) {
		$only[] = $ft_id;
	}
	$only_requested = 'only' === $cc_mode || 'only' === $ft_mode;
	if ( $only_requested ) {
		$terms = array_intersect_key( $terms, array_flip( $only ) );
	}

	/* ---- Fetch partners per group. ---- */
	$query_args = [
		'post_type'        => SELPH_PARTNER_CPT,
		'post_status'      => 'publish',
		'posts_per_page'   => $limit,
		'orderby'          => 'menu_order' === $orderby ? [ 'menu_order' => $order, 'title' => 'ASC' ] : $orderby,
		'order'            => $order,
		'no_found_rows'    => true,
		'suppress_filters' => false,
	];

	$groups = [];
	foreach ( $terms as $term ) {
		$posts = get_posts(
			$query_args + [
				'tax_query' => [ // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
					[ 'taxonomy' => SELPH_PARTNER_TAX, 'field' => 'term_id', 'terms' => $term->term_id ],
				],
			]
		);
		if ( $posts ) {
			$role     = $term->term_id === $cc_id ? 'chairmans-circle' : ( $term->term_id === $ft_id ? 'featured' : 'standard' );
			$groups[] = [ 'id' => (string) $term->term_id, 'name' => $term->name, 'role' => $role, 'posts' => $posts ];
		}
	}

	// Partners with no category appear only when nothing narrows the list.
	if ( ! $requested && ! $only_requested ) {
		$uncategorised = get_posts(
			$query_args + [
				'tax_query' => [ // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
					[ 'taxonomy' => SELPH_PARTNER_TAX, 'operator' => 'NOT EXISTS' ],
				],
			]
		);
		if ( $uncategorised ) {
			$groups[] = [ 'id' => 'other', 'name' => $groups ? __( 'Other partners', 'selph-theme' ) : '', 'role' => 'standard', 'posts' => $uncategorised ];
		}
	}

	if ( ! $groups ) {
		return '';
	}

	// Flat layout merges every group into one list (a partner appears once).
	if ( 'flat' === $layout ) {
		$merged     = [];
		$post_roles = []; // Keep each partner's tile style (first category wins).
		foreach ( $groups as $group ) {
			foreach ( $group['posts'] as $post ) {
				if ( ! isset( $merged[ $post->ID ] ) ) {
					$merged[ $post->ID ]     = $post;
					$post_roles[ $post->ID ] = $group['role'];
				}
			}
		}
		$groups = [ [ 'id' => 'all', 'name' => '', 'role' => 'standard', 'posts' => array_values( $merged ), 'post_roles' => $post_roles ] ];
	}

	/* ---- Markup. ---- */
	++$instance;
	$uid         = 'selph-partners-' . $instance;
	$title_id    = $uid . '-title';
	$desc_id     = $uid . '-desc';
	$group_level = $title ? min( 6, $level + 1 ) : $level;

	$col_classes = [
		2 => 'grid-cols-2',
		3 => 'grid-cols-2 sm:grid-cols-3',
		4 => 'grid-cols-2 sm:grid-cols-4',
		5 => 'grid-cols-2 sm:grid-cols-3 lg:grid-cols-5',
		6 => 'grid-cols-2 sm:grid-cols-3 lg:grid-cols-6',
	];
	$tile_classes = [
		'chairmans-circle' => 'min-h-28 bg-mint/60 font-display text-lg font-bold',
		'featured'         => 'min-h-24 border-2 border-deep bg-lime font-display font-bold',
		'standard'         => 'min-h-16 border-2 border-ink/15 font-semibold',
	];
	$base_tile = 'grid h-full w-full place-items-center rounded-xl px-3 py-2 text-center';

	$wrapper_tag  = $title ? 'section' : 'div';
	$wrapper_attr = $title ? ' aria-labelledby="' . esc_attr( $title_id ) . '"' . ( $desc ? ' aria-describedby="' . esc_attr( $desc_id ) . '"' : '' ) : '';

	ob_start();
	?>
	<<?php echo $wrapper_tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Fixed literal. ?> class="selph-partners <?php echo esc_attr( $classes ); ?>"<?php echo $wrapper_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?>>
		<?php if ( $title ) : ?>
			<h<?php echo (int) $level; ?> id="<?php echo esc_attr( $title_id ); ?>" class="text-3xl font-extrabold text-deep sm:text-4xl"><?php echo esc_html( $title ); ?></h<?php echo (int) $level; ?>>
		<?php endif; ?>

		<?php if ( $desc ) : ?>
			<p id="<?php echo esc_attr( $desc_id ); ?>" class="mt-3 max-w-[60ch] text-lg"><?php echo esc_html( $desc ); ?></p>
		<?php endif; ?>

		<?php foreach ( $groups as $group ) :
			$heading_id = $uid . '-g-' . $group['id'];
			$has_heading = '' !== $group['name'];
			?>
			<div class="selph-partners__group selph-partners__group--<?php echo esc_attr( $group['role'] ); ?> <?php echo $has_heading || $title ? 'mt-10' : ''; ?>">
				<?php if ( $has_heading ) : ?>
					<h<?php echo (int) $group_level; ?> id="<?php echo esc_attr( $heading_id ); ?>" class="font-display text-xl font-bold"><?php echo esc_html( $group['name'] ); ?></h<?php echo (int) $group_level; ?>>
				<?php endif; ?>
				<?php
				// Name the list: by its heading, else by the block title, else generically.
				if ( $has_heading ) {
					$list_label = 'aria-labelledby="' . esc_attr( $heading_id ) . '"';
				} elseif ( $title ) {
					$list_label = 'aria-labelledby="' . esc_attr( $title_id ) . '"';
				} else {
					$list_label = 'aria-label="' . esc_attr__( 'Partners', 'selph-theme' ) . '"';
				}
				?>
				<?php // role="list" keeps list semantics in Safari/VoiceOver, which drops them when list styles are reset. ?>
				<ul role="list" <?php echo $list_label; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?> class="mt-4 grid gap-4 <?php echo esc_attr( $col_classes[ $columns ] ); ?>">
					<?php foreach ( $group['posts'] as $post ) :
						$name = get_the_title( $post );
						$url  = (string) get_post_meta( $post->ID, '_selph_partner_url', true );
						$logo = 'logo' === $display && has_post_thumbnail( $post )
							? get_the_post_thumbnail(
								$post,
								'medium',
								[
									'alt'      => $name,
									'class'    => 'max-h-16 w-auto max-w-full object-contain',
									'loading'  => 'lazy',
									'decoding' => 'async',
								]
							)
							: '';
						$inner = $logo ? wp_kses_post( $logo ) : '<span>' . esc_html( $name ) . '</span>';
						$tile  = $base_tile . ' ' . $tile_classes[ $group['post_roles'][ $post->ID ] ?? $group['role'] ];
						?>
						<li>
							<?php if ( $url ) : ?>
								<a href="<?php echo esc_url( $url ); ?>" class="<?php echo esc_attr( $tile ); ?> transition-colors hover:border-deep"<?php echo $new_tab ? ' target="_blank" rel="noopener noreferrer"' : ' rel="noopener"'; ?>>
									<?php echo $inner; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?>
									<?php if ( $new_tab ) : ?><span class="sr-only"> <?php esc_html_e( '(opens in a new tab)', 'selph-theme' ); ?></span><?php endif; ?>
								</a>
							<?php else : ?>
								<span class="<?php echo esc_attr( $tile ); ?>"><?php echo $inner; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?></span>
							<?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endforeach; ?>
	</<?php echo $wrapper_tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Fixed literal. ?>>
	<?php
	return (string) ob_get_clean();
}
add_shortcode( 'selph_partners', 'selph_partners_shortcode' );