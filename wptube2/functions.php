<?php

get_template_part('wptube2','options');
$options = get_option('wptube2');

/********************************************************************
   Exclude Post from these Categories in Home/Index
********************************************************************/
add_action('pre_get_posts', 'wptube2_exclude_cat_from_home' );
function wptube2_exclude_cat_from_home( &$wp_query ) {

	if ( is_home() ){
		global $options;
		$exclude_categories = $options['exclude_cats_in_home'];
		set_query_var('category__not_in', $exclude_categories);
	}
}

/********************************************************************
   Add twitter tooltip based on admin-bar showing
********************************************************************/
add_action( 'wp_enqueue_scripts', 'wpt2_tooltip_based_on_admin_bar' );
function wpt2_tooltip_based_on_admin_bar() {

	if ( is_admin_bar_showing()  ) {
	wp_enqueue_script( 'tooltip-loged-on', ''.get_template_directory_uri() . '/js/tooltip_logedOn.js', false );
	} else {
	wp_enqueue_script( 'tooltip-loged-off', ''.get_template_directory_uri() . '/js/tooltip_logedOff.js', false );
	}
} 

/********************************************************************
   Add Links to Adminbar for Quick Video Publisher and Broken Videos 
********************************************************************/
if ( current_user_can('publish_posts') ) {

add_action( 'wp_before_admin_bar_render', 'wpt2_add_new_video_link' );
function wpt2_add_new_video_link() {
    global $wp_admin_bar;
    $wp_admin_bar->add_menu( array( 
	'id' => 'add_new_video', 
	'title' => __( 'Add New Video' ),
	'href' => get_admin_url().'admin.php?page=wptube2_add_video' ) ); 
	}

add_action( 'wp_before_admin_bar_render', 'wpt2_broken_video_fix_link' );
function wpt2_broken_video_fix_link() {
    global $wp_admin_bar;
    $wp_admin_bar->add_menu( array( 
	'id' => 'broken_video_fix_link', 
	'title' => __( 'Fix Broken Videos' ),
	'href' => get_admin_url().'edit.php?meta_key=report' ) ); 
	}
}
/********************************************************************
   Ajaxified Comments
********************************************************************/
add_action('comment_post', 'wpt2_ajaxify_comments',20, 2);
function wpt2_ajaxify_comments($comment_ID, $comment_status){
	if(!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest'){
	//If AJAX Request Then
		switch($comment_status){
			case '0':
				//notify moderator of unapproved comment
				wp_notify_moderator($comment_ID);
			case '1': //Approved comment
				echo "success";
				$commentdata=&get_comment($comment_ID, ARRAY_A);
				$post=&get_post($commentdata['comment_post_ID']); 
				wp_notify_postauthor($comment_ID, $commentdata['comment_type']);
			break;
			default:
				echo "error";
		}
		exit;
	}
}

/********************************************************************
   Conditional styles for old IE 
********************************************************************/
add_action( 'wp_enqueue_scripts', 'wpt2_load_ie_styles' );
function wpt2_load_ie_styles() {
global $wp_styles;
wp_register_style( 'my-ie8', get_stylesheet_directory_uri() . '/css/ie8.css', false, '0.1', 'all' );
$wp_styles->add_data( 'my-ie8', 'conditional', 'IE 8' );
wp_enqueue_style( 'my-ie8' );
wp_register_style( 'my-ie7', get_stylesheet_directory_uri() . '/css/ie7.css', false, '0.1', 'all' );
$wp_styles->add_data( 'my-ie7', 'conditional', 'IE 7' );
wp_enqueue_style( 'my-ie7' );
}

/********************************************************************
   Generate a static css file from the defined options
********************************************************************/
// This function will generate a static css file which you can use in your theme.
// Some examples of the dynamically generated options has been defined in css/styles.php
add_action('after_switch_theme','wpt2_generate_options_css');
function wpt2_generate_options_css() {

	$css_dir = get_stylesheet_directory() . '/css/'; // Shorten code, save 1 call
	ob_start(); // Capture all output (output buffering)
	require($css_dir . 'styles.php'); // Generate CSS
	$css = ob_get_clean(); // Get generated CSS (output buffering)
	file_put_contents($css_dir . 'options.css', $css, LOCK_EX); // Save it
}


