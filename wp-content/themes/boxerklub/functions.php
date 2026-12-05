<?php
/**
 * Boxerklub theme functions.
 * Child theme of Hello Elementor, built for use with Elementor v4.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'BOXERKLUB_VERSION', '3.0.0' );

/**
 * Enqueue parent (Hello Elementor) and child stylesheets.
 */
function boxerklub_enqueue_styles() {
	wp_enqueue_style(
		'hello-elementor-style',
		get_template_directory_uri() . '/style.css',
		[],
		BOXERKLUB_VERSION
	);

	wp_enqueue_style(
		'boxerklub-style',
		get_stylesheet_directory_uri() . '/style.css',
		[ 'hello-elementor-style' ],
		BOXERKLUB_VERSION
	);
}
add_action( 'wp_enqueue_scripts', 'boxerklub_enqueue_styles' );

/**
 * Theme support declarations expected by Elementor.
 */
function boxerklub_setup() {
	add_theme_support( 'elementor' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'title-tag' );

	register_nav_menus(
		[
			'primary' => __( 'Primary Menu', 'boxerklub' ),
		]
	);
}
add_action( 'after_setup_theme', 'boxerklub_setup' );

/**
 * Show an admin notice if Elementor isn't active, since this theme is built around it.
 */
function boxerklub_require_elementor_notice() {
	if ( ! did_action( 'elementor/loaded' ) ) {
		echo '<div class="notice notice-warning"><p>';
		esc_html_e( 'The Boxerklub theme is designed to be used with the Elementor plugin. Please install and activate Elementor.', 'boxerklub' );
		echo '</p></div>';
	}
}
add_action( 'admin_notices', 'boxerklub_require_elementor_notice' );

/**
 * Seed the active Elementor Kit with the real Boxerklub Variables (colors,
 * typography, spacing, radius, sizes) the first time the theme is
 * activated, so a fresh install isn't left without any design tokens.
 *
 * `global-variables.json` is a bundled copy of this site's actual
 * `_elementor_global_variables` Kit postmeta (see design-system-export/
 * at the repo root for the full, documented snapshot including the
 * Global Classes that reference these Variables by id). Never overwrites
 * existing Variables data, so edits made in the editor are left alone.
 *
 * Global Classes themselves are not seeded here — they're a separate,
 * post-based Elementor mechanism; import design-system-export/ manually
 * as documented there.
 */
function boxerklub_seed_elementor_global_variables() {
	if ( ! did_action( 'elementor/loaded' ) || ! class_exists( '\Elementor\Plugin' ) ) {
		return;
	}

	$kit_id = get_option( 'elementor_active_kit' );

	if ( ! $kit_id ) {
		return;
	}

	$existing = get_post_meta( $kit_id, '_elementor_global_variables', true );

	if ( ! empty( $existing ) && ! empty( $existing['data'] ) ) {
		return;
	}

	$json_path = __DIR__ . '/global-variables.json';

	if ( ! file_exists( $json_path ) ) {
		return;
	}

	$variables = json_decode( file_get_contents( $json_path ), true );

	if ( ! is_array( $variables ) || empty( $variables['data'] ) ) {
		return;
	}

	update_post_meta( $kit_id, '_elementor_global_variables', $variables );

	if ( isset( \Elementor\Plugin::$instance->files_manager ) ) {
		\Elementor\Plugin::$instance->files_manager->clear_cache();
	}
}
add_action( 'after_switch_theme', 'boxerklub_seed_elementor_global_variables' );
