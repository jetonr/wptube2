<?php
/********************************************************************
   Theme Thumbnails Functions 
********************************************************************/

//Find remote images for video sites
function print_video_thumb_wpvideo($post,&$thumb_url) {
	$content = $post->post_content;
	$post_thumbnail_id = get_post_thumbnail_id( $post_id );
	if (preg_match(video_pattern(),$content, $match) && empty($post_thumbnail_id) ) {
		// video found
		$content = $match[0];
		preg_match('/^\[(\w+)/',$content,$video_type);
		switch ($video_type[1]) :
			case 'Youtube':
				preg_match('/\[Youtube (.*?)\]/',$content,$video_id);
				$thumb_link = 'http://img.youtube.com/vi/' . $video_id[1] . '/0.jpg';
				wpt2_save_remote_thumb($thumb_link);
				return 1;
			case 'Vimeo':
				preg_match('/\[Vimeo (.*?)\]/',$content,$docid);
				$data = wpt2_get_remote_content('http://vimeo.com/api/v2/video/' . $docid[1] . '.php');
				/* Bypass Vimeo Api problem: http://www.vimeo.com/forums/topic:11826 */
				preg_match('/thumbnail_large"\;s:\d+:"(.*?)"/',$data,$t_url);
				$thumb_link = $t_url[1];
				wpt2_save_remote_thumb($thumb_link);
				return 1;
			case 'Dailymotion':
				preg_match('/\[Dailymotion (.*?)\]/',$content,$video_id);
				$data = wpt2_get_remote_content('http://www.dailymotion.com/video/'.$video_id[1]);
				preg_match('#og:image[\'|"]\s*?content=[\'|"](.*?)[\'|"]#', $data, $t_url);
				$thumb_link = $t_url[1];
				wpt2_save_remote_thumb($thumb_link);
				return 1;
			case 'Veoh':
				preg_match('/\[Veoh (.*?)\]/',$content,$docid);
				$data = wpt2_get_remote_content('http://www.veoh.com/rest/video/' . $docid[1] . '/details');
				preg_match('/fullHighResImagePath="(.*?)"/', $data, $t_url);
				$thumb_link = $t_url[1];
				wpt2_save_remote_thumb($thumb_link);
				return 1;
			case 'Metacafe':
				preg_match('/\[Metacafe (.*?)\]/',$content,$docid);
				$thumb_link = 'http://s4.mcstatic.com/thumb/' . $docid[1] . '.jpg';
				wpt2_save_remote_thumb($thumb_link);
				return 1;
			case 'wat':
				preg_match('/\[wat (.*?)\]/',$content,$docid);
				$data = wpt2_get_remote_content('http://www.wat.tv/embedframe/'.$docid[1]);
				preg_match('#http:\/\/s(.*?).jpg#', $data, $t_url);
				$thumb_link = $t_url[0];
				wpt2_save_remote_thumb($thumb_link);
				return 1;
			case 'mpora':
				preg_match('/\[mpora (.*?)\]/',$content,$docid);
				$data = wpt2_get_remote_content('http://mpora.com/videos/'.$docid[1]);
				preg_match('#[\'|"](.*?)[\'|"]\s*?property=[\'|"]og:image#', $data, $t_url);
				$thumb_link = $t_url[1];
				wpt2_save_remote_thumb($thumb_link);
				return 1;
			case 'dotsub':
				preg_match('/\[dotsub (.*?)\]/',$content,$docid);
				$data = wp_remote_head('http://dotsub.com/media/'.$docid[1].'/p');
				$thumb_link = $data['headers']['location'];			
				wpt2_save_remote_thumb($thumb_link);
				return 1;
			case 'collegehumor':
				preg_match('/\[collegehumor (.*?)\]/',$content,$docid);
				$data = wpt2_get_remote_content('http://www.collegehumor.com/video/'.$docid[1]);
				preg_match('#og:image[\'|"]\s*?content=[\'|"](.*?)[\'|"]#', $data, $t_url);
				$thumb_link = $t_url[1];
				wpt2_save_remote_thumb($thumb_link);
				return 1;
			case 'howcast':
				preg_match('/\[howcast (.*?)\]/',$content,$docid);
				$data = wpt2_get_remote_content('http://www.howcast.com/videos/'.$docid[1]);
				preg_match('#[\'|"](.*?)[\'|"]\s*?property=[\'|"]og:image#', $data, $t_url);
				$thumb_link = $t_url[1];
				wpt2_save_remote_thumb($thumb_link);
				return 1;
			case 'glumbert':
				preg_match('/\[glumbert (.*?)\]/',$content,$docid);
				$data = wpt2_get_remote_content('http://www.glumbert.com/media/'.$docid[1]);
				preg_match('#image_src[\'|"]\s*href=[\'|"](.*?)[\'|"]#', $data, $t_url);
				$thumb_link = $t_url[1];
				wpt2_save_remote_thumb($thumb_link);
				return 1;
			case 'smotri':
				preg_match('/\[smotri (.*?)\]/',$content,$docid);
				$data = wpt2_get_remote_content('http://smotri.com/video/view/?id='.$docid[1]);
				preg_match('#og:image[\'|"]\s*?content=[\'|"](.*?)[\'|"]#', $data, $t_url);
				$thumb_link = $t_url[1];
				wpt2_save_remote_thumb($thumb_link);
				return 1;
			case 'kewego':
				preg_match('/\[kewego (.*?)\]/',$content,$docid);
				$data = wpt2_get_remote_content('http://www.kewego.com/video/'.$docid[1].'.html');
				preg_match('#og:image[\'|"]\s*?content=[\'|"](.*?)[\'|"]#', $data, $t_url);
				$thumb_link = $t_url[1];
				wpt2_save_remote_thumb($thumb_link);
				return 1;
			case 'hamburg1':
				preg_match('/\[hamburg1 (.*?)\]/',$content,$docid);
				$data = wpt2_get_remote_content('http://www.hamburg1video.de/video/'.$docid[1].'.html');
				preg_match('#og:image[\'|"]\s*?content=[\'|"](.*?)[\'|"]#', $data, $t_url);
				$thumb_link = $t_url[1];
				wpt2_save_remote_thumb($thumb_link);
				return 1;
			case 'reelzchannel':
				preg_match('/\[reelzchannel (.*?)\]/',$content,$docid);
				$data = wpt2_get_remote_content($docid[1]);
				preg_match('#image_src[\'|"]\s*href=[\'|"](.*?)[\'|"]#', $data, $t_url);
				$thumb_link = $t_url[1];
				wpt2_save_remote_thumb($thumb_link);
				return 1;
			case 'Myspace':
				preg_match('/\[Myspace (.*?)\]/',$content,$url);
				$data = wpt2_get_remote_content('http://www.myspace.com/video/vid/'.$url[1]);
				preg_match('#og:image[\'|"]\s*?content=[\'|"](.*?)[\'|"]#', $data, $t_url);
				$thumb_link = $t_url[1]; 
				wpt2_save_remote_thumb($thumb_link);
				return 1;
			case 'youreporter':
				preg_match('/\[youreporter (.*?)\]/',$content,$url);
				$data = wpt2_get_remote_content('http://www.youreporter.it/player/ext/test.phtml?vkey='.$url[1]);
  				preg_match('#http://static.youreporter.it/thumb/200x142/[0-9]+(?:\.[0-9]*)?.jpg#', $data, $t_url);
				$thumb_link = $t_url[0]; 
				wpt2_save_remote_thumb($thumb_link);
				return 1;
			case 'facebook':
				preg_match('/\[facebook (.*?)\]/',$content,$url);
				$thumb_link = wpt2_get_remote_content('http://graph.facebook.com/'.$url[1].'/picture');
				wpt2_save_remote_thumb($thumb_link);
				return 1;
			case 'clipfish':
  				preg_match('/\[clipfish (.*?)\]/',$content,$url);
  				$data = wpt2_get_remote_content('http://www.clipfish.de/special/zoom-in/video/'.$url[1].'/');
  				preg_match('#og:image[\'|"]\s*?content=[\'|"](.*?)[\'|"]#', $data, $t_url);
				$thumb_link = $t_url[1]; 
				wpt2_save_remote_thumb($thumb_link);
				return 1;
			case 'youtubeplaylist':
  				preg_match('/\[youtubeplaylist (.*?)\]/',$content,$url);
  				$data = wpt2_get_remote_content('http://www.youtube.com/playlist?list='.$url[1]);
  				preg_match('#og:image[\'|"]\s*?content=[\'|"](.*?)[\'|"]#', $data, $t_url);
				$thumb_link = $t_url[1]; 
				wpt2_save_remote_thumb($thumb_link);
				return 1;
			case 'funnyordie':
  				preg_match('/\[funnyordie (.*?)\]/',$content,$url);
  				$data = wpt2_get_remote_content('http://www.funnyordie.com/videos/'.$url[1]);
  				preg_match('#og:image[\'|"]\s*?content=[\'|"](.*?)[\'|"]#', $data, $t_url);
				$thumb_link = $t_url[1]; 
				wpt2_save_remote_thumb($thumb_link);
				return 1;
			case 'yahoo':
  				preg_match('/\[yahoo (.*?)\]/',$content,$url);
  				$data = wpt2_get_remote_content($url[1]);
  				preg_match('#og:image[\'|"]\s*?content=[\'|"](.*?)[\'|"]#', $data, $t_url);
				$thumb_link = $t_url[1]; 
				wpt2_save_remote_thumb($thumb_link);
				return 1;
			case 'tutv':
  				preg_match('/\[tutv (.*?)\]/',$content,$url);
  				$data = wpt2_get_remote_content('http://tu.tv/iframe/'.$url[1]);
  				preg_match('#<img\s*?src=[\'|"](.*?)[\'|"]#', $data, $t_url);
				$thumb_link = $t_url[1]; 
				wpt2_save_remote_thumb($thumb_link);
				return 1;
			case 'goalvideoz':
  				preg_match('/\[goalvideoz (.*?)\]/',$content,$url);
  				$data = wpt2_get_remote_content('http://www.goalvideoz.com/watch/'.$url[1].'/');
  				preg_match('#src=[\'|"]((.*?)(thumbs)(.*?))[\'|"]#', $data, $t_url);
				$thumb_link = 'http://www.goalvideoz.com'.$t_url[1]; 
				wpt2_save_remote_thumb($thumb_link);
				return 1;
			case 'trilulilu':
  				preg_match('/\[trilulilu (.*?)\]/',$content,$url);
  				$data = wpt2_get_remote_content('http://www.trilulilu.ro/'.$url[1]);
  				preg_match('#og:image[\'|"]\s*?content=[\'|"](.*?)[\'|"]#', $data, $t_url);
				$thumb_link = $t_url[1]; 
				wpt2_save_remote_thumb($thumb_link);
				return 1;
			case 'myvideo':
  				preg_match('/\[myvideo (.*?)\]/',$content,$url);
  				$data = wpt2_get_remote_content('http://www.myvideo.de/watch/'.$url[1]);
  				preg_match('#image_src[\'|"]\s*href=[\'|"](.*?)[\'|"]#', $data, $t_url);
				$thumb_link = $t_url[1]; 
				wpt2_save_remote_thumb($thumb_link);
				return 1;
			case 'teachertube':
  				preg_match('/\[teachertube (.*?)\]/',$content,$url);
  				$data = wpt2_get_remote_content('http://teachertube.com/viewVideo.php?video_id='.$url[1]);
  				preg_match('#og:image[\'|"]\s*?content=[\'|"](.*?)[\'|"]#', $data, $t_url);
				$thumb_link = $t_url[1]; 
				wpt2_save_remote_thumb($thumb_link);
				return 1;
			case 'liveleak':
  				preg_match('/\[liveleak (.*?)\]/',$content,$url);
  				$data = wpt2_get_remote_content('http://www.liveleak.com/view?i='.$url[1]);
  				preg_match('#og:image[\'|"]\s*?content=[\'|"](.*?)[\'|"]#', $data, $t_url);
				$thumb_link = $t_url[1]; 
				wpt2_save_remote_thumb($thumb_link);
				return 1;
			case 'vzaar':
  				preg_match('/\[vzaar (.*?)\]/',$content,$url);
  				wpt2_save_remote_thumb('http://view.vzaar.com/'.$url[1].'/thumb');
				return 1;
			case 'mojvideo':
  				preg_match('/\[mojvideo (.*?)\]/',$content,$url);
  				$data = wpt2_get_remote_content('http://www.mojvideo.com/video-best-of-youtube-funny/'.$url[1]);
  				preg_match('#image_src[\'|"]\s*href=[\'|"](.*?)[\'|"]#', $data, $t_url);
				$thumb_link = $t_url[1]; 
				wpt2_save_remote_thumb($thumb_link);
				return 1;
			case 'vidmax':
  				preg_match('/\[vidmax (.*?)\]/',$content,$url);
  				$data = 'http://www.vidmax.com/media/video_preview/'.$url[1].'.jpg';
				$thumb_link = $data; 
				wpt2_save_remote_thumb($thumb_link);
				return 1;
		endswitch;
	}
}
// Create Thumbnail for Vipers Quick tags Video Sites
function print_video_thumb_viperqt_site($post,&$thumb_url) {
	$content = $post->post_content;
	$post_thumbnail_id = get_post_thumbnail_id( $post_id );
	if (preg_match(video_pattern(),$content, $match)&& empty($post_thumbnail_id)) {
		// video found
		$content = $match[0];
		preg_match('/^\[(\w+)/',$content,$video_type);
		switch ($video_type[1]) :
			case 'embed':
				preg_match('/\](.*?)\[/',$content,$video_link);
				$data = wpt2_get_remote_content($video_link[1]);
				preg_match('#og:image[\'|"]\s*?content=[\'|"](.*?)[\'|"]#', $data, $t_url);
				$thumb_link = $t_url[1]; 
				wpt2_save_remote_thumb($thumb_link);
				return 1;
			case 'youtube':
				preg_match('/v=(.*?)[\s&\[]/',$content,$video_id);
				$thumb_link = 'http://img.youtube.com/vi/' . $video_id[1] . '/0.jpg';
				wpt2_save_remote_thumb($thumb_link);
				return 1;
			case 'vimeo':
				preg_match('/\/(\d+)\[/',$content,$docid);
				$url = 'http://vimeo.com/api/v2/video/' . $docid[1] . '.php';
				$data = wpt2_get_remote_content($url);
				preg_match('/thumbnail_large"\;s:\d+:"(.*?)"/',$data,$t_url);
				$thumb_link = $t_url[1];
				wpt2_save_remote_thumb($thumb_link);
				return 1;
			case 'flv':
				preg_match('/\](.*?)\[/',$content,$url);
				$thumb_link = preg_replace('/\.((flv)|(swf)|(f4v))$/','.jpg',$url[1],1);
				$thumb_url = $thumb_link;
				return 1;
			case 'quicktime':
				preg_match('/\](.*?)\[/',$content,$url);
				$thumb_link = preg_replace('/\.mov$/','.jpg',$url[1],1);
				wpt2_save_remote_thumb($thumb_link);
				return 1;
			case 'dailymotion':
				preg_match('/\](.*?)\[/',$content,$video_id);
				$final_link = wpt2_get_remote_content($video_id[1]);
				preg_match('#og:image[\'|"]\s*?content=[\'|"](.*?)[\'|"]#', $final_link, $t_url);
				$thumb_link = $t_url[1];
				wpt2_save_remote_thumb($thumb_link);
				return 1;
			case 'veoh':
				preg_match('/\/videos\/([[:alnum:]]+)[\s&\[]/',$content,$docid);
				$url = 'http://www.veoh.com/rest/video/' . $docid[1] . '/details';
				$data = wpt2_get_remote_content($url);
				preg_match('/fullHighResImagePath="(.*?)"/', $data, $t_url);
				$thumb_link = $t_url[1];
				wpt2_save_remote_thumb($thumb_link);
				return 1;
			case 'metacafe':
				preg_match('/\/watch\/([0-9]+)\//',$content,$docid);
				$thumb_link = 'http://s4.mcstatic.com/thumb/' . $docid[1] . '.jpg';
				wpt2_save_remote_thumb($thumb_link);
				return 1;
			case 'myspace':
				preg_match('/\](.*?)\[/',$content,$url);
				$data = wpt2_get_remote_content($url[1]);
				preg_match('/<meta property="og:image" content="(.*?)\/thumb(.*?).jpg"/', $data, $t_url);
				$thumb_link = $t_url[1].'/thumb5.jpg'; 
				wpt2_save_remote_thumb($thumb_link);
				return 1;
		endswitch;
	}
}

