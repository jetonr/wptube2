<?php
$options = get_option('wptube2');
if ( in_category($options['non_video_category'])) {
	get_template_part( 'single', 'nonvideo' ); 
} else {
	get_template_part( 'single', 'videos' ); 
}

?>