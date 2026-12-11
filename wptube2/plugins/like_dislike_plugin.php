<?php

/********************************************************************
Like Dislike Plugin
Modified Version for WP Tube 2 Only By JRWebStudio 
Credits: WPFruits - http://www.wpfruits.com 
********************************************************************/

// Enqueue Jquery
add_action('init', 'wpt2_like_dislike_couter_init_method');
function wpt2_like_dislike_couter_init_method() {
    wp_enqueue_script( 'jquery' );
}    
 


// Showing plural Like/s Dislike/s
function plural($count, $singular, $plural = 's') {
    if ($plural == 's') {
        $plural = $singular . $plural;
    }
    return ($count == 1 ? $singular : $plural);
}

// Youtube Like Counter Bar
function wpt2_like_counter_bar($post_id=NULL) {
		
	global $post;
	if(empty($post_id)) { $post_id = $post->ID; }
	$likes = get_post_meta($post_id, 'wpt2_likes', true);
	if (empty($likes)) {$likes=0.00;}
	$dislikes = get_post_meta($post_id, 'wpt2_dislikes', true);
	if (empty($dislikes)) {$dislikes=0.00;}
	$total_likes_and_dislikes = $likes + $dislikes; 
	$scale = 1.0;
	
	if ( $total_likes_and_dislikes != 0 ) { 
	$percent = ($likes * 100) / $total_likes_and_dislikes; 
	echo "<div class=\"like_dislike_bar\">";
	echo "<div class=\"percentbar\" style=\"width:". round(100 * $scale) ."%;\">";
	echo "<div style=\"width:". round($percent * $scale) . "%;\"></div></div></div>";
	echo "<div class=\"like_dislike_numbers\">". number_format($likes).plural($likes, ' like') .", ". number_format($dislikes).plural($dislikes, ' dislike') . "</div>";
	
	} else {
	echo "<div class=\"like_dislike_bar\">";
	echo "<div class=\"percentbar\" style=\"width:0%;\">";
	echo "<div style=\"width:0%;\"></div></div></div>";
	echo "<div class=\"like_dislike_numbers\">0 likes, 0 dislikes </div>";
		 }
	if ( $percent > 100 ) { $percent = 100; } 
	
} 

// Like Dislike count with text only
function wpt2_likes_dislikes_total_nr_text ($post_id=NULL) {	
	
	global $post;
	if(empty($post_id)) { $post_id=$post->ID; }
	$like_nr = get_post_meta($post_id, 'wpt2_likes', true);
	//$dislike_nr = get_post_meta($post_id, 'wpt2_dislikes', true);
	if (empty($like_nr)) {$like_nr=0.00;}
	echo "<strong>". number_format($like_nr)."</strong>".plural($like_nr, ' like');
	//echo "<strong>". number_format($dislike_nr)."</strong>".plural($dislike_nr, ' dislike') ."</span>";
}

// Like Counts in post with up thumb image
function wpt2_like_counter_p($text="",$post_id=NULL) {
	
	global $post;
	if(empty($post_id)) { $post_id=$post->ID; }
	$like_nr = get_post_meta($post_id, 'wpt2_likes', true);
	if (empty($like_nr)) {$like_nr=0.00;}
	echo "<span title='". __('I like this','wpt')."' id='ul_lcont' onclick=\"alter_ul_post_values(this,'$post_id','wpt2_likes')\" >".$text."(<span>". number_format($like_nr) ."</span>)</span>";
}

// Dislike Counts in post with down thumb image
function wpt2_dislike_counter_p($text="",$post_id=NULL)
{
	global $post;
	if(empty($post_id)) { $post_id=$post->ID; }
	$dislike_nr = get_post_meta($post_id, 'wpt2_dislikes', true);
	if (empty($dislike_nr)) {$dislike_nr=0.00;}  
	echo "<span title='". __('I dislike this','wpt')."' id='ul_dcont' onclick=\"alter_ul_post_values(this,'$post_id','wpt2_dislikes')\" >".$text."(<span>". number_format($dislike_nr) ."</span>)</span>";
}

