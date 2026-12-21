<?php
/**
 * ACF Pro: options page and a notice when the plugin is missing.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'admin_notices', function () {
	if ( function_exists( 'acf_add_options_page' ) || ! current_user_can( 'activate_plugins' ) ) {
		return;
	}
	echo '<div class="notice notice-error"><p>' . esc_html__( 'The IPI Wealth Management theme needs Advanced Custom Fields PRO. Install and activate it to edit page sections and Site Settings.', 'ipi' ) . '</p></div>';
} );

add_action( 'acf/init', function () {
	if ( ! function_exists( 'acf_add_options_page' ) ) {
		return;
	}
	acf_add_options_page( array(
		'page_title' => __( 'Site Settings', 'ipi' ),
		'menu_title' => __( 'Site Settings', 'ipi' ),
		'menu_slug'  => 'ipi-settings',
		'capability' => 'edit_theme_options',
		'icon_url'   => 'dashicons-admin-generic',
		'position'   => 59,
		'redirect'   => false,
	) );
} );
