<?php get_header(); ?>

<div id="wrapper">
<div id="mainbody">
  <?php get_sidebar(); ?>
  <div id="contentsingle">
    <h3>
      <?php _e('Error 404', 'wpt'); ?>
    </h3>
    <p> <?php _e('The page you were looking for does not exist here.','wpt'); ?> </p>
    <ul>
    <h4>
      <?php _e('Suggestions:', 'wpt'); ?>
    </h4>
      <li>
        <?php _e('Check the spelling of the address you typed.', 'wpt'); ?>
      </li>
      <li>
        <?php _e('Try links on the sidebar.', 'wpt'); ?>
      </li>
      <li>
        <?php _e('If you are still having problems, please contact our webmaster.', 'wpt'); ?>
      </li>
    </ul>
    <?php get_search_form() ?>
  </div>
</div>
<?php get_footer(); ?>
