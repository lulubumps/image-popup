<?php
/**
 * Dependency-free unit harness for the configuration model.
 * These stubs represent WordPress responses; they are not full integration tests.
 * Run: php tests/config-test.php
 */
define( 'ABSPATH', __DIR__ );
$posts = array(
    1 => (object) array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'post_parent' => 0, 'mime' => 'image/png' ),
    2 => (object) array( 'post_type' => 'page', 'post_status' => 'publish', 'post_password' => '' ),
    3 => (object) array( 'post_type' => 'page', 'post_status' => 'private', 'post_password' => '' ),
    4 => (object) array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'post_parent' => 3, 'mime' => 'image/jpeg' ),
    5 => (object) array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'post_parent' => 0, 'mime' => 'image/svg+xml' ),
    6 => (object) array( 'post_type' => 'attachment', 'post_status' => 'trash', 'post_parent' => 0, 'mime' => 'image/png' ),
    7 => (object) array( 'post_type' => 'lbp_image_popup', 'post_status' => 'draft', 'post_password' => '' ),
    8 => (object) array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'post_parent' => 7, 'mime' => 'image/webp' ),
);
function get_post( $id ) { return $GLOBALS['posts'][$id] ?? null; }
function get_post_field( $field, $id ) { return get_post( $id )->$field ?? ''; }
function get_post_type( $id ) { return get_post_field( 'post_type', $id ); }
function get_post_status( $id ) { return get_post_field( 'post_status', $id ); }
function get_post_mime_type( $id ) { return get_post_field( 'mime', $id ); }
function is_post_type_viewable( $type ) { return 'page' === $type; }
function is_page() { return ! ( $GLOBALS['posts_index'] ?? false ); }
function is_home() { return $GLOBALS['posts_index'] ?? false; }
function get_option( $key ) { return 2; }
function get_queried_object_id() { return 2; }

require dirname( __DIR__ ) . '/includes/class-lbp-config.php';
function check( $condition, $message ) {
    if ( ! $condition ) { fwrite( STDERR, "FAIL: $message\n" ); exit( 1 ); }
    echo "PASS: $message\n";
}
check( LBP_Config::valid_image( 1 ), 'Raster attachment allowed' );
check( ! LBP_Config::valid_image( 4 ), 'Private-parent image rejected' );
check( ! LBP_Config::valid_image( 5 ), 'SVG rejected' );
check( ! LBP_Config::valid_image( 6 ), 'Trashed image rejected' );
check( LBP_Config::valid_image( 8 ), 'Campaign draft attachment allowed' );
$c = LBP_Config::normalize( array( 'image'=>'1', 'scope'=>'unexpected', 'pages'=>array('2','2','3','-2','2x',array()), 'seconds'=>'9999', 'mode'=>'unknown' ) );
check( $c === array( 'image'=>1, 'scope'=>'selected', 'pages'=>array(2), 'seconds'=>300, 'mode'=>'both' ), 'Malformed settings rejected or bounded' );
check( LBP_Config::matches( $c ), 'Selected page matches' );
$c['pages'] = array();
check( ! LBP_Config::matches( $c ), 'Empty selection fails closed' );
check( 0 === LBP_Config::normalize( array('image'=>'-1') )['image'], 'Negative ID rejected' );
check( 8 === LBP_Config::normalize( array('seconds'=>array('5')) )['seconds'], 'Non-scalar duration uses default' );
check( 1 === LBP_Config::normalize( array('seconds'=>'-5') )['seconds'], 'Negative duration bounded' );

$posts[9] = (object) array( 'post_type'=>'lbp_image_popup', 'post_status'=>'publish', 'post_password'=>'test' );
$posts[10] = (object) array( 'post_type'=>'lbp_image_popup', 'post_status'=>'publish', 'post_password'=>'' );
check( ! LBP_Config::eligible_campaign( 9 ), 'Password-protected campaign rejected' );
check( ! LBP_Config::eligible_campaign( 7 ), 'Draft campaign rejected' );
check( LBP_Config::eligible_campaign( 10 ), 'Published unprotected campaign eligible' );
check( ! LBP_Config::eligible_campaign( 2 ), 'Wrong campaign post type rejected' );
$posts_index = true;
check( LBP_Config::matches( array( 'image'=>1, 'scope'=>'selected', 'pages'=>array(2) ) ), 'Static posts index is targetable' );
check( ! LBP_Config::matches( array( 'image'=>1, 'scope'=>'selected', 'pages'=>array(3) ) ), 'Unselected posts index rejected' );
