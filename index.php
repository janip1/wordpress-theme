<?php
/**
 * The main template file
 *
 * @package MindTree
 */

defined('ABSPATH') || exit;

get_header();
?>

	<main id="main" class="site-main">
		<div class="content-wrapper">
			<div class="container">

				<?php if (have_posts()) : ?>

					<header class="page-header">
						<?php
						if (is_home() && !is_front_page()) :
							?>
							<h1 class="page-title"><?php single_post_title(); ?></h1>
						<?php
						elseif (is_archive()) :
							the_archive_title('<h1 class="page-title">', '</h1>');
							the_archive_description('<div class="archive-description">', '</div>');
						elseif (is_search()) :
							?>
							<h1 class="page-title">
								<?php
								printf(
								/* translators: %s: search query */
									esc_html__('Search Results for: %s', 'mindtree'),
									'<span>' . get_search_query() . '</span>'
								);
								?>
							</h1>
						<?php
						else :
							?>
							<h1 class="page-title"><?php esc_html_e('Latest Posts', 'mindtree'); ?></h1>
						<?php
						endif;
						?>
					</header><!-- .page-header -->

					<div class="posts-container">
						<?php
						// Start the Loop
						while (have_posts()) :
							the_post();

							/*
							 * Include the Post-Type-specific template for the content.
							 * If you want to override this in a child theme, then include a file
							 * called content-___.php (where ___ is the Post Type name) and that will be used instead.
							 */
							get_template_part('template-parts/content', get_post_type());

						endwhile;
						?>
					</div><!-- .posts-container -->

					<?php
					// Pagination
					the_posts_pagination([
						'mid_size'  => 2,
						'prev_text' => __('&laquo; Previous', 'mindtree'),
						'next_text' => __('Next &raquo;', 'mindtree'),
						'class'     => 'posts-pagination',
					]);
					?>

				<?php else : ?>

					<div class="no-results not-found">
						<header class="page-header">
							<h1 class="page-title"><?php esc_html_e('Nothing Found', 'mindtree'); ?></h1>
						</header><!-- .page-header -->

						<div class="page-content">
							<?php if (is_home() && current_user_can('publish_posts')) : ?>
								<p>
									<?php
									printf(
										wp_kses(
										/* translators: %s: link to add new post */
											__('Ready to publish your first post? <a href="%s">Get started here</a>.', 'mindtree'),
											[
												'a' => [
													'href' => [],
												],
											]
										),
										esc_url(admin_url('post-new.php'))
									);
									?>
								</p>
							<?php elseif (is_search()) : ?>
								<p><?php esc_html_e('Sorry, but nothing matched your search terms. Please try again with some different keywords.', 'mindtree'); ?></p>
								<?php get_search_form(); ?>
							<?php else : ?>
								<p><?php esc_html_e('It seems we can\'t find what you\'re looking for. Perhaps searching can help.', 'mindtree'); ?></p>
								<?php get_search_form(); ?>
							<?php endif; ?>
						</div><!-- .page-content -->
					</div><!-- .no-results -->

				<?php endif; ?>

			</div><!-- .container -->
		</div><!-- .content-wrapper -->
	</main><!-- #main -->

<?php
get_sidebar();
get_footer();
