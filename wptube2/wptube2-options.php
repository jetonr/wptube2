<?php
/*
 *
 * Set the text domain for the theme or plugin.
 *
 */
define('Redux_TEXT_DOMAIN', 'redux-opts');

/*
 *
 * Require the framework class before doing anything else, so we can use the defined URLs and directories.
 * If you are running on Windows you may have URL problems which can be fixed by defining the framework url first.
 *
 */
//define('Redux_OPTIONS_URL', site_url('path the options folder'));
if(!class_exists('Redux_Options')){
    require_once(dirname(__FILE__) . '/options/defaults.php');
}

/*
 *
 * Custom function for filtering the sections array. Good for child themes to override or add to the sections.
 * Simply include this function in the child themes functions.php file.
 *
 * NOTE: the defined constansts for URLs, and directories will NOT be available at this point in a child theme,
 * so you must use get_template_directory_uri() if you want to use any of the built in icons
 *
 */
function add_another_section($sections){
    //$sections = array();
    $sections[] = array(
        'title' => __('A Section added by hook', Redux_TEXT_DOMAIN),
        'desc' => __('<p class="description">This is a section created by adding a filter to the sections array. Can be used by child themes to add/remove sections from the options.</p>', Redux_TEXT_DOMAIN),
        // Redux ships with the glyphicons free icon pack, included in the options folder.
        // Feel free to use them, add your own icons, or leave this blank for the default.
        'icon' => trailingslashit(get_template_directory_uri()) . 'options/img/icons/glyphicons_062_attach.png',
        // Leave this as a blank section, no options just some intro text set above.
        'fields' => array()
    );

    return $sections;
}
//add_filter('redux-opts-sections-twenty_eleven', 'add_another_section');


/*
 * 
 * Custom function for filtering the args array given by a theme, good for child themes to override or add to the args array.
 *
 */
function change_framework_args($args){
    //$args['dev_mode'] = false;
    
    return $args;
}
//add_filter('redux-opts-args-twenty_eleven', 'change_framework_args');


/*
 *
 * Most of your editing will be done in this section.
 *
 * Here you can override default values, uncomment args and change their values.
 * No $args are required, but they can be over ridden if needed.
 *
 */
