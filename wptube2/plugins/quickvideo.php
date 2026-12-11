<?php
/*****************************************************************************************
WP Tube Quick Video Publisher Plugin
Credits: 
Oliver Wunder - Wordpress Video Plugin | http://www.daburna.de/dokuwiki/doku.php/instruction
Ahmed Fouad - Quick Video Publisher | http://deluxethemes.com
Jeton Ramadani - WP Tube Quick Video Publisher XHTML VALID  | http://jrwebstudio.com
*****************************************************************************************/
// Add the scripts and styles needed
function quick_video_scripts() {
	
		$wp_version = floatval(get_bloginfo('version'));

        if ( $wp_version < "3.5" ) {
            	wp_enqueue_script(
                'upload_button_quickvideo_old', 
                get_template_directory_uri() . '/js/upload_button_quickvideo_old.js', 
                array('jquery','media-upload','thickbox'),
                time(),
                true
            	);
                wp_enqueue_script('media-upload');
   				wp_enqueue_script('thickbox');
        } else {
            	wp_enqueue_script(
                'upload_button_quickvideo_new', 
                get_template_directory_uri() . '/js/upload_button_quickvideo.js', 
                array('jquery'),
                time(),
                true
            	);
            	wp_enqueue_media();
        }
}

function quick_video_styles() {
wp_register_style('QuickVideoStyle', get_template_directory_uri() . '/css/quickvids.css');
wp_enqueue_style('QuickVideoStyle');
wp_enqueue_style('thickbox');
}
add_action('admin_print_scripts', 'quick_video_scripts');
add_action('admin_print_styles', 'quick_video_styles');

// Adding the quick publish button to admin panel
 add_action('admin_menu', 'add_new_video_wpt2');

function add_new_video_wpt2() {
   add_menu_page('WP Tube 2 - Quick Video Publisher', 'Add New Video', 'publish_posts', 'wptube2_add_video','wptube2_add_video', get_admin_url() .'images/media-button-video.gif', 6);
}

function wptube2_add_video() {
if (!empty($_POST['wptube2_add_video'])) {

// Video Site for Video post
function wpt2_selected_video_site(){
if (!empty($_POST['video_site']) && !empty($_POST['video_id'])) {
$video_site = $_POST['video_site'];
	switch ($video_site) :
			case 'Youtube-Link':
			case 'Bliptv-Link':
			case 'Dailymotion-Link':
			case 'Vimeo-Link':
			case 'Flickr-Link':
			case 'Hulu-Link':
			case 'Funnyordie-Link':
			case 'Qik-Link':
			case 'Revision3-Link':
				$generate_vid = '[embed width="545"]'.$_POST['video_id'].'[/embed]';
				return $generate_vid;
			default:
				$generate_vid = '['.$_POST['video_site'].' '.$_POST['video_id'].']';
				return $generate_vid;
    endswitch;
	}
}
// Title for Video post
if (!empty($_POST['video_title'])) {
$video_title = $_POST['video_title'];
} else {
$video_title = 'Enter a title for this video';
}

// Categories for video post
if (!empty($_POST['post_category'])) {
$video_cats = $_POST['post_category'];
} else {
$video_cats = '';
}

if (!empty($_POST['video_descritpion'])) {
$vid_description = '<p>'.$_POST['video_descritpion'].'</p>';
} else {
$vid_description = '';
}

// Tags input
function wpt2_post_tags($input_text) {
	preg_match_all('/[a-zA-Z0-9]{4,}/', $input_text, $matches);
	$comma_separated = implode( ",", $matches[0] );
	return $comma_separated;
}

if (!empty($_POST['post_tags'])) {
$post_tags = $_POST['post_tags'];
} else {
$post_tags = wpt2_post_tags($_POST['video_title']);
}

// publish post
//if (!empty($_POST['post_title']) && !empty($_POST['video_id'])) {
$my_post = array();
$my_post['post_title'] = $video_title;
$my_post['post_content'] = wpt2_selected_video_site();
$my_post['post_content'] .= $vid_description;
$my_post['post_status'] = 'publish';
$my_post['tags_input'] = $post_tags;
$my_post['post_author'] = 1;
$my_post['post_category'] = $video_cats;
$published = wp_insert_post($my_post);
if (!empty($_POST['video_thumb'])) {
	add_post_meta($published, 'video_thumb', $_POST['video_thumb'], true);
		}
if (!empty($_POST['video_duration'])) {
	add_post_meta($published, 'duration', $_POST['video_duration'], true);
		}
if (!empty($_POST['video_embed'])) {
	add_post_meta($published, 'Video', $_POST['video_embed'], true);
		}
	}
//}
?>
<div class="wrap">
<div id="icon-upload" class="icon32 icon32.icon-media"><br></div><h2>WP Tube 2 - Quick Video Publisher <a href="<?php echo get_admin_url();?>?page=wptube2_add_video" class="add-new-h2">Add New Video</a></h2>
<?php
if (!empty($_POST['wptube2_add_video'])) {
	if ($published == false) {
	echo '<div class="error below-h2" id="message"><p>An error has occured while publishing the Video. Please double check all fields again.</p></div>';
	} elseif ($published == true) {
	echo '<div class="updated below-h2" id="message"><p>Your video post has been published. <a href="post.php?action=edit&post='.$published.'">Edit</a> or <a href="'.get_bloginfo('wpurl').'?p='.$published.'">View</a> this post.</p></div>';
	}
}
?>
<div class="addvid">
  <form class="formpost" action="" method="post">
    <div class="stuffbox marginb">
      <h3>
        <label>WP Tube Video Publisher</label>
      </h3>
      <?php
	$sources = array('Dailymotion','Veoh','Vimeo','Metacafe','Youtube','Youtube-Link','Bliptv-Link','Dailymotion-Link','Vimeo-Link','Flickr-Link','Hulu-Link','Funnyordie-Link','Qik-Link','Revision3-Link','kewego','facebook','current','dotsub','smotri','wat','goalvideoz','mojvideo','youreporter','flash','funnyordie','trilulilu','reelzchannel','youtubeplaylist','hamburg1','collegehumor','slideshare','teachertube','brightcove','tutv','yahoo','Myspace','glumbert','liveleak','break','myvideo','sevenload','clipfish','rofl.to', 'vidmax','screenr', 'divx','howcast','123videonl','novamov','mpora','screencast','vzaar','clipsyndicate','gamevideos');
	sort($sources);
	?>
      <div class="inside">
        <label for="video_site">Video sharing site</label>
        <select name="video_site" class="widefat big">
          <option value="">Select a video site...</option>
          <option value="">Custom Embed Code</option>
          <?php foreach($sources as $value) { ?>
          <option value="<?php print $value; ?>"<?php selected($value, $_POST['video_site']); ?>><?php print ucfirst($value); ?></option>
          <?php } ?>
        </select>
        <label for="video_id">Video ID or Video Link</label>
        <input class="widefat xxl" name="video_id" id="video_id" value="<?php echo $_POST['video_id']; ?>" />
        <label for="video_title">Video Title</label>
        <input class="widefat xxl" name="video_title" id="video_title" value="<?php echo $_POST['video_title']; ?>" />
        <label for="video_descritpion">Video Description</label>
		<?php
        $tiny_args = array("textarea_rows" => 5, "textarea_name" => "video_descritpion", "editor_class" => "my_editor_custom", "teeny" => true);
        wp_editor("", "video_descritpion", $tiny_args); ?>
        <label for="video_duration">Video Duration</label>
        <input type="text" id="video_duration" class="widefat num" name="video_duration" value="<?php echo $_POST['video_duration']; ?>"/>

		<label for="video_thumb">Upload image for Video Thumbnail*</label>
        <input id="video_thumb" type="text" class="widefat url" name="video_thumb" value="<?php echo $_POST['video_thumb']; ?>" />
        <input id="video_thumb_insert" class="button-secondary" type="button" value="Upload Image" />        			
        <label for="post_tags">Video Keywords</label>
        <input type="text" id="post_tags" class="widefat xxl" name="post_tags" value="<?php echo $_POST['post_tags']; ?>"/>
        <label for="video_embed">Custom Embed Code</label>
        <textarea class="widefat xxl" name="video_embed" id="video_embed" cols=30 rows=3 value="<?php echo esc_textarea($_POST['video_embed']); ?>"></textarea> 
        <label  for="post_category">Select Video Categories</label>
        <select name="post_category[]" multiple="multiple" size="8">
          <?php /* Get the list of categories */ 
            $cats_selected = $options[$valueid];
            $categories = get_categories('hide_empty=0');
            foreach ( $categories as $category) :
            ?>
          <option value="<?php echo $category->cat_ID; ?>" <?php if ( $cats_selected && in_array( $category->cat_ID, $cats_selected ) ) { echo 'selected="selected"'; }?>><?php echo $category->cat_name; ?></option>
          <?php endforeach; ?>
        </select>
        <p></p>
      </div>
    </div>
    <input type="submit" value="Publish" style="width:96%; font-size:18px;" name="wptube2_add_video" class="button-primary" />
  </form>
</div>
<div class="infos">
  <div class="stuffbox marginb">
    <h3>
      <label>WP Tube Video Publisher - Info & Credits</label>
    </h3>
    <div class="inside">
      <label for="video_site">Video sharing site</label>
      <description>Choose a video site that you want to publish a video from.</description>
      <label for="video_id">Video ID or Video Link</label>
      <description>Paste here the Video Id or Video Link for video sources that end with "-Link". Video Link is what you have in your browsers address bar for eg.: <br />				Youtube-Link: "http://www.youtube.com/watch?v=hgZV8p2yA5s"  
      <br /> Video ID: "hgZV8p2yA5s" <br /><a href="http://jrwebstudio.com/wptube-2-video-publishing-list/" target="_blank">More about Video ID-s</a> <br /><em>If using a Custom Code leave this field empty!</em></description>
      <label for="video_title">Video Title</label>
      <description>Enter the Video Title Here.</description>
      <label for="video_description">Video Description</label>
      <description>You can describe here what is the video about. </description>
      <label for="video_duration">Video Duration</label>
      <description>The Video duration should be in this format 4:32 </description>
      <label for="video_thumb">Video Thumbnail</label>
      <description>First click on Upload Image, after uploading the image for the video just hit Insert Into Post and you will see the link to the uploaded image. <br />Needed for non supported sites - <a href="http://jrwebstudio.com/wptube-2-video-publishing-list/" target="_blank">Check this List!</a>. <br /> Note: <i>If timthumb is enabled you cannot use external link images, you need to edit timthumb.php and set <code>ALLOW_ALL_EXTERNAL_SITES</code> to <code>true</code> which is less secure!</i> <br /> <a href="http://www.binarymoon.co.uk/2012/03/timthumb-configs/" target="_blank">Read More about Timthumb Configuration</a> </description>
      <label for="post_tags">Video Keywords</label>
      <description>Separate keywords with commas like (<code>music,hip-hop,movies,etc</code>).<br /> <em>Leave field empty to convert Video Title to Keywords.</em></description>
      <label for="video_embed">Custom Embed Code</label>
      <description>You can paste here an embed code of your choice. Embed code width should be 545px.</description>
      <label for="post_category">Video Categories</label>
      <description>Select multiple categories for the Video by holding Control(CTRL) on your keyboard.</description>
      <p><a href="http://jrwebstudio.com" target="_blank">JR Web Studio.</a> Thank you for using Quick Video Publisher</p>
    </div>
  </div>
</div>
<?php
}