// Theme Support for Wordperss Featured Image Thumbnail'
add_theme_support( 'post-thumbnails' );
add_action( 'init', 'wpt2_featured_thumbnail_setup' );
function wpt2_featured_thumbnail_setup() {
set_post_thumbnail_size( 250, 250, true );
add_image_size( 'index-post-thumbnail', 128, 102, true );
add_image_size( 'recent-post-thumbnail', 60, 45, true );
add_image_size( 'related-post-thumbnail', 137, 103, true );
add_image_size( 'featured-post-thumbnail', 180, 120, true );
add_image_size( 'facebook-share-thumbnail', 200, 200, true );
}

// Create thumbnail from meta key 'video_thumb'
function print_video_thumb_custom_field($post,&$thumb_url) {
	$video_thumb  = get_post_meta($post->ID, 'video_thumb', true);
	if (!empty($video_thumb)) {
		$thumb_url = $video_thumb;
		return 1;
	} 
	return 0;
}

// Create thumbnail from matching <image source in content
function print_video_thumb_first_post_image($post,&$thumb_url) {
	$content = $post->post_content;
	if (preg_match('/<img[[:alnum:]\s-_=;:"\/]+src="(.*?)"/',$content, $match)) {
		$thumb_url = $match[1];
		return 1;
	}
}

