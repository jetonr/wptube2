<div id="myslides"> <img src="<?php bloginfo('template_directory');?>/images/cornerimage.png" class="cornerimage" alt="cornerimage"/>
<?php
$prev_image = get_template_directory_uri() .'/images/empty.gif" class="stepleft"';
$next_image = get_template_directory_uri() .'/images/empty.gif" class="stepright"';
?>
<script type="text/javascript">

stepcarousel.setup({
	galleryid: 'mygallery', //id of carousel DIV
	beltclass: 'belt', //class of inner "belt" DIV containing all the panel DIVs
	panelclass: 'panel', //class of panel DIVs each holding content
	autostep: {enable:false, moveby:1, pause:3000},
	panelbehavior: {speed:500, wraparound:true, persist:true},
	defaultbuttons: {enable: true, moveby: 4, leftnav: ['<?php echo $prev_image ?>', -32, 0], rightnav: ['<?php echo $next_image ?>', 0, 0]},
	statusvars: ['statusA', 'statusB', 'statusC'], //register 3 variables that contain current panel (start), current panel (last), and total panels
	contenttype: ['inline'] //content setting ['inline'] or ['ajax', 'path_to_external_file']
})

</script>

<div id="mygallery" class="stepcarousel">
  <div class="belt">
    <?php
	$options = get_option('wptube2'); 
	$mycatsmulti = $options['featured_slider_cats']; 
	 if (!empty($mycatsmulti)) { 
	$featcats = implode (',' , $mycatsmulti);
	$featpostcount = $options['featured_slider_cats_number'];
	$featorderby = $options['featured_slider_cats_orderby'];
	$featorder = $options['featured_slider_cats_order'];
	$my_query = new WP_Query('cat= '. $featcats .'&posts_per_page='. $featpostcount .'&orderby='. $featorderby .'&order='.$featorder.'');
	while ($my_query->have_posts()) : $my_query->the_post();$do_not_duplicate = $post->ID; 
	?>
    <div class="panel">
      <?php if ( has_post_thumbnail()) : ?>
      <a href="<?php the_permalink(); ?>" title="<?php the_title_attribute(); ?>" ><?php echo the_post_thumbnail( 'featured-post-thumbnail' ); ?><span>
      <?php the_title_attribute(); ?>
      </span></a>
      <?php else : ?>
      <?php print_featured_thumb($post); ?>
      <?php endif; ?>
    </div>
    <?php endwhile; } ?>
  </div>
</div>
</div>