<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class TKMO_Admin {

    public function __construct() {
        add_action( 'admin_menu',            [ $this, 'menu' ] );
        add_action( 'admin_enqueue_scripts', [ $this, 'assets' ] );
        add_action( 'admin_init',            [ $this, 'maybe_reset_wizard' ] );
        TKMO_Ajax::register();
    }

    public function menu() {
        add_menu_page(
            'Turbo Kit',
            '⚡ Turbo Kit',
            'manage_options',
            'turbo-kit-media-optimizer',
            [ $this, 'render' ],
            'dashicons-performance',
            58
        );
    }

    public function assets( $hook ) {
        if ( strpos($hook,'turbo-kit-media-optimizer') === false ) return;
        wp_enqueue_style(  'tkmo', TKMO_URL.'assets/admin.css', [], TKMO_VERSION );
        wp_enqueue_script( 'tkmo', TKMO_URL.'assets/admin.js',  ['jquery'], TKMO_VERSION, true );
        wp_localize_script( 'tkmo', 'TKMO', [
            'ajax'    => admin_url('admin-ajax.php'),
            'nonce'   => wp_create_nonce('tkmo_nonce'),
            'caps'    => TKMO_Core::server_caps(),
            'stats'   => TKMO_Core::get_stats(),
            'wizard'  => (int) get_option('tkmo_wizard_done',0),
            'settings'=> TKMO_Core::get(),
        ]);
    }

    /**
     * "Re-run Setup" link: needs a valid nonce and admin rights,
     * and runs before any output so the redirect works.
     */
    public function maybe_reset_wizard() {
        if ( empty( $_GET['tkmo_reset_wizard'] ) || empty( $_GET['page'] ) || 'turbo-kit-media-optimizer' !== $_GET['page'] ) {
            return;
        }
        if ( ! current_user_can( 'manage_options' ) ) {
            return;
        }
        check_admin_referer( 'tkmo_reset_wizard' );
        update_option( 'tkmo_wizard_done', 0 );
        wp_safe_redirect( admin_url( 'admin.php?page=turbo-kit-media-optimizer' ) );
        exit;
    }

    public function render() {
        // Show wizard on first install
        if ( ! get_option('tkmo_wizard_done',0) ) {
            include TKMO_DIR . 'admin/views/wizard.php';
            return;
        }
        include TKMO_DIR . 'admin/views/dashboard.php';
    }
}

new TKMO_Admin();