/* Commented Attachment Thumbnail because now theme supports Wordpress Featured Images
function print_video_thumb_first_post_image_uploaded($post,&$thumb_url) {
	//Get first images attached/uploaded to the post   
	$args = array(   
  	'post_type' => 'attachment',   
   	'post_mime_type' => 'image',   
   	'numberposts' => -1,   
    'order' => 'ASC',   
    'post_status' => null,   
    'post_parent' => $post->ID);   
	$attachments = get_posts($args);   
	if ($attachments) {   
   		foreach ($attachments as $attachment) {   
       	$thumb_url = wp_get_attachment_thumb_url( $attachment->ID );   
        return 1;  
        }   
	}
} 
*/

// Create Youtube thumbnail from youtube links in content 
function print_video_youtube_from_content($post,&$thumb_url) {
	$content = $post->post_content;
	if (preg_match(youtube_links_match(),$content,$video_id)) {
	$thumb_link = 'http://img.youtube.com/vi/' . $video_id[1] . '/0.jpg';
	wpt2_save_remote_thumb($thumb_link);
	return 1;
		}
}

// Create an empty thumbnail for videos that have no image
function print_video_thumb_unsupported_site($post,&$thumb_url) {
	$content = $post->post_content;
	$thumb_url = get_template_directory_uri() . '/images/empty.gif';
	return 1;
}

