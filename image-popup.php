<?php
/**
 * Plugin Name: Image Popup
 * Plugin URI: https://github.com/lulubumps/image-popup
 * Description: Muestra avisos exclusivamente de imagen en páginas seleccionadas, con cierre automático o manual.
 * Version: 1.1.0
 * Author: Lulubumps
 * Author URI: https://github.com/lulubumps
 * Requires at least: 6.2
 * Requires PHP: 7.4
 * License: GPL-2.0-or-later
 * Text Domain: image-popup
 */

defined( 'ABSPATH' ) || exit;

/**
 * Bootstrap: plugin identity, paths and hook registration only.
 * Keep business logic in includes/ and markup in templates/.
 */
define( 'LBP_IMAGE_POPUP_VERSION', '1.1.0' );
define( 'LBP_IMAGE_POPUP_FILE', __FILE__ );
define( 'LBP_IMAGE_POPUP_DIR', plugin_dir_path( __FILE__ ) );

require_once LBP_IMAGE_POPUP_DIR . 'includes/class-lbp-config.php';
require_once LBP_IMAGE_POPUP_DIR . 'includes/class-lbp-admin.php';
require_once LBP_IMAGE_POPUP_DIR . 'includes/class-lbp-frontend.php';

add_action( 'init', array( 'LBP_Config', 'register' ) );
LBP_Admin::init();
LBP_Frontend::init();
