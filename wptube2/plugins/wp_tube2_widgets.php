<?php

/********************************************************************
 	Search Widget
********************************************************************/ 
 
class WPTubeSearch extends WP_Widget
{
  function WPTubeSearch()
  {
    $widget_ops = array('classname' => 'WPTubeSearch', 'description' => 'Displays a custom search field in sidebar.  Use this only on main Sidebar where the width is 340px' );
    $this->WP_Widget('WPTubeSearch', '# WP Tube 2 - Search Widget', $widget_ops);
  }
 
  function widget()
  {

 
?>

<div class="widget box-shadow-inset"> <a href="<?php  echo get_bloginfo_rss('rss2_url'); ?>"><img src="<?php bloginfo('template_directory'); ?>/images/rss.png"  border="0" id="rss_img" alt="Subscribe to RSS" /></a>
  <div id="searchformcontainer">
    <form method="get" class="searchform" action="<?php echo $_SERVER['PHP_SELF']; ?>">
      <input type="text"  value=" <?php _e('Type here and hit enter ...', 'wpt') ?><?php /* echo wp_specialchars($s, 1); */ ?>" class="searchtext" name="s" id="s" onfocus="if (this.value == ' <?php _e('Type here and hit enter ...', 'wpt') ?>') {this.value = '';}" onblur="if (this.value == '') {this.value = ' <?php _e('Type here and hit enter ...', 'wpt') ?>';}" />
      <input type="submit" class="wp-tube-button wp-tube-button-sidebar" value="Search" />
    </form>
  </div>
  <div class="clearboth"></div>
</div>
<?php  

  } // end of widget instance
 
} // end of class
add_action( 'widgets_init', create_function('', 'return register_widget("WPTubeSearch");') );




/********************************************************************
 	Tabs Widget
********************************************************************/ 
 
function f_wp_tube_2_tabs() {
?>
<div class="tab_wrapper">
  <ul class="tabs">
    <li id="tab_latest_videos"><a href="#tab1"></a></li>
    <li id="tab_top5_viewed"><a href="#tab2"></a></li>
    <li id="tab_top5_liked"><a href="#tab3"></a></li>
    <li id="tab_recent_comments"><a href="#tab4"></a></li>
  </ul>
  <div class="tab_container"> 
    <!-- FIRST TAB -->
    <div id="tab1" class="tab_content">
      <h2>
        <?php _e('Latest Videos','wpt'); ?>
      </h2>
      <ul>
        <?php global $post;  $recent_post_query = new WP_Query( 'showposts=5&ignore_sticky_posts=1' ); ?>
        <?php while ($recent_post_query -> have_posts()) : $recent_post_query -> the_post(); ?>
        <li>
          <div class="wptube-tabs-list-container">
            <div class="tab_list_content"> <a title="<?php the_title(); ?>" href="<?php the_permalink() ?>" rel="bookmark">
              <?php the_title(); ?>
              </a>
              <?php echo time_ago(); ?>
              <?php comments_popup_link(__('No Comments', 'wpt'), __('1 Comment', 'wpt'), __('% Comments', 'wpt')); ?>
            </div>
            <?php if ( has_post_thumbnail()) : ?>
            <a href="<?php the_permalink(); ?>" title="<?php the_title_attribute(); ?>" ><?php echo the_post_thumbnail( 'recent-post-thumbnail' ); ?></a>
            <?php else : ?>
            <?php echo print_recent_thumb($post); ?>
            <?php endif; ?>
            <div class="clear"></div>
          </div>
        </li>
        <?php endwhile; wp_reset_query(); ?>
      </ul>
    </div>
    <!-- END OF FIRST TAB --> 
    <!--SECOND TAB -->
    <div id="tab2" class="tab_content">
      <h2>
        <?php _e('Top Five - Most Viewed','wpt'); ?>
      </h2>
      <ul>
        <?php if (function_exists('top_5_most_viewed_wpt2')): ?>
        <?php top_5_most_viewed_wpt2(); ?>
        <?php endif; ?>
      </ul>
    </div>
    <!-- END OF SECOND TAB --> 
    <!-- THIRD TAB -->
    <div id="tab3" class="tab_content">
      <h2>
        <?php _e('Top Five - Most Liked','wpt'); ?>
      </h2>
      <ul>
        <?php if (function_exists('top_5_most_liked_wpt2')): ?>
        <?php top_5_most_liked_wpt2(); ?>
        <?php endif; ?>
      </ul>
    </div>
    <!-- END OF THIRD TAB --> 
    <!-- FOURTH TAB -->
    <div id="tab4" class="tab_content">
      <h2>
        <?php _e('Recent Comments','wpt'); ?>
      </h2>
      <ul>
        <?php

			if (empty($comment_posts) || $comment_posts < 1) $comment_posts = 5;
			global $wpdb;

			$sql = "SELECT DISTINCT ID, post_title, post_password, comment_ID,
			comment_post_ID, comment_author, comment_author_email, comment_date_gmt, comment_approved,
			comment_type,comment_author_url,
			SUBSTRING(comment_content,1,80) AS com_excerpt
			FROM $wpdb->comments
			LEFT OUTER JOIN $wpdb->posts ON ($wpdb->comments.comment_post_ID =
			$wpdb->posts.ID)
			WHERE comment_approved = '1' AND comment_type = '' AND
			post_password = ''
			ORDER BY comment_date_gmt DESC LIMIT ".$comment_posts;

			$comments = $wpdb->get_results($sql);

			foreach ($comments as $comment) {

			// Determine which gravatar to use for the user
			$email = $comment->comment_author_email;
			$grav_url = "http://www.gravatar.com/avatar.php?gravatar_id=".md5($email). "&amp;size=45";

?>
        <li> <img src="<?php echo $grav_url; ?>" alt="<?php //_e('Gravatar'); ?>" /> <span><?php echo strip_tags($comment->comment_author); ?>
          <?php _e('said:', 'wpt'); ?>
          </span> <a href="<?php echo get_permalink($comment->ID); ?>#comment-<?php echo $comment->comment_ID; ?>" title="on <?php echo $comment->post_title; ?>"><?php echo strip_tags($comment->com_excerpt); ?>...</a>
          <div style="clear:both"></div>
        </li>
        <?php 

}

?>
      </ul>
    </div>
    <!-- END OF FOURTH TAB --> 
  </div>
</div>
<?php 
}

wp_register_sidebar_widget(
    'wp_tube_2_tabs', 
    '# WP Tube 2 - Tabs Widget',          
    'f_wp_tube_2_tabs', 
    array(                 
        'description' => 'Displays 4 Tabs with Recent Posts, Recent Comments, Top 5 Liked, and Top 5 Viewed. Can be used once in sidebar!'
    )
);

?>