// Print Normal index page Thumbnails
function print_video_thumb($post) {
		print_video_thumb_custom_field($post,$thumb_url)
	 || print_video_youtube_from_content($post,$thumb_url)
	 ||	print_video_thumb_viperqt_site($post,$thumb_url)
	 || print_video_thumb_wpvideo($post,$thumb_url)
	 ||	print_video_thumb_first_post_image($post,$thumb_url)
//	 ||	print_video_thumb_first_post_image_uploaded($post,$thumb_url)
	 || print_video_thumb_unsupported_site($post,$thumb_url);
	echo get_video_thumb(get_permalink($post->ID), $post->post_title,
					$thumb_url);
}

// Print Related Posts Thumbnails
function print_related_thumb($post) {
		print_video_thumb_custom_field($post,$thumb_url)
	 || print_video_youtube_from_content($post,$thumb_url)
	 ||	print_video_thumb_viperqt_site($post,$thumb_url)
	 || print_video_thumb_wpvideo($post,$thumb_url)
	 ||	print_video_thumb_first_post_image($post,$thumb_url)
//	 ||	print_video_thumb_first_post_image_uploaded($post,$thumb_url)
	 || print_video_thumb_unsupported_site($post,$thumb_url);
	echo get_related_thumb(get_permalink($post->ID), $post->post_title,
					$thumb_url);
}

