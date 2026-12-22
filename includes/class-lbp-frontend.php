<?php
/**
 * Select one eligible published campaign, enqueue assets and render the dialog.
 *
 * @package Image_Popup
 */
defined( 'ABSPATH' ) || exit;

final class LBP_Frontend {
    /** @var array|null Selected campaign for the current request. */
    private static $campaign = null;

    /** Register hooks for public HTML pages only. */
    public static function init() {
        add_action( 'wp_enqueue_scripts', array( __CLASS__, 'front_assets' ) );
        add_action( 'wp_footer', array( __CLASS__, 'render' ), 5 );
    }

    /**
     * Select the newest matching published campaign in bounded query batches.
     * Never render on preview, feed, 404 or protected/private singular requests.
     */
    public static function front_assets() {
        self::$campaign = null;
        if ( is_admin() || is_feed() || is_preview() || is_404() ) { return; }
        if ( is_singular() ) {
            $post = get_queried_object();
            if ( ! $post || 'publish' !== $post->post_status || ! empty( $post->post_password ) ) { return; }
        }
        if ( is_home() && (int) get_option( 'page_for_posts' ) ) {
            $posts_page = get_post( (int) get_option( 'page_for_posts' ) );
            if ( ! $posts_page || 'publish' !== $posts_page->post_status || ! empty( $posts_page->post_password ) ) { return; }
        }
        $batch = 1;
        do {
            $ids = get_posts( array(
                'post_type' => LBP_Config::TYPE, 'post_status' => 'publish', 'has_password' => false,
                'numberposts' => 50, 'offset' => ( $batch++ - 1 ) * 50, 'fields' => 'ids',
                'orderby' => array( 'date' => 'DESC', 'ID' => 'DESC' ),
                'no_found_rows' => true,
            ) );
            foreach ( $ids as $id ) {
                // Defense in depth if a query filter alters the eligible posts.
                if ( ! LBP_Config::eligible_campaign( $id ) ) { continue; }
                $config = LBP_Config::get( $id );
                if ( LBP_Config::matches( $config ) ) {
                    self::$campaign = $config;
                    break 2;
                }
            }
        } while ( count( $ids ) === 50 );
        if ( ! self::$campaign ) { return; }
        wp_enqueue_style( 'lbp-popup', plugins_url( 'assets/popup.css', LBP_IMAGE_POPUP_FILE ), array(), LBP_IMAGE_POPUP_VERSION );
        wp_enqueue_script( 'lbp-popup', plugins_url( 'assets/popup.js', LBP_IMAGE_POPUP_FILE ), array(), LBP_IMAGE_POPUP_VERSION, true );
    }

    /** Render only the validated image with an accessible native dialog and close button. */
    public static function render() {
        $c = self::$campaign;
        if ( ! $c || ! LBP_Config::valid_image( $c['image'] ) ) { return; }
        $alt = trim( (string) get_post_meta( $c['image'], '_wp_attachment_image_alt', true ) );
        $img = wp_get_attachment_image( $c['image'], 'full', false, array(
            'class' => 'lbp-popup-image', 'alt' => $alt ?: __( 'Image notice', 'image-popup' ),
            'loading' => 'eager', 'decoding' => 'async',
        ) );
        if ( ! $img ) { return; }
        require LBP_IMAGE_POPUP_DIR . 'templates/popup.php';
    }
}
