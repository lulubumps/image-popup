<?php
/**
 * Integration tests: actual WordPress users, capabilities, nonces, metadata,
 * post queries and REST dispatch. Run only against the disposable CI site.
 */
if ( 'cli' !== PHP_SAPI || ! getenv( 'LBP_TEST_WP_ROOT' ) || 'true' !== getenv( 'CI' ) ) {
    exit( 1 );
}
require rtrim( getenv( 'LBP_TEST_WP_ROOT' ), '/' ) . '/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/plugin.php';
function lbp_ci_check( $ok, $message ) {
    if ( ! $ok ) { fwrite( STDERR, "FAIL: $message\n" ); exit( 1 ); }
    echo "PASS: $message\n";
}
lbp_ci_check( 'Image Popup CI' === get_option( 'blogname' ), 'Disposable site verified' );
$admin = get_user_by( 'login', 'lbp_ci_admin' );
lbp_ci_check( $admin instanceof WP_User, 'CI administrator exists' );
wp_set_current_user( $admin->ID );
$result = activate_plugin( 'image-popup/image-popup.php' );
lbp_ci_check( ! is_wp_error( $result ), 'Plugin activation succeeds' );
LBP_Config::register();
$type = get_post_type_object( LBP_Config::TYPE );
lbp_ci_check( $type && ! $type->public && ! $type->publicly_queryable && ! $type->show_in_rest, 'Internal post type not public or REST exposed' );
$campaign = wp_insert_post( array( 'post_type'=>LBP_Config::TYPE, 'post_status'=>'publish', 'post_title'=>'CI campaign' ), true );
$other = wp_insert_post( array( 'post_type'=>LBP_Config::TYPE, 'post_status'=>'publish', 'post_title'=>'CI other campaign' ), true );
$page = wp_insert_post( array( 'post_type'=>'page', 'post_status'=>'publish', 'post_title'=>'CI page' ), true );
$attachment = wp_insert_attachment( array( 'post_title'=>'CI image', 'post_status'=>'inherit', 'post_mime_type'=>'image/png' ), false, 0, true );
foreach ( array($campaign,$other,$page,$attachment) as $id ) {
    lbp_ci_check( is_int($id) && $id > 0, 'Fixture created' );
}
$baseline = array( 'image'=>$attachment, 'scope'=>'selected', 'pages'=>array($page), 'seconds'=>8, 'mode'=>'both' );
update_post_meta( $campaign, LBP_Config::META, $baseline );
$roles = array( 'administrator' => $admin->ID );
$http_users = array();
$admin_password = wp_generate_password( 32, true, true );
wp_set_password( $admin_password, $admin->ID );
$http_users['administrator'] = array( 'login'=>$admin->user_login, 'password'=>$admin_password );
foreach ( array('editor','author','contributor','subscriber') as $role ) {
    $password = wp_generate_password( 32, true, true );
    $id = wp_insert_user( array(
        'user_login'=>'lbp_ci_' . $role, 'user_email'=>$role . '@example.test',
        'user_pass'=>$password, 'role'=>$role,
    ) );
    lbp_ci_check( ! is_wp_error($id), "$role account created" );
    $roles[$role] = $id;
    $http_users[$role] = array('login'=>'lbp_ci_' . $role,'password'=>$password);
}
$roles['anonymous'] = 0;
foreach ( $roles as $role => $id ) {
    wp_set_current_user( $id );
    $allowed = 'administrator' === $role;
    foreach ( array('edit_posts','create_posts','publish_posts','delete_posts','read_private_posts','edit_others_posts','edit_published_posts','delete_others_posts') as $cap ) {
        lbp_ci_check( current_user_can( $type->cap->$cap ) === $allowed, "$role: $cap" );
    }
    foreach ( array('edit_post','read_post','delete_post') as $cap ) {
        lbp_ci_check( current_user_can( $cap, $campaign ) === $allowed, "$role: $cap campaign" );
    }
    // Even a legitimate nonce generated for an unauthorized user cannot grant privileges.
    $_POST = array(
        'lbp_nonce'=>wp_create_nonce('lbp_save_popup_' . $campaign), 'lbp_image'=>(string)$attachment,
        'lbp_scope'=>'selected', 'lbp_pages'=>array((string)$page),'lbp_seconds'=>'35','lbp_mode'=>'manual',
    );
    // Exercise the actual registered WordPress save hook, not an emulated permission function.
    do_action( 'save_post_' . LBP_Config::TYPE, $campaign, get_post($campaign), true );
    $stored = get_post_meta( $campaign, LBP_Config::META, true );
    lbp_ci_check( $allowed ? 35 === $stored['seconds'] && 'manual' === $stored['mode'] : $baseline === $stored, "$role: configuration write authorization" );
    // Reset fixture for each isolated test, using trusted internal WordPress API.
    update_post_meta( $campaign, LBP_Config::META, $baseline );
    $rest = rest_do_request( '/wp/v2/' . LBP_Config::TYPE );
    lbp_ci_check( 404 === $rest->get_status(), "$role: REST campaign route unavailable" );
}
wp_set_current_user( $admin->ID );
foreach ( array( '', 'invalid', wp_create_nonce('lbp_save_popup_' . $other) ) as $nonce ) {
    $_POST = array( 'lbp_nonce'=>$nonce, 'lbp_seconds'=>'200' );
    do_action( 'save_post_' . LBP_Config::TYPE, $campaign, get_post($campaign), true );
    lbp_ci_check( $baseline === get_post_meta($campaign,LBP_Config::META,true), 'Missing, invalid or other-campaign nonce does not write' );
}
$_POST = array();
wp_update_post( array( 'ID'=>$other, 'post_password'=>'fixture-password' ) );
lbp_ci_check( ! LBP_Config::eligible_campaign($other), 'Password-protected campaign rejected' );
wp_update_post( array( 'ID'=>$campaign, 'post_status'=>'draft' ) );
lbp_ci_check( ! LBP_Config::eligible_campaign($campaign), 'Draft campaign rejected' );
wp_set_current_user(0);
$fixture = getenv('LBP_HTTP_FIXTURE');
lbp_ci_check( $fixture && file_put_contents($fixture, wp_json_encode(array('campaign'=>$campaign,'users'=>$http_users)), LOCK_EX) !== false, 'HTTP fixture provisioned' );
chmod($fixture, 0600);
echo "Real WordPress role, REST and nonce integration completed on " . get_bloginfo('version') . ".\n";
