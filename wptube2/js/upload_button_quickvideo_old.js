jQuery(document).ready(function() {
 
jQuery('#video_thumb_insert').click(function() {
 formfield = jQuery('#video_thumb').attr('name');
 tb_show('', 'media-upload.php?type=image&amp;TB_iframe=true');
 return false;
});
 
window.send_to_editor = function(html) {
 imgurl = jQuery('img',html).attr('src');
 jQuery('#video_thumb').val(imgurl);
 tb_remove();
}
 
});