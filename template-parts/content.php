<?php
/**
 * Template part for displaying posts
 *
 * @package MindTree
 */

defined('ABSPATH') || exit;
?>

<article id="post-<?php the_ID(); ?>" <?php post_class('post-item'); ?>>

	<?php if (has_post_thumbnail()) : ?>
		<div class="post-thumbnail">
			<a href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
				<?php
				the_post_thumbnail('featured-large', [
					'alt' => the_title_attribute(['echo' => false]),
					'loading' => 'lazy',
				]);
				?>
			</a>
		</div><!-- .post-thumbnail -->
	<?php endif; ?>

	<header class="entry-header">
		<?php
		// Display categories
		$categories = get_the_category();
		if (!empty($categories)) :
			?>
			<div class="post-categories">
				<?php
				foreach ($categories as $category) {
					echo '<a href="' . esc_url(get_category_link($category->term_id)) . '" class="post-category">' . esc_html($category->name) . '</a>';
				}
				?>
			</div>
		<?php
		endif;

		// Post title
		if (is_singular()) :
			the_title('<h1 class="entry-title">', '</h1>');
		else :
			the_title('<h2 class="entry-title"><a href="' . esc_url(get_permalink()) . '" rel="bookmark">', '</a></h2>');
		endif;
		?>

		<div class="entry-meta">
			<?php
			// Post date
			printf(
				'<span class="posted-on"><time class="entry-date published" datetime="%1$s">%2$s</time></span>',
				esc_attr(get_the_date('c')),
				esc_html(get_the_date())
			);

			// Post author
			printf(
				'<span class="byline"> ' . esc_html__('by', 'mindtree') . ' <a href="%1$s" class="author-link">%2$s</a></span>',
				esc_url(get_author_posts_url(get_the_author_meta('ID'))),
				esc_html(get_the_author())
			);

			// Comments count
			if (!post_password_required() && (comments_open() || get_comments_number())) {
				echo '<span class="comments-link">';
				comments_popup_link(
					sprintf(
						wp_kses(
						/* translators: %s: post title */
							__('Leave a Comment<span class="screen-reader-text"> on %s</span>', 'mindtree'),
							[
								'span' => [
									'class' => [],
								],
							]
						),
						wp_kses_post(get_the_title())
					)
				);
				echo '</span>';
			}
			?>
		</div><!-- .entry-meta -->
	</header><!-- .entry-header -->

	<div class="entry-content">
		<?php
		if (is_singular()) :
			the_content(
				sprintf(
					wp_kses(
					/* translators: %s: Name of current post */
						__('Continue reading<span class="screen-reader-text"> "%s"</span>', 'mindtree'),
						[
							'span' => [
								'class' => [],
							],
						]
					),
					wp_kses_post(get_the_title())
				)
			);

			wp_link_pages([
				'before' => '<div class="page-links">' . esc_html__('Pages:', 'mindtree'),
				'after'  => '</div>',
			]);
		else :
			the_excerpt();
			?>
			<a href="<?php the_permalink(); ?>" class="read-more">
				<?php esc_html_e('Read More', 'mindtree'); ?>
				<span class="screen-reader-text"> <?php echo esc_html(get_the_title()); ?></span>
			</a>
		<?php
		endif;
		?>
	</div><!-- .entry-content -->

	<?php if (is_singular()) : ?>
		<footer class="entry-footer">
			<?php
			// Tags
			$tags_list = get_the_tag_list('', esc_html_x(', ', 'list item separator', 'mindtree'));
			if ($tags_list) {
				printf(
					'<div class="post-tags"><span class="tags-label">' . esc_html__('Tags:', 'mindtree') . '</span> %s</div>',
					$tags_list
				);
			}

			// Edit link for logged-in users
			edit_post_link(
				sprintf(
					wp_kses(
					/* translators: %s: Name of current post */
						__('Edit <span class="screen-reader-text">%s</span>', 'mindtree'),
						[
							'span' => [
								'class' => [],
							],
						]
					),
					wp_kses_post(get_the_title())
				),
				'<span class="edit-link">',
				'</span>'
			);
			?>
		</footer><!-- .entry-footer -->
	<?php endif; ?>

</article><!-- #post-<?php the_ID(); ?> -->
