<?php
/**
 * Boxerklub theme functions.
 * Child theme of Hello Elementor, built for use with Elementor v4.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'BOXERKLUB_VERSION', '2.0.0' );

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
 * Append any $tokens whose `_id` isn't already present in $existing.
 *
 * Existing entries (e.g. added by the site owner, or by another plugin)
 * are never touched or removed; this only fills in the Boxerklub tokens
 * that are missing yet, so it stays correct and idempotent regardless of
 * what else is already in the kit's custom_colors/custom_typography.
 *
 * @param array $existing Current entries (each with an `_id`).
 * @param array $tokens   Boxerklub tokens to ensure are present.
 * @param bool  $dirty    Set to true if anything was appended.
 * @return array The merged entries.
 */
function boxerklub_merge_kit_tokens( array $existing, array $tokens, bool &$dirty ) {
	$existing_ids = wp_list_pluck( $existing, '_id' );

	foreach ( $tokens as $token ) {
		if ( ! in_array( $token['_id'], $existing_ids, true ) ) {
			$existing[]     = $token;
			$existing_ids[] = $token['_id'];
			$dirty          = true;
		}
	}

	return $existing;
}

/**
 * Seed the active Elementor Kit with the Boxerklub brand colors and
 * typography as Global Colors / Global Fonts.
 *
 * Elementor v4 automatically surfaces these as Variables in the editor's
 * Site Settings > Variables panel, so the design tokens only need to be
 * defined once, here, instead of by hand in the editor on every install.
 * Existing custom colors/typography (e.g. edited by a site owner, or added
 * by another plugin) are merged with, never overwritten by, the Boxerklub
 * tokens.
 */
function boxerklub_seed_elementor_kit_variables() {
	if ( ! did_action( 'elementor/loaded' ) || ! class_exists( '\Elementor\Plugin' ) ) {
		return;
	}

	$kit_id = get_option( 'elementor_active_kit' );

	if ( ! $kit_id ) {
		return;
	}

	$settings = get_post_meta( $kit_id, '_elementor_page_settings', true );
	$settings = is_array( $settings ) ? $settings : [];
	$dirty    = false;

	$boxerklub_colors = [
		[
			'_id'   => 'boxerklub-primary',
			'title' => 'Boxerklub Primary',
			'color' => '#1C244B',
		],
		[
			'_id'   => 'boxerklub-secondary',
			'title' => 'Boxerklub Secondary',
			'color' => '#2C2C2C',
		],
		[
			'_id'   => 'boxerklub-text',
			'title' => 'Boxerklub Text',
			'color' => '#324A6D',
		],
		[
			'_id'   => 'boxerklub-accent',
			'title' => 'Boxerklub Accent',
			'color' => '#467FF7',
		],
		[
			'_id'   => 'boxerklub-background',
			'title' => 'Boxerklub Background',
			'color' => '#FFFFFF',
		],
		[
			'_id'   => 'boxerklub-background-accent',
			'title' => 'Boxerklub Background Accent',
			'color' => '#F3F5F8',
		],
		[
			'_id'   => 'boxerklub-transparent',
			'title' => 'Boxerklub Transparent',
			'color' => '#00000000',
		],
	];

	$boxerklub_typography = [
		[
			'_id'                    => 'boxerklub-heading',
			'title'                  => 'Boxerklub Heading',
			'typography_typography'  => 'custom',
			'typography_font_family' => 'Poppins',
			'typography_font_weight' => '600',
		],
		[
			'_id'                    => 'boxerklub-body',
			'title'                  => 'Boxerklub Body',
			'typography_typography'  => 'custom',
			'typography_font_family' => 'Poppins',
			'typography_font_weight' => '400',
		],
	];

	$existing_colors     = isset( $settings['custom_colors'] ) && is_array( $settings['custom_colors'] ) ? $settings['custom_colors'] : [];
	$existing_typography = isset( $settings['custom_typography'] ) && is_array( $settings['custom_typography'] ) ? $settings['custom_typography'] : [];

	$settings['custom_colors']     = boxerklub_merge_kit_tokens( $existing_colors, $boxerklub_colors, $dirty );
	$settings['custom_typography'] = boxerklub_merge_kit_tokens( $existing_typography, $boxerklub_typography, $dirty );

	if ( ! $dirty ) {
		return;
	}

	update_post_meta( $kit_id, '_elementor_page_settings', $settings );

	if ( isset( \Elementor\Plugin::$instance->files_manager ) ) {
		\Elementor\Plugin::$instance->files_manager->clear_cache();
	}
}
add_action( 'after_switch_theme', 'boxerklub_seed_elementor_kit_variables' );
