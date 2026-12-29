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

delete_option( 'tkmo_settings' );
delete_option( 'tkmo_wizard_done' );
delete_option( 'tkmo_version' );

wp_clear_scheduled_hook( 'tkmo_cleanup' );

// phpcs:disable WordPress.DB.DirectDatabaseQuery
$wpdb->query( "DROP TABLE IF EXISTS {$wpdb->prefix}tkmo_log" );
$wpdb->query( "DELETE FROM {$wpdb->postmeta} WHERE meta_key IN ('_tkmo_done','_tkmo_saved','_tkmo_source_file')" );
// phpcs:enable
