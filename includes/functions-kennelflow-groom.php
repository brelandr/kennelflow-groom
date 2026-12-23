<?php
/**
 * GroomPress public helpers.
 *
 * @package GroomPress
 */

defined( 'ABSPATH' ) || exit;

/**
 * Top-level GroomPress Salon admin menu slug (`add_menu_page` parent).
 *
 * @return string
 */
function groompress_get_salon_menu_slug() {
	return apply_filters( 'groompress_salon_menu_slug', 'groompress-salon' );
}

/**
 * Whether KennelFlow Vet EMR capabilities are available (groomer medical access integration).
 *
 * @return bool
 */
function kennelflow_groom_vet_emr_active() {
	return class_exists( 'KennelFlow_Vet_Capabilities' );
}

/**
 * Plugins screen: Live demo (full KennelFlow suite on InstaWP) and Get Premium links.
 *
 * @return void
 */
function kennelflow_groom_register_suite_demo_links() {
	if ( ! function_exists( 'ltkf_register_suite_demo_plugin_links' ) ) {
		$core_helper = WP_PLUGIN_DIR . '/kennelflow-core/includes/plugin-suite-demo-links.php';
		if ( is_readable( $core_helper ) ) {
			require_once $core_helper;
		}
	}

	if ( function_exists( 'ltkf_register_suite_demo_plugin_links' ) ) {
		ltkf_register_suite_demo_plugin_links(
			KENNELFLOW_GROOM_PLUGIN_BASENAME,
			'kennelflow-groom',
			'kennelflow-groom-pro/kennelflow-groom-pro.php'
		);
	}
}

add_action( 'plugins_loaded', 'kennelflow_groom_register_suite_demo_links', 2 );
