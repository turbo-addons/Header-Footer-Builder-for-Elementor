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

