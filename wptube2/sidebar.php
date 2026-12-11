<div id="sidebar"> 
  <!-- Main Sidebar 340px -->
  <?php if ( ! dynamic_sidebar( 'main_sidebar_340px' ) ) : endif; ?>
  <!-- Left Sidebar 170px -->
  <div id="sidebarleft">
    <?php if ( ! dynamic_sidebar( 'sub-left' ) ) : endif; ?>
  </div>
  <!-- Right Sidebar 170px -->
  <div id="sidebarright">
    <?php if ( ! dynamic_sidebar( 'sub-right' ) ) : endif; ?>
  </div>
</div>

