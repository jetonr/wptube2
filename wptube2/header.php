<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"

"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html <?php language_attributes(); ?>>
<head profile="http://gmpg.org/xfn/11">
<meta charset="<?php bloginfo( 'charset' ); ?>" />
<title>
<?php
	$options = get_option('wptube2');
	/*
	 * Print the <title> tag based on what is being viewed.
	 */
	global $page, $paged;

	wp_title( '|', true, 'right' );

	// Add the blog name.
	bloginfo( 'name' );

	// Add the blog description for the home/front page.
	$site_description = get_bloginfo( 'description', 'display' );
	if ( $site_description && ( is_home() || is_front_page() ) )
		echo " | $site_description";

	// Add a page number if necessary:
	if ( $paged >= 2 || $page >= 2 )
		echo ' | ' . sprintf( __( 'Page %s', 'wpt' ), max( $paged, $page ) );

	?>
</title>
<meta charset="<?php bloginfo( 'charset' ); ?>" />
<link rel="profile" href="http://gmpg.org/xfn/11" />
<link rel="alternate" type="application/rss+xml" title="RSS 2.0" href="<?php bloginfo('rss2_url'); ?>" />
<link rel="alternate" type="text/xml" title="RSS .92" href="<?php bloginfo('rss_url'); ?>" />
<link rel="alternate" type="application/atom+xml" title="Atom 0.3" href="<?php bloginfo('atom_url'); ?>" />
<link rel="pingback" href="<?php bloginfo('pingback_url'); ?>" />
<?php wp_get_archives('type=monthly&format=link'); ?>
<?php if ( is_singular() && get_option( 'thread_comments' ) )wp_enqueue_script( 'comment-reply' ); wp_head(); ?>
</head>
<body>
<div id="headerwrap">
  <div id="header">
    <?php if ($options['select_header_logo'] == 1 ) : ?>
    <a href="<?php bloginfo('url'); ?>" title="<?php bloginfo('name'); ?>"><img id="headerlogo" src="<?php if ($options['header_img_upload'] != "" ) { echo $options['header_img_upload']; } else { bloginfo('template_directory'); ?>/images/headerlogo.png<?php } ?>" alt="<?php bloginfo('name'); ?>" /></a>
    <?php else : ?>
    <h1><a href="<?php bloginfo('url'); ?>/">
      <?php bloginfo('name'); ?>
      </a></h1>
    <div class="description">
      <?php bloginfo('description'); ?>
    </div>
    <?php endif; ?>
  </div>
  <div id="banner"> <?php echo $options['header_banner']; ?> </div>
</div>
<div class="navigation">
  <div id="header-nav" class="zindex">
    <?php
	        		    if ( function_exists('wp_nav_menu') ) {
	        		    	wp_nav_menu( array(
	        		    	'theme_location' => 'wpt2_main_menu',
							'fallback_cb' => 'wp_page_menu'
	        		    	));
	        		    }
	        		    ?>
  </div>
  <?php if ($options['navigation_searchform'] == 1 ) : ?>
  <div class="search_nav">
    <form method="get" class="searchform" action="<?php echo $_SERVER['PHP_SELF']; ?>">
      <input type="text"  value=" <?php _e('Type here and hit enter ...', 'wpt') ?><?php /* echo wp_specialchars($s, 1); */ ?>" class="searchtext" name="s" id="search_text_header" onfocus="if (this.value == ' <?php _e('Type here and hit enter ...', 'wpt') ?>') {this.value = '';}" onblur="if (this.value == '') {this.value = ' <?php _e('Type here and hit enter ...', 'wpt') ?>';}" />
      <input type="submit" id="search_img_header" value="" />
    </form>
  </div>
  <?php endif; ?>
</div>
<div class="ledge"></div>
