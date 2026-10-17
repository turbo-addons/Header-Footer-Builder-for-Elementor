<?php
/**
 * Uninstall routine for Header Footer Builder for Elementor.
 *
 * Sends the WPPulse "uninstalled" event. WordPress does not load the plugin's
 * normal code while deleting it, so the SDK is included directly here.
 *
 * @package HeaderFooterBuilderForElementor
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

$tahefobu_wppulse_sdk = __DIR__ . '/wppulse/wppulse-plugin-analytics-engine-sdk.php';

if ( is_readable( $tahefobu_wppulse_sdk ) ) {
	require_once $tahefobu_wppulse_sdk;

	if ( class_exists( 'WPPulse_SDK' ) ) {
		WPPulse_SDK::track_uninstall( __DIR__ . '/header-footer-builder-for-elementor.php' );
	}
}