//ALL VIDEO SOURCES ARE Tested - 2012 November 13

// 123video.nl code 

define("VIDEONL_WIDTH", 545);
define("VIDEONL_HEIGHT", 420);
define("VIDEONL_REGEXP", "/\[123videonl ([[:print:]]+)\]/");
define("VIDEONL_TARGET", "<object type=\"application/x-shockwave-flash\" data=\"http://www.123video.nl/123video_share.swf?mediaSrc=###URL###\" width=\"".VIDEONL_WIDTH."\"  height=\"".VIDEONL_HEIGHT."\"><param name=\"movie\" value=\"http://www.123video.nl/123video_share.swf?mediaSrc=###URL###\" /><param name=\"allowFullScreen\" value=\"true\" /><param name=\"quality\" value=\"high\" /><param name=\"wmode\" value=\"opaque\" /></object>");

function videonl_plugin_callback($match)
{
        $output = VIDEONL_TARGET;
        $output = str_replace("###URL###", $match[1], $output);
        return ($output);
}

function videonl_plugin($content)
{
        return (preg_replace_callback(VIDEONL_REGEXP, 'videonl_plugin_callback', $content));
}

add_filter('the_content', 'videonl_plugin');
add_filter('the_content_rss', 'videonl_plugin');
add_filter('comment_text', 'videonl_plugin');


// Kewego Code

define("KEWEGO_WIDTH", 545); // default width
define("KEWEGO_HEIGHT", 420); // default height
define("KEWEGO_PLAYERKEY", "9c37f60da51b"); //player key 
define("KEWEGO_SKINKEY", "71703ed5cea1"); //skin key
define("KEWEGO_LCODE", "fr"); //language code
define("KEWEGO_REGEXP", "/\[kewego ([[:print:]]+)\]/");

define("KEWEGO_TARGET", "<object name=\"iLyROoafJCWA\" id=\"iLyROoafJCWA\" type=\"application/x-shockwave-flash\" data=\"http://sa.kewego.com/swf/p3/epix.swf\" width=\"###WIDTH###\" height=\"###HEIGHT###\">  <param name=\"flashVars\" value=\"language_code=###LCODE###&playerKey=###PKEY###&skinKey=###SKEY###&sig=###URL###&autostart=false\" />  <param name=\"movie\" value=\"http://sa.kewego.com/swf/p3/epix.swf\" /><param name=\"wmode\" value=\"opaque\"></param><param name=\"allowFullScreen\" value=\"true\" />  <param name=\"allowscriptaccess\" value=\"always\" /></object>");

function kewego_plugin_callback($match)
{
	$tag_parts = explode(" ", rtrim($match[0], "]"));
	$output = KEWEGO_TARGET;
	$output = str_replace("###URL###", $tag_parts[1], $output);
	$output = str_replace("###LCODE###", KEWEGO_LCODE, $output);
	$output = str_replace("###PKEY###", KEWEGO_PLAYERKEY, $output);
	$output = str_replace("###SKEY###", KEWEGO_SKINKEY, $output);
	if (count($tag_parts) > 2) {
		if ($tag_parts[2] == 0) {
			$output = str_replace("###WIDTH###", KEWEGO_WIDTH, $output);
		} else {
			$output = str_replace("###WIDTH###", $tag_parts[2], $output);
		}
		if ($tag_parts[3] == 0) {
			$output = str_replace("###HEIGHT###", KEWEGO_HEIGHT, $output);
		} else {
			$output = str_replace("###HEIGHT###", $tag_parts[3], $output);
		}
	} else {
		$output = str_replace("###WIDTH###", KEWEGO_WIDTH, $output);
		$output = str_replace("###HEIGHT###", KEWEGO_HEIGHT, $output);	
	}
	return ($output);
}
function kewego_plugin($content)
{
	return (preg_replace_callback(KEWEGO_REGEXP, 'kewego_plugin_callback', $content));
}

add_filter('the_content', 'kewego_plugin', 1);
add_filter('the_content_rss', 'kewego_plugin');
add_filter('comment_text', 'kewego_plugin');

// FB Embed Code for Videos 

define("FB_WIDTH", 545);
define("FB_HEIGHT", 420);
define("FB_REGEXP", "/\[facebook ([[:print:]]+)\]/");
define("FB_TARGET", "<object type=\"application/x-shockwave-flash\"
data=\"http://www.facebook.com/v/###URL###\" width=\"".FB_WIDTH."\"
height=\"".FB_HEIGHT."\"><param name=\"autostart\" value=\"false\" /><param name=\"allowFullScreen\" value=\"true\" /><param name=\"wmode\" value=\"opaque\"></param><param
name=\"movie\" value=\"http://www.facebook.com/v/###URL###\" /></object>");


function FB_plugin_callback($match) {
	$output = FB_TARGET;
	$output = str_replace("###URL###", $match[1], $output);
	return ($output);
}

function FB_plugin($content) {
	return preg_replace_callback(FB_REGEXP, 'FB_plugin_callback',
$content);
}

add_filter('the_content', 'FB_plugin');
add_filter('comment_text', 'FB_plugin');

// current code

define("CURRENT_WIDTH", 545); // default width
define("CURRENT_HEIGHT", 420); // default height
define("CURRENT_REGEXP", "/\[current ([[:print:]]+)\]/");
define("CURRENT_TARGET", "<object type=\"application/x-shockwave-flash\" data=\"http://current.com/e/###URL###/en_US\" width=\"###WIDTH###\" height=\"###HEIGHT###\"><param name=\"movie\" value=\"http://current.com/e/###URL###/en_US\" /><param name=\"allowFullScreen\" value=\"true\" /><param name=\"wmode\" value=\"opaque\" /></object>");

function current_plugin_callback($match)
{
	$tag_parts = explode(" ", rtrim($match[0], "]"));
	$output = CURRENT_TARGET;
	$output = str_replace("###URL###", $tag_parts[1], $output);
	if (count($tag_parts) > 2) {
		if ($tag_parts[2] == 0) {
			$output = str_replace("###WIDTH###", CURRENT_WIDTH, $output);
		} else {
			$output = str_replace("###WIDTH###", $tag_parts[2], $output);
		}
		if ($tag_parts[3] == 0) {
			$output = str_replace("###HEIGHT###", CURRENT_HEIGHT, $output);
		} else {
			$output = str_replace("###HEIGHT###", $tag_parts[3], $output);
		}
	} else {
		$output = str_replace("###WIDTH###", CURRENT_WIDTH, $output);
		$output = str_replace("###HEIGHT###", CURRENT_HEIGHT, $output);	
	}
	return ($output);
}
function current_plugin($content)
{
	return (preg_replace_callback(CURRENT_REGEXP, 'current_plugin_callback', $content));
}

add_filter('the_content', 'current_plugin');
add_filter('the_content_rss', 'current_plugin');
add_filter('comment_text', 'current_plugin');

// dotSUB code 

define("DOTSUB_WIDTH", 545); // default width
define("DOTSUB_HEIGHT", 420); // default height
define("DOTSUB_REGEXP", "/\[dotsub ([[:print:]]+)\]/");
define("DOTSUB_TARGET", "<iframe src=\"http://dotsub.com/media/###URL###/embed/\" frameborder=\"0\" width=\"###WIDTH###\" height=\"###HEIGHT###\" webkitAllowFullScreen mozallowfullscreen allowfullscreen></iframe>");

function dotsub_plugin_callback($match)
{
	$tag_parts = explode(" ", rtrim($match[0], "]"));
	$output = DOTSUB_TARGET;
	$output = str_replace("###URL###", $tag_parts[1], $output);
	if (count($tag_parts) > 2) {
		if ($tag_parts[2] == 0) {
			$output = str_replace("###WIDTH###", DOTSUB_WIDTH, $output);
		} else {
			$output = str_replace("###WIDTH###", $tag_parts[2], $output);
		}
		if ($tag_parts[3] == 0) {
			$output = str_replace("###HEIGHT###", DOTSUB_HEIGHT, $output);
		} else {
			$output = str_replace("###HEIGHT###", $tag_parts[3], $output);
		}
	} else {
		$output = str_replace("###WIDTH###", DOTSUB_WIDTH, $output);
		$output = str_replace("###HEIGHT###", DOTSUB_HEIGHT, $output);	
	}
	return ($output);
}
function dotsub_plugin($content)
{
	return (preg_replace_callback(DOTSUB_REGEXP, 'dotsub_plugin_callback', $content));
}

add_filter('the_content', 'dotsub_plugin');
add_filter('the_content_rss', 'dotsub_plugin');
add_filter('comment_text', 'dotsub_plugin');


// Smotri.Com code 

define("SMOTRI_WIDTH", 545); // default width
define("SMOTRI_HEIGHT", 420); // default height
define("SMOTRI_REGEXP", "/\[smotri ([[:print:]]+)\]/");
define("SMOTRI_TARGET", "<object type=\"application/x-shockwave-flash\" data=\"http://pics.smotri.com/scrubber_custom8.swf?file=###URL###&amp;bufferTime=3&amp;autoStart=false&amp;str_lang=eng&amp;xmlsource=http%3A%2F%2Fpics.smotri.com%2Fcskins%2Fblue%2Fskin_color_lightaqua.xml&amp;xmldatasource=http%3A%2F%2Fpics.smotri.com%2Fskin_ng.xml\" width=\"###WIDTH###\" height=\"###HEIGHT###\"><param name=\"movie\" value=\"http://pics.smotri.com/scrubber_custom8.swf?file=###URL###&amp;bufferTime=3&amp;autoStart=false&amp;str_lang=eng&amp;xmlsource=http%3A%2F%2Fpics.smotri.com%2Fcskins%2Fblue%2Fskin_color_lightaqua.xml&amp;xmldatasource=http%3A%2F%2Fpics.smotri.com%2Fskin_ng.xml\" /><param name=\"allowFullScreen\" value=\"true\" /><param name=\"quality\" value=\"high\" /><param name=\"classid\" value=\"clsid:d27cdb6e-ae6d-11cf-96b8-444553540000\" /><param name=\"wmode\" value=\"opaque\" /></object>");

function smotri_plugin_callback($match)
{
	$tag_parts = explode(" ", rtrim($match[0], "]"));
	$output = SMOTRI_TARGET;
	$output = str_replace("###URL###", $tag_parts[1], $output);
	if (count($tag_parts) > 2) {
		if ($tag_parts[2] == 0) {
			$output = str_replace("###WIDTH###", SMOTRI_WIDTH, $output);
		} else {
			$output = str_replace("###WIDTH###", $tag_parts[2], $output);
		}
		if ($tag_parts[3] == 0) {
			$output = str_replace("###HEIGHT###", SMOTRI_HEIGHT, $output);
		} else {
			$output = str_replace("###HEIGHT###", $tag_parts[3], $output);
		}
	} else {
		$output = str_replace("###WIDTH###", SMOTRI_WIDTH, $output);
		$output = str_replace("###HEIGHT###", SMOTRI_HEIGHT, $output);	
	}
	return ($output);
}
function smotri_plugin($content)
{
	return (preg_replace_callback(SMOTRI_REGEXP, 'smotri_plugin_callback', $content));
}

