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
		'demo-content',
		'customizer/schema',
		'customizer/register',
		'customizer/color-guard',
		'post-types/queries',
		'partners',
		'page-meta',
	] as $selph_file
) {
	require_once get_template_directory() . '/inc/' . $selph_file . '.php';
}
unset( $selph_file );
