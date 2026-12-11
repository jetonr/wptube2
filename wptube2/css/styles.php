<?php

$options = get_option('wptube2');

if (isset($options['sidebar_left_right'])) { $sidebar_left_right = $options['sidebar_left_right']; } else { $sidebar_left_right = 'right'; }

$body_bg_color = $options['body_bg_color'];
$body_bg_image = $options['body_bg_image'];
$body_bg_repeat = $options['body_bg_repeat'];
$body_bg_attachment = $options['body_bg_attachment'];
$body_bg_position = $options['body_bg_position'];
$body_font_color = $options['body_font_color'];
$body_font_link_color = $options['body_font_link_color'];
$body_font_h_link_color = $options['body_font_h_link_color'];
$body_headings_color = $options['body_headings_color'];

$theme_bg_color = $options['theme_bg_color'];
$theme_content_bg_color = $options['theme_content_bg_color'];
$theme_gradient_from = $options['theme_gradient']["from"];
$theme_gradient_to = $options['theme_gradient']["to"];

$nav_c_from = $options['navigation_gradient']["from"];
$nav_c_to = $options['navigation_gradient']["to"];
$nav_dropdown_color = $options['nav_dropdown_color'];
$nav_font_color = $options['nav_font_color'];
$nav_a_h_font_color = $options['nav_a_h_font_color'];
$nav_border_color = $options['nav_border_color'];

$slider_bg_color = $options['slider_bg_color'];
$slider_buttons_color = $options['slider_buttons_color'];
$slider_h_buttons_color = $options['slider_h_buttons_color'];
$slider_buttons_border_color = $options['slider_buttons_border_color'];

$custom_css = $options['custom_css_style'];
?>
/**********************
   Body Options
**********************/
body { 
background-color:<?php echo $body_bg_color; ?>; 
<?php if(!empty($body_bg_image) ){ ?>
background-image:url('<?php echo $body_bg_image; ?>');
<?php } ?>
background-repeat:<?php echo $body_bg_repeat; ?>;
background-position:<?php echo $body_bg_position; ?> top;
background-attachment:<?php echo $body_bg_attachment; ?>;
color:<?php echo $body_font_color; ?>; 
}
a {color:<?php echo $body_font_link_color; ?>}
a:hover {color:<?php echo $body_font_h_link_color; ?>}
h1, h2, h3, h4, h5, h6 {color:<?php echo $body_headings_color; ?>}
/**********************
  Navigation Options
**********************/
.navigation { border:1px solid <?php echo $nav_border_color; ?>; 
filter:progid:DXImageTransform.Microsoft.gradient(startColorstr='<?php echo $nav_c_from ?>',endColorstr='<?php echo $nav_c_to ?>'); /* IE6 &IE7 */
-ms-filter:"progid:DXImageTransform.Microsoft.gradient(startColorstr='<?php echo $nav_c_from ?>',endColorstr='<?php echo $nav_c_to ?>')"; /* IE8+*/
background-image:-ms-linear-gradient(top,<?php echo $nav_c_from ?>,<?php echo $nav_c_to ?>); 
background-image:-moz-linear-gradient(top,<?php echo $nav_c_from ?>,<?php echo $nav_c_to ?>); 
background-image:-o-linear-gradient(top,<?php echo $nav_c_from ?>,<?php echo $nav_c_to ?>); 
background-image:-webkit-gradient(linear,left top,left bottom,from(<?php echo $nav_c_from ?>),to(<?php echo $nav_c_to ?>)); 
background-image:-webkit-linear-gradient(top,<?php echo $nav_c_from ?>,<?php echo $nav_c_to ?>); 
background-image:linear-gradient(top,<?php echo $nav_c_from ?>,<?php echo $nav_c_to ?>)
}
#header-nav ul li a, .navigation input, .navigation textarea, .navigation select {color:<?php echo $nav_font_color; ?>;}
#header-nav ul ul {background:<?php echo $nav_dropdown_color ?>;}
#header-nav ul li >a:hover, 
#header-nav .current_page_parent >a, 
#header-nav .current-menu-item >a, 
#header-nav .current_page_item >a, 
#header-nav .current-cat >a{color:<?php echo $nav_a_h_font_color; ?>;}
#header-nav ul >li a:active, 
#header-nav ul >li.current_page_parent >a, 
#header-nav ul >li.current-menu-item >a, 
#header-nav ul >li.current_page_item >a, 
#header-nav ul >li.current-cat >a{color:<?php echo $nav_a_h_font_color; ?>;}
#header-nav div >ul >li >a, #header-nav div >ul >li >a:active {border-right:1px solid <?php echo $nav_border_color; ?>;}
#header-nav ul ul {border:1px solid <?php echo $nav_border_color; ?>;}
#header-nav ul ul li a{ border-bottom:1px solid <?php echo $nav_border_color; ?>;}
/**********************
  Slider Colors
**********************/
.stepcarousel {background-color:<?php echo $slider_bg_color; ?> }
img.stepright, img.stepleft {border:1px solid <?php echo $slider_buttons_border_color; ?>;}
img.stepleft, img.stepright {background-color:<?php echo $slider_buttons_color; ?>;}
img.stepleft:hover, img.stepright:hover {background-color:<?php echo $slider_h_buttons_color; ?>;}


/**********************
  Theme Gradient colors  
  Theme Container Background colors
  Theme Content Background color
**********************/
.postb_bottom, .thumb_view, #footer, .widget, .tab_container, ul.tabs li:hover, ul.tabs li.active, .sortby_container , .wp-caption, #report_poup, #sortbybox .submenu li a:hover, #postheader, .postext img, #respond, .comment-body{background-color:<?php echo $theme_bg_color; ?>}
ul.tabs li:hover, ul.tabs li.active {border-bottom:1px solid <?php echo $theme_bg_color; ?>}

#mainbody {background:<?php echo $theme_content_bg_color ?>;}

.main_gradient,.stepcarousel .panel, .paneleft_nonvideo {
filter:progid:DXImageTransform.Microsoft.gradient(startColorstr='<?php echo $theme_gradient_from; ?>',endColorstr='<?php echo $theme_gradient_to; ?>'); /* IE6 &IE7 */
-ms-filter:"progid:DXImageTransform.Microsoft.gradient(startColorstr='<?php echo $theme_gradient_from; ?>',endColorstr='<?php echo $theme_gradient_to; ?>')"; /* IE8+*/
background-image:-ms-linear-gradient(top,<?php echo $theme_gradient_from; ?> 0%,<?php echo $theme_gradient_to; ?> 100%); 
background-image:-moz-linear-gradient(top,<?php echo $theme_gradient_from; ?>,<?php echo $theme_gradient_to; ?>); 
background-image:-o-linear-gradient(top,<?php echo $theme_gradient_from; ?>,<?php echo $theme_gradient_to; ?>); 
background-image:-webkit-gradient(linear,left bottom,left top,from(<?php echo $theme_gradient_from; ?>),to(<?php echo $theme_gradient_to; ?>)); background-image:-webkit-linear-gradient(top,<?php echo $theme_gradient_from; ?>,<?php echo $theme_gradient_to; ?>); 
background-image:linear-gradient(top,<?php echo $theme_gradient_from; ?>,<?php echo $theme_gradient_to; ?>);
}
/**********************
   Sidebar Options 
**********************/
#sidebar{float:<?php echo $sidebar_left_right; ?>; <?php if ($sidebar_left_right == 'left') { echo 'margin:10px 10px 10px 15px;'; } else { echo 'margin:10px 15px 10px 10px;';} ?> }

/************************
   Custom CSS
************************/
<?php echo $custom_css; ?>