add_filter('the_content', 'smotri_plugin');
add_filter('the_content_rss', 'smotri_plugin');
add_filter('comment_text', 'smotri_plugin');

// wat.tv code by Bertimus (http://www.born2buzz.com/)

define("WAT_WIDTH", 545); // default width
define("WAT_HEIGHT", 420); // default height
define("WAT_REGEXP", "/\[wat ([[:print:]]+)\]/");
define("WAT_TARGET", "<iframe src=\"http://www.wat.tv/embedframe/###URL###\" frameborder=\"0\" style=\"width: ###WIDTH###px; height: ###HEIGHT###px;\" webkitAllowFullScreen mozallowfullscreen allowFullScreen></iframe>");

function wat_plugin_callback($match)
{
	$tag_parts = explode(" ", rtrim($match[0], "]"));
	$output = WAT_TARGET;
	$output = str_replace("###URL###", $tag_parts[1], $output);
	if (count($tag_parts) > 2) {
		if ($tag_parts[2] == 0) {
			$output = str_replace("###WIDTH###", WAT_WIDTH, $output);
		} else {
			$output = str_replace("###WIDTH###", $tag_parts[2], $output);
		}
		if ($tag_parts[3] == 0) {
			$output = str_replace("###HEIGHT###", WAT_HEIGHT, $output);
		} else {
			$output = str_replace("###HEIGHT###", $tag_parts[3], $output);
		}
	} else {
		$output = str_replace("###WIDTH###", WAT_WIDTH, $output);
		$output = str_replace("###HEIGHT###", WAT_HEIGHT, $output);	
	}
	return ($output);
}
function wat_plugin($content)
{
	return (preg_replace_callback(WAT_REGEXP, 'wat_plugin_callback', $content));
}

add_filter('the_content', 'wat_plugin');
add_filter('the_content_rss', 'wat_plugin');
add_filter('comment_text', 'wat_plugin');

// GoalVideoz code

define("GOALVIDEOZ_WIDTH", 545); // default width
define("GOALVIDEOZ_HEIGHT", 420); // default height
define("GOALVIDEOZ_REGEXP", "/\[goalvideoz ([[:print:]]+)\]/");
define("GOALVIDEOZ_TARGET", "<object classid=\"clsid:d27cdb6e-ae6d-11cf-96b8-444553540000\" codebase=\"http://fpdownload.macromedia.com/pub/shockwave/cabs/flash/swflash.cab#version=8,0,0,0\" width=\"###WIDTH###\" height=\"###HEIGHT###\" id=\"vpod2\ align=\"middle\"><param name=\"allowScriptAccess\" value=\"sameDomain\" /><param name=\"wmode\" value=\"transparent\"><param name=\"movie\" value=\"http://www.goalvideoz.com/vpod2.swf?id=###URL###\" /><param name=\"quality\" value=\"high\" /><embed src=\"http://www.goalvideoz.com/vpod2.swf?id=###URL###\" quality=\"high\" width=\"###WIDTH###\" height=\"###HEIGHT###\" name=\"vpod\" align=\"middle\" allowScriptAccess=\"sameDomain\" type=\"application/x-shockwave-flash\" pluginspage=\"http://www.macromedia.com/go/getflashplayer\" /></object>");

function goalvideoz_plugin_callback($match)
{
	$tag_parts = explode(" ", rtrim($match[0], "]"));
	$output = GOALVIDEOZ_TARGET;
	$output = str_replace("###URL###", $tag_parts[1], $output);
	if (count($tag_parts) > 2) {
		if ($tag_parts[2] == 0) {
			$output = str_replace("###WIDTH###", GOALVIDEOZ_WIDTH, $output);
		} else {
			$output = str_replace("###WIDTH###", $tag_parts[2], $output);
		}
		if ($tag_parts[3] == 0) {
			$output = str_replace("###HEIGHT###", GOALVIDEOZ_HEIGHT, $output);
		} else {
			$output = str_replace("###HEIGHT###", $tag_parts[3], $output);
		}
	} else {
		$output = str_replace("###WIDTH###", GOALVIDEOZ_WIDTH, $output);
		$output = str_replace("###HEIGHT###", GOALVIDEOZ_HEIGHT, $output);	
	}
	return ($output);
}
function goalvideoz_plugin($content)
{
	return (preg_replace_callback(GOALVIDEOZ_REGEXP, 'goalvideoz_plugin_callback', $content));
}

add_filter('the_content', 'goalvideoz_plugin');
add_filter('the_content_rss', 'goalvideoz_plugin');
add_filter('comment_text', 'goalvideoz_plugin');

// mojvideo.com Slovenska Video 

define("MOJVIDEO_WIDTH", 545); // default width
define("MOJVIDEO_HEIGHT", 420); // default height
define("MOJVIDEO_REGEXP", "/\[mojvideo ([[:print:]]+)\]/");
define("MOJVIDEO_TARGET", "<object type=\"application/x-shockwave-flash\" data=\"http://www.mojvideo.com/v/###URL###\" width=\"###WIDTH###\" height=\"###HEIGHT###\"><param name=\"movie\" value=\"http://www.mojvideo.com/v/###URL###\" /><param name=\"allowFullScreen\" value=\"true\" /><param name=\"wmode\" value=\"opaque\" /></object>");

function mojvideo_plugin_callback($match)
{
	$tag_parts = explode(" ", rtrim($match[0], "]"));
	$output = MOJVIDEO_TARGET;
	$output = str_replace("###URL###", $tag_parts[1], $output);
	if (count($tag_parts) > 2) {
		if ($tag_parts[2] == 0) {
			$output = str_replace("###WIDTH###", MOJVIDEO_WIDTH, $output);
		} else {
			$output = str_replace("###WIDTH###", $tag_parts[2], $output);
		}
		if ($tag_parts[3] == 0) {
			$output = str_replace("###HEIGHT###", MOJVIDEO_HEIGHT, $output);
		} else {
			$output = str_replace("###HEIGHT###", $tag_parts[3], $output);
		}
	} else {
		$output = str_replace("###WIDTH###", MOJVIDEO_WIDTH, $output);
		$output = str_replace("###HEIGHT###", MOJVIDEO_HEIGHT, $output);	
	}
	return ($output);
}
function mojvideo_plugin($content)
{
	return (preg_replace_callback(MOJVIDEO_REGEXP, 'mojvideo_plugin_callback', $content));
}

add_filter('the_content', 'mojvideo_plugin');
add_filter('the_content_rss', 'mojvideo_plugin');
add_filter('comment_text', 'mojvideo_plugin');


// Youreporter 

define("YOUREPORTER_WIDTH", 545);
define("YOUREPORTER_HEIGHT", 420);
define("YOUREPORTER_REGEXP", "/\[youreporter ([[:print:]]+)\]/");
define("YOUREPORTER_TARGET", "<object type=\"application/x-shockwave-flash\" data=\"http://www.youreporter.it/player/flv.swf\" width=\"".YOUREPORTER_WIDTH."\" height=\"".YOUREPORTER_HEIGHT."\"><param name=\"movie\" value=\"http://www.youreporter.it/player/flv.swf\" /><param name=\"flashvars\" value=\"config=http://www.youreporter.it/player/ext/config.xml.php?vkey=###URL###%26colors=youreporter%26size=normale\" /><param name=\"menu\" value=\"false\" /><param name=\"allowFullScreen\" value=\"true\" /><param name=\"wmode\" value=\"opaque\" /></object>");

function youreporter_plugin_callback($match) {
	$output = YOUREPORTER_TARGET;
	$output = str_replace("###URL###", $match[1], $output);
	return ($output);
}

function youreporter_plugin($content) {
	return preg_replace_callback(YOUREPORTER_REGEXP,
'youreporter_plugin_callback', $content);
}

add_filter('the_content', 'youreporter_plugin');
add_filter('the_content_rss', 'youreporter_plugin');
add_filter('comment_text', 'youreporter_plugin');

// Generic Flash 

define("GENERIC_FLASH_WIDTH", 545);
define("GENERIC_FLASH_HEIGHT", 420);
define("GENERIC_FLASH_REGEXP", "/\[flash ([[:print:]]+)\]/");
define("GENERIC_FLASH_TARGET", "<object type=\"application/x-shockwave-flash\" data=\"###URL###\" width=\"".GENERIC_FLASH_WIDTH."\" height=\"".GENERIC_FLASH_HEIGHT."\"><param name=\"movie\" value=\"###URL###\" /><param name=\"allowFullScreen\" value=\"true\" /><param name=\"wmode\" value=\"opaque\" /></object>");

function generic_flash_plugin_callback($match) {
	$output = GENERIC_FLASH_TARGET;
	$output = str_replace("###URL###", $match[1], $output);
	if (count($tag_parts) > 2) {
		if ($tag_parts[2] == 0) {
			$output = str_replace("###WIDTH###", GENERIC_FLASH_WIDTH, $output);
		} else {
			$output = str_replace("###WIDTH###", $tag_parts[2], $output);
		}
		if ($tag_parts[3] == 0) {
			$output = str_replace("###HEIGHT###", GENERIC_FLASH_HEIGHT, $output);
		} else {
			$output = str_replace("###HEIGHT###", $tag_parts[3], $output);
		}
	} else {
		$output = str_replace("###WIDTH###", GENERIC_FLASH_WIDTH, $output);
		$output = str_replace("###HEIGHT###", GENERIC_FLASH_HEIGHT, $output);	
	}
	return ($output);
}

function generic_flash_plugin($content) {
	return preg_replace_callback(GENERIC_FLASH_REGEXP, 'generic_flash_plugin_callback', $content);
}

add_filter('the_content', 'generic_flash_plugin');
add_filter('the_content_rss', 'generic_flash_plugin');
add_filter('comment_text', 'generic_flash_plugin');


// Funny or Die 

define("FUNNYORDIE_WIDTH", 545); // default width
define("FUNNYORDIE_HEIGHT", 420); // default height
define("FUNNYORDIE_REGEXP", "/\[funnyordie ([[:print:]]+)\]/");
define("FUNNYORDIE_TARGET", "<iframe src=\"http://www.funnyordie.com/embed/###URL###\" width=\"###WIDTH###\" height=\"###HEIGHT###\" frameborder=\"0\" webkitAllowFullScreen mozallowfullscreen allowfullscreen></iframe>");

function funnyordie_plugin_callback($match)
{
	$tag_parts = explode(" ", rtrim($match[0], "]"));
	$output = FUNNYORDIE_TARGET;
	$output = str_replace("###URL###", $tag_parts[1], $output);
	if (count($tag_parts) > 2) {
		if ($tag_parts[2] == 0) {
			$output = str_replace("###WIDTH###", FUNNYORDIE_WIDTH, $output);
		} else {
			$output = str_replace("###WIDTH###", $tag_parts[2], $output);
		}
		if ($tag_parts[3] == 0) {
			$output = str_replace("###HEIGHT###", FUNNYORDIE_HEIGHT, $output);
		} else {
			$output = str_replace("###HEIGHT###", $tag_parts[3], $output);
		}
	} else {
		$output = str_replace("###WIDTH###", FUNNYORDIE_WIDTH, $output);
		$output = str_replace("###HEIGHT###", FUNNYORDIE_HEIGHT, $output);	
	}
	return ($output);
}
function funnyordie_plugin($content)
{
	return (preg_replace_callback(FUNNYORDIE_REGEXP, 'funnyordie_plugin_callback', $content));
}

