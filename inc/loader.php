<?php
/**
 * Loads the content-editing foundation: settings, icons, post types, queries.
 *
 * @package Selph_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

foreach (
	[
		'helpers',
		'template-tags',
		'icons',
		'post-types',
		'demo-content',
		'customizer/schema',
		'customizer/register',
		'customizer/color-guard',
		'post-types/queries',
		'shortcodes',
		'partners',
		'page-meta',
	] as $selph_file
) {
	require_once get_template_directory() . '/inc/' . $selph_file . '.php';
}
unset( $selph_file );
