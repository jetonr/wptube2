<?php

error_reporting(0);
$changedDir='';
if (!$changedDir)$changedDir = preg_replace('|wp-content.*$|','',__FILE__);
include_once($changedDir.'/wp-config.php');

if(isset($_COOKIE['wpt2_ul_post_cnt'])) {
$posts_present=$_COOKIE['wpt2_ul_post_cnt'];
} else {
$posts_present=array();
}

$post_id=$_POST['post_id'];
$up_type=$_POST['up_type'];

if(!in_array($post_id,$posts_present))
{
wpt2_update_post_ul_meta($post_id,$up_type);
}
$post_meta = get_post_meta($post_id, $up_type, true);
if (empty($post_meta)) { echo 0.00; } else { echo $post_meta; }

?>
