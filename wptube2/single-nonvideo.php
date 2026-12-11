<?php
/**
 *
 * The template for displaying Non Video Posts in Single Post
 *	
 **/
?>
<?php get_header(); ?>
<?php setPostViews_wpt2(get_the_ID()); ?>

<div id="wrapper">
  <div id="mainbody">
    <?php get_sidebar(); ?>
    <div id="contentsingle">
      <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
      <div id="post-<?php the_ID(); ?>">
        <h2>
          <?php single_post_title(); ?>
        </h2>
        <div id="description_info">
          <?php _e('Published by', 'wpt') ?>
          <?php the_author_posts_link(); ?>
          <?php _e('on', 'wpt') ?>
          <?php the_time('F j, Y') ?>
          <p>
          <?php _e('Category: ', 'wpt') ?></p>
          <?php the_category(', ') ?>
        </div>
        <div class="postext">
          <?php echo get_the_content(); ?>
          <?php wp_link_pages(); ?>
        </div>
      </div>
      <?php if ( function_exists('dynamic_sidebar') && dynamic_sidebar(4));?>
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
