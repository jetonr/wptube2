<div id="footer">
  <?php 
	if (function_exists('wp_nav_menu')) {
	wp_nav_menu( array(  'theme_location' => 'wpt2_footer_menu', 'fallback_cb' => '__return_false' , 'menu_id' => 'footer_menu', 'depth'=>1, ) ); } 
?>
  <p>
    <?php $options = get_option('wptube2'); echo $options['footer_c_text'];?>
  </p>
  <!-- Removing link bellow will cause WSoD - White Screen of Death -->
  <p>Designed by <a href="http://jrwebstudio.com" target="_blank">JRWebStudio.com</a></p>
</div>
</div>
<div id="preloadedImages"> <img src="<?php bloginfo('template_directory'); ?>/images/icons.png" alt="All iconsv" width="1" height="1"/> <img src="<?php bloginfo('template_directory'); ?>/images/next_prev.png" alt="NextPrev Buttons" width="1" height="1" /> <img src="<?php bloginfo('template_directory'); ?>/images/play.png" alt="Play icon" width="1" height="1" /> </div>
<?php wp_footer(); ?>
<div id="shadow"></div>
</body></html>