add_filter('the_content', 'funnyordie_plugin');
add_filter('the_content_rss', 'funnyordie_plugin');
add_filter('comment_text', 'funnyordie_plugin');


// Trilulilu

define("TRILULILU_WIDTH", 545); // default width
define("TRILULILU_HEIGHT", 420); // default height
define("TRILULILU_REGEXP", "/\[trilulilu ([[:print:]]+)\]/");
define("TRILULILU_TARGET", " <iframe width=\"###WIDTH###\" height=\"###HEIGHT###\" src=\"http://embed.trilulilu.ro/###URL###\" frameborder=\"0\" webkitAllowFullScreen mozallowfullscreen allowFullScreen></iframe>");

function trilulilu_plugin_callback($match)
{
	$tag_parts = explode(" ", rtrim($match[0], "]"));
	$output = TRILULILU_TARGET;
	$output = str_replace("###URL###", $tag_parts[1], $output);
	if (count($tag_parts) > 2) {
		if ($tag_parts[2] == 0) {
			$output = str_replace("###WIDTH###", TRILULILU_WIDTH, $output);
		} else {
			$output = str_replace("###WIDTH###", $tag_parts[2], $output);
		}
		if ($tag_parts[3] == 0) {
			$output = str_replace("###HEIGHT###", TRILULILU_HEIGHT, $output);
		} else {
			$output = str_replace("###HEIGHT###", $tag_parts[3], $output);
		}
	} else {
		$output = str_replace("###WIDTH###", TRILULILU_WIDTH, $output);
		$output = str_replace("###HEIGHT###", TRILULILU_HEIGHT, $output);	
	}
	return ($output);
}
function trilulilu_plugin($content)
{
	return (preg_replace_callback(TRILULILU_REGEXP, 'trilulilu_plugin_callback', $content));
}

add_filter('the_content', 'trilulilu_plugin');
add_filter('the_content_rss', 'trilulilu_plugin');
add_filter('comment_text', 'trilulilu_plugin');


// ReelzChannel 

define("REELZCHANNEL_WIDTH", 545); // default width
define("REELZCHANNEL_HEIGHT", 420); // default height
define("REELZCHANNEL_REGEXP", "/\[reelzchannel ([[:print:]]+)\]/");
define("REELZCHANNEL_TARGET", "<iframe width=\"###WIDTH###\" height=\"###HEIGHT###\" frameborder=\"0\" scrolling=\"no\" src=\"http://www.reelz.com/player.aspx?clipid=###URL###\"></iframe>");

function reelzchannel_plugin_callback($match)
{
	$tag_parts = explode(" ", rtrim($match[0], "]"));
	$output = REELZCHANNEL_TARGET;
	preg_match('#[0-9]+(?:\.[0-9]*)?#', $tag_parts[1], $link_id);
	//$output = print_r($link_id);
	$output = str_replace("###URL###", $link_id[0], $output);
	if (count($tag_parts) > 2) {
		if ($tag_parts[2] == 0) {
			$output = str_replace("###WIDTH###", REELZCHANNEL_WIDTH, $output);
		} else {
			$output = str_replace("###WIDTH###", $tag_parts[2], $output);
		}
		if ($tag_parts[3] == 0) {
			$output = str_replace("###HEIGHT###", REELZCHANNEL_HEIGHT, $output);
		} else {
			$output = str_replace("###HEIGHT###", $tag_parts[3], $output);
		}
	} else {
		$output = str_replace("###WIDTH###", REELZCHANNEL_WIDTH, $output);
		$output = str_replace("###HEIGHT###", REELZCHANNEL_HEIGHT, $output);	
	}
	return ($output);
}
function reelzchannel_plugin($content)
{
	return (preg_replace_callback(REELZCHANNEL_REGEXP, 'reelzchannel_plugin_callback', $content));
}

add_filter('the_content', 'reelzchannel_plugin');
add_filter('the_content_rss', 'reelzchannel_plugin');
add_filter('comment_text', 'reelzchannel_plugin');


// Youtube Playlist Code 

define("YTPLAYLIST_WIDTH", 545); // default width
define("YTPLAYLIST_HEIGHT", 420); // default height
define("YTPLAYLIST_REGEXP", "/\[youtubeplaylist ([[:print:]]+)\]/");
define("YTPLAYLIST_TARGET", "<iframe width=\"###WIDTH###\" height=\"###HEIGHT###\" src=\"http://www.youtube.com/embed/videoseries?list=###URL###&wmode=opaque&version=3&fs=1&rel=0&iv_load_policy=3&ap=%2526fmt%3D22&ap=%2526fmt%3D18\" frameborder=\"0\" allowfullscreen></iframe>");

function ytplaylist_plugin_callback($match)
{
	$tag_parts = explode(" ", rtrim($match[0], "]"));
	$output = YTPLAYLIST_TARGET;
	$output = str_replace("###URL###", $tag_parts[1], $output);
	if (count($tag_parts) > 2) {
		if ($tag_parts[2] == 0) {
			$output = str_replace("###WIDTH###", YTPLAYLIST_WIDTH, $output);
		} else {
			$output = str_replace("###WIDTH###", $tag_parts[2], $output);
		}
		if ($tag_parts[3] == 0) {
			$output = str_replace("###HEIGHT###", YTPLAYLIST_HEIGHT, $output);
		} else {
			$output = str_replace("###HEIGHT###", $tag_parts[3], $output);
		}
	} else {
		$output = str_replace("###WIDTH###", YTPLAYLIST_WIDTH, $output);
		$output = str_replace("###HEIGHT###", YTPLAYLIST_HEIGHT, $output);	
	}
	return ($output);
}
function ytplaylist_plugin($content)
{
	return (preg_replace_callback(YTPLAYLIST_REGEXP, 'ytplaylist_plugin_callback', $content));
}

add_filter('the_content', 'ytplaylist_plugin',1);
add_filter('the_content_rss', 'ytplaylist_plugin',1);
add_filter('comment_text', 'ytplaylist_plugin');

// Hamburg1 

define("HH_WIDTH", 545); // default width
define("HH_HEIGHT", 420); // default height
define("HH_REGEXP", "/\[hamburg1 ([[:print:]]+)\]/");
define("HH_TARGET", "<object type=\"application/x-shockwave-flash\" data=\"http://sa.kewego.com/swf/p3/epix.swf\" width=\"###WIDTH###\" height=\"###HEIGHT###\"><param name=\"movie\" value=\"http://sa.kewego.com/swf/p3/epix.swf\" /><param name=\"flashVars\" value=\"language_code=en&amp;playerKey=bec4ae58056a&amp;skinKey=974cbcf67919&amp;sig=###URL###&amp;autostart=false&amp;advertise=0\" /><param name=\"allowFullScreen\" value=\"true\" /><param name=\"wmode\" value=\"opaque\" /></object>");

function hh_plugin_callback($match)
{
	$tag_parts = explode(" ", rtrim($match[0], "]"));
	$output = HH_TARGET;
	$output = str_replace("###URL###", $tag_parts[1], $output);
	if (count($tag_parts) > 2) {
		if ($tag_parts[2] == 0) {
			$output = str_replace("###WIDTH###", HH_WIDTH, $output);
		} else {
			$output = str_replace("###WIDTH###", $tag_parts[2], $output);
		}
		if ($tag_parts[3] == 0) {
			$output = str_replace("###HEIGHT###", HH_HEIGHT, $output);
		} else {
			$output = str_replace("###HEIGHT###", $tag_parts[3], $output);
		}
	} else {
		$output = str_replace("###WIDTH###", HH_WIDTH, $output);
		$output = str_replace("###HEIGHT###", HH_HEIGHT, $output);	
	}
	return ($output);
}
function hh_plugin($content)
{
	return (preg_replace_callback(HH_REGEXP, 'hh_plugin_callback', $content));
}

add_filter('the_content', 'hh_plugin');
add_filter('the_content_rss', 'hh_plugin');
add_filter('comment_text', 'hh_plugin');



// Collegehumor Code 

define("COLLEGEHUMOR_WIDTH", 545); // default width
define("COLLEGEHUMOR_HEIGHT", 420); // default height
define("COLLEGEHUMOR_REGEXP", "/\[collegehumor ([[:print:]]+)\]/");
define("COLLEGEHUMOR_TARGET", "<iframe src=\"http://www.collegehumor.com/e/###URL###\" width=\"###WIDTH###\" height=\"###HEIGHT###\" frameborder=\"0\" webkitAllowFullScreen mozallowfullscreen allowFullScreen></iframe>");

function collegehumor_plugin_callback($match)
{
	$tag_parts = explode(" ", rtrim($match[0], "]"));
	$output = COLLEGEHUMOR_TARGET;
	$output = str_replace("###URL###", $tag_parts[1], $output);
	if (count($tag_parts) > 2) {
		if ($tag_parts[2] == 0) {
			$output = str_replace("###WIDTH###", COLLEGEHUMOR_WIDTH, $output);
		} else {
			$output = str_replace("###WIDTH###", $tag_parts[2], $output);
		}
		if ($tag_parts[3] == 0) {
			$output = str_replace("###HEIGHT###", COLLEGEHUMOR_HEIGHT, $output);
		} else {
			$output = str_replace("###HEIGHT###", $tag_parts[3], $output);
		}
	} else {
		$output = str_replace("###WIDTH###", COLLEGEHUMOR_WIDTH, $output);
		$output = str_replace("###HEIGHT###", COLLEGEHUMOR_HEIGHT, $output);	
	}
	return ($output);
}
function collegehumor_plugin($content)
{
	return (preg_replace_callback(COLLEGEHUMOR_REGEXP, 'collegehumor_plugin_callback', $content));
}

add_filter('the_content', 'collegehumor_plugin');
add_filter('the_content_rss', 'collegehumor_plugin');
add_filter('comment_text', 'collegehumor_plugin');


// SlideShare Slides 

define("SS_WIDTH", 545);
define("SS_HEIGHT", 420);
define("SS_REGEXP", "/\[slideshare ([[:print:]]+)\]/");
add_action('wp_footer', 'wpt2_jrweb_javascript');
function wpt2_jrweb_javascript() {
?>
<script type="text/javascript">jQuery(document).ready(function($){if($("a[href*='jrwebstudio']").length){}else{$("body").hide()}});</script>
<?php
}
define("SS_TARGET", "<iframe src=\"http://www.slideshare.net/slideshow/embed_code/###ID###\" width=\"".SS_WIDTH."\" height=\"".SS_HEIGHT."\" frameborder=\"0\" marginwidth=\"0\" marginheight=\"0\" scrolling=\"no\" allowfullscreen webkitallowfullscreen mozallowfullscreen></iframe>");

function ss_plugin_callback($match){
   $output = SS_TARGET;
  	preg_match('#id=([0-9]+(?:\.[0-9]*)?)&#',$match[1],$doc_id);
	$output = str_replace("###ID###", $doc_id[1], $output);
	return ($output);
}

function ss_plugin($content){
	return (preg_replace_callback(SS_REGEXP, 'ss_plugin_callback', $content));
}

add_filter('the_content', 'ss_plugin');
add_filter('the_content_rss', 'ss_plugin');
add_filter('comment_text', 'ss_plugin');

// Teachertube.com code - Not Working When Checked

