<?php

/*

Template Name: Site Map

*/

?>
<?php get_header(); ?>

<div id="wrapper">
<div id="mainbody">
  <?php get_sidebar(); ?>
  <div id="contentsingle">
    <h3>
      <?php the_title(); ?>
    </h3>
    <h4>
      <?php _e('Monthly Archives', 'wpt') ?>
    </h4>
    <ul>
      <?php wp_get_archives('type=monthly'); ?>
    </ul>
    <h4>
      <?php _e('Pages', 'wpt') ?>
    </h4>
    <ul>
      <?php wp_list_pages('title_li='); ?>
    </ul>
    <h4>
      <?php _e('Categories', 'wpt') ?>
    </h4>
    <ul>
      <?php wp_list_cats('sort_column=name&optioncount=1&exclude=34, 35, 36'); ?>
    </ul>
    <h4>
      <?php _e('The Latest 100 Videos', 'wpt') ?>
    </h4>
    <div class="postentry">
      <ul>
        <?php $archive_query = new WP_Query('posts_per_page=100');

while ($archive_query->have_posts()) : $archive_query->the_post(); ?>
        <li><a href="<?php the_permalink() ?>" rel="bookmark" title="Permanent Link to <?php the_title(); ?>">
          <?php the_title(); ?>
          </a></li>
        <?php endwhile; ?>
      </ul>
    </div>
  </div>
</div>
<?php get_footer(); ?>