// Update or add like dislike value to post_meta table
function wpt2_update_post_ul_meta($post_id, $up_type) {	
	
	global $post;
	$lnumber = get_post_meta($post_id, $up_type, true);
	if(isset($lnumber)) { 
		
		if(isset($_COOKIE['wpt2_ul_post_cnt'])) {
			
			$posts=$_COOKIE['wpt2_ul_post_cnt'];
			array_push($posts,$post_id);
			foreach($posts as $key=>$value)	{
			setcookie("wpt2_ul_post_cnt[$key]",$value, time()+1314000);
			}
		} else {
		setcookie("wpt2_ul_post_cnt[0]",$post_id, time()+1314000);
		}
	  update_post_meta($post_id, $up_type, ($lnumber+1), $lnumber);
	
	} else {
		if(isset($_COOKIE['wpt2_ul_post_cnt']))	{
			
			$posts=$_COOKIE['wpt2_ul_post_cnt'];
			array_push($posts,$post_id);
			foreach($posts as $key=>$value)	{
			setcookie("wpt2_ul_post_cnt[$key]",$value, time()+1314000);
			}
		} else {
		setcookie("wpt2_ul_post_cnt[0]",$post_id, time()+1314000);
		}
	  add_post_meta($post_id, $up_type, $lnumber+1, true);
	}
}
// Jquery to add and count likes/dislikes from users
add_action('wp_footer', 'wpt2_dislike_like_footer_script');
function wpt2_dislike_like_footer_script() {
	if(!is_admin())
	{
	?>
<script type="text/javascript">
var isProcessing = false;  // <- 1

function alter_ul_post_values(obj, post_id, ul_type) {
    if (isProcessing)      // <- 2
        return;            // <- 3

    isProcessing = true;   // <- 4
    jQuery(obj).find("span").html("..");
    jQuery.ajax({
        type: "POST",
        url: "<?php  echo get_template_directory_uri() ."/ajax_counter.php";?>",
        data: "post_id="+post_id+"&up_type="+ul_type,
        success: function(msg) {
            jQuery(obj).find("span").html(msg);
            isProcessing = false;  // <- 5
        }
    });
}
</script>
<?php
    }
}


// Modify Default WordPress Listing To Make It Sorted By Post Likes
function like_fields_wpt2($content) {
	global $wpdb;
	$content .= ", ($wpdb->postmeta.meta_value+0) AS post_likes";
	return $content;
}
function like_join_wpt2($content) {
	global $wpdb;
	$content .= " LEFT JOIN $wpdb->postmeta ON $wpdb->postmeta.post_id = $wpdb->posts.ID";
	return $content;
}
function like_where_wpt2($content) {
	global $wpdb;
	$content .= " AND $wpdb->postmeta.meta_key = 'wpt2_likes'";
	return $content;
}
function like_orderby_wpt2($content) {
	$orderby = trim(addslashes(get_query_var('l_orderby')));
	if(empty($orderby) || ($orderby != 'asc' && $orderby != 'desc')) {
		$orderby = 'desc';
	}
	$content = " post_likes $orderby";
	return $content;
}

// Likes Public Variables
add_filter('query_vars', 'liked_variables');
function liked_variables($public_query_vars) {
	$public_query_vars[] = 'l_sortby';
	$public_query_vars[] = 'l_orderby';
	return $public_query_vars;
}

// Sort Liked Posts
add_action('pre_get_posts', 'like_sorting');
function like_sorting($local_wp_query) {
	if($local_wp_query->get('l_sortby') == 'post_likes') {
		add_filter('posts_fields', 'like_fields_wpt2');
		add_filter('posts_join', 'like_join_wpt2');
		add_filter('posts_where', 'like_where_wpt2');
		add_filter('posts_orderby', 'like_orderby_wpt2');
	} else {
		remove_filter('posts_fields', 'like_fields_wpt2');
		remove_filter('posts_join', 'like_join_wpt2');
		remove_filter('posts_where', 'like_where_wpt2');
		remove_filter('posts_orderby', 'like_orderby_wpt2');
	}
}

// Add Likes Custom Fields
add_action('publish_post', 'add_wpt2_like_fields');
function add_wpt2_like_fields($post_ID) {
	global $post;
	if(!wp_is_post_revision($post_ID)) {
		add_post_meta($post_ID, 'wpt2_likes', 0, true);
		add_post_meta($post_ID, 'wpt2_dislikes', 0, true);		
	}
}

// Show Top 5 Most Liked
function top_5_most_liked_wpt2() {
	
	 global $post; 
	 $args = array(
     'meta_key' => 'wpt2_likes',
	 'posts_per_page'=> 5,
	 'ignore_sticky_posts' => 1,
     'orderby' => 'meta_value_num',
	 'order' => 'DESC'
   );
   $post_likes_query = new WP_Query ($args);
   while ($post_likes_query -> have_posts()) : $post_likes_query -> the_post(); 
?>

<li>
  <div class="wptube-tabs-list-container">
    <div class="tab_list_content"> <a title="<?php the_title(); ?>" href="<?php the_permalink() ?>" rel="bookmark">
      <?php the_title(); ?>
      </a> <?php wpt2_likes_dislikes_total_nr_text(); ?>
      <?php comments_popup_link(__('No Comments', 'wpt'), __('1 Comment', 'wpt'), __('% Comments', 'wpt')); ?>
    </div>
    <?php if ( has_post_thumbnail()) : ?>
    <a href="<?php the_permalink(); ?>" title="<?php the_title_attribute(); ?>" ><?php echo the_post_thumbnail( 'recent-post-thumbnail' ); ?></a>
    <?php else : ?>
    <?php print_recent_thumb($post); ?>
    <?php endif; ?>
    <div class="clear"></div>
  </div>
</li>
<?php endwhile;?>
<?php wp_reset_query(); } ?>
