<?php
/**
 * Plugin Name: Image Popup
 * Plugin URI: https://github.com/lulubumps/image-popup
 * Description: Display image-only notices on selected pages, with automatic or manual dismissal.
 * Version: 1.2.2
 * Author: Lulubumps
 * Author URI: https://github.com/lulubumps
 * Requires at least: 6.2
 * Requires PHP: 7.4
 * License: GPL-2.0-or-later
 * Text Domain: image-popup
 * Domain Path: /languages
 */

defined( 'ABSPATH' ) || exit;

/**
 * Bootstrap: plugin identity, paths and hook registration only.
 * Keep business logic in includes/ and markup in templates/.
 */
define( 'LBP_IMAGE_POPUP_VERSION', '1.2.2' );
define( 'LBP_IMAGE_POPUP_FILE', __FILE__ );
define( 'LBP_IMAGE_POPUP_DIR', plugin_dir_path( __FILE__ ) );

require_once LBP_IMAGE_POPUP_DIR . 'includes/class-lbp-config.php';
require_once LBP_IMAGE_POPUP_DIR . 'includes/class-lbp-admin.php';
require_once LBP_IMAGE_POPUP_DIR . 'includes/class-lbp-frontend.php';

/** Register the bundled catalog path for WordPress just-in-time translation loading. */
function lbp_image_popup_load_textdomain() {
    global $wp_textdomain_registry;
    $wp_textdomain_registry->set_custom_path( 'image-popup', LBP_IMAGE_POPUP_DIR . 'languages' );
}
add_action( 'init', 'lbp_image_popup_load_textdomain', 0 );
add_action( 'init', array( 'LBP_Config', 'register' ) );
LBP_Admin::init();
LBP_Frontend::init();