function setup_framework_options(){
    $args = array();

    // Setting dev mode to true allows you to view the class settings/info in the panel.
    // Default: false
    $args['dev_mode'] = false;

    // If you want to use Google Webfonts, you MUST define the api key.
    //$args['google_api_key'] = 'xxxx';

    // Define the starting tab for the option panel.
    // Default: '0';
    //$args['last_tab'] = '0';

    // Define the option panel stylesheet. Options are 'standard', 'custom', and 'none'
    // If only minor tweaks are needed, set to 'custom' and override the necessary styles through the included custom.css stylesheet.
    // If replacing the stylesheet, set to 'none' and don't forget to enqueue another stylesheet!
    // Default: 'standard'
    //$args['admin_stylesheet'] = 'standard';


    //$args['footer_credit'] = __('<p>This text is displayed in the options panel footer across from the WordPress version (where it normally says \'Thank you for creating with WordPress\'). This field accepts all HTML.</p>', Redux_TEXT_DOMAIN);

    // Setup custom links in the footer for share icons
    $args['share_icons']['twitter'] = array(
        'link' => 'http://twitter.com/jrwebstudio',
        'title' => 'Follow us on Twitter', 
        'img' => Redux_OPTIONS_URL . 'img/icons/glyphicons_322_twitter.png'
    );
    $args['share_icons']['facebook'] = array(
        'link' => 'http://facebook.com/jrwebstudio',
        'title' => 'Find us on Facebook', 
        'img' => Redux_OPTIONS_URL . 'img/icons/glyphicons_320_facebook.png'
    );

    // Enable the import/export feature.
    // Default: true
    //$args['show_import_export'] = false;

    // Set a custom option name. Don't forget to replace spaces with underscores!
    $args['opt_name'] = 'wptube2';

    // Set a custom menu icon.
    // Redux ships with the glyphicons free icon pack, included in the options folder.
    // Feel free to use them, add your own icons, or leave this blank for the default.
    //$args['menu_icon'] = '';

    // Set a custom title for the options page.
    // Default: Options
    $args['menu_title'] = __('WP Tube Options', Redux_TEXT_DOMAIN);

    // Set a custom page title for the options page.
    // Default: Options
    $args['page_title'] = __('WP Tube Options', Redux_TEXT_DOMAIN);

    // Set a custom page slug for options page (wp-admin/themes.php?page=***).
    // Default: redux_options
    $args['page_slug'] = 'wpt2_theme_options';

    // Set a custom page capability.
    // Default: manage_options
    //$args['page_cap'] = 'manage_options';

    // Set the menu type. Set to "menu" for a top level menu, or "submenu" to add below an existing item.
    // Default: menu
    //$args['page_type'] = 'submenu';

    // Set the parent menu.
    // Default: themes.php
    // A list of available parent menus is available at http://codex.wordpress.org/Function_Reference/add_submenu_page#Parameters
    //$args['page_parent'] = 'options_general.php';

    // Set a custom page location. This allows you to place your menu where you want in the menu order.
    // Must be unique or it will override other items!
    // Default: null
    //$args['page_position'] = null;

    // Set a custom page icon class (used to override the page icon next to heading)
    //$args['page_icon'] = 'icon-themes';

    // Disable the panel sections showing as submenu items.
    // Default: true
    //$args['allow_sub_menu'] = false;
        
    // Set ANY custom page help tabs, displayed using the new help tab API. Tabs are shown in order of definition.
    $args['help_tabs'][] = array(
        'id' => 'redux-opts-1',
        'title' => __('WP Tube 2', Redux_TEXT_DOMAIN),
        'content' => __('<p>For support visit <a href="http://jrwebstudio.com/" target="_blank">JR Web Studio</a>!', Redux_TEXT_DOMAIN)
    );

    // Set the help sidebar for the options page.                                        
    $args['help_sidebar'] = __('<p>Drop us a line <a href="http://jrwebstudio.com/testimonials/" target="_blank">here</a> if you like the theme .</p>', Redux_TEXT_DOMAIN);

    $sections = array();

    $sections[] = array(
        'title' => __('Getting Started', Redux_TEXT_DOMAIN),
        'desc' => __('<p>Before you start changing anything please read the included manual. For general questions visit our <a href="http://jrwebstudio.com/support/">support forum</a>.</p>', Redux_TEXT_DOMAIN),
        // Redux ships with the glyphicons free icon pack, included in the options folder.
        // Feel free to use them, add your own icons, or leave this blank for the default.
        'icon' => Redux_OPTIONS_URL . 'img/icons/glyphicons_062_attach.png'
        // Lets leave this as a blank section, no options just some intro text set above.
        //'fields' => array()
    );

    $sections[] = array(
				'icon' => Redux_OPTIONS_URL.'img/icons/glyphicons_023_cogwheels.png',
				'title' => __('General Settings', Redux_TEXT_DOMAIN),
				'desc' => __('<p class="description">Setup the general settings for theme</p>', Redux_TEXT_DOMAIN),
				'fields' => array(
					array(
						'id' => 'timthumb_usage',
						'type' => 'button_set',
						'title' => __('Timthumb for Thumbnails', Redux_TEXT_DOMAIN), 
						'sub_desc' => __('Enable or Disable Timthumb for Images', Redux_TEXT_DOMAIN),
						'desc' => __('TimThumb is a simple, flexible, PHP script that resizes image thumbnails.', Redux_TEXT_DOMAIN),
						'options' => array('1' => 'Enable','0' => 'Disable'),
						'std' => '1'
						),
					array(
						'id' => 'search_posts_only',
						'type' => 'checkbox',
						'title' => __('Search Posts Only', Redux_TEXT_DOMAIN), 
						'sub_desc' => __('This option will exclude pages from search', Redux_TEXT_DOMAIN),
						'desc' => __('Search posts Only!', Redux_TEXT_DOMAIN),
						'std' => '1'// 1 = on | 0 = off
						),
					array(
						'id' => 'ignore_sticky',
						'type' => 'checkbox',
						'title' => __('Ignore Sticky Posts in Home Page', Redux_TEXT_DOMAIN), 
						'sub_desc' => __('If checked sticky posts will be treated as normal posts.', Redux_TEXT_DOMAIN),
						'desc' => __('Ignore Sticky Posts in Home Page', Redux_TEXT_DOMAIN),
						'std' => '1'// 1 = on | 0 = off
						),
					array(
						'id' => 'number_of_related_videos',
						'type' => 'text',
						'title' => __('Number of Related Videos', Redux_TEXT_DOMAIN),
						'sub_desc' => __('Number of related videos to show in single posts', Redux_TEXT_DOMAIN),
						'desc' => __('Set to -1 to display all related posts.', Redux_TEXT_DOMAIN),
						'validate' => 'numeric',
						'std' => '18',
						'class' => 'small-text'
						),
					array(
						'id' => 'exclude_cats_in_home',
						'type' => 'cats_multi_select',
						'title' => __('Hide posts from categories in Home/Index', Redux_TEXT_DOMAIN), 
						'sub_desc' => __('Select Categories to hide their posts in Home/index', Redux_TEXT_DOMAIN),
						'desc' => __('Hold ctrl and select Categories to hide posts from the following categories.', Redux_TEXT_DOMAIN),
						'args' => array('number' => '0', 'hide_empty' => '0')//uses get_categories
						),
					array(
						'id' => 'non_video_category',
						'type' => 'cats_multi_select',
						'title' => __('Non Video Post Categories', Redux_TEXT_DOMAIN), 
						'sub_desc' => __('Select Categories in wich no videos will be published', Redux_TEXT_DOMAIN),
						'desc' => __('You can use these categories for blog/news. Hold CTRL and select categories for non video posts.', Redux_TEXT_DOMAIN),
						'args' => array('number' => '0', 'hide_empty' => '0')//uses get_categories
						),
					array(
						'id' => 'exclude_non_video_cats',
						'type' => 'checkbox',
						'title' => __('Hide Non Video Posts in Home Page:', Redux_TEXT_DOMAIN), 
						'sub_desc' => __('If checked non video posts will not show in home', Redux_TEXT_DOMAIN),
						'desc' => __('Hide non video posts in Home Page', Redux_TEXT_DOMAIN),
						'std' => '0'// 1 = on | 0 = off
						),
					array(
						'id' => 'facebook_og_meta',
						'type' => 'checkbox',
						'title' => __('Facebook Opengraph', Redux_TEXT_DOMAIN), 
						'sub_desc' => __('Places the special og: metadata in header, needed for Facebook sharing', Redux_TEXT_DOMAIN),
						'desc' => __('Add Facebook Open Graph Meta Data', Redux_TEXT_DOMAIN),
						'std' => '1'// 1 = on | 0 = off
						),
					array(
						'id' => 'header_banner',
						'type' => 'textarea',
						'title' => __('Haeader Banner ads/images', Redux_TEXT_DOMAIN), 
						'sub_desc' => __('Insert the adsense 460x60 code for ads', Redux_TEXT_DOMAIN),
						'desc' => __('Will appear next to header logo. HTML is allowed', Redux_TEXT_DOMAIN),
						),
					array(
						'id' => 'footer_c_text',
						'type' => 'text',
						'title' => __('Footer Copyright Text', Redux_TEXT_DOMAIN),
						'sub_desc' => __('', Redux_TEXT_DOMAIN),
						'desc' => __('Footer Copyright Text. HTML is allowed', Redux_TEXT_DOMAIN),						
						'validate' => 'html', 
						'std' => 'Copyright &copy; 2012 <a href="http://jrwebstudio.com">JRWebStudio.com</a>.',
						'class' => 'large-text'
						)
					)
				);
$sections[] = array(
				'icon' => Redux_OPTIONS_URL.'img/icons/glyphicons_093_crop.png',
				'title' => __('Theme Layout', Redux_TEXT_DOMAIN),
				'desc' => __('<p class="description">Theme Layout Settings</p>', Redux_TEXT_DOMAIN),
				'fields' => array(
					array(
						'id' => 'sidebar_left_right',
						'type' => 'button_set',
						'title' => __('Sidebar Position', Redux_TEXT_DOMAIN), 
						'sub_desc' => __('Show Sidebar Left or Right', Redux_TEXT_DOMAIN),
						'desc' => __('', Redux_TEXT_DOMAIN),
						'options' => array('left' => 'Left','right' => 'Right'),
						'std' => 'right'
						),
					array(
						'id' => 'post_layout_view',
						'type' => 'select_hide_below',
						'title' => __('Post Layout', Redux_TEXT_DOMAIN), 
						'sub_desc' => __('Select your post layout mode', Redux_TEXT_DOMAIN),
						'desc' => __('Both - Siwtch Option allows visitors to switch between thumb and detail view.', Redux_TEXT_DOMAIN),
						'options' => array(
									'thumbnail' => array('name' => 'Thumbnail View', 'allow' => 'true'),
									'detail' => array('name' => 'Detail View', 'allow' => 'false'),
									'both' => array('name' => 'Both - Switch Option', 'allow' => 'false')
									),
						'std' => 'both'
						),
					array(
						'id' => 'hide_sidebar',
						'type' => 'multi_checkbox',
						'title' => __('Hide Sidebar', Redux_TEXT_DOMAIN), 
						'sub_desc' => __('Chose where you want to hide the right sidebar', Redux_TEXT_DOMAIN),
						'desc' => __('By using thumbnails you can disable the sidebar for index, search, archive, categories and tags. This allows you to show five posts per row', Redux_TEXT_DOMAIN),
						'options' => array('1' => 'Index','2' => 'Archive, Categories, Author, Tags','3' => 'Search'),
						'std' => array('1' => '0', '2' => '0', '3' => '0')
						),
					array(
						'id' => 'navigation_searchform',
						'type' => 'button_set',
						'title' => __('Search Field in Navigation Bar', Redux_TEXT_DOMAIN), 
						'sub_desc' => __('Show or Hide Search Field in Navigation Bar', Redux_TEXT_DOMAIN),
						'desc' => __('', Redux_TEXT_DOMAIN),
						'options' => array('1' => 'Show','0' => 'Hide'),
						'std' => '1'
						),
					array(
						'id' => 'select_header_logo',
						'type' => 'select_hide_below',
						'title' => __('Select Header Type', Redux_TEXT_DOMAIN), 
						'sub_desc' => __('', Redux_TEXT_DOMAIN),
						'desc' => __('Select between Image that you upload or Text to use Wordpress Title and Description).', Redux_TEXT_DOMAIN),
						'options' => array(
									'1' => array('name' => 'Image Logo', 'allow' => 'true'),
									'2' => array('name' => 'Text Logo', 'allow' => 'false')
									),//Must provide key => value(array) pairs for select options
						'std' => '1'
						),
					array(
						'id' => 'header_img_upload',
						'type' => 'upload',
						'title' => __('Image Logo Upload', Redux_TEXT_DOMAIN), 
						'sub_desc' => __('To avoid image croping stick to 440x60 pixels', Redux_TEXT_DOMAIN),
						'desc' => __('Uplaoded images larger than 440x60 will be automaticaly resized and croped in center.', Redux_TEXT_DOMAIN)
						),
					array(
						'id' => 'header_favicon_upload',
						'type' => 'upload',
						'title' => __('Favicon Upload', Redux_TEXT_DOMAIN), 
						'sub_desc' => __('Upload your custom favicon. 16x16 pixels', Redux_TEXT_DOMAIN),
						'desc' => __('Favicon is displayed in the browser address bar. ', Redux_TEXT_DOMAIN)
						),
					array(
						'id' => 'body_bg_image',
						'type' => 'upload',
						'title' => __('Body Image Upload', Redux_TEXT_DOMAIN), 
						'sub_desc' => __('Upload an Image to use as body background', Redux_TEXT_DOMAIN),
						'desc' => __('', Redux_TEXT_DOMAIN),
						'std' => get_template_directory_uri().'/images/bg.png'
						),
					array(
						'id' => 'body_bg_repeat',
						'type' => 'radio',
						'title' => __('Body Background Image Repeat', Redux_TEXT_DOMAIN), 
						'sub_desc' => __('', Redux_TEXT_DOMAIN),
						'desc' => __('', Redux_TEXT_DOMAIN),
						'options' => array('no-repeat' => 'No Repeat','repeat' => 'Tile','repeat-x' => 'Tile Horizontally','repeat-y' => 'Tile Vertically'),//Must provide key => value pairs for radio options
						'std' => 'repeat'
						),
					array(
						'id' => 'body_bg_attachment',
						'type' => 'radio',
						'title' => __('Body Background Image Attachment', Redux_TEXT_DOMAIN), 
						'sub_desc' => __('', Redux_TEXT_DOMAIN),
						'desc' => __('', Redux_TEXT_DOMAIN),
						'options' => array('fixed' => 'Fixed','scroll' => 'Scroll'),//Must provide key => value pairs for radio options
						'std' => 'scroll'
						),
					array(
						'id' => 'body_bg_position',
						'type' => 'radio',
						'title' => __('Body Background Image Position', Redux_TEXT_DOMAIN), 
						'sub_desc' => __('', Redux_TEXT_DOMAIN),
						'desc' => __('', Redux_TEXT_DOMAIN),
						'options' => array('left' => 'Left','center' => 'Center','right' => 'Right'),
						'std' => 'left'
						),
					)
				);
$sections[] = array(
				'icon' => Redux_OPTIONS_URL.'img/icons/glyphicons_281_bullets.png',
				'title' => __('Color Customization', Redux_TEXT_DOMAIN),
				'desc' => __('<p class="description">This theme works best with pastel color schemes. Bellow is the color scheme used in WP Tube2. <a href="http://www.colorschemer.com/schemes/index.php?tag=pastel" target="_blank"> Want some ideas! </a></p>
				<div style="width: auto; font-size:12px; padding:0; height:30px; margin:0;">
<ul style="list-style:none; margin:0; text-align:left; padding:0px;">
	<li style="line-height: 20px; width:60px; display:inline-block; padding: 5px; color: #333333; background: #FFFFFF;">#FFFFFF</li
    ><li style="line-height: 20px; width:60px; display:inline-block; padding: 5px; color: #333333; background: #EBEBEB;">#EBEBEB</li
    ><li style="line-height: 20px; width:60px; display:inline-block; padding: 5px; color: #333333; background: #CDCBCB;">#CDCBCB</li
    ><li style="line-height: 20px; width:60px; display:inline-block; padding: 5px; color: #333333; background: #B1B4B6;">#B1B4B6</li
    ><li style="line-height: 20px; width:60px; display:inline-block; padding: 5px; color: #cccccc; background: #666666;">#666666</li
    ><li style="line-height: 20px; width:60px; display:inline-block;  padding: 5px; color: #cccccc; background: #333333;">#333333</li
    ><li style="line-height: 20px; width:60px;display:inline-block;  padding: 5px; color: #cccccc; background: #000000;">#000000</li
    ><li style="line-height: 20px; width:60px; display:inline-block; padding: 5px; color: #cccccc; background: #CC0800;">#CC0800</li
    ><li style="line-height: 20px; width:60px; display:inline-block;  padding: 5px; color: #cccccc; background: #164574;">#164574</li>
</ul>
</div>', Redux_TEXT_DOMAIN),
				'fields' => array(
					array(
						'id' => 'nav_styling',
						'type' => 'info',
						'desc' => __('<h4>Body General Colors</h4>', Redux_TEXT_DOMAIN)
						),
					array(
						'id' => 'body_headings_color',
						'type' => 'color',
						'title' => __('Body Headings Color', Redux_TEXT_DOMAIN), 
						'sub_desc' => __('Change color for H1,H2,H3,H4,H5', Redux_TEXT_DOMAIN),
						'desc' => __('Default: #333333', Redux_TEXT_DOMAIN),
						'std' => '#333333'
						),
					array(
						'id' => 'body_font_color',
						'type' => 'color',
						'title' => __('Body Font Color', Redux_TEXT_DOMAIN), 
						'sub_desc' => __('Change font color', Redux_TEXT_DOMAIN),
						'desc' => __('Default: #333333', Redux_TEXT_DOMAIN),
						'std' => '#333333'
						),
					array(
						'id' => 'body_font_link_color',
						'type' => 'color',
						'title' => __('Body Link Color', Redux_TEXT_DOMAIN), 
						'sub_desc' => __('Change link color', Redux_TEXT_DOMAIN),
						'desc' => __('Default: #164574', Redux_TEXT_DOMAIN),
						'std' => '#164574'
						),
					array(
						'id' => 'body_font_h_link_color',
						'type' => 'color',
						'title' => __('Body Link Hover Color', Redux_TEXT_DOMAIN), 
						'sub_desc' => __('Change link color on mouseover', Redux_TEXT_DOMAIN),
						'desc' => __('Default: #CC0000', Redux_TEXT_DOMAIN),
						'std' => '#CC0000'
						),
					array(
						'id' => 'body_bg_color',
						'type' => 'color',
						'title' => __('Body Background Color', Redux_TEXT_DOMAIN), 
						'sub_desc' => __('Change body background color.', Redux_TEXT_DOMAIN),
						'desc' => __('Default: #EBEBEB', Redux_TEXT_DOMAIN),
						'std' => '#EBEBEB'
						),
					array(
						'id' => 'nav_styling',
						'type' => 'info',
						'desc' => __('<h4>Main Theme Colors</h4>', Redux_TEXT_DOMAIN)
						),
					array(
						'id' => 'theme_bg_color',
						'type' => 'color',
						'title' => __('Theme Container Colors', Redux_TEXT_DOMAIN), 
						'sub_desc' => __('Change the color for post body, widget body, comment body etc', Redux_TEXT_DOMAIN),
						'desc' => __('Default:#EBEBEB', Redux_TEXT_DOMAIN),
						'std' => '#EBEBEB'
						),
					array(
						'id' => 'theme_content_bg_color',
						'type' => 'color',
						'title' => __('Theme Content Background Color', Redux_TEXT_DOMAIN), 
						'sub_desc' => __('Change the color for Content background', Redux_TEXT_DOMAIN),
						'desc' => __('Default: #FFFFFF', Redux_TEXT_DOMAIN),
						'std' => '#FFFFFF'
						),
					array(
						'id' => 'theme_gradient',
						'type' => 'color_gradient',
						'title' => __('Theme Gradient Colors', Redux_TEXT_DOMAIN), 
						'sub_desc' => __('Change the color for widget header, post info area, related post background', Redux_TEXT_DOMAIN),
						'desc' => __('Default: from #FFFFFF-to-#CDCBCB', Redux_TEXT_DOMAIN),
						'std' => array('from' => '#FFFFFF', 'to' => '#CDCBCB')
						),
					array(
						'id' => 'nav_styling',
						'type' => 'info',
						'desc' => __('<h4>Header Navigation Colors</h4>', Redux_TEXT_DOMAIN)
						),
					array(
						'id' => 'navigation_gradient',
						'type' => 'color_gradient',
						'title' => __('Navigation Bar BG Gradient Colors', Redux_TEXT_DOMAIN), 
						'sub_desc' => __('', Redux_TEXT_DOMAIN),
						'desc' => __('Default: from #FFFFFF-to-#CDCBCB', Redux_TEXT_DOMAIN),
						'std' => array('from' => '#FFFFFF', 'to' => '#CDCBCB')
						),
					array(
						'id' => 'nav_dropdown_color',
						'type' => 'color',
						'title' => __('Navigation Dropdown BG Color', Redux_TEXT_DOMAIN), 
						'sub_desc' => __('', Redux_TEXT_DOMAIN),
						'desc' => __('Default: #EBEBEB', Redux_TEXT_DOMAIN),
						'std' => '#EBEBEB'
						),
					array(
						'id' => 'nav_font_color',
						'type' => 'color',
						'title' => __('Navigation Font Color', Redux_TEXT_DOMAIN), 
						'sub_desc' => __('', Redux_TEXT_DOMAIN),
						'desc' => __('Default: #666666', Redux_TEXT_DOMAIN),
						'std' => '#666666'
						),
					array(
						'id' => 'nav_a_h_font_color',
						'type' => 'color',
						'title' => __('Navigation Active/Hover Font Color'), 
						'sub_desc' => __('', Redux_TEXT_DOMAIN),
						'desc' => __('Default: #333333', Redux_TEXT_DOMAIN),
						'std' => '#333333'
						),
					array(
						'id' => 'nav_border_color',
						'type' => 'color',
						'title' => __('Navigation Border Color'), 
						'sub_desc' => __('', Redux_TEXT_DOMAIN),
						'desc' => __('Default: #B1B4B6', Redux_TEXT_DOMAIN),
						'std' => '#B1B4B6'
						),
					array(
						'id' => 'nav_styling',
						'type' => 'info',
						'desc' => __('<h4>Slider Colors</h4>', Redux_TEXT_DOMAIN)
						),
					array(
						'id' => 'slider_bg_color',
						'type' => 'color',
						'title' => __('Slider Background Color'), 
						'sub_desc' => __('', Redux_TEXT_DOMAIN),
						'desc' => __('Default: #666666', Redux_TEXT_DOMAIN),
						'std' => '#666666'
						),
					array(
						'id' => 'slider_buttons_color',
						'type' => 'color',
						'title' => __('Slider Buttons Color'), 
						'sub_desc' => __('Slider button color', Redux_TEXT_DOMAIN),
						'desc' => __('Default: #CDCBCB', Redux_TEXT_DOMAIN),
						'std' => '#CDCBCB'
						),
					array(
						'id' => 'slider_h_buttons_color',
						'type' => 'color',
						'title' => __('Slider Button Hover Color '), 
						'sub_desc' => __('Slider button color on mouse over', Redux_TEXT_DOMAIN),
						'desc' => __('Default: #EBEBEB', Redux_TEXT_DOMAIN),
						'std' => '#EBEBEB'
						),
					array(
						'id' => 'slider_buttons_border_color',
						'type' => 'color',
						'title' => __('Slider Button Border Color'), 
						'sub_desc' => __('Set border color for slider buttons', Redux_TEXT_DOMAIN),
						'desc' => __('Default: #B1B4B6', Redux_TEXT_DOMAIN),
						'std' => '#B1B4B6'
						),
					)
				);
$sections[] = array(
				'icon' => Redux_OPTIONS_URL.'img/icons/glyphicons_138_computer_proces.png',
				'title' => __('Featured Slider', Redux_TEXT_DOMAIN),
				'desc' => __('<p class="description">Costumize Featured Slider</p>', Redux_TEXT_DOMAIN),
				'fields' => array(
					array(
						'id' => 'home_slider',
						'type' => 'button_set',
						'title' => __('Featured Slider', Redux_TEXT_DOMAIN), 
						'sub_desc' => __('If Enabled Featured slider will be displayed in home page', Redux_TEXT_DOMAIN),
						'desc' => __('Enabled by Default', Redux_TEXT_DOMAIN),
						'options' => array('1' => 'Enable','2' => 'Disable'),
						'std' => '1'
						),
					array(
						'id' => 'featured_slider_cats',
						'type' => 'cats_multi_select',
						'title' => __('Slider - Categories', Redux_TEXT_DOMAIN), 
						'sub_desc' => __('Select Categories to show in Featured slider', Redux_TEXT_DOMAIN),
						'desc' => __('Hold ctrl and select Categories to include in Featured Slider.', Redux_TEXT_DOMAIN),
						'args' => array('number' => '0', 'hide_empty' => '0')//uses get_categories
						),
					array(
						'id' => 'featured_slider_cats_number',
						'type' => 'text',
						'title' => __('Slider - Number of Posts', Redux_TEXT_DOMAIN),
						'sub_desc' => __('Number of featured posts to show in Featured Slider', Redux_TEXT_DOMAIN),
						'desc' => __('Set to -1 to display all posts in categories you selected.', Redux_TEXT_DOMAIN),
						'validate' => 'numeric',
						'std' => '12',
						'class' => 'small-text'
						),
					array(
						'id' => 'featured_slider_cats_orderby',
						'type' => 'select_hide_below',
						'title' => __('Slider - Order Posts By', Redux_TEXT_DOMAIN), 
						'sub_desc' => __('You can order posts by Date, Post Title, Comment Count, Author and Random', Redux_TEXT_DOMAIN),
						'desc' => __('Default: Random', Redux_TEXT_DOMAIN),
						'options' => array(
									'date' => array('name' => 'Date', 'allow' => 'true'),
									'title' => array('name' => 'Post Title', 'allow' => 'true'),
									'comment_count' => array('name' => 'Comment Count', 'allow' => 'true'),
									'author' => array('name' => 'Author', 'allow' => 'true'),
									'rand' => array('name' => 'Random', 'allow' => 'false')
									),
						'std' => 'rand'
						),
					array(
						'id' => 'featured_slider_cats_order',
						'type' => 'select',
						'title' => __('Post Order in Slider', Redux_TEXT_DOMAIN), 
						'sub_desc' => __('Ascending, Descending', Redux_TEXT_DOMAIN),
						'desc' => __('Default: Descending Order', Redux_TEXT_DOMAIN),
						'options' => array('ASC' => 'Ascending','DESC' => 'Descending'),
						'std' => 'DESC'
						)
					)
				);
$sections[] = array(
				'icon' => Redux_OPTIONS_URL.'img/icons/glyphicons_117_embed.png',
				'title' => __('Custom Code', Redux_TEXT_DOMAIN),
				'desc' => __('<p class="description">In the sections below you can add your own codes to the theme.</p>', Redux_TEXT_DOMAIN),
				'fields' => array(
					array(
						'id' => 'custom_css_style',
						'type' => 'textarea',
						'title' => __('Custom CSS', Redux_TEXT_DOMAIN), 
						'sub_desc' => __('CSS Rules', Redux_TEXT_DOMAIN),
						'desc' => __('Insert custom CSS styling here. It will be stored in the DB and applied to the theme.', Redux_TEXT_DOMAIN),
						'validate' => 'no_html',
						'std' => 'body{}'
						),
					array(
						'id' => 'footer_scripts_js',
						'type' => 'textarea',
						'title' => __('Footer Scripts & Analytics ', Redux_TEXT_DOMAIN), 
						'sub_desc' => __('Insert here footer javascripts (i.e Google Analytics)', Redux_TEXT_DOMAIN),
						'desc' => __('Footerscripts Code.', Redux_TEXT_DOMAIN),
						)
					)
				);
                
    $tabs = array();

    if (function_exists('wp_get_theme')){
        $theme_data = wp_get_theme();
        $item_uri = $theme_data->get('ThemeURI');
        $description = $theme_data->get('Description');
        $author = $theme_data->get('Author');
        $author_uri = $theme_data->get('AuthorURI');
        $version = $theme_data->get('Version');
        $tags = $theme_data->get('Tags');
    }else{
        $theme_data = get_theme_data(trailingslashit(get_stylesheet_directory()) . 'style.css');
        $item_uri = $theme_data['URI'];
        $description = $theme_data['Description'];
        $author = $theme_data['Author'];
        $author_uri = $theme_data['AuthorURI'];
        $version = $theme_data['Version'];
        $tags = $theme_data['Tags'];
     }
    
    $item_info = '<div class="redux-opts-section-desc">';
    $item_info .= '<p class="redux-opts-item-data description item-uri">' . __('<strong>Theme URL:</strong> ', Redux_TEXT_DOMAIN) . '<a href="' . $item_uri . '" target="_blank">' . $item_uri . '</a></p>';
    $item_info .= '<p class="redux-opts-item-data description item-author">' . __('<strong>Author:</strong> ', Redux_TEXT_DOMAIN) . ($author_uri ? '<a href="' . $author_uri . '" target="_blank">' . $author . '</a>' : $author) . '</p>';
    $item_info .= '<p class="redux-opts-item-data description item-version">' . __('<strong>Version:</strong> ', Redux_TEXT_DOMAIN) . $version . '</p>';
    $item_info .= '<p class="redux-opts-item-data description item-description">' . $description . '</p>';
    $item_info .= '<p class="redux-opts-item-data description item-tags">' . __('<strong>Tags:</strong> ', Redux_TEXT_DOMAIN) . implode(', ', $tags) . '</p>';
    $item_info .= '</div>';

    $tabs['item_info'] = array(
        'icon' => Redux_OPTIONS_URL . 'img/icons/glyphicons_195_circle_info.png',
        'title' => __('Theme Information', Redux_TEXT_DOMAIN),
        'content' => $item_info
    );
    
    if(file_exists(trailingslashit(dirname(__FILE__)) . 'README.html')) {
        $tabs['docs'] = array(
            'icon' => Redux_OPTIONS_URL . 'img/icons/glyphicons_071_book.png',
            'title' => __('Documentation', Redux_TEXT_DOMAIN),
            'content' => nl2br(file_get_contents(trailingslashit(dirname(__FILE__)) . 'README.html'))
        );
    }

    global $Redux_Options;
    $Redux_Options = new Redux_Options($sections, $args, $tabs);

}
add_action('init', 'setup_framework_options', 0);

/*
 * 
 * Custom function for the callback referenced above
 *
 */
function my_custom_field($field, $value) {
    print_r($field);
    print_r($value);
}

/*
 * 
 * Custom function for the callback validation referenced above
 *
 */
function validate_callback_function($field, $value, $existing_value) {
    $error = false;
    $value =  'just testing';
    /*
    do your validation
    
    if(something) {
        $value = $value;
    } elseif(somthing else) {
        $error = true;
        $value = $existing_value;
        $field['msg'] = 'your custom error message';
    }
    */
    
    $return['value'] = $value;
    if($error == true) {
        $return['error'] = $field;
    }
    return $return;
}
