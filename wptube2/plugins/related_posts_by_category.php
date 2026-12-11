<?php

/********************************************************************
Show Related Posts with Thumbnails from current single-post
********************************************************************/
$options = get_option('wptube2');
 function post_of_curCat($args = '') {
  global $wp_query;
	$thePostID = $wp_query->post->ID;
  global $wpdb;		
	if(is_category()){
	 $curCategoryID = get_query_var('cat');
	}
	if (is_single()) {
	 $curCategoryID = '';
	 foreach (get_the_category() as $catt) {
	   $curCategoryID .= $catt->cat_ID.' '; 
	 }
	 $curCategoryID = str_replace(" ", ",", trim($curCategoryID));
	}
	if (!intval($curCategoryID)) $curCategoryID='';
	global $post;
	global $options;
	$related_post_number = $options['number_of_related_videos'];
	 $args = array(
	 'posts_per_page'=> $related_post_number,
  	 'cat' => $curCategoryID,
	 'post__not_in' => array($thePostID),
     'orderby' => 'rand'
   );
	$custom_query = new WP_Query ($args); 
	if ($custom_query->have_posts()) { 
?>

<div class="relcarousel">
  <ul>
    <?php  while($custom_query->have_posts()) : $custom_query->the_post(); ?>
    <?php if ( has_post_thumbnail( $post_id )) { ?>
    <li class="main_gradient"><a href="<?php the_permalink(); ?>" title="<?php the_title(); ?>"> <span class="srcaption">
      <?php the_title(); ?>
      </span>
      <?php  the_post_thumbnail('related-post-thumbnail'); ?>
      </a></li>
    <?php } else {
	echo print_related_thumb($post);
} endwhile; ?>
  </ul>
</div>
<?php wp_reset_postdata(); ?>
<?php } else { ?>
<div id="no_related_v">
  <?php _e('No Related Videos Available','wpt');  ?>
</div>
<?php 
	} 
} 

?>
