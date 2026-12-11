<?php
/********************************************************************
Rport Broken Videos Plugin
Credits: Michael O'Connell - http://wunder-ful.com/
********************************************************************/


class report_posts
{
	function report_posts()
	{
		add_action('wp_head', array(&$this, 'add_javascript'));
		add_filter('posts_join', array(&$this, 'add_join_clause'));
		add_filter('manage_posts_columns', array(&$this, 'add_edit_column'));
		add_action('manage_posts_custom_column', array(&$this, 'write_column'));
	}
	

	function add_javascript()
	{
		if(is_admin())
			return;
		
		echo "<script type='text/javascript'>
				function report_post(post_id) 
				{
					var url = '". get_template_directory_uri() ."/report_popup.php?p=' + post_id;
					openpopup(url,400,250);
				}
				
				function openpopup(url, w, h) 
				{	
					var top = (screen.height - h)/2;
					var left = (screen.width - w)/2;
					window.open(url, 'report' ,'directories=0,titlebar=0,status=0,toolbar=0,status=0,menubar=0,width='+w+',height='+h+',top='+top+',left='+left);
				}
				</script>";
	}
	
	function add_join_clause($join)
	{
		global $wpdb;
	
		$metakey = $_GET['meta_key'];
		if($metakey)
		{
			$join = $join . "JOIN `$wpdb->postmeta` ON `$wpdb->postmeta`.`meta_key` = '$metakey' AND `$wpdb->postmeta`.`post_id` = `$wpdb->posts`.`ID`";
		}

		return $join;
	}
	
	function add_edit_column($columns)
	{
		if($_GET['meta_key'])
			$columns['report'] = __('Reports');
		return $columns;
	}
	
	function write_column($column_name)
	{
		if($column_name == 'report');
			the_reports();
	}
}

function the_reports()
{
	$reasons = get_reports();

	if(is_array($reasons))
		echo implode(', ',$reasons);
	else
		echo $reasons;
}

function get_reports()
{
	global $post;
	return get_post_meta($post->ID, 'report', false);
}

function report_post($post_id, $reason)
{
	global $userdata;
	
	if($userdata)
	$reason = $reason . __(' by ') . $userdata->user_login;
	$reason = $reason . __(' from ip ') . $_SERVER['REMOTE_ADDR'];
	$reason = $reason . __(' on ') . date('Y/m/d H:i:s');
	add_post_meta($post_id, 'report', $reason);	
}

function report_post_link()
{
	global $post;
	
	echo "<a href='#_' onclick='report_post({$post->ID})'></a>";
}
add_action('admin_menu', 'my_plugin_menu');

function my_plugin_menu() {
	add_posts_page('Reported Broken Videos', 'Broken Videos', 'publish_posts', 'edit.php?meta_key=report', '');
}
$report_posts =& new report_posts();

?>