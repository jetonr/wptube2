<?php
/**
 *
 * The template for displaying Video Posts in Single Post
 *	
 **/
?>
<?php get_header(); ?>
<?php setPostViews_wpt2(get_the_ID()); ?>

<div id="wrapper">
  <div id="mainbody">
      <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
      <div class="video_full" id="post-<?php the_ID(); ?>">
        <div id="postheader" class="box-shadow-inset">
          <div id="command"><a class="lightSwitcher" title="<?php _e('Turn Cinema Mode On/Off','wpt') ?>" href="#_"></a></div>
          <div id="large_player"><a class="playerSwitcher" title="<?php _e('Large Player','wpt') ?>" href="#_"></a></div>
          <?php edit_post_link('&nbsp;', '', ''); ?>
          <div class="posttitle">
            <h4>
              <?php the_title_limit( 60, '&hellip;'); ?>
            </h4>
          </div>
        </div>
        <div class="clearboth"></div>
        <div id="vidbox"><?php print_video($post) ?></div>
      </div>
    <?php get_sidebar(); ?>
    <div id="content">
      <div id="postmetainfo">
        <div id="views_info"> <?php echo getPostViews_wpt2(get_the_ID()); ?></div>
        <div class="unselectable"> <span id="like_dislike_container">
          <?php if(function_exists('wpt2_like_counter_p')) { wpt2_like_counter_p('Like '); } ?>
          <?php if(function_exists('wpt2_dislike_counter_p')) { wpt2_dislike_counter_p(''); } ?>
          </span> <span title="<?php _e('Share This Video','wpt') ?>" id="share_button">
          <?php _e('Share', 'wpt') ?>
          </span> <span title="<?php _e('Shuffle Random Video','wpt') ?>" id="shuffle_button">
          <?php random_post_link('Shuffle'); ?>
          </span> <span title="<?php _e('Report this Video','wpt') ?>" id="broken_video_link">
          <?php if(function_exists('report_post_link')) { report_post_link(); } ?>
          </span> </div>
        <div id="share_content">
          <div class="share_links">
            <p><small>
              <?php _e('Shortlink: ', 'wpt') ?>
              </small>
              <input class="share_video_url" value="<?php 
		   $shortlink = wp_get_shortlink( get_the_ID() );
		   $fulluri = 'http://' . $_SERVER['SERVER_NAME'] . $_SERVER['REQUEST_URI'];
		   if ( empty( $shortlink ) ) { echo $fulluri; } else { echo $shortlink; }
		   ?>" />
            </p>
            <?php if (dynamic_sidebar('social-sharing-widget')) : else : ?>
            <a class="addthis_button_twitter"><img src="<?php bloginfo('template_directory'); ?>/images/social/twitter.png" width="32" height="32" alt="Twitter" /></a> <a class="addthis_button_facebook"><img src="<?php bloginfo('template_directory'); ?>/images/social/facebook.png" width="32" height="32" alt="Facebook" /></a> <a class="addthis_button_delicious"><img src="<?php bloginfo('template_directory'); ?>/images/social/delicious.png" width="32" height="32" alt="Delicious" /></a> <a class="addthis_button_digg"><img src="<?php bloginfo('template_directory'); ?>/images/social/digg.png" width="32" height="32" alt="Digg" /></a> <a class="addthis_button_stumbleupon"><img src="<?php bloginfo('template_directory'); ?>/images/social/stumbleupon.png" width="32" height="32" alt="Stumbleupon" /></a> <a class="addthis_button_favorites"><img src="<?php bloginfo('template_directory'); ?>/images/social/favorites.png" width="32" height="32" alt="Favorites" /></a> <a class="addthis_button_more"><img src="<?php bloginfo('template_directory'); ?>/images/social/more.png" width="32" height="32" alt="More" /></a> 
            <script type="text/javascript" src="<?php bloginfo('template_directory'); ?>/js/addthis_widget.js#pubid=jetonr"></script>
            <?php endif; ?>
          </div>
        </div>
        <div class="like_dislike_bar_container">
          <?php if(function_exists('wpt2_like_counter_bar')) { wpt2_like_counter_bar(); } ?>
        </div>
        <div id="description_info">
          <?php _e('Published by', 'wpt') ?>
          <?php the_author_posts_link(); ?>
          <?php _e('on', 'wpt') ?>
          <?php the_time('F j, Y') ?>
          <p>
            <?php _e('Title: ', 'wpt') ?>
          </p>
          <a href="<?php the_permalink() ?>" title="Link to <?php the_title_attribute('echo=1'); ?>">
          <?php the_title() ?>
          </a>
          <p>
            <?php _e('Category: ', 'wpt') ?>
          </p>
          <?php the_category(', ') ?>
          <?php 
		$posttags = get_the_tags();
		if ($posttags != '') { ?>
          <p>
            <?php _e('Keywords: ', 'wpt'); ?>
          </p>
          <?php if (get_the_tags()) the_tags('',', ',''); } else {} ?>
        </div>
      </div>
      <div class="clearboth"></div>
      <div class="postext">
        <?php the_content_video(__('Continue Reading...', 'wpt')); ?>
        <?php wp_link_pages(); ?>
      </div>
      <?php if ( ! dynamic_sidebar( 'ads-widget' ) ) : endif; ?>
      <h4 class="relcarousel_header">
        <?php _e('More from', 'wpt') ?>
        <?php the_category(', '); ?>
      </h4>
      <div class="relcarousel_con">
        <div class="prev"><a href="#_"></a></div>
        <div class="next"><a href="#_"></a></div>
        <?php post_of_curCat(); ?>
        <div class="clearboth"></div>
      </div>
      <div class="comments">
        <?php comments_template(); ?>
      </div>
      <?php endwhile; ?>
      <?php else : ?>
    </div>
    <?php endif; ?>
  </div>
</div>
<?php get_footer(); ?>
