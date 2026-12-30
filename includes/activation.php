<?php
/**
 * Plugin Activation
 *
 * @package Loginflux
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Plugin Activation
 */
function jzlf_activate() {
    $defaults = jzlf_get_default_settings();

    if ( false === get_option( 'loginflux_settings' ) ) {
        add_option( 'loginflux_settings', $defaults, '', 'no' );
    }

    add_option( 'loginflux_activation_redirect', '1', '', 'no' );
}
register_activation_hook( LOGINFLUX_FILE, 'jzlf_activate' );

/**
 * Redirect the activating administrator to the plugin settings page.
 */
function jzlf_redirect_after_activation() {
    if ( ! get_option( 'loginflux_activation_redirect' ) ) {
        return;
    }

    delete_option( 'loginflux_activation_redirect' );

    if (
        ! current_user_can( 'manage_options' )
        || wp_doing_ajax()
        || wp_doing_cron()
        || is_network_admin()
        || ( defined( 'WP_CLI' ) && WP_CLI )
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Checking WordPress core bulk activation flag only.
        || isset( $_GET['activate-multi'] )
    ) {
        return;
    }

    wp_safe_redirect( admin_url( 'options-general.php?page=loginflux' ) );
    exit;
}
add_action( 'admin_init', 'jzlf_redirect_after_activation' );