<?php
/** Test frontend request guards and batch selection with explicit WordPress doubles. */
define( 'ABSPATH', __DIR__ );
define( 'LBP_IMAGE_POPUP_FILE', __FILE__ );
define( 'LBP_IMAGE_POPUP_VERSION', 'test' );
require dirname( __DIR__ ) . '/includes/class-lbp-config.php';
require dirname( __DIR__ ) . '/includes/class-lbp-frontend.php';
$context='public'; $offsets=array(); $assets=array();
function is_admin(){ return $GLOBALS['context']==='admin'; }
function is_feed(){ return $GLOBALS['context']==='feed'; }
function is_preview(){ return $GLOBALS['context']==='preview'; }
function is_404(){ return $GLOBALS['context']==='404'; }
function is_singular(){ return in_array($GLOBALS['context'],array('public','private','protected'),true); }
function is_page(){ return true; }
function is_home(){ return false; }
function get_option($key){ return 0; }
function get_queried_object(){ return (object) array('post_status'=>$GLOBALS['context']==='private'?'private':'publish','post_password'=>$GLOBALS['context']==='protected'?'test':''); }
function get_queried_object_id(){ return 2; }
function get_posts($args){
    $GLOBALS['offsets'][]=$args['offset'];
    if ( empty($args['has_password']) && array_key_exists('has_password',$args) && false===$args['has_password'] ) {
        return $args['offset']===0 ? range(100,149) : array(150);
    }
    throw new RuntimeException('Password exclusion missing');
}
function get_post($id){ return (object) array('post_type'=>LBP_Config::TYPE,'post_status'=>'publish','post_password'=>$id===150?'':'test'); }
function get_post_meta($id,$key,$single){ return array('image'=>1,'scope'=>'all'); }
function get_post_type($id){ return $id===1?'attachment':'page'; }
function get_post_field($field,$id){ return $field==='post_status'?'inherit':0; }
function get_post_status($id){ return 'publish'; }
function get_post_mime_type($id){ return 'image/png'; }
function plugins_url($path,$file){ return $path; }
function wp_enqueue_style($handle,...$args){ $GLOBALS['assets'][]=$handle; }
function wp_enqueue_script($handle,...$args){ $GLOBALS['assets'][]=$handle; }
function check($ok,$message){ if(!$ok){fwrite(STDERR,"FAIL: $message\n");exit(1);} echo "PASS: $message\n"; }
foreach(array('admin','feed','preview','404','private','protected') as $context){
    LBP_Frontend::front_assets();
    check(!$offsets && !$assets,"No query or assets in $context context");
}
$context='public';
LBP_Frontend::front_assets();
check($offsets===array(0,50) && count($assets)===2,'Protected campaigns skipped, second batch selected');
