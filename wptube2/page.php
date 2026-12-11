<?php get_header(); ?>

<div id="wrapper">
<div id="mainbody">
  <?php get_sidebar(); ?>
  <div id="contentsingle">
    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
    <h3>
      <?php the_title(); ?>
    </h3>
    <?php the_content(__('Continue Reading...', 'wpt')); ?>
    <?php wp_link_pages(); ?>
    <?php endwhile; endif; ?>
  </div>
    <div id="content">
      <?php comments_template(); ?>
    </div>
</div>
<?php get_footer(); ?>
