<?php
/**
 * Plugin Name:       Turbo Kit Media Optimizer
 * Plugin URI:        https://github.com/SaifAli-Agency00/wp-turbo-kit
 * Description:       Convert images to WebP, compress under your target size, bulk optimize and find unused images.
 * Version:           1.1.0
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Author:            Advertidea
 * Author URI:        https://advertidea.com
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       turbo-kit-media-optimizer
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* ============================================================
   CONSTANTS
============================================================ */
define( 'TKMO_VERSION',     '1.1.0' );
define( 'TKMO_FILE',        __FILE__ );
define( 'TKMO_DIR',         plugin_dir_path( __FILE__ ) );
define( 'TKMO_URL',         plugin_dir_url( __FILE__ ) );
define( 'TKMO_SLUG',        'turbo-kit-media-optimizer' );

/* ============================================================
   AUTOLOADER
============================================================ */
spl_autoload_register( function( $class ) {
    if ( strpos( $class, 'TKMO_' ) !== 0 ) return;
    $file = TKMO_DIR . 'includes/class-' . strtolower( str_replace( '_', '-', $class ) ) . '.php';
    if ( file_exists( $file ) ) require_once $file;
} );

require_once TKMO_DIR . 'admin/class-tkmo-admin.php';

/* ============================================================
   ACTIVATION / DEACTIVATION
============================================================ */
register_activation_hook( TKMO_FILE,   array( 'TKMO_Core', 'activate' ) );
register_deactivation_hook( TKMO_FILE, array( 'TKMO_Core', 'deactivate' ) );

/* ============================================================
   BOOT
============================================================ */
add_action( 'plugins_loaded', 'tkmo_boot' );

function tkmo_boot() {
    // Boot core
    TKMO_Core::init();

    // Auto-convert on upload is registered in TKMO_Core::init().
}
