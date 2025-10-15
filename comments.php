<?php
/**
 * The template for displaying comments.
 *
 * This file is used to display the comments section and the comment form.
 * It is included in single.php or page.php where comments are enabled.
 *
 * @package MindTree
 */

if ( post_password_required() ) {
	return;
}
?>

<div id="comments" class="comments-area">
	<?php if ( have_comments() ) : ?>
		<h2 class="comments-title">
			<?php
			$comments_number = get_comments_number();
			if ( '1' === $comments_number ) {
				printf(
				/* translators: %s: Post title. */
					esc_html__( 'One thought on “%s”', 'mindtree' ),
					'<span>' . get_the_title() . '</span>'
				);
			} else {
				printf(
				/* translators: 1: Number of comments, 2: Post title. */
					esc_html(
						_nx(
							'%1$s thought on “%2$s”',
							'%1$s thoughts on “%2$s”',
							$comments_number,
							'comments title',
							'mindtree'
						)
					),
					number_format_i18n( $comments_number ),
					'<span>' . get_the_title() . '</span>'
				);
			}
			?>
		</h2>

		<ol class="comment-list">
			<?php
			wp_list_comments(
				array(
					'style'      => 'ol',
					'short_ping' => true,
					'avatar_size'=> 50,
					'callback'   => null, // Use default comment layout
				)
			);
			?>
		</ol>

		<?php the_comments_navigation(); ?>

		<?php if ( ! comments_open() ) : ?>
			<p class="no-comments"><?php esc_html_e( 'Comments are closed.', 'mindtree' ); ?></p>
		<?php endif; ?>
	<?php endif; ?>

	<?php
	comment_form(
		array(
			'class_form'        => 'comment-form',
			'title_reply'       => esc_html__( 'Leave a Comment', 'mindtree' ),
			'title_reply_before'=> '<h2 id="reply-title" class="comment-reply-title">',
			'title_reply_after' => '</h2>',
			'comment_field'     => '
        <p class="comment-form-comment">
          <label for="comment">' . esc_html__( 'Comment', 'mindtree' ) . '</label>
          <textarea id="comment" name="comment" cols="45" rows="6" required></textarea>
        </p>',
		)
	);
	?>
</div>