/********************************************************************
   Enqueue Style & Scripts Needed for this Theme
********************************************************************/
add_action('init', 'wpt2_register_scripts');
function wpt2_register_scripts() {
    if( !is_admin()){
		//styles
		wp_register_style('main-style', get_template_directory_uri() . '/style.css');
		wp_register_style('options-style', get_template_directory_uri() . '/css/options.css');
		//scripts
        wp_deregister_script('jquery');
        //wp_register_script('jquery', 'http://ajax.googleapis.com/ajax/libs/jquery/1/jquery.min.js');
		wp_register_script('jquery', get_template_directory_uri() . '/js/jquery.min.js', 'jquery');
		wp_register_script('superfish', get_template_directory_uri() . '/js/jquery.superfish.js', 'jquery');
		wp_register_script('slider', get_template_directory_uri() . '/js/slider.js', 'jquery');
        wp_register_script('jcarousellite', get_template_directory_uri() . '/js/jcarousellite.js', 'jquery');
		wp_register_script('poshtooltip', get_template_directory_uri() . '/js/jquery.poshytip.min.js', 'jquery');
        wp_register_script('wptube2', get_template_directory_uri() . '/js/wptube.js', array('jquery'));
    }
}

add_action('init', 'wpt2_init_scripts');
function wpt2_init_scripts() {
	//styles
	wp_enqueue_style( 'main-style');
	wp_enqueue_style( 'options-style');
	//scripts
	wp_enqueue_script('jquery');
	wp_enqueue_script('superfish');
	wp_enqueue_script('slider');
	wp_enqueue_script('jcarousellite');
	wp_enqueue_script('poshtooltip');
	wp_enqueue_script('wptube2');	
}

/********************************************************************
   Adding Custom User Scripts in Footer
********************************************************************/
add_action('wp_footer', 'wpt2_footer_javascript');
function wpt2_footer_javascript() {
	global $options; 
	if ( $options['footer_scripts_js'] != '' ) {     
    $jscode =  $options['footer_scripts_js'];  
    echo $jscode;
	}
}

/********************************************************************
   Adding Language Support for Theme
********************************************************************/
add_action ('init', 'wpt2_theme_init');
function wpt2_theme_init(){
	   load_theme_textdomain('wpt', get_template_directory() . '/languages');	
}

/********************************************************************
   Function to exclude categories in array 
********************************************************************/
function wpt2_exclude_non_video_cats() {
	global $options;
	$glue = '';
	$non_video_cats_array = $options['non_video_category'];
	$before='-';
	$after =',';
    return $before . implode($after . $glue . $before, $non_video_cats_array) . $after;
}

/********************************************************************
   Registering Sidebar
********************************************************************/
if ( function_exists('register_sidebar') ) {
	register_sidebar(array(
	'id'          => 'main_sidebar_340px',
	'name'=>'Main Sidebar - Width 340px',
	'before_widget' => '<div id="%1$s" class="widget box-shadow-inset %2$s">', 
	'after_widget' => '<div class="clearboth"></div></div>', 
	'before_title' => '<h2 class="widget-header main_gradient">', 
	'after_title' => '</h2>',
	));
	register_sidebar(array(
	'id'          => 'sub-left',
	'name'=>'Sub Sidebar Left - Width 170px',
	'before_widget' => '<div id="%1$s" class="widget box-shadow-inset %2$s">', 
	'after_widget' => '<div class="clearboth"></div></div>', 
	'before_title' => '<h2 class="widget-header main_gradient">', 
	'after_title' => '</h2>',
	));
	register_sidebar(array(
	'id'          => 'sub-right',
	'name'=>'Sub Sidebar Right - Width 170px',
	'before_widget' => '<div id="%1$s" class="widget box-shadow-inset %2$s">', 
	'after_widget' => '<div class="clearboth"></div></div>', 
	'before_title' => '<h2 class="widget-header main_gradient">', 
	'after_title' => '</h2>',
	));
	register_sidebar(array(
	'id'          => 'ads-widget',
	'name'=>'Ads Widget',
	'description'   => 'Stick to 468 x 60 size. Will appear in single posts under the video',
	'before_widget' => '<div id="%1$s" class="widget box-shadow-inset center %2$s">', 
	'after_widget' => '<div class="clearboth"></div></div>', 
	'before_title' => '', 
	'after_title' => '',
	));
	register_sidebar(array(
	'id'          => 'social-sharing-widget',
	'name'=>'Sharing Widget',
	'description'   => 'Located in single posts under the video',
	'before_widget' => '', 
	'after_widget' => '', 
	'before_title' => '', 
	'after_title' => '',
	));
}

