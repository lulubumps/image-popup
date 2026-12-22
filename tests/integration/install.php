<?php
/**
 * Provision a disposable WordPress database in CI only.
 * This file is excluded from the distribution ZIP.
 */
if ( 'cli' !== PHP_SAPI || ! getenv( 'LBP_TEST_WP_ROOT' ) || 'true' !== getenv( 'CI' ) ) {
    exit( 1 );
}
define( 'WP_INSTALLING', true );
require rtrim( getenv( 'LBP_TEST_WP_ROOT' ), '/' ) . '/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/upgrade.php';
add_filter( 'pre_wp_mail', '__return_true' );
if ( is_blog_installed() ) {
    fwrite( STDERR, "Refusing to reuse an installed database.\n" );
    exit( 1 );
}
$result = wp_install( 'Image Popup CI', 'lbp_ci_admin', 'admin@example.test', false, '', wp_generate_password( 32, true, true ) );
if ( empty( $result['user_id'] ) ) {
    fwrite( STDERR, "Installation failed.\n" );
    exit( 1 );
}
echo "WordPress " . get_bloginfo( 'version' ) . " installed in disposable database.\n";