// Print Featured Thumbnails
function print_featured_thumb($post) {
		print_video_thumb_custom_field($post,$thumb_url)
	 || print_video_youtube_from_content($post,$thumb_url)
	 ||	print_video_thumb_viperqt_site($post,$thumb_url)
	 || print_video_thumb_wpvideo($post,$thumb_url)
	 ||	print_video_thumb_first_post_image($post,$thumb_url)
//	 ||	print_video_thumb_first_post_image_uploaded($post,$thumb_url)
	 || print_video_thumb_unsupported_site($post,$thumb_url);
	echo get_featured_thumb(get_permalink($post->ID), $post->post_title,
					$thumb_url);
}

// Print Recent Thumbnails
function print_recent_thumb($post) {
		print_video_thumb_custom_field($post,$thumb_url)
	 || print_video_youtube_from_content($post,$thumb_url)
	 ||	print_video_thumb_viperqt_site($post,$thumb_url)
	 || print_video_thumb_wpvideo($post,$thumb_url)
	 ||	print_video_thumb_first_post_image($post,$thumb_url)
//	 ||	print_video_thumb_first_post_image_uploaded($post,$thumb_url)
	 || print_video_thumb_unsupported_site($post,$thumb_url);
	echo get_recent_thumb(get_permalink($post->ID), $post->post_title,
					$thumb_url);
}

