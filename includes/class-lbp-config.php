<?php
/**
 * Campaign data model, authorization and normalized configuration.
 *
 * @package Image_Popup
 */
defined( 'ABSPATH' ) || exit;

final class LBP_Config {
    const TYPE = 'lbp_image_popup';
    const META = '_lbp_popup_config';
    const CAPABILITY = 'manage_options';
    const MIME_TYPES = array( 'image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/avif' );

    /** Register an admin-only, non-queryable custom post type. */
    public static function register() {
        register_post_type( self::TYPE, array(
            'labels' => array(
                'name' => __( 'Image Popups', 'image-popup' ),
                'singular_name' => __( 'Image Popup', 'image-popup' ),
                'add_new_item' => __( 'Add image notice', 'image-popup' ),
                'edit_item' => __( 'Edit image notice', 'image-popup' ),
                'add_new' => __( 'Add notice', 'image-popup' ),
            ),
            'public' => false,
            'show_ui' => true,
            'show_in_rest' => false,
            'show_in_nav_menus' => false,
            'show_in_admin_bar' => false,
            'can_export' => false,
            'publicly_queryable' => false,
            'exclude_from_search' => true,
            'rewrite' => false,
            'query_var' => false,
            'menu_icon' => 'dashicons-format-image',
            'supports' => array( 'title' ),
            'map_meta_cap' => false,
            'capabilities' => array_fill_keys( array(
                'edit_post', 'read_post', 'delete_post', 'edit_posts', 'edit_others_posts',
                'publish_posts', 'read_private_posts', 'delete_posts', 'delete_private_posts',
                'delete_published_posts', 'delete_others_posts', 'edit_private_posts',
                'edit_published_posts', 'create_posts'
            ), self::CAPABILITY ),
        ) );
    }

    /**
     * Load metadata using the original storage key for backwards compatibility.
     * Re-normalize persisted values so corrupt or legacy data fails closed.
     *
     * @param int $id Campaign post ID.
     * @return array Validated scalar values and a list of page IDs.
     */
    public static function get( $id ) {
        $raw = get_post_meta( $id, self::META, true );
        return self::normalize( is_array( $raw ) ? $raw : array() );
    }

    /**
     * Accept only positive decimal IDs; reject arrays, negative and mixed strings.
     *
     * @param mixed $value Candidate identifier.
     * @return int Valid ID or zero.
     */
    public static function id( $value ) {
        if ( ! is_int( $value ) && ! is_string( $value ) ) { return 0; }
        $value = filter_var( $value, FILTER_VALIDATE_INT, array( 'options' => array( 'min_range' => 1 ) ) );
        return false === $value ? 0 : $value;
    }

    /**
     * Normalize submission or persisted settings; validate referenced WordPress objects.
     * Unknown scope is selected pages, never unrestricted site-wide display.
     *
     * @param array $raw Untrusted configuration.
     * @return array Canonical configuration.
     */
    public static function normalize( array $raw ) {
        $image = self::id( $raw['image'] ?? 0 );
        $pages = array();
        foreach ( is_array( $raw['pages'] ?? null ) ? $raw['pages'] : array() as $value ) {
            $page = self::id( $value );
            if ( $page && ! isset( $pages[$page] ) && 'page' === get_post_type( $page ) && 'publish' === get_post_status( $page ) ) {
                $pages[$page] = $page;
            }
        }
        $seconds = $raw['seconds'] ?? 8;
        $seconds = ( is_int( $seconds ) || is_string( $seconds ) ) ? filter_var( $seconds, FILTER_VALIDATE_INT ) : false;
        return array(
            'image'   => self::valid_image( $image ) ? $image : 0,
            'scope'   => 'all' === ( $raw['scope'] ?? '' ) ? 'all' : 'selected',
            'pages'   => array_values( $pages ),
            'seconds' => false === $seconds ? 8 : max( 1, min( 300, $seconds ) ),
            'mode'    => 'manual' === ( $raw['mode'] ?? '' ) ? 'manual' : 'both',
        );
    }

    /**
     * Permit raster images managed by WordPress, rejecting SVG and non-image attachments.
     * Reject media associated with unrelated unpublished, private or password-protected
     * content. Unattached images and images uploaded specifically to a campaign are allowed.
     *
     * @param int $id Attachment ID.
     * @return bool Whether the attachment is eligible.
     */
    public static function valid_image( $id ) {
        if ( ! $id || 'attachment' !== get_post_type( $id ) || 'inherit' !== get_post_field( 'post_status', $id )
            || ! in_array( get_post_mime_type( $id ), self::MIME_TYPES, true ) ) { return false; }
        $parent_id = (int) get_post_field( 'post_parent', $id );
        if ( ! $parent_id ) { return true; }
        $parent = get_post( $parent_id );
        if ( ! $parent || 'trash' === $parent->post_status || ! empty( $parent->post_password ) ) { return false; }
        if ( self::TYPE === $parent->post_type ) { return true; }
        return 'publish' === $parent->post_status && is_post_type_viewable( $parent->post_type );
    }

    /** Only published, non-password-protected campaigns can render publicly. */
    public static function eligible_campaign( $id ) {
        $post = get_post( $id );
        return $post && self::TYPE === $post->post_type && 'publish' === $post->post_status
            && empty( $post->post_password );
    }

    /**
     * Check placement against the current request.
     * @param array $config Normalized configuration.
     * @return bool Whether the campaign targets this page.
     */
    public static function matches( array $config ) {
        if ( $config['image'] <= 0 ) { return false; }
        if ( 'all' === $config['scope'] ) { return true; }
        // A static posts index is a selectable page, even though is_page() is false.
        $page_id = is_page() ? (int) get_queried_object_id() :
            ( is_home() ? (int) get_option( 'page_for_posts' ) : 0 );
        return $page_id > 0 && in_array( $page_id, $config['pages'], true );
    }
}
