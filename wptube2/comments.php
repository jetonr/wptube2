
  <?php 	if (!empty($_SERVER['SCRIPT_FILENAME']) && 'comments.php' == basename($_SERVER['SCRIPT_FILENAME']))
		die ('Please do not load this page directly. Thanks!'); 
	?>
  <?php if ( post_password_required() ) : ?>
  <p class="nopassword">
    <?php _e( 'This post is password protected. Enter the password to view any comments.', 'wpt' ); ?>
  </p>
</div>
<!-- #comments -->
<?php
			/* Stop the rest of comments.php from being processed,
			 * but don't kill the script entirely -- we still have
			 * to fully load the template.
			 */
			return;
		endif;
	?>
<?php // You can start editing here -- including this comment! ?>
<?php if ( have_comments() ) : ?>
<h3 id="commentheading">
  <?php
				printf( _n( 'One comment on &ldquo;%2$s&rdquo;', '%1$s comments on &ldquo;%2$s&rdquo;', get_comments_number(), 'wpt' ),
					number_format_i18n( get_comments_number() ), '<span>' . get_the_title() . '</span>' );
			?>
</h3>
<ol class="comment-list">
  <?php
				/* Loop through and list the comments. Tell wp_list_comments()
				 * to use wptube2_comment() to format the comments.
				 * If you want to overload this in a child theme then you can
				 * define wptube2_comment() and that will be used instead.
				 * See wptube2_comment() in wpt/functions.php for more.
				 */
				wp_list_comments( array( 'callback' => 'wptube2_comment' ) );
			?>
</ol>
<?php if ( get_comment_pages_count() > 1 && get_option( 'page_comments' ) ) : // are there comments to navigate through ?>
<nav id="comment-nav-below">
  <div class="nav-previous">
    <?php previous_comments_link( __( '&larr; Older Comments', 'wpt' ) ); ?>
  </div>
  <div class="nav-next">
    <?php next_comments_link( __( 'Newer Comments &rarr;', 'wpt' ) ); ?>
  </div>
</nav>
<?php endif; // check for comment navigation ?>
<?php
		/* If there are no comments and comments are closed, let's leave a little note, shall we?
		 * But we don't want the note on pages or post types that do not support comments.
		 */
		elseif ( ! comments_open() && ! is_page() && post_type_supports( get_post_type(), 'comments' ) ) :
	?>
<p class="nocomments">
  <?php _e( 'Comments are closed.', 'wpt' ); ?>
</p>
<?php endif; ?>
<?php
function my_comment_defaults($defaults) {
    $req = get_option('require_name_email');
    $aria_req = ( $req ? " aria-required='true'" : '' );
    $user = wp_get_current_user();
    $user_identity = $user->display_name;
	$defaults = array(
        'fields' => array(
            'author' => '<div><label for="author">' . __('Name','wpt') . ( $req ? '<span class="required">*</span>' : '' ) . '</label> ' . '<input id="author" name="author"  type="text" value="' . esc_attr($commenter['comment_author']) . '" size="30"' . $aria_req . ' /></div>',
            'email' => '<div><label for="email">' . __('Email','wpt') . ( $req ? '<span class="required">*</span>' : '' ) . '</label> ' . '<input id="email" name="email" type="email" value="' . esc_attr($commenter['comment_author_email']) . '" size="30"' . $aria_req . ' /></div>',
            'url' => '<div><label for="url">' . __('Url','wpt') . '</label> ' . '<input id="url" name="url" type="text"   value="' . esc_attr($commenter['comment_author_url']) . '" size="30" /></div>'
            ),
        'comment_field' => '<div><label for="comment">' . __('Comment', 'wpt') . '</label><textarea id="comment" name="comment" cols="45" rows="8" aria-required="true"></textarea></div>',
        'must_log_in' => '<p class="must-log-in">' . sprintf(__('You must be <a href="%s">logged in</a> to post a comment.'), wp_login_url(apply_filters('the_permalink', get_permalink($post_id)))) . '</p>',
            'logged_in_as' => '<p class="logged-in-as">' . sprintf( __( 'Logged in as <a href="%1$s">%2$s</a>. <a href="%3$s" title="Log out of this account">Log out?</a>' ), admin_url( 'profile.php' ), $user_identity, wp_logout_url( apply_filters( 'the_permalink', get_permalink( ) ) ) ) . '</p>',
        'comment_notes_before' => '<fieldset>',
        'comment_notes_after' => '</fieldset>',
        'id_form' => 'commentform',
        'id_submit' => 'submit',
        'title_reply' => __('Leave a Comment','wpt'),
        'title_reply_to' => __('Leave Reply %s','wpt'),
        'cancel_reply_link' => __('Cancel reply','wpt'),
        'label_submit' => __('Comment','wpt'),
        );

return $defaults;
}
add_filter('comment_form_defaults', 'my_comment_defaults');
comment_form(array($defaults));

?>
