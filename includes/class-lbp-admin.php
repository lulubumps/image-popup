<?php
/**
 * Admin UI, script loading and authorized configuration writes.
 *
 * @package Image_Popup
 */
defined( 'ABSPATH' ) || exit;

final class LBP_Admin {
    /** Attach the editor-only WordPress hooks. */
    public static function init() {
        add_action( 'add_meta_boxes_' . LBP_Config::TYPE, array( __CLASS__, 'metabox' ) );
        add_action( 'save_post_' . LBP_Config::TYPE, array( __CLASS__, 'save' ), 10, 2 );
        add_action( 'admin_enqueue_scripts', array( __CLASS__, 'admin_assets' ) );
    }

    /** Register the native campaign configuration metabox. */
    public static function metabox() {
        add_meta_box( 'lbp-popup-settings', __( 'Notice settings', 'image-popup' ), array( __CLASS__, 'fields' ), LBP_Config::TYPE, 'normal', 'high' );
    }

    /** Render the settings and a nonce tied to the specific campaign. */
    public static function fields( $post ) {
        if ( ! current_user_can( LBP_Config::CAPABILITY ) ) { return; }
        $c = LBP_Config::get( $post->ID );
        wp_nonce_field( 'lbp_save_popup_' . $post->ID, 'lbp_nonce' );
        require LBP_IMAGE_POPUP_DIR . 'templates/admin-settings.php';
    }

    /**
     * Persist a campaign after checking authorization, intent and target identity.
     * Only validated, unslashed data passes into the data model. Missing nonce
     * (quick edit, autosave, API or unrelated programmatic updates) leaves metadata intact.
     *
     * @param int $id Campaign ID.
     * @param WP_Post $post WordPress post being saved.
     */
    public static function save( $id, $post ) {
        if ( LBP_Config::TYPE !== $post->post_type || ! current_user_can( LBP_Config::CAPABILITY )
            || ! current_user_can( 'edit_post', $id ) || wp_is_post_revision( $id ) || wp_is_post_autosave( $id )
            || ! isset( $_POST['lbp_nonce'] ) || ! is_string( $_POST['lbp_nonce'] )
            || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['lbp_nonce'] ) ), 'lbp_save_popup_' . $id ) ) {
            return;
        }
        $raw = array();
        foreach ( array( 'image', 'scope', 'pages', 'seconds', 'mode' ) as $name ) {
            $key = 'lbp_' . $name;
            if ( ! isset( $_POST[$key] ) ) {
                continue;
            }
            if ( 'pages' === $name && is_array( $_POST[$key] ) ) {
                // Sanitize individual IDs; the model rejects invalid and nested values.
                $raw[$name] = array_map( 'sanitize_text_field', wp_unslash( $_POST[$key] ) );
            } elseif ( is_string( $_POST[$key] ) ) {
                $raw[$name] = sanitize_text_field( wp_unslash( $_POST[$key] ) );
            }
        }
        $normalized = LBP_Config::normalize( $raw );
        update_post_meta( $id, LBP_Config::META, $normalized );
    }

    /**
     * Load WordPress media library and local assets only in the campaign editor.
     * @param string $hook Current admin screen hook.
     */
    public static function admin_assets( $hook ) {
        $screen = get_current_screen();
        if ( ! $screen || LBP_Config::TYPE !== $screen->post_type || ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) { return; }
        wp_enqueue_media();
        wp_enqueue_script( 'lbp-admin', plugins_url( 'assets/admin.js', LBP_IMAGE_POPUP_FILE ), array( 'jquery' ), LBP_IMAGE_POPUP_VERSION, true );
        wp_enqueue_style( 'lbp-admin', plugins_url( 'assets/admin.css', LBP_IMAGE_POPUP_FILE ), array(), LBP_IMAGE_POPUP_VERSION );
    }
}
