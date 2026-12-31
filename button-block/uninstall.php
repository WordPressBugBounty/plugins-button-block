<?php
/**
 * Uninstall handler for Button Block.
 *
 * Cleans up plugin data when the plugin is deleted from the admin.
 * Only runs if the user has opted in via the "Delete data on uninstall" setting.
 *
 * @package BTN
 */

// Exit if not called by WordPress.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

// Freemius Lite: remove the opt-in data it stored for this plugin (whatever the setting below). Nothing is sent anywhere.
if ( file_exists( __DIR__ . '/vendor/freemius-lite/inc/Uninstall.php' ) ) {
	require_once __DIR__ . '/vendor/freemius-lite/inc/Uninstall.php';
	fs_lite_uninstall( 'button-block' );
}

// Everything the plugin stores is in btnbOptions. Earlier versions kept the uninstall choice in btn_options.
$btnbOptions = get_option( 'btnbOptions', false );
if ( is_array( $btnbOptions ) ) {
	$btnbIsDeleteData = ! empty( $btnbOptions['deleteDataOnUninstall'] );
} else {
	$btnbLegacyOptions = get_option( 'btn_options', [] );
	$btnbIsDeleteData = is_array( $btnbLegacyOptions ) && ! empty( $btnbLegacyOptions['delete_data_on_uninstall'] );
}

if ( ! $btnbIsDeleteData ) {
	return;
}

// Button Block Pro uses the same posts and options: keep the data while it is installed. Both editions share the text domain.
if ( ! function_exists( 'get_plugins' ) ) {
	require_once ABSPATH . 'wp-admin/includes/plugin.php';
}
$btnbThisPlugin = plugin_basename( __DIR__ . '/index.php' );
foreach ( get_plugins() as $btnbPluginFile => $btnbPluginData ) {
	if ( $btnbPluginFile !== $btnbThisPlugin && 'button-block' === ( $btnbPluginData['TextDomain'] ?? '' ) ) {
		return;
	}
}

// 1. Delete all 'button-block' custom post type posts (the [btn_block] shortcode buttons) and their meta/revisions.
$btnbPostIds = get_posts( [
	'post_type'			=> 'button-block',
	'posts_per_page'	=> -1,
	'fields'			=> 'ids',
	'post_status'		=> 'any',
] );

if ( ! empty( $btnbPostIds ) ) {
	foreach ( $btnbPostIds as $btnbPostId ) {
		wp_delete_post( $btnbPostId, true ); // Force delete (bypass trash).
	}
}

// The email lead table belongs to Button Block Pro; its own uninstall removes it.

// 2. Delete the plugin's options (btnbOptions and those of earlier versions) and transients.
foreach ( [ 'btnbOptions', 'btn_options', 'button_block_option' ] as $btnbOption ) {
	delete_option( $btnbOption );
}
delete_transient( 'button-block-activation-redirect' );
