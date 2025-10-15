<?php
/**
 * The template for displaying search results pages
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
						<h1 class="page-title">
							<?php
							printf(
							/* translators: %s: search query */
								esc_html__('Search Results for: %s', 'your-theme'),
								'<span>' . get_search_query() . '</span>'
							);
							?>
						</h1>

						<div class="search-results-count">
							<?php
							global $wp_query;
							printf(
							/* translators: %s: number of results */
								esc_html(_n('%s result found', '%s results found', $wp_query->found_posts, 'your-theme')),
								'<strong>' . number_format_i18n($wp_query->found_posts) . '</strong>'
							);
							?>
						</div>

						<!-- Show search form again for refinement -->
						<div class="search-refine">
							<?php get_search_form(); ?>
						</div>
					</header><!-- .page-header -->

					<div class="search-results">
						<?php
						// Start the Loop
						while (have_posts()) :
							the_post();
							?>

							<article id="post-<?php the_ID(); ?>" <?php post_class('search-result-item'); ?>>

								<?php if (has_post_thumbnail()) : ?>
									<div class="search-result-thumbnail">
										<a href="<?php the_permalink(); ?>">
											<?php the_post_thumbnail('thumbnail'); ?>
										</a>
									</div>
								<?php endif; ?>

								<div class="search-result-content">
									<header class="entry-header">
										<h2 class="entry-title">
											<a href="<?php the_permalink(); ?>">
												<?php the_title(); ?>
											</a>
										</h2>

										<div class="entry-meta">
                                        <span class="post-type">
                                            <?php echo esc_html(get_post_type_object(get_post_type())->labels->singular_name); ?>
                                        </span>
											<span class="post-date">
                                            <?php echo get_the_date(); ?>
                                        </span>
										</div>
									</header><!-- .entry-header -->

									<div class="entry-summary">
										<?php the_excerpt(); ?>
									</div><!-- .entry-summary -->

									<a href="<?php the_permalink(); ?>" class="read-more">
										<?php esc_html_e('Read More', 'your-theme'); ?>
										<span class="screen-reader-text"> <?php echo esc_html(get_the_title()); ?></span>
									</a>
								</div><!-- .search-result-content -->

							</article><!-- .search-result-item -->

						<?php
						endwhile;
						?>
					</div><!-- .search-results -->

					<?php
					// Pagination
					the_posts_pagination([
						'mid_size'  => 2,
						'prev_text' => __('&laquo; Previous', 'your-theme'),
						'next_text' => __('Next &raquo;', 'your-theme'),
					]);
					?>

				<?php else : ?>

					<div class="no-results not-found">
						<header class="page-header">
							<h1 class="page-title"><?php esc_html_e('Nothing Found', 'your-theme'); ?></h1>
						</header><!-- .page-header -->

						<div class="page-content">
							<p><?php esc_html_e('Sorry, but nothing matched your search terms. Please try again with some different keywords.', 'your-theme'); ?></p>

							<?php get_search_form(); ?>

							<div class="search-suggestions">
								<h2><?php esc_html_e('Search Suggestions:', 'your-theme'); ?></h2>
								<ul>
									<li><?php esc_html_e('Check your spelling', 'your-theme'); ?></li>
									<li><?php esc_html_e('Try more general keywords', 'your-theme'); ?></li>
									<li><?php esc_html_e('Try different keywords', 'your-theme'); ?></li>
									<li><?php esc_html_e('Try fewer keywords', 'your-theme'); ?></li>
								</ul>
							</div>

							<?php
							// Show recent posts as suggestions
							$recent_posts = wp_get_recent_posts([
								'numberposts' => 5,
								'post_status' => 'publish'
							]);

							if ($recent_posts) :
								?>
								<div class="recent-posts-suggestions">
									<h2><?php esc_html_e('Recent Posts:', 'your-theme'); ?></h2>
									<ul>
										<?php foreach ($recent_posts as $post) : ?>
											<li>
												<a href="<?php echo get_permalink($post['ID']); ?>">
													<?php echo esc_html($post['post_title']); ?>
												</a>
											</li>
										<?php endforeach; ?>
									</ul>
								</div>
								<?php
								wp_reset_postdata();
							endif;
							?>
						</div><!-- .page-content -->
					</div><!-- .no-results -->

				<?php endif; ?>

			</div><!-- .container -->
		</div><!-- .content-wrapper -->
	</main><!-- #main -->

<?php
get_sidebar();
get_footer();
