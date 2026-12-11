<?php
$options = get_option('wptube2');
get_header();

if(isset($_GET['order']) && !empty($_GET['order']))
{
	$order = $_GET['order'];
	switch($order)
	{ 
		case 'date_old' :	$orderby = '&orderby=date&order=ASC';
			break;
		case 'liked' :	$orderby = '&l_sortby=post_likes&l_orderby=desc';
			break;
		case 'viewed' :	$orderby = '&v_sortby=views&v_orderby=desc';
			break;
		case 'commented' :	$orderby = '&orderby=comment_count';
				function comment_count_orderby( $orderby ) {
					return "comment_count DESC";
				}
				add_filter('posts_orderby', 'comment_count_orderby');
			break;
		default :	 $orderby = '&orderby=date';
			break;
	}
}

if ( get_option('permalink_structure') != '' ) {
	if (is_category()) { 
		$order_url = get_category_link($cat).'?order='; 
	} elseif (is_month()) { 
		$arc_year = get_the_time('Y');
		$arc_month = get_the_time('m');
		$order_url = get_month_link($arc_year, $arc_month).'?order=';
	} elseif (is_date()) { 
		$arch_year = get_the_time('Y');
		$arch_month = get_the_time('m');
		$arch_day = get_the_time('d');
		$order_url = get_day_link($arch_year, $arch_month, $arch_day) .'?order=';
	} elseif (is_tag()) { 
		$tag_id = get_query_var('tag_id');
		$order_url =  get_tag_link($tag_id).'?order=';
	} elseif (is_author()) { 
		$user_info = get_userdata($user_ID);
		$order_url = get_author_posts_url($user_id,$user_info->user_nicename).'?order=';
	}
} else { 
	if (is_category()) { 
		$order_url = get_category_link($cat).'&order='; 
	} elseif (is_month()) { 
		$arc_year = get_the_time('Y');
		$arc_month = get_the_time('m');
		$order_url = get_month_link($arc_year, $arc_month).'&order=';
	} elseif (is_date()) {
		$arch_year = get_the_time('Y');
		$arch_month = get_the_time('m');
		$arch_day = get_the_time('d'); 
		$order_url = get_day_link($arch_year, $arch_month, $arch_day) .'&order=';
	} elseif (is_tag()) { 
		$tag_id = get_query_var('tag_id');
		$order_url =  get_tag_link($tag_id).'&order=';
	} elseif (is_author()) { 
		$user_info = get_userdata($user_ID);
		$order_url = get_author_posts_url($user_info->ID,$user_id).'&order=';
	}
}
?>

<div id="wrapper">
  <div id="mainbody">
    <?php if ( ($options['hide_sidebar']['2'] == 1) && ($options['post_layout_view'] == 'thumbnail') ) { ?>
    <?php } else { get_sidebar(); } ?>
   <div id="content">
      <?php query_posts($query_string.$orderby); if (have_posts()) : ?>
      <?php $post = $posts[0]; ?>
      <div class="sortby_container box-shadow-inset">
        <?php if ($options['post_layout_view'] == 'both') { ?>
        <a href="#_" class="switch_thumb swap">
        <?php _e('Switch View', 'wpt');?>
        </a>
        <?php } ?>
        <div id="sortbybox">
          <ul class="menu">
            <li><a href="#_" id="sort_link" onclick="javascript:showlayer('sm_1')">
              <?php _e('Sort by', 'wpt') ?>
              </a>
              <ul class="submenu" id="sm_1">
                <li><a href="<?php echo $order_url; ?>commented">
                  <?php _e('Most Commented', 'wpt') ?>
                  </a></li>
                <li><a href="<?php echo $order_url; ?>liked">
                  <?php _e('Most Liked', 'wpt') ?>
                  </a></li>
                <li><a href="<?php echo $order_url; ?>viewed">
                  <?php _e('Most Viewed', 'wpt') ?>
                  </a></li>
                <li><a href="<?php echo $order_url; ?>date_new">
                  <?php _e('Newest First', 'wpt') ?>
                  </a></li>
                <li><a href="<?php echo $order_url; ?>date_old">
                  <?php _e('Oldest First', 'wpt') ?>
                  </a></li>
              </ul>
            </li>
          </ul>
        </div>
        <div class="sort_info_text">
          <?php if (is_category()) { ?>
          <?php _e('Category: ', 'wpt'); ?>
          <?php echo single_cat_title(); ?>
          <?php } elseif (is_month()) { ?>
          <?php _e('Archive: ', 'wpt'); ?>
          <?php the_time('M Y'); ?>
          <?php } elseif (is_date()) { ?>
          <?php _e('Archive: ', 'wpt'); ?>
          <?php the_time('D M Y'); ?>
          <?php } elseif (is_tag()) { ?>
          <?php _e('Tag: ', 'wpt'); ?>
          <?php echo single_tag_title('', true); ?>
          <?php } elseif (is_author()) { ?>
          <?php _e('Author: ', 'wpt'); ?>
          <?php echo get_the_author(); ?>
          <?php } ?>
          <?php if ( is_category() || is_month() || is_tag() || is_date() || is_author ) { ?>
          <?php if($order=='commented') : ?>
          <?php _e('- Most Commented', 'wpt') ?>
          <?php endif; ?>
          <?php if($order=='liked') : ?>
          <?php _e('- Most Liked', 'wpt') ?>
          <?php endif; ?>
          <?php if($order=='viewed') : ?>
          <?php _e('- Most Viewed', 'wpt') ?>
          <?php endif; ?>
          <?php if($order=='date_new') : ?>
          <?php _e('- Newest First', 'wpt') ?>
          <?php endif; ?>
          <?php if($order=='date_old') : ?>
          <?php _e('- Oldest First', 'wpt') ?>
          <?php endif; ?>
        </div>
      </div>
      <div class="clearboth"></div>
      <?php } ?>
      <?php while (have_posts()) : the_post(); ?>
      <?php
		if ($options['post_layout_view'] == 'thumbnail'):
   			echo '<ul class="thumb_view">';
		elseif ($options['post_layout_view'] == 'detail'):
			echo '<ul class="display">';
		elseif ($options['post_layout_view'] == 'both'):
    		echo '<ul class="display thumb_view">';
		endif;
	  	?>
      <?php if ( in_category($options['non_video_category'])) : ?>
      <?php get_template_part( 'post', 'other' ); ?>
      <?php else : ?>
      <?php get_template_part( 'post', 'video' ); ?>
      <?php endif; ?>
      </ul>
      <?php endwhile; ?>
      <?php wptube2_pagination($pages = '', $range = 2); ?>
    </div>
    <?php else : ?>
    <h3>
      <?php _e('Nothing found', 'wpt'); ?>
    </h3>
    <div class="search_results_none">
      <?php _e('Apologies, but no results were found for the requested archive. Perhaps searching will help find a related post.', 'wpt'); ?>
    </div>
    <?php get_search_form() ?>
  <?php endif; ?>
  </div>
</div>
<?php get_footer(); ?>
