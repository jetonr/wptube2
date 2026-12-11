<?php define('WP_USE_THEMES', false);
include('../../../wp-blog-header.php');
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<title><?php echo get_settings('blogname'); ?>-<?php echo sprintf(__("Report '%s' to administrator"), the_title('','',false)); ?></title>
<meta name="author" content="PA-Scripts">
<meta http-equiv="Content-Type" content="<?php bloginfo('html_type'); ?>; charset=<?php echo get_settings('blog_charset'); ?>" />
<link rel="stylesheet" href="<?php bloginfo( 'template_directory' ); ?>/style.css" type="text/css" media="all"/>
</head>
<body id="report_poup">
<?php
$post_id = $_GET['p'];
$report = $_POST['report'];
if($post_id && $report) 
{
	report_post($post_id,$report);
	echo '<script type="text/javascript">window.close()</script>';
}
else 
{ ?>
<h3>
  <?php _e('Reporting Broken Video:', 'wpt') ?>
  <p>&quot;
    <?php the_title(); ?>
    &quot;</p>
</h3>
<br />
<p>
  <?php _e("Before you report, please make sure that the video doesn't work and whether the problem is with you.", 'wpt') ?>
</p>
<p>
  <?php _e('Note that false broken video reports take time away from fixing the real broken videos!', 'wpt') ?>
</p>
<br />
<?php _e('P.S.: Thank you for helping', 'wpt') ?>
 <?php bloginfo('name'); ?> 
<?php _e('to stay online!.', 'wpt') ?>
<br />
<br />
<form method="POST">
  <input type="hidden" name="report" value="This Video is reported as broken" />
  <button type="submit" class="wp-tube-button" id="submit">
  <?php _e('Report', 'wpt') ?>
  </button>
  <input type="button" class="wp-tube-button" value="<?php _e('Cancel', 'wpt') ?>" id="submit" onclick='window.close()'>
  </input>
</form>
<?php } ?>
</body>
</html>
