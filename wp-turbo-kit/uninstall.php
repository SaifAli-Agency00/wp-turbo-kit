<?php
/**
 * Runs when the plugin is deleted from the Plugins screen.
 * Removes this plugin's own settings, log table and post meta.
 * Converted WebP files and kept originals are left in the Media Library.
 */
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
    exit;
}

global $wpdb;

delete_option( 'wtk_settings' );
delete_option( 'wtk_wizard_done' );
delete_option( 'wtk_version' );

wp_clear_scheduled_hook( 'wtk_cleanup' );

// phpcs:disable WordPress.DB.DirectDatabaseQuery
$wpdb->query( "DROP TABLE IF EXISTS {$wpdb->prefix}wtk_log" );
$wpdb->query( "DELETE FROM {$wpdb->postmeta} WHERE meta_key IN ('_wtk_done','_wtk_saved')" );
// phpcs:enable