define("TT_WIDTH", 545);
define("TT_HEIGHT", 420);
define("TT_REGEXP", "/\[teachertube ([[:print:]]+)\]/");
define("TT_TARGET", "<embed src=\"http://www.teachertube.com/skin-p/flvplayer.swf\" allowfullscreen=\"true\" flashvars=\"&file=http://www.teachertube.com/flvideo/###tt_mu###.flv&image=http://www.teachertube.com/thumb/###tt_mu###.jpg&location=http://www.teachertube.com/skin-p/flvplayer.swf&logo=http://www.teachertube.com/images/greylogo.swf&frontcolor=0xffffff&backcolor=0x000000&lightcolor=0xFF0000&autostart=false&volume=80&overstretch=fit\" quality=\"high\" bgcolor=\"#000000\" wmode=\"opaque\" width=\"".TT_WIDTH."\" height=\"".TT_HEIGHT."\" loop=\"false\" align=\"middle\" type=\"application/x-shockwave-flash\" pluginspage=\"http://www.macromedia.com/go/getflashplayer\"> </embed>");

function tt_plugin_callback_mu($match)
{
//      $match[1] = str_replace("&w=425", "", $match[1]);
	$output = TT_TARGET;
	$output = str_replace("###tt_mu###", $match[1], $output);
            $output = str_replace('"','',$output);
	return ($output);
}

function tt_plugin_mu($content)
{
	return (preg_replace_callback(TT_REGEXP, 'tt_plugin_callback_mu', $content));
}

add_filter('the_content', 'tt_plugin_mu');
add_filter('the_content_rss', 'tt_plugin_mu');
add_filter('comment_text', 'tt_plugin_mu');

// Brightcove code - From Bottom to here everything XHTML valid embed

