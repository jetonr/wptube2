<?php
 /********************************************************************
Ads Facebook Opengraph tags in Header
********************************************************************/

$options = get_option('wptube2'); 
if ($options['facebook_og_meta'] == 1 ) :
add_filter('language_attributes', 'wpt2_add_og_xml_ns');
function wpt2_add_og_xml_ns($content) {
  return ' xmlns:og="http://ogp.me/ns#" ' . $content;
}
add_filter('language_attributes', 'wpt2_add_fb_xml_ns');
function wpt2_add_fb_xml_ns($content) {
  return ' xmlns:fb="https://www.facebook.com/2008/fbml" ' . $content;
}
add_action('wp_head', 'wptube2_add_facebook_meta');
	function wptube2_add_facebook_meta() {
		if (is_single() && !is_admin()) {
			global $post;
			$description = my_excerpt( $post->post_content, $post->post_excerpt );
			$description = strip_tags($description);
			$description = str_replace("\"", "'", $description);	
	?>
	<meta property="og:url" content="<?php the_permalink(); ?>" />
	<meta property="og:site_name" content="<?php echo get_bloginfo('name'); ?>" />
	<meta property="og:type" content="article" />
	<meta property="og:title" content="<?php the_title(); ?>" />
	<meta property="og:description" content="<?php echo $description; ?>" />
    <?php
    	    if (is_single() && !empty($post) && $post->post_type == 'post') {
				$post_image_id = get_post_thumbnail_id($post->ID);
				$thumbnail = wp_get_attachment_image_src( $post_image_id, 'facebook-share-thumbnail', false);
				if (is_array($thumbnail)) { 
				$thumbnail = reset($thumbnail); 
	?>
    <meta property="og:image" content="<?php echo $thumbnail; ?>" />
	<?php
				} else {
	?>
	<meta property="og:image" content="<?php print_fb_thumb($post); ?>" />
    <?php
				}
			}
		}
	}

	
	function my_excerpt($text, $excerpt){
		
	    if ($excerpt) return $excerpt;
	
	    $text = strip_shortcodes( $text );
	
	    $text = apply_filters('the_content', $text);
	    $text = str_replace(']]>', ']]&gt;', $text);
	    $text = strip_tags($text);
	    $excerpt_length = apply_filters('excerpt_length', 55);
	    $excerpt_more = apply_filters('excerpt_more', ' ' . '[...]');
	    $words = preg_split("/[\n
		 ]+/", $text, $excerpt_length + 1, PREG_SPLIT_NO_EMPTY);
	    if ( count($words) > $excerpt_length ) {
	            array_pop($words);
	            $text = implode(' ', $words);
	            $text = $text . $excerpt_more;
	    } else {
	            $text = implode(' ', $words);
	    }
	
	    return apply_filters('wp_trim_excerpt', $text, $excerpt);
	}
endif;
?>