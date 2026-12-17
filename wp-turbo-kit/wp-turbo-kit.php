<?php
/**
 * Plugin Name:       WP Turbo Kit — Media Optimizer
 * Plugin URI:        https://github.com/SaifAli-Agency00/wp-turbo-kit
 * Description:       Convert images to WebP, compress under your target size, bulk optimize and find unused images.
 * Version:           1.1.0
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Author:            Advertidea
 * Author URI:        https://advertidea.com
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       wp-turbo-kit
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* ============================================================
   CONSTANTS
============================================================ */
define( 'WTK_VERSION',     '1.1.0' );
define( 'WTK_FILE',        __FILE__ );
define( 'WTK_DIR',         plugin_dir_path( __FILE__ ) );
define( 'WTK_URL',         plugin_dir_url( __FILE__ ) );
define( 'WTK_SLUG',        'wp-turbo-kit' );

/* ============================================================
   AUTOLOADER
============================================================ */
spl_autoload_register( function( $class ) {
    if ( strpos( $class, 'WTK_' ) !== 0 ) return;
    $file = WTK_DIR . 'includes/class-' . strtolower( str_replace( '_', '-', $class ) ) . '.php';
    if ( file_exists( $file ) ) require_once $file;
} );

require_once WTK_DIR . 'admin/class-wtk-admin.php';

/* ============================================================
   ACTIVATION / DEACTIVATION
============================================================ */
register_activation_hook( WTK_FILE,   array( 'WTK_Core', 'activate' ) );
register_deactivation_hook( WTK_FILE, array( 'WTK_Core', 'deactivate' ) );

/* ============================================================
   BOOT
============================================================ */
add_action( 'plugins_loaded', 'wtk_boot' );

function wtk_boot() {
    // Boot core
    WTK_Core::init();

    // Auto-convert on upload is registered in WTK_Core::init().
}