// Print OG:FB Thumbnail
function print_fb_thumb($post) {
		print_video_thumb_custom_field($post,$thumb_url)
	 || print_video_youtube_from_content($post,$thumb_url)
	 ||	print_video_thumb_viperqt_site($post,$thumb_url)
	 || print_video_thumb_wpvideo($post,$thumb_url)
	 ||	print_video_thumb_first_post_image($post,$thumb_url)
//	 ||	print_video_thumb_first_post_image_uploaded($post,$thumb_url)
	 || print_video_thumb_unsupported_site($post,$thumb_url);
	echo get_fb_thumb(get_permalink($post->ID), $post->post_title,
					$thumb_url);
}

// Video Thumbnail 
$options = get_option('wptube2');
if ($options['timthumb_usage'] == 1 ) :
function get_video_thumb($url,$title,$img) {
	return '<a href="' . $url . '" class="pthumb" title="' . $title . '"><span></span><img src="'.get_template_directory_uri().'/timthumb.php?src='.$img.'&w=128&h=103" width="128px" height="103px" alt="' . $title . '" /></a>';
}
function get_related_thumb($url,$title,$img) {
	return '<li class="main_gradient"><a href="' . $url . '" title="' . $title . '"><span class="srcaption">' . $title . '</span><img src="'.get_template_directory_uri().'/timthumb.php?src='.$img.'&w=137&h=103" width="137px" height="103px" alt="' . $title . '" /></a></li>';
}
function get_featured_thumb($url,$title,$img) {
	return '<a href="' . $url . '" title="' . $title . '" ><img src="'.get_template_directory_uri().'/timthumb.php?src='.$img.'&w=180&h=120" width="180px" height="120px" alt="' . $title . '"/><span>' . $title . '</span></a>';
}
function get_recent_thumb($url,$title,$img) {
	return '<a href="' . $url . '" title="' . $title . '" ><img src="'.get_template_directory_uri().'/timthumb.php?src='.$img.'&w=60&h=45" width="60px" height="45px" alt="' . $title . '"/></a>';
}
function get_fb_thumb($url,$title,$img) {
	return get_template_directory_uri().'/timthumb.php?src='.$img.'&w=200&h=200';
}
else : 
function get_video_thumb($url,$title,$img) {
	return '<a href="' . $url . '" class="pthumb" title="' . $title . '"><span></span><img src="' .
		$img . '" alt="' . $title . '" width="128px" height="103px" alt="' . $title . '" /></a>';
}
function get_related_thumb($url,$title,$img) {
	return '<li class="main_gradient"><a href="' . $url . '" title="' . $title . '"><span class="srcaption">' . $title . '</span><img src="' . $img . '" alt="' . $title . '" width="137px" height="103px" alt="' . $title . '" /></a></li>';
}
function get_featured_thumb($url,$title,$img) {
	return '<a href="' . $url . '" title="' . $title . '" ><img src="' . $img . '" width="180px" height="120px" alt="' . $title . '"/><span>' . $title . '</span></a>';
}
function get_recent_thumb($url,$title,$img) {
	return '<a href="' . $url . '" title="' . $title . '" ><img src="' . $img . '" width="60px" height="45px" alt="' . $title . '"/></a>';
}
function get_fb_thumb($url,$title,$img) {
	return $img;
}
endif;

?>