add_filter('widget_title', wpt2_empty_widget_title);
function wpt2_empty_widget_title($title)
{
    return $title == '&nbsp;' ? '' : $title;
}



/********************************************************************
   Improved Excerept & Remove Auto P from content
********************************************************************/
add_filter('get_the_excerpt', 'improved_trim_excerpt'); 
remove_filter('the_excerpt', 'wpautop');
remove_filter('get_the_excerpt', 'wp_trim_excerpt'); 
function improved_trim_excerpt($text) { 
global $post; 
if ( '' == $text ) { 
$text = get_the_content(''); 
$text = strip_shortcodes( $text );
$text = apply_filters('the_content', $text); 
$text = str_replace(']]>', ']]&gt;', $text); 
$text = preg_replace('@<script[^>]*?>.*?</script>@si', '', $text);
$text = strip_tags($text);
$excerpt_length = 20; 
$words = explode(' ', $text, $excerpt_length + 1); 
if (count($words)> $excerpt_length) { 
array_pop($words); 
array_push($words, '...'); 
$text = implode(' ', $words); 
} 
} 
return $text; 
}


/********************************************************************
   Theme Print Video & Filter Content Functions
********************************************************************/

function print_video($post) {
		$postcontent = $post->post_content;
		$content = remove_filter( 'the_content', 'wpautop' );
		$video_embed = get_post_meta($post->ID, 'Video', TRUE);
		//MY PHP Video Blog Plugin & Custom Embed Code
		if($video_embed != '') {
			$content = $video_embed;
			$content = apply_filters('the_content', $content,1);
			}
		if (empty($video_embed)) {
		//Match Youtube Links in Content
			if (preg_match(youtube_links_match(), $postcontent, $match)) {
				$content = $match[0];
				$content = apply_filters('the_content', $content,1);
			}
		//All other WP Tube Embed Styles
			if (preg_match(video_pattern(),$postcontent, $match)) {
				$content = $match[0];
				$nbsp = html_entity_decode("&nbsp;");
				$content = str_replace($nbsp, " ", $content);
				$content = apply_filters('the_content', $content,1);
			}
		}
	echo $content;
}

function youtube_links_match() {
	$pattern = '%(?:https?://)?(?:www\.)?(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})\S{4,}%i';
	return $pattern;
}

