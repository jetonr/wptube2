<?php
/**
 *
 * The template for displaying Video posts on index and archive pages
 *	
 **/
?>

<li>
  <div class="window">
    <?php if (is_sticky($post_ID)) echo '<div class="sticky_post"></div>'; ?>
    <div class="postb_bottom box-shadow-inset">
      <div class="posti_inside">
              <div class="paneright">
          <h3><a href="<?php the_permalink() ?>" rel="bookmark" title="Permanent Link to <?php the_title_attribute('echo=1'); ?>">
            <?php the_title_limit( 60, '&hellip;'); ?>
            </a></h3>
          <div class="entry">
            <?php the_excerpt(''); ?>
          </div>
          <div class="wp-tube-button wp-tube-button-continue"><a href="<?php the_permalink(); ?>">
            <?php _e('Continue &raquo;', 'wpt'); ?>
            </a></div>
        </div>
        <div class="paneleft">
          <?php if ( has_post_thumbnail()) : ?>
          <a class="pthumb" href="<?php the_permalink(); ?>" title="<?php the_title_attribute(); ?>" ><span></span> <?php echo the_post_thumbnail( 'index-post-thumbnail' ); ?></a>
          <?php else : ?>
          <?php  print_video_thumb($post); ?>
          <?php endif; ?>
          <?php if(get_post_meta($post->ID,'duration',true)){
					  $get_duration = get_post_meta($post->ID, 'duration', true); 
					  $print_duration = '<span class="vduration">'. $get_duration .'</span>'; } ?>
          <?php echo $print_duration; ?> </div>
      </div>
      <div class="postfeedback main_gradient"> <?php echo time_ago(); ?> | <?php echo getPostViews_wpt2(get_the_ID()); ?> |
        <?php wpt2_likes_dislikes_total_nr_text(); ?>
        |
        <?php comments_popup_link(__('No Comments', 'wpt'), __('1 Comment', 'wpt'), __('% Comments', 'wpt')); ?>
      </div>
    </div>
    <div class="clearboth"></div>
  </div>
  <div class="videopart">
    <?php if (is_sticky($post_ID)) echo '<div class="sticky_post"></div>'; ?>
    <div class="vid_title"> <a href="<?php the_permalink() ?>" title="<?php the_title_attribute(); ?>">
      <?php the_title_limit( 40, '&hellip;'); ?>
      </a> </div>
    <div class="paneleft">
      <?php if ( has_post_thumbnail()) : ?>
      <a class="pthumb" href="<?php the_permalink(); ?>" title="<?php the_title_attribute(); ?>" ><span></span> <?php echo the_post_thumbnail( 'index-post-thumbnail' ); ?></a>
      <?php else : ?>
      <?php  print_video_thumb($post); ?>
      <?php endif; ?>
      <?php if(get_post_meta($post->ID,'duration',true)){
				  $get_duration = get_post_meta($post->ID, 'duration', true); 
				  $print_duration = '<span class="vduration">'. $get_duration .'</span>'; } ?>
      <?php echo $print_duration; ?> </div>
    <div class="date_views main_gradient">
      <?php if (comments_open()) : comments_popup_link( '0', '1', '%', 'comment_buble', 'Off');  endif; ?>
      <p id="date_icon"><?php echo time_ago(); ?> </p>
      <p id="views_icon"><?php echo getPostViews_wpt2(get_the_ID()); ?></p>
      <p id="like_icon"><?php wpt2_likes_dislikes_total_nr_text(); ?></p>
    </div>
    <div class="clearboth"></div>
  </div>
</li>