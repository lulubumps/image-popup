<?php
/**
 * Isolated authorization tests using WordPress function doubles.
 * Run with PHP. This tests plugin guards, not WordPress's nonce implementation.
 */
define( 'ABSPATH', __DIR__ );
require dirname( __DIR__ ) . '/includes/class-lbp-config.php';
require dirname( __DIR__ ) . '/includes/class-lbp-admin.php';
$can_manage = true; $can_edit = true; $revision = false; $autosave = false; $writes = array();
function current_user_can( $cap, ...$args ) { return 'manage_options' === $cap ? $GLOBALS['can_manage'] : $GLOBALS['can_edit']; }
function wp_is_post_revision( $id ) { return $GLOBALS['revision']; }
function wp_is_post_autosave( $id ) { return $GLOBALS['autosave']; }
function wp_verify_nonce( $value, $action ) { return $value === 'nonce:' . $action; }
function sanitize_text_field( $value ) { return is_string( $value ) ? trim( strip_tags( $value ) ) : ''; }
function wp_unslash( $value ) { return $value; }
function get_post_type( $id ) { return 2 === $id ? 'page' : ( 1 === $id ? 'attachment' : false ); }
function get_post_status( $id ) { return 2 === $id ? 'publish' : 'inherit'; }
function get_post_field( $field, $id ) { return 'post_status' === $field ? 'inherit' : 0; }
function get_post_mime_type( $id ) { return 'image/png'; }
function update_post_meta( $id, $key, $data ) { $GLOBALS['writes'][] = array( $id, $key, $data ); }
function check( $ok, $message ) {
    if ( ! $ok ) { fwrite( STDERR, "FAIL: $message\n" ); exit( 1 ); }
    echo "PASS: $message\n";
}
$post = (object) array( 'post_type' => LBP_Config::TYPE );
$submission = array( 'lbp_nonce'=>'nonce:lbp_save_popup_43', 'lbp_image'=>'1', 'lbp_pages'=>array('2'), 'lbp_seconds'=>'20' );
$_POST = $submission; $can_manage = false;
LBP_Admin::save( 43, $post ); check( ! $writes, 'Non-administrator cannot save' );
$can_manage = true; $can_edit = false;
LBP_Admin::save( 43, $post ); check( ! $writes, 'Missing edit_post capability rejected' );
$can_edit = true; unset( $_POST['lbp_nonce'] );
LBP_Admin::save( 43, $post ); check( ! $writes, 'Missing nonce rejected' );
$_POST = $submission; $_POST['lbp_nonce'] = array('x');
LBP_Admin::save( 43, $post ); check( ! $writes, 'Array nonce rejected' );
$_POST = $submission;
LBP_Admin::save( 44, $post ); check( ! $writes, 'Nonce from another campaign rejected' );
LBP_Admin::save( 43, (object) array('post_type'=>'page') ); check( ! $writes, 'Wrong post type rejected' );
$revision = true;
LBP_Admin::save( 43, $post ); check( ! $writes, 'Revision ignored' );
$revision = false; $autosave = true;
LBP_Admin::save( 43, $post ); check( ! $writes, 'Autosave ignored' );
$autosave = false;
LBP_Admin::save( 43, $post );
check( count($writes) === 1 && $writes[0][0] === 43 && $writes[0][1] === LBP_Config::META && $writes[0][2]['image'] === 1, 'Authorized submission saved' );
$_POST['lbp_image'] = array('1'); $_POST['lbp_scope'] = 'bad'; $_POST['lbp_seconds'] = '1000';
LBP_Admin::save( 43, $post );
check( $writes[1][2]['image'] === 0 && $writes[1][2]['scope'] === 'selected' && $writes[1][2]['seconds'] === 300, 'Malformed input normalized safely' );

$_POST = $submission; $_POST['lbp_pages'] = array( array('2'), '2', '<script>3</script>' ); $_POST['lbp_scope'] = '<script>alert(1)</script>';
LBP_Admin::save( 43, $post );
check( $writes[2][2]['pages'] === array(2) && $writes[2][2]['scope'] === 'selected', 'Nested page values and unexpected scope safely rejected' );