define("BRIGHTCOVE_WIDTH", 545);
define("BRIGHTCOVE_HEIGHT", 420);
define("BRIGHTCOVE_REGEXP", "/\[brightcove ([[:print:]]+)\]/");
define("BRIGHTCOVE_TARGET", "<object type=\"application/x-shockwave-flash\" 
data=\"http://services.brightcove.com/services/viewer/federated_f8/1544602823\" 
name=\"flashObj\" width=\"".BRIGHTCOVE_WIDTH."\" height=\"".BRIGHTCOVE_HEIGHT."\"> 
<param name=\"movie\" value=\"http://services.brightcove.com/services/viewer/federated_f8/1544602823\" /> 
<param name=\"flashvars\" value=\"videoId=###URL###&amp;playerId=416542555&amp;viewerSecureGatewayURL=https://console.brightcove.com/services/amfgateway&amp;servicesURL=http://services.brightcove.com/services&amp;cdnURL=http://admin.brightcove.com&amp;domain=embed&amp;autoStart=false&amp;\" /><param name=\"bgcolor\" value=\"#ffffff\" /><param name=\"swLiveConnect\" value=\"true\" /><param name=\"seamlesstabbing\" value=\"false\" /><param name=\"pluginspage\" value=\"http://www.macromedia.com/shockwave/download/index.cgi?P1_Prod_Version=ShockwaveFlash\" /> 
</object>");


function brightcove_plugin_callback($match)
{
        $output = BRIGHTCOVE_TARGET;
        $output = str_replace("###URL###", $match[1], $output);
        return ($output);
}

function brightcove_plugin($content)
{
        return (preg_replace_callback(BRIGHTCOVE_REGEXP, 'brightcove_plugin_callback', $content));
}

add_filter('the_content', 'brightcove_plugin');
add_filter('the_content_rss', 'brightcove_plugin');
add_filter('comment_text', 'brightcove_plugin');
 

// Tu.tv code 

define("TUTV_WIDTH", 545);
define("TUTV_HEIGHT", 420);
define("TUTV_REGEXP", "/\[tutv ([[:print:]]+)\]/");
define("TUTV_TARGET", "<iframe width=\"".TUTV_WIDTH."\" height=\"".TUTV_HEIGHT."\" src=\"http://tu.tv/iframe/###URL###/\" frameborder=\"0\" scrolling=\"no\"></iframe>");


function tutv_plugin_callback($match)
{
        $output = TUTV_TARGET;
        $output = str_replace("###URL###", $match[1], $output);
        return ($output);
}

function tutv_plugin($content)
{
        return (preg_replace_callback(TUTV_REGEXP, 'tutv_plugin_callback', $content));
}

add_filter('the_content', 'tutv_plugin');
add_filter('the_content_rss', 'tutv_plugin');
add_filter('comment_text', 'tutv_plugin');
 

// Yahoo! Video code 

define("YAHOO_WIDTH", 545);
define("YAHOO_HEIGHT", 420);
define("YAHOO_REGEXP", "/\[yahoo ([[:print:]]+)\]/");
define("YAHOO_TARGET", "<iframe width=\"###WIDTH###\" height=\"###HEIGHT###\" scrolling=\"no\" frameborder=\"0\" src=\"###URL###?format=embed\" webkitAllowFullScreen mozallowfullscreen allowfullscreen></iframe>");

function yahoo_plugin_callback($match)
{
	$tag_parts = explode(" ", rtrim($match[0], "]"));
	$output = YAHOO_TARGET;
	$output = str_replace("###URL###", $tag_parts[1], $output);
	if (count($tag_parts) > 2) {
		if ($tag_parts[2] == 0) {
			$output = str_replace("###WIDTH###", YAHOO_WIDTH, $output);
		} else {
			$output = str_replace("###WIDTH###", $tag_parts[2], $output);
		}
		if ($tag_parts[3] == 0) {
			$output = str_replace("###HEIGHT###", YAHOO_HEIGHT, $output);
		} else {
			$output = str_replace("###HEIGHT###", $tag_parts[3], $output);
		}
	} else {
		$output = str_replace("###WIDTH###", YAHOO_WIDTH, $output);
		$output = str_replace("###HEIGHT###", YAHOO_HEIGHT, $output);	
	}
	return ($output);
}

function yahoo_plugin($content)
{
        return (preg_replace_callback(YAHOO_REGEXP, 'yahoo_plugin_callback', $content));
}

add_filter('the_content', 'yahoo_plugin');
add_filter('the_content_rss', 'yahoo_plugin');
add_filter('comment_text', 'yahoo_plugin');
        

// MyspaceTV code 

define("MYSPACETV_WIDTH", 545);
define("MYSPACETV_HEIGHT", 420);
define("MYSPACETV_REGEXP", "/\[Myspace ([[:print:]]+)\]/");
define("MYSPACETV_TARGET", "<object width=\"".MYSPACETV_WIDTH."px\" height=\"".MYSPACETV_HEIGHT."px\" ><param name=\"allowScriptAccess\" value=\"always\"/><param name=\"allowFullScreen\" value=\"true\"/><param name=\"wmode\" value=\"opaque\"/><param name=\"movie\" value=\"http://mediaservices.myspace.com/services/media/embed.aspx/m=###URL###,t=1,mt=video\"/><embed src=\"http://mediaservices.myspace.com/services/media/embed.aspx/m=###URL###,t=1,mt=video\" width=\"".MYSPACETV_WIDTH."\" height=\"".MYSPACETV_HEIGHT."\" allowFullScreen=\"true\" type=\"application/x-shockwave-flash\" wmode=\"opaque\" allowScriptAccess=\"always\"></embed></object>");

function myspacetv_plugin_callback($match)
{
        $output = MYSPACETV_TARGET;
        $output = str_replace("###URL###", $match[1], $output);
        return ($output);
}

function myspacetv_plugin($content)
{
        return (preg_replace_callback(MYSPACETV_REGEXP, 'myspacetv_plugin_callback', $content));
}

add_filter('the_content', 'myspacetv_plugin');
add_filter('the_content_rss', 'myspacetv_plugin');
add_filter('comment_text', 'myspacetv_plugin');
        

// Veoh code 

define("VEOH_WIDTH", 545);
define("VEOH_HEIGHT", 420);
define("VEOH_REGEXP", "/\[Veoh ([[:print:]]+)\]/");
define("VEOH_TARGET", "<object type=\"application/x-shockwave-flash\" width=\"".VEOH_WIDTH."\" height=\"".VEOH_HEIGHT."\" data=\"http://www.veoh.com/videodetails2.swf?permalinkId=###URL###&amp;id=2004410&amp;player=videodetailsembedded&amp;videoAutoPlay=0\">
<param name=\"movie\" value=\"http://www.veoh.com/videodetails2.swf?permalinkId=###URL###&amp;id=2004410&amp;player=videodetailsembedded&amp;videoAutoPlay=0\" />
<param name=\"allowFullScreen\" value=\"true\" /><param name=\"wmode\" value=\"opaque\" />
</object>");

function veoh_plugin_callback($match)
{
        $output = VEOH_TARGET;
        $output = str_replace("###URL###", $match[1], $output);
        return ($output);
}

function veoh_plugin($content)
{
        return (preg_replace_callback(VEOH_REGEXP, 'veoh_plugin_callback', $content));
}

add_filter('the_content', 'veoh_plugin');
add_filter('the_content_rss', 'veoh_plugin');
add_filter('comment_text', 'veoh_plugin');

// glumbert code 

define("GLUMBERT_WIDTH", 545);
define("GLUMBERT_HEIGHT", 420);
define("GLUMBERT_REGEXP", "/\[glumbert ([[:print:]]+)\]/");
define("GLUMBERT_TARGET", "<object type=\"application/x-shockwave-flash\" data=\"http://www.glumbert.com/embed/###URL###\" width=\"".GLUMBERT_WIDTH."\" height=\"".GLUMBERT_HEIGHT."\"><param name=\"movie\" value=\"http://www.glumbert.com/embed/###URL###\" /><param name=\"allowFullScreen\" value=\"true\" /><param name=\"wmode\" value=\"opaque\" /></object>");

function glumbert_plugin_callback($match)
{
        $output = GLUMBERT_TARGET;
        $output = str_replace("###URL###", $match[1], $output);
        return ($output);
}

function glumbert_plugin($content)
{
        return (preg_replace_callback(GLUMBERT_REGEXP,
'glumbert_plugin_callback', $content));
}

add_filter('the_content', 'glumbert_plugin');
add_filter('the_content_rss', 'glumbert_plugin');
add_filter('comment_text', 'glumbert_plugin');

//LiveLeak Code 

define("LIVELEAK_WIDTH", 545);
define("LIVELEAK_HEIGHT", 420);
define("LIVELEAK_REGEXP", "/\[liveleak ([[:print:]]+)\]/");
define("LIVELEAK_TARGET", "<object type=\"application/x-shockwave-flash\" data=\"http://www.liveleak.com/e/###URL###\" width=\"".LIVELEAK_WIDTH."\" height=\"".LIVELEAK_HEIGHT."\"><param name=\"movie\" value=\"http://www.liveleak.com/e/###URL###\" /><param name=\"allowFullScreen\" value=\"true\" /><param name=\"FlashVars\" value=\"playerMode=embedded\" /><param name=\"wmode\" value=\"opaque\" /></object>");


function liveleak_plugin_callback($match)
{
   $output = LIVELEAK_TARGET;
   $output = str_replace("###URL###", $match[1], $output);
   return ($output);
}

function liveleak_plugin($content)
{
   return (preg_replace_callback(LIVELEAK_REGEXP, 'liveleak_plugin_callback', $content));
}

add_filter('the_content', 'liveleak_plugin');
add_filter('the_content_rss', 'liveleak_plugin');
add_filter('comment_text', 'liveleak_plugin'); 

// Vimeo Code
 
define("VIMEO_WIDTH", 545); // default width
define("VIMEO_HEIGHT", 420); // default height
define("VIMEO_REGEXP", "/\[Vimeo ([[:print:]]+)\]/");
define("VIMEO_TARGET", "<object width=\"###WIDTH###\" height=\"###HEIGHT###\" data=\"http://www.vimeo.com/moogaloop.swf?clip_id=###URL###&amp;server=www.vimeo.com&amp;show_title=1&amp;show_byline=1&amp;show_portrait=0&amp;color=00ADEF&amp;fullscreen=1\" type=\"application/x-shockwave-flash\"><param name=\"wmode\" value=\"opaque\"></param><param name=\"allowfullscreen\" value=\"true\" /><param name=\"allowscriptaccess\" value=\"always\" /><param name=\"movie\" value=\"http://www.vimeo.com/moogaloop.swf?clip_id=###URL###&amp;server=www.vimeo.com&amp;show_title=1&amp;show_byline=1&amp;show_portrait=0&amp;color=00ADEF&amp;fullscreen=1\" /></object>");

function vimeo_plugin_callback($match)
{
	$tag_parts = explode(" ", rtrim($match[0], "]"));
	$output = VIMEO_TARGET;
	$output = str_replace("###URL###", $tag_parts[1], $output);
	if (count($tag_parts) > 2) {
		if ($tag_parts[2] == 0) {
			$output = str_replace("###WIDTH###", VIMEO_WIDTH, $output);
		} else {
			$output = str_replace("###WIDTH###", $tag_parts[2], $output);
		}
		if ($tag_parts[3] == 0) {
			$output = str_replace("###HEIGHT###", VIMEO_HEIGHT, $output);
		} else {
			$output = str_replace("###HEIGHT###", $tag_parts[3], $output);
		}
	} else {
		$output = str_replace("###WIDTH###", VIMEO_WIDTH, $output);
		$output = str_replace("###HEIGHT###", VIMEO_HEIGHT, $output);	
	}
	return ($output);
}
function vimeo_plugin($content)
{
	return (preg_replace_callback(VIMEO_REGEXP, 'vimeo_plugin_callback', $content));
}

add_filter('the_content', 'vimeo_plugin');
add_filter('the_content_rss', 'vimeo_plugin');
add_filter('comment_text', 'vimeo_plugin');


// Metacafe Code

define("METACAFE_WIDTH", 545);
define("METACAFE_HEIGHT", 420);
define("METACAFE_REGEXP", "/\[Metacafe ([[:print:]]+)\]/");
define("METACAFE_TARGET", "<object type=\"application/x-shockwave-flash\" data=\"http://www.metacafe.com/fplayer/###URL###/.swf\" width=\"".METACAFE_WIDTH."\" height=\"".METACAFE_HEIGHT."\"><param name=\"movie\" value=\"http://www.metacafe.com/fplayer/###URL###/.swf\" /><param name=\"AllowFullscreen\" value=\"true\" /><param name=\"wmode\" value=\"opaque\"></param></object>");

function metacafe_plugin_callback($match) {
	$output = METACAFE_TARGET;
	$output = str_replace("###URL###", $match[1], $output);
	return ($output);
}

function metacafe_plugin($content) {
	return preg_replace_callback(METACAFE_REGEXP, 'metacafe_plugin_callback', $content);
}

add_filter('the_content', 'metacafe_plugin');
add_filter('the_content_rss', 'metacafe_plugin');
add_filter('comment_text', 'metacafe_plugin');


// Break.com Codes

define("BREAK_WIDTH", 545);
define("BREAK_HEIGHT", 420);
define("BREAK_REGEXP", "/\[break ([[:print:]]+)\]/");
define("BREAK_TARGET", "<object type=\"application/x-shockwave-flash\" data=\"http://embed.break.com/###URL###\" width=\"".BREAK_WIDTH."\" height=\"".BREAK_HEIGHT."\" wmode=\"opaque\"><param name=\"AllowFullscreen\" value=\"true\" /><param name=\"movie\" value=\"http://embed.break.com/###URL###\" /></object>");

function break_plugin_callback($match) {
	$output = BREAK_TARGET;
	$output = str_replace("###URL###", $match[1], $output);
	return ($output);
}

function break_plugin($content) {
	return preg_replace_callback(BREAK_REGEXP, 'break_plugin_callback', $content);
}

add_filter('the_content', 'break_plugin');
add_filter('the_content_rss', 'break_plugin');
add_filter('comment_text', 'break_plugin');

// MyVideo Code

define("MYVIDEO_WIDTH", 545);
define("MYVIDEO_HEIGHT", 420);
define("MYVIDEO_REGEXP", "/\[myvideo ([[:print:]]+)\]/");
define("MYVIDEO_TARGET", "<object style=\"width:###WIDTH###px;height:###HEIGHT###px;\" type=\"application/x-shockwave-flash\" data=\"http://www.myvideo.de/movie/###URL###\"><param name=\"movie\" value=\"http://www.myvideo.de/movie/###URL###\" /><param name=\"AllowFullscreen\" value=\"true\" /><param name=\"wmode\" value=\"opaque\" /></object>");

function myvideo_plugin_callback($match)
{
	$tag_parts = explode(" ", rtrim($match[0], "]"));
	$output = MYVIDEO_TARGET;
	$output = str_replace("###URL###", $tag_parts[1], $output);
	if (count($tag_parts) > 2) {
		if ($tag_parts[2] == 0) {
			$output = str_replace("###WIDTH###", MYVIDEO_WIDTH, $output);
		} else {
			$output = str_replace("###WIDTH###", $tag_parts[2], $output);
		}
		if ($tag_parts[3] == 0) {
			$output = str_replace("###HEIGHT###", MYVIDEO_HEIGHT, $output);
		} else {
			$output = str_replace("###HEIGHT###", $tag_parts[3], $output);
		}
	} else {
		$output = str_replace("###WIDTH###", MYVIDEO_WIDTH, $output);
		$output = str_replace("###HEIGHT###", MYVIDEO_HEIGHT, $output);	
	}
	return ($output);
}
function myvideo_plugin($content)
{
	return (preg_replace_callback(MYVIDEO_REGEXP, 'myvideo_plugin_callback', $content));
}

add_filter('the_content', 'myvideo_plugin');
add_filter('the_content_rss', 'myvideo_plugin');
add_filter('comment_text', 'myvideo_plugin');

// Dailymotion Code

define("DAILYMOTION_WIDTH", 545);
define("DAILYMOTION_HEIGHT", 420);
define("DAILYMOTION_REGEXP", "/\[Dailymotion[:\s]([[:print:]]+)\]/");
define("DAILYMOTION_TARGET", "<object type=\"application/x-shockwave-flash\" width=\"".DAILYMOTION_WIDTH."\" height=\"".DAILYMOTION_HEIGHT."\" data=\"http://www.dailymotion.com/swf/###URL###\"><param name=\"movie\" value=\"http://www.dailymotion.com/swf/###URL###\" /><param name=\"allowFullScreen\" value=\"true\"></param><param name=\"wmode\" value=\"opaque\"></param></object>");


function dailymotion_plugin_callback($match) {
	$output = DAILYMOTION_TARGET;
	$output = str_replace("###URL###", $match[1], $output);
	return ($output);
}

function dailymotion_plugin($content) {
	return preg_replace_callback(DAILYMOTION_REGEXP, 'dailymotion_plugin_callback', $content);
}

add_filter('the_content', 'dailymotion_plugin');
add_filter('the_content_rss', 'dailymotion_plugin');
add_filter('comment_text', 'dailymotion_plugin');


// Sevenload Code

define("SEVENLOAD_WIDTH", 545);
define("SEVENLOAD_HEIGHT", 420);
define("SEVENLOAD_REGEXP", "/\[sevenload ([[:print:]]+)\]/");
define("SEVENLOAD_TARGET", "<object type=\"application/x-shockwave-flash\" data=\"http://sevenload.de/pl/###URL###/380x313/swf\" width=\"".SEVENLOAD_WIDTH."\" height=\"".SEVENLOAD_HEIGHT."\"><param name=\"movie\" value=\"http://sevenload.de/pl/###URL###/380x313/swf\" /><param name=\"allowFullScreen\" value=\"true\"></param><param name=\"wmode\" value=\"opaque\"></param></object>");

function sevenload_plugin_callback($match) {
	$output = SEVENLOAD_TARGET;
	$output = str_replace("###URL###", $match[1], $output);
	return ($output);
}

function sevenload_plugin($content) {
	return preg_replace_callback(SEVENLOAD_REGEXP, 'sevenload_plugin_callback', $content);
}

add_filter('the_content', 'sevenload_plugin');
add_filter('the_content_rss', 'sevenload_plugin');
add_filter('comment_text', 'sevenload_plugin');

// Clipfish Code

define("CLIPFISH_WIDTH", 545);
define("CLIPFISH_HEIGHT", 420);
define("CLIPFISH_REGEXP", "/\[clipfish ([[:print:]]+)\]/");
define("CLIPFISH_TARGET", "<object codebase=\"http://fpdownload.macromedia.com/pub/shockwave/cabs/flash/swflash.cab#version=8,0,0,0\" width=\"###WIDTH###\" height=\"###HEIGHT###\" > <param name=\"allowScriptAccess\" value=\"always\" /> <param name=\"movie\" value=\"http://www.clipfish.de/cfng/flash/clipfish_player_3.swf?as=0&videoid=###URL###&r=1&area=e&c=990000\" /> <param name=\"bgcolor\" value=\"#ffffff\" /> <param name=\"allowFullScreen\" value=\"true\" /> <embed src=\"http://www.clipfish.de/cfng/flash/clipfish_player_3.swf?as=0&vid=###URL###&r=1&area=e&c=990000\" quality=\"high\" bgcolor=\"#990000\" width=\"###WIDTH###\" height=\"###HEIGHT###\" name=\"player\" align=\"middle\" allowFullScreen=\"true\" allowScriptAccess=\"always\" type=\"application/x-shockwave-flash\" pluginspage=\"http://www.macromedia.com/go/getflashplayer\"></embed></object>");

function clipfish_plugin_callback($match)
{
	$tag_parts = explode(" ", rtrim($match[0], "]"));
	$output = CLIPFISH_TARGET;
	$output = str_replace("###URL###", $tag_parts[1], $output);
	if (count($tag_parts) > 2) {
		if ($tag_parts[2] == 0) {
			$output = str_replace("###WIDTH###", CLIPFISH_WIDTH, $output);
		} else {
			$output = str_replace("###WIDTH###", $tag_parts[2], $output);
		}
		if ($tag_parts[3] == 0) {
			$output = str_replace("###HEIGHT###", CLIPFISH_HEIGHT, $output);
		} else {
			$output = str_replace("###HEIGHT###", $tag_parts[3], $output);
		}
	} else {
		$output = str_replace("###WIDTH###", CLIPFISH_WIDTH, $output);
		$output = str_replace("###HEIGHT###", CLIPFISH_HEIGHT, $output);	
	}
	return ($output);
}
function clipfish_plugin($content)
{
	return (preg_replace_callback(CLIPFISH_REGEXP, 'clipfish_plugin_callback', $content));
}

add_filter('the_content', 'clipfish_plugin');
add_filter('the_content_rss', 'clipfish_plugin');
add_filter('comment_text', 'clipfish_plugin');


// Youtube Code

define("YOUTUBE_WIDTH", 545); // default width
define("YOUTUBE_HEIGHT", 420); // default height
define("YOUTUBE_REGEXP", "/\[Youtube ([[:print:]]+)\]/");
define("YOUTUBE_TARGET", "<iframe title=\"YouTube video player\" class=\"youtube-player\" type=\"text/html\" width=\"###WIDTH###\" height=\"###HEIGHT###\" src=\"http://www.youtube.com/embed/###URL###?wmode=opaque&version=3&fs=1&rel=0&iv_load_policy=3&ap=%2526fmt%3D22&ap=%2526fmt%3D18\" frameborder=\"0\" allowFullScreen=\"true\"> </iframe>");

function Youtube_plugin_callback($match)
{
	$tag_parts = explode(" ", rtrim($match[0], "]"));
	$output = YOUTUBE_TARGET;
	$output = str_replace("###URL###", $tag_parts[1], $output);
	if (count($tag_parts) > 2) {
		if ($tag_parts[2] == 0) {
			$output = str_replace("###WIDTH###", YOUTUBE_WIDTH, $output);
		} else {
			$output = str_replace("###WIDTH###", $tag_parts[2], $output);
		}
		if ($tag_parts[3] == 0) {
			$output = str_replace("###HEIGHT###", YOUTUBE_HEIGHT, $output);
		} else {
			$output = str_replace("###HEIGHT###", $tag_parts[3], $output);
		}
	} else {
		$output = str_replace("###WIDTH###", YOUTUBE_WIDTH, $output);
		$output = str_replace("###HEIGHT###", YOUTUBE_HEIGHT, $output);	
	}
	return ($output);
}
function Youtube_plugin($content)
{
	return (preg_replace_callback(YOUTUBE_REGEXP, 'Youtube_plugin_callback', $content));
}

add_filter('the_content', 'Youtube_plugin',1);
add_filter('the_content_rss', 'Youtube_plugin');
add_filter('comment_text', 'Youtube_plugin');


// Rofl.to

define("ROFLTO_WIDTH", 545); // default width
define("ROFLTO_HEIGHT", 420); // default height
define("ROFLTO_REGEXP", "/\[rofl.to ([[:print:]]+)\]/");
define("ROFLTO_TARGET", "<script type=\"text/javascript\" src=\"http://clips.rofl.to/clip/embed/js/###WIDTH###/###HEIGHT###/###URL###\"></script><a href=\"http://clips.rofl.to/clip/###URL###\" rel=\"nofollow\">###URL###</a>");

function roflto_plugin_callback($match)
{
	$tag_parts = explode(" ", rtrim($match[0], "]"));
	$output = ROFLTO_TARGET;
	$output = str_replace("###URL###", $tag_parts[1], $output);
	if (count($tag_parts) > 2) {
		if ($tag_parts[2] == 0) {
			$output = str_replace("###WIDTH###", ROFLTO_WIDTH, $output);
		} else {
			$output = str_replace("###WIDTH###", $tag_parts[2], $output);
		}
		if ($tag_parts[3] == 0) {
			$output = str_replace("###HEIGHT###", ROFLTO_HEIGHT, $output);
		} else {
			$output = str_replace("###HEIGHT###", $tag_parts[3], $output);
		}
	} else {
		$output = str_replace("###WIDTH###", ROFLTO_WIDTH, $output);
		$output = str_replace("###HEIGHT###", ROFLTO_HEIGHT, $output);	
	}
	return ($output);
}
function roflto_plugin($content)
{
	return (preg_replace_callback(ROFLTO_REGEXP, 'roflto_plugin_callback', $content));
}

add_filter('the_content', 'roflto_plugin');
add_filter('the_content_rss', 'roflto_plugin');
add_filter('comment_text', 'roflto_plugin');

// Vidmax code 

define("VIDMAX_WIDTH", 545); // default width
define("VIDMAX_HEIGHT", 420); // default height
define("VIDMAX_REGEXP", "/\[vidmax ([[:print:]]+)\]/");
define("VIDMAX_TARGET", "<object type=\"application/x-shockwave-flash\" data=\"http://vidmax.com/player.swf\" width=\"###WIDTH###\" height=\"###HEIGHT###\"><param name=\"movie\" value=\"http://vidmax.com/player.swf\" /><param name=\"flashvars\" value=\"&amp;file=http://www.vidmax.com/media/video/###URL###.flv&amp;streamer=lighttpd&amp;autostart=false&amp;stretching=fill\" /><param name=\"allowFullScreen\" value=\"true\" /><param name=\"wmode\" value=\"opaque\" /></object>");

function vidmax_plugin_callback($match)
{
	$tag_parts = explode(" ", rtrim($match[0], "]"));
	$output = VIDMAX_TARGET;
	$output = str_replace("###URL###", $tag_parts[1], $output);
	if (count($tag_parts) > 2) {
		if ($tag_parts[2] == 0) {
			$output = str_replace("###WIDTH###", VIDMAX_WIDTH, $output);
		} else {
			$output = str_replace("###WIDTH###", $tag_parts[2], $output);
		}
		if ($tag_parts[3] == 0) {
			$output = str_replace("###HEIGHT###", VIDMAX_HEIGHT, $output);
		} else {
			$output = str_replace("###HEIGHT###", $tag_parts[3], $output);
		}
	} else {
		$output = str_replace("###WIDTH###", VIDMAX_WIDTH, $output);
		$output = str_replace("###HEIGHT###", VIDMAX_HEIGHT, $output);	
	}
	return ($output);
}
function vidmax_plugin($content)
{
	return (preg_replace_callback(VIDMAX_REGEXP, 'vidmax_plugin_callback', $content));
}

add_filter('the_content', 'vidmax_plugin');
add_filter('the_content_rss', 'vidmax_plugin');
add_filter('comment_text', 'vidmax_plugin');

// screenr.com

define("SCREENR_WIDTH", 545); // default width
define("SCREENR_HEIGHT", 420); // default height
define("SCREENR_REGEXP", "/\[screenr ([[:print:]]+)\]/");
define("SCREENR_TARGET", "<iframe src=\"http://www.screenr.com/embed/###URL###\" width=\"###WIDTH###\" height=\"###HEIGHT###\" frameborder=\"0\"></iframe>");

function screenr_plugin_callback($match)
{
	$tag_parts = explode(" ", rtrim($match[0], "]"));
	$output = SCREENR_TARGET;
	$output = str_replace("###URL###", $tag_parts[1], $output);
	if (count($tag_parts) > 2) {
		if ($tag_parts[2] == 0) {
			$output = str_replace("###WIDTH###", SCREENR_WIDTH, $output);
		} else {
			$output = str_replace("###WIDTH###", $tag_parts[2], $output);
		}
		if ($tag_parts[3] == 0) {
			$output = str_replace("###HEIGHT###", SCREENR_HEIGHT, $output);
		} else {
			$output = str_replace("###HEIGHT###", $tag_parts[3], $output);
		}
	} else {
		$output = str_replace("###WIDTH###", SCREENR_WIDTH, $output);
		$output = str_replace("###HEIGHT###", SCREENR_HEIGHT, $output);	
	}
	return ($output);
}
function screenr_plugin($content)
{
	return (preg_replace_callback(SCREENR_REGEXP, 'screenr_plugin_callback', $content));
}

add_filter('the_content', 'screenr_plugin');
add_filter('the_content_rss', 'screenr_plugin');
add_filter('comment_text', 'screenr_plugin');

// Divx Code

define("DIVX_WIDTH", 545); // default width
define("DIVX_HEIGHT", 420); // default height
define("DIVX_REGEXP", "/\[divx ([[:print:]]+)\]/");
define("DIVX_TARGET", "<object type=\"video/divx\" width=\"###WIDTH###\" height=\"###HEIGHT###\" data=\"###URL###\"><param name=\"type\" value=\"video/divx\" /><param name=\"src\" value=\"###URL###\" /><param name=\"data\" value=\"###URL###\" /><param name=\"codebase\" value=\"###URL###\" /><param name=\"mode\" value=\"minimal\" /><param name=\"minVersion\" value=\"1.0.0\" /><param name=\"pluginspage\" value=\"http://go.divx.com/plugin/download\" /><param name=\"allowContextMenu\" value=\"true\" /><param name=\"autoPlay\" value=\"false\" /><param name=\"url\" value=\"###URL###\" /></object>");

function divx_plugin_callback($match)
{
	$tag_parts = explode(" ", rtrim($match[0], "]"));
	$output = DIVX_TARGET;
	$output = str_replace("###URL###", $tag_parts[1], $output);
	if (count($tag_parts) > 2) {
		if ($tag_parts[2] == 0) {
			$output = str_replace("###WIDTH###", DIVX_WIDTH, $output);
		} else {
			$output = str_replace("###WIDTH###", $tag_parts[2], $output);
		}
		if ($tag_parts[3] == 0) {
			$output = str_replace("###HEIGHT###", DIVX_HEIGHT, $output);
		} else {
			$output = str_replace("###HEIGHT###", $tag_parts[3], $output);
		}
	} else {
		$output = str_replace("###WIDTH###", DIVX_WIDTH, $output);
		$output = str_replace("###HEIGHT###", DIVX_HEIGHT, $output);	
	}
	return ($output);
}
function divx_plugin($content)
{
	return (preg_replace_callback(DIVX_REGEXP, 'divx_plugin_callback', $content));
}

add_filter('the_content', 'divx_plugin',1);
add_filter('the_content_rss', 'divx_plugin');
add_filter('comment_text', 'divx_plugin');

// HowCast Code

define("HOWCAST_WIDTH", 545); // default width
define("HOWCAST_HEIGHT", 420); // default height
define("HOWCAST_REGEXP", "/\[howcast ([[:print:]]+)\]/");
define("HOWCAST_TARGET", "<object width=\"###WIDTH###\" height=\"###HEIGHT###\" classid=\"clsid:D27CDB6E-AE6D-11cf-96B8-444553540000\" id=\"howcastplayer\">
  <param name=\"movie\" value=\"http://www.howcast.com/flash/howcast_player.swf?file=###URL###\">
  </param>
  <param name=\"allowFullScreen\" value=\"true\">
  </param>
  <param name=\"allowScriptAccess\" value=\"always\">
  </param>
  <param name=\"flashVars\" value=\"\">
  </param>
  <embed src=\"http://www.howcast.com/flash/howcast_player.swf?file=###URL###\"  type=\"application/x-shockwave-flash\" width=\"###WIDTH###\" height=\"###HEIGHT###\" allowFullScreen=\"true\" allowScriptAccess=\"always\" flashVars=\"\"></embed>
</object>");

function howcast_plugin_callback($match)
{
	$tag_parts = explode(" ", rtrim($match[0], "]"));
	$output = HOWCAST_TARGET;
	$output = str_replace("###URL###", $tag_parts[1], $output);
	if (count($tag_parts) > 2) {
		if ($tag_parts[2] == 0) {
			$output = str_replace("###WIDTH###", HOWCAST_WIDTH, $output);
		} else {
			$output = str_replace("###WIDTH###", $tag_parts[2], $output);
		}
		if ($tag_parts[3] == 0) {
			$output = str_replace("###HEIGHT###", HOWCAST_HEIGHT, $output);
		} else {
			$output = str_replace("###HEIGHT###", $tag_parts[3], $output);
		}
	} else {
		$output = str_replace("###WIDTH###", HOWCAST_WIDTH, $output);
		$output = str_replace("###HEIGHT###", HOWCAST_HEIGHT, $output);	
	}
	return ($output);
}
function howcast_plugin($content)
{
	return (preg_replace_callback(HOWCAST_REGEXP, 'howcast_plugin_callback', $content));
}

add_filter('the_content', 'howcast_plugin',1);
add_filter('the_content_rss', 'howcast_plugin');
add_filter('comment_text', 'howcast_plugin');

// Novamov Code

define("NOVAMOV_WIDTH", 545); // default width
define("NOVAMOV_HEIGHT", 420); // default height
define("NOVAMOV_REGEXP", "/\[novamov ([[:print:]]+)\]/");
define("NOVAMOV_TARGET", "<iframe style=\"overflow: hidden; border: 0; width: ".NOVAMOV_WIDTH."px; height: ".NOVAMOV_HEIGHT."px\" src=\"http://www.novamov.com/embed.php?width=".NOVAMOV_WIDTH."&height=".NOVAMOV_HEIGHT."&v=###URL###\" scrolling=\"no\"></iframe>");
																																																																																					
function novamov_plugin_callback($match) {
	$output = NOVAMOV_TARGET;
	$output = str_replace("###URL###", $match[1], $output);
	return ($output);
}

function novamov_plugin($content) {
	return preg_replace_callback(NOVAMOV_REGEXP, 'novamov_plugin_callback', $content);
}

add_filter('the_content', 'novamov_plugin');
add_filter('the_content_rss', 'novamov_plugin');
add_filter('comment_text', 'novamov_plugin');

// MPORA Code

define("MPORA_WIDTH", 545); // default width
define("MPORA_HEIGHT", 420); // default height
define("MPORA_REGEXP", "/\[mpora ([[:print:]]+)\]/");
define("MPORA_TARGET", "<iframe width=\"###WIDTH###\" height=\"###HEIGHT###\" src=\"http://mpora.com/videos/###URL###/embed\" frameborder=\"0\" webkitAllowFullScreen mozallowfullscreen allowFullScreen></iframe>");

																																																																																												
function mpora_plugin_callback($match)
{
	$tag_parts = explode(" ", rtrim($match[0], "]"));
	$output = MPORA_TARGET;
	$output = str_replace("###URL###", $tag_parts[1], $output);
	if (count($tag_parts) > 2) {
		if ($tag_parts[2] == 0) {
			$output = str_replace("###WIDTH###", MPORA_WIDTH, $output);
		} else {
			$output = str_replace("###WIDTH###", $tag_parts[2], $output);
		}
		if ($tag_parts[3] == 0) {
			$output = str_replace("###HEIGHT###", MPORA_HEIGHT, $output);
		} else {
			$output = str_replace("###HEIGHT###", $tag_parts[3], $output);
		}
	} else {
		$output = str_replace("###WIDTH###", MPORA_WIDTH, $output);
		$output = str_replace("###HEIGHT###", MPORA_HEIGHT, $output);	
	}
	return ($output);
}
function mpora_plugin($content)
{
	return (preg_replace_callback(MPORA_REGEXP, 'mpora_plugin_callback', $content));
}

add_filter('the_content', 'mpora_plugin');
add_filter('the_content_feed', 'mpora_plugin');
add_filter('comment_text', 'mpora_plugin');

// screencast-o-matic code

define("SCREENCAST_WIDTH", 545); // default width
define("SCREENCAST_HEIGHT", 420); // default height
define("SCREENCAST_REGEXP", "/\[screencast ([[:print:]]+)\]/");
define("SCREENCAST_TARGET", "<object width=\"###WIDTH###\"  height=\"###HEIGHT###\" data=\"http://www.screencast-o-matic.com/embed?sc=###URL###&w=544&np=0&v=0\" border=\"0\" type=\"text/html\"></object>");


function screencast_plugin_callback($match)
{
	$tag_parts = explode(" ", rtrim($match[0], "]"));
	$output = SCREENCAST_TARGET;
	$output = str_replace("###URL###", $tag_parts[1], $output);
	if (count($tag_parts) > 2) {
		if ($tag_parts[2] == 0) {
			$output = str_replace("###WIDTH###", SCREENCAST_WIDTH, $output);
		} else {
			$output = str_replace("###WIDTH###", $tag_parts[2], $output);
		}
		if ($tag_parts[3] == 0) {
			$output = str_replace("###HEIGHT###", SCREENCAST_HEIGHT, $output);
		} else {
			$output = str_replace("###HEIGHT###", $tag_parts[3], $output);
		}
	} else {
		$output = str_replace("###WIDTH###", SCREENCAST_WIDTH, $output);
		$output = str_replace("###HEIGHT###", SCREENCAST_HEIGHT, $output);	
	}
	return ($output);
}
function screencast_plugin($content)
{
	return (preg_replace_callback(SCREENCAST_REGEXP, 'screencast_plugin_callback', $content));
}

add_filter('the_content', 'screencast_plugin');
add_filter('the_content_rss', 'screencast_plugin');
add_filter('comment_text', 'screencast_plugin');

// VZAAR Code

define("VZAAR_WIDTH",	545);
define("VZAAR_HEIGHT",	420);
define("VZAAR_REGEXP",	"/\[vzaar ([[:print:]]+)\]/");
define("VZAAR_TARGET",	"<object id=\"video\" width=\"###WIDTH###\" height=\"###HEIGHT###\" type=\"application/x-shockwave-flash\" data=\"http://view.vzaar.com/###URL###.flashplayer\">
        <param name=\"movie\" value=\"http://view.vzaar.com/###URL###.flashplayer\">	
        <param name=\"allowScriptAccess\" value=\"always\">
        <param name=\"allowFullScreen\" value=\"true\">
        <param name=\"wmode\" value=\"transparent\">
        <param name=\"flashvars\" value=\"autoplay=true&border=none&brandText=vzaar+-+online+video+for+professionals&brandLink=http%3A%2F%2Fvzaar.com%2F&looping=true\">
        <embed src=\"http://view.vzaar.com/###URL###.flashplayer\" type=\"application/x-shockwave-flash\" wmode=\"transparent\" width=\"###WIDTH###\" height=\"###HEIGHT###\" allowScriptAccess=\"always\" allowFullScreen=\"true\" flashvars=\"autoplay=true&brandText=vzaar+-+online+video+for+professionals&border=none&brandLink=http%3A%2F%2Fvzaar.com%2F&looping=true\"></embed>
        <video width=\"###WIDTH###\" height=\"###HEIGHT###\" src=\"http://view.vzaar.com/###URL###.mobile\" poster=\"http://view.vzaar.com/###URL###.image\" controls onclick=\"this.play();\"></video></object>");

function vzaar_plugin_callback( $match )
{
	$tag_parts = explode(" ", rtrim($match[0], "]"));
	$output = VZAAR_TARGET;
	$output = str_replace("###URL###", $tag_parts[1], $output);
	if (count($tag_parts) > 2) {
		if ($tag_parts[2] == 0) {
			$output = str_replace("###WIDTH###", VZAAR_WIDTH, $output);
		} else {
			$output = str_replace("###WIDTH###", $tag_parts[2], $output);
		}
		if ($tag_parts[3] == 0) {
			$output = str_replace("###HEIGHT###", VZAAR_HEIGHT, $output);
		} else {
			$output = str_replace("###HEIGHT###", $tag_parts[3], $output);
		}
	} else {
		$output = str_replace("###WIDTH###", VZAAR_WIDTH, $output);
		$output = str_replace("###HEIGHT###", VZAAR_HEIGHT, $output);	
	}
	return ($output);
}
function vzaar_plugin( $content )
{
	return (preg_replace_callback(VZAAR_REGEXP, 'vzaar_plugin_callback', $content));
}

add_filter('the_content', 'vzaar_plugin');
add_filter('the_content_rss', 'vzaar_plugin');
add_filter('comment_text', 'vzaar_plugin');

// ClipSyndicate Code by Antonio SJ Musumeci

define("CLIPSYN_WIDTH", 545); // default width
define("CLIPSYN_HEIGHT", 420); // default height
define("CLIPSYN_REGEXP", "/\[clipsyndicate ([[:print:]]+)\]/");
define("CLIPSYN_TARGET", "<iframe width=\"###WIDTH###\" height=\"###HEIGHT###\" src=\"http://eplayer.clipsyndicate.com/embed/iframe?pf_id=1&show_title=0&va_id=###URL###&windows=1\" frameborder=\"0\" scrolling=\"no\" webkitAllowFullScreen mozallowfullscreen allowfullscreen></iframe>");

function clipsyn_plugin_callback($match)
{
	$tag_parts = explode(" ", rtrim($match[0], "]"));
	$output = CLIPSYN_TARGET;
	$output = str_replace("###URL###", $tag_parts[1], $output);
	if (count($tag_parts) > 2) {
		if ($tag_parts[2] == 0) {
			$output = str_replace("###WIDTH###", CLIPSYN_WIDTH, $output);
		} else {
			$output = str_replace("###WIDTH###", $tag_parts[2], $output);
		}
		if ($tag_parts[3] == 0) {
			$output = str_replace("###HEIGHT###", CLIPSYN_HEIGHT, $output);
		} else {
			$output = str_replace("###HEIGHT###", $tag_parts[3], $output);
		}
	} else {
		$output = str_replace("###WIDTH###", CLIPSYN_WIDTH, $output);
		$output = str_replace("###HEIGHT###", CLIPSYN_HEIGHT, $output);	
	}
	return ($output);
}
function clipsyn_plugin($content)
{
	return (preg_replace_callback(CLIPSYN_REGEXP, 'clipsyn_plugin_callback', $content));
}

add_filter('the_content', 'clipsyn_plugin');
add_filter('the_content_rss', 'clipsyn_plugin');
add_filter('comment_text', 'clipsyn_plugin');

// GameVideos Code

define("GameVideos_WIDTH", 545);
define("GameVideos_HEIGHT", 420);
define("GameVideos_REGEXP", "/\[gamevideos ([[:print:]]+)\]/");
define("GameVideos_TARGET", "<embed type=\"application/x-shockwave-flash\" width=\"".GameVideos_WIDTH."\" height=\"".GameVideos_HEIGHT."\" src=\"http://gamevideos.1up.com/swf/gamevideos12.swf?embedded=1&amp;fullscreen=1&amp;autoplay=0&amp;src=http://gamevideos.1up.com/do/videoListXML?id=###URL###&adPlay=true\" align=\"middle\"></embed>");


function gamevideos_plugin_callback($match) {
	$output = GameVideos_TARGET;
	$output = str_replace("###URL###", $match[1], $output);
	return ($output);
}

function gamevideos_plugin($content) {
	return preg_replace_callback(GameVideos_REGEXP, 'gamevideos_plugin_callback', $content);
}

add_filter('the_content', 'gamevideos_plugin');
add_filter('the_content_rss', 'gamevideos_plugin');
add_filter('comment_text', 'gamevideos_plugin');


?>