function video_pattern() {
		$sources = "kewego|facebook|current|dotsub|smotri|wat|goalvideoz|mojvideo|youreporter|flash|funnyordie|trilulilu|reelzchannel|youtubeplaylist|hamburg1|collegehumor|slideshare|teachertube|brightcove|tutv|yahoo|veoh|Veoh|wandeo|glumbert|liveleak|vimeo|Vimeo|metacafe|Metacafe|break|myvideo|dailymotion|Dailymotion|sevenload|clipfish|Youtube|youtube|rofl.to|vidmax|screenr|divx|howcast|123videonl|flv|avi|mpeg|wmv|quicktime|flickrvideo|myspace|Myspace|novamov|hulu|mpora|screencast|vzaar|clipsyndicate|gamevideos";
		$pattern = '/
		
		  (\[('.$sources.')(.*?)\[\/('.$sources.')\]) 		# Vipers Video Quicktags
		| (\[('. $sources .') (.*?)\])						# WP video Plugin
		| (\[video (.*?)\])									# Video Js Plugin
		| (\[jwplayer (.*?)\])								# JWPlayer
		| (<iframe(.*?)><\/iframe>)							# iFrame Embed
		| (\[(embed)(.*?)\[\/(embed)\])						# WP Native Oembed Plugin
		/mx';
	return $pattern;
}

function get_the_content_video($more_link_text = null, $stripteaser = 0, $more_file = '')
{
  $content = get_the_content($more_link_text, $stripteaser, $more_file);
	// remove first video just show in print_video()
  $content = preg_replace(video_pattern(),'',$content,1);
  $content = preg_replace(youtube_links_match(),'',$content,1);
  $content = apply_filters('the_content', $content);
  //$content = str_replace(']]>', ']]&gt;', $content);
  return $content;
}

function the_content_video($more_link_text = null, $stripteaser = 0, $more_file = '') {
	echo get_the_content_video($more_link_text, $stripteaser, $more_file);
}

/********************************************************************
   Theme Path, Connection to External Sites and Image Saving function
********************************************************************/
//Absolute path to theme
function wpt2_absolute_path() {
	$upload_dir = wp_upload_dir();

	if (DIRECTORY_SEPARATOR=='/'){
  		$absolute_path = $upload_dir['basedir'].'/'; 
	} else { 
  		$absolute_path = str_replace('\\', '/', $upload_dir['basedir']).'/'; 
	}
	return $absolute_path;
}

//Create video_images directory if it doesnt exist after theme setup
add_action('after_setup_theme', 'makeDir');
function makeDir($path)
{
   $path = wpt2_absolute_path().'wpt2_video_thumbs';
	return is_dir($path) || mkdir($path);
}

// Connect to external sites using wp_remote_get
function wpt2_get_remote_content($url) {
  $response = wp_remote_get($url, 
    array(
      'headers' => array(
        'user-agent' => 'Mozilla/5.0 (Windows; U; Windows NT 6.1; en-US; rv:1.9.2)'
      )
    )
  );
  if( is_wp_error( $response ) ) {
    $error_string = $response->get_error_message();
   	echo '<small>' . $error_string . '</small>';
  } else {
    $data = wp_remote_retrieve_body($response);
    return $data;
  }  
}

//Generate image from string
function savePhoto($fileContents, $isbn) {
  error_reporting(0);
  $newImg = imagecreatefromstring($fileContents);
  return imagejpeg($newImg, wpt2_absolute_path()."wpt2_video_thumbs/{$isbn}.jpg",100);
}
//Post Slug Generator
function wpt2_post_slug() {
    $post_data = get_post($post->ID, ARRAY_A);
    $slug = $post_data['post_name'];
	$img_name = str_replace('-','_',$slug);
    return urldecode($img_name); 
}
//Save Remote Images set featured image and add to media library 
function wpt2_save_remote_thumb($thumb_link,$post_id=NULL) {
	global $post;
	if(empty($post_id)) { $post_id=$post->ID; }
	$slug = wpt2_post_slug();
	$wpt2_thumb_path = wpt2_absolute_path().'wpt2_video_thumbs/'.$slug.'_'.$post_id.'.jpg';
	$post_thumbnail_id = get_post_thumbnail_id( $post_id );
	if ($post_thumbnail_id == null){
	savePhoto(wpt2_get_remote_content($thumb_link),$slug.'_'.$post_id);
	$wp_filetype = wp_check_filetype($wpt2_thumb_path, null );
	$attachment = array(
    'post_mime_type' => $wp_filetype['type'],
    'post_title' => $slug,
    'post_content' => '',
    'post_status' => 'inherit'
	);
	$attach_id = wp_insert_attachment( $attachment, $wpt2_thumb_path, $post_id );
	$attach_data = wp_generate_attachment_metadata( $attach_id, $wpt2_thumb_path );
	wp_update_attachment_metadata( $attach_id, $attach_data );
	set_post_thumbnail( $post_id, $attach_id );	
	}
}
/********************************************************************
   Adding Wordpress Menu
********************************************************************/
add_action('init', 'wpt2_register_menu');
function wpt2_register_menu() {
if (function_exists('register_nav_menus')) {
register_nav_menus( array(
	'wpt2_main_menu' => 'Navigation Menu',
	'wpt2_footer_menu' => 'Footer Menu'
) );
	}
}

/********************************************************************
   Search Posts Only
********************************************************************/
if (isset($options['search_posts_only']) && ($options['search_posts_only'] == 1 )) {

add_filter('pre_get_posts','wpt2_search_filter');
function wpt2_search_filter($query) {
	if ($query->is_search) {
	$query->set('post_type', 'post');
	}
	return $query;
	}
}
/********************************************************************
   Title Shortner
********************************************************************/
function the_title_limit($length, $replacer = '&hellip;') {
 $string = the_title('','',FALSE);
 if(strlen($string) > $length)
 $string = (preg_match('/^(.*)\W.*$/', substr($string, 0, $length+1), $matches) ? $matches[1] : substr($string, 0, $length)) . $replacer;
 echo $string;
}

/********************************************************************
   Relative post date!
********************************************************************/
function time_ago( $type = 'post' ) {
	$d = 'comment' == $type ? 'get_comment_time' : 'get_post_time';
	return human_time_diff($d('U'), current_time('timestamp')) . " " . __('ago', 'wpt');
}


/********************************************************************
   Custom Favicon in header
********************************************************************/
add_action('wp_head', 'wpt2__favicon');
function wpt2__favicon() {
	global $options; 
	if ($options['header_favicon_upload'] != "" ) { 
	echo '<link rel="shortcut icon" href="'.$options['header_favicon_upload'].'">'; 
	} else {
	echo '<link rel="shortcut icon" href="'. get_template_directory_uri().'/images/favicon.ico">'; 
	}
}

/********************************************************************
   Load Theme Plugins
********************************************************************/
function wpt2_load_plugins() {
	$files = wpt2_files(WPT2_PATH.'plugins');
	if (count($files)) {
		foreach ($files as $file) {
			if (file_exists(WPT2_PATH.'plugins/'.$file)) {
				include_once(WPT2_PATH.'plugins/'.$file);
			}
// child theme support
			if (file_exists(STYLESHEETPATH.'/plugins/'.$file)) {
				include_once(STYLESHEETPATH.'/plugins/'.$file);
			}
		}
	}
}

/**
 * Get a list of php files within a given path as well as files in corresponding child themes
 * 
 * @param sting $path Path to the directory to search
 * @return array Files within the path directory
 * 
**/
function wpt2_files($path) {
    $files = apply_filters('wpt2_files_'.$path, false);
    if ($files) {
        return $files;
    }
    $files = wp_cache_get('wpt2_files_'.$path, 'wpt2');
    if ($files) {
        return $files;
    }
    $files = array();
    $paths = array($path);
    if (STYLESHEETPATH.'/' != WPT2_PATH) {
        // load child theme files
        $paths[] = STYLESHEETPATH.'/'.str_replace(WPT2_PATH, '', $path);
    }
    foreach ($paths as $path) {
        if (is_dir($path) && $handle = opendir($path)) {
            while (false !== ($file = readdir($handle))) {
                $path = trailingslashit($path);
                if (is_file($path.$file) && strtolower(substr($file, -4, 4)) == ".php") {
                    $files[] = $file;
                }
            }
            closedir($handle);
        }
    }
    $files = array_unique($files);
    wp_cache_set('wpt2_files_'.$path, $files, 'wpt2', 3600);
    return $files;
}
wpt2_load_plugins();

/********************************************************************
   Custom Comments Function
********************************************************************/
if ( ! function_exists( 'wptube2_comment' ) ) :

 function delete_comment_link($id) {
  if (current_user_can('edit_post')) {
    echo '<a href="'.admin_url("comment.php?action=cdc&c=$id").'">Delete</a> ';
    echo ' <a href="'.admin_url("comment.php?action=cdc&dt=spam&c=$id").'">Spam</a>';
  }
}
function wptube2_comment( $comment, $args, $depth ) {
	$GLOBALS['comment'] = $comment;
	switch ( $comment->comment_type ) :
		case 'pingback' :
		case 'trackback' :
	?>

<li class="pingback">
  <?php _e( 'Pingback:', 'wpt' ); ?>
  <?php comment_author_link(); ?>
  <?php edit_comment_link( __( 'Edit', 'wpt' ), '<span class="edit-link">', '</span>' ); ?>
  <?php
			break;
		default :
	?>
<li <?php comment_class(); ?> id="li-comment-<?php comment_ID(); ?>">
  <div id="comment-<?php comment_ID(); ?>" class="comment-body">
      <?php $avatar_size = 58;
						if ( '0' != $comment->comment_parent )
							$avatar_size = 48;
						echo get_avatar( $comment, $avatar_size );
							?>
    <h3><?php printf(__('%s ', 'wpt'), sprintf('%s', get_comment_author_link())); ?></h3>
    <span class="datetime"> <?php
                    /* translators: 1: date, 2: time */
                    printf(__('%1$s', 'wpt'), human_time_diff(get_comment_time('U'), current_time('timestamp')) . ' ago', 'wpt');
                    ?> </span>
                    <div class="clear"></div>
    <?php if ( $comment->comment_approved == '0' ) : ?>
    <em class="comment-awaiting-moderation">
    <?php _e( 'Your comment is awaiting moderation.', 'wpt' ); ?>
    </em>
    <?php endif; ?>
    <div class="comment_content">
    <?php comment_text(); ?>
    </div>
        <div class="reply">
    <?php edit_comment_link( __( 'Edit', 'wpt' ), '<span class="edit-link">', '</span>' ); ?>
    <?php delete_comment_link(get_comment_ID()); ?>
      <?php comment_reply_link( array_merge( $args, array( 'reply_text' => __( 'Reply', 'wpt' ), 'depth' => $depth, 'max_depth' => $args['max_depth'] ) ) ); ?>
    </div>
  </div>
  <!-- #comment-## -->
  <?php
		break;
	endswitch;
}
endif; // ends check for wptube2_comment()

// Protect from spamers
add_action('check_comment_flood', 'check_referrer');
function check_referrer() {
    if (!isset($_SERVER['HTTP_REFERER']) || $_SERVER['HTTP_REFERER'] == “”) {
        wp_die( __('Please enable referrers in your browser, or, if you\'re a spammer, bugger off!') );
    }
}

/********************************************************************
   Tinymce oEmbed Button
********************************************************************/
function wpt2_oembed_button() {
   // Don't bother doing this stuff if the current user lacks permissions
   if ( ! current_user_can('edit_posts') && ! current_user_can('edit_pages') )
     return;
 
   // Add only in Rich Editor mode
   if ( get_user_option('rich_editing') == 'true') {
     add_filter("mce_external_plugins", "add_wpt2_oembed_tinymce_plugin");
     add_filter('mce_buttons', 'register_wpt2oembed_button');
   }
}
 
function register_wpt2oembed_button($buttons) {
   array_push($buttons, "|", "wpt2oembed");
   return $buttons;
}
 
// Load the TinyMCE plugin : editor_plugin.js (wp2.5)
function add_wpt2_oembed_tinymce_plugin($plugin_array) {
   $plugin_array['wpt2oembed'] = get_bloginfo('template_url').'/js/tinymce_oembed.js';
   return $plugin_array;
}
 
function wpt2_refresh_mce($ver) {
  $ver += 3;
  return $ver;
}

// init process for button control
add_filter( 'tiny_mce_version', 'wpt2_refresh_mce');
add_action('init', 'wpt2_oembed_button');
