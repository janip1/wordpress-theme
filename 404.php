<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @package MindTree
 */

defined('ABSPATH') || exit;

get_header();
?>

	<main id="main" class="site-main">
		<div class="content-wrapper">
			<div class="container">

				<section class="error-404 not-found">

					<header class="page-header">
						<h1 class="page-title"><?php esc_html_e('404', 'your-theme'); ?></h1>
						<p class="page-subtitle"><?php esc_html_e('Oops! That page can\'t be found.', 'your-theme'); ?></p>
					</header><!-- .page-header -->

					<div class="page-content">
						<p><?php esc_html_e('It looks like nothing was found at this location. Maybe try one of the links below or a search?', 'your-theme'); ?></p>

						<!-- Search Form -->
						<div class="error-404-search">
							<?php get_search_form(); ?>
						</div>

						<div class="error-404-suggestions">

							<!-- Recent Posts -->
							<?php
							$recent_posts = wp_get_recent_posts([
								'numberposts' => 5,
								'post_status' => 'publish'
							]);

							if ($recent_posts) :
								?>
								<div class="widget-404">
									<h2><?php esc_html_e('Recent Posts', 'your-theme'); ?></h2>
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

							<!-- Categories -->
							<?php
							$categories = get_categories([
								'orderby'    => 'count',
								'order'      => 'DESC',
								'number'     => 10,
								'hide_empty' => true,
							]);

							if ($categories) :
								?>
								<div class="widget-404">
									<h2><?php esc_html_e('Categories', 'your-theme'); ?></h2>
									<ul>
										<?php foreach ($categories as $category) : ?>
											<li>
												<a href="<?php echo get_category_link($category->term_id); ?>">
													<?php echo esc_html($category->name); ?>
													<span class="count">(<?php echo $category->count; ?>)</span>
												</a>
											</li>
										<?php endforeach; ?>
									</ul>
								</div>
							<?php
							endif;
							?>

							<!-- Archives -->
							<?php if (wp_count_posts()->publish > 0) : ?>
								<div class="widget-404">
									<h2><?php esc_html_e('Archives', 'your-theme'); ?></h2>
									<ul>
										<?php
										wp_get_archives([
											'type'  => 'monthly',
											'limit' => 12,
										]);
										?>
									</ul>
								</div>
							<?php endif; ?>

							<!-- Tag Cloud -->
							<?php
							$tags = get_tags([
								'orderby' => 'count',
								'order'   => 'DESC',
								'number'  => 20,
							]);

							if ($tags) :
								?>
								<div class="widget-404">
									<h2><?php esc_html_e('Tags', 'your-theme'); ?></h2>
									<div class="tagcloud">
										<?php
										foreach ($tags as $tag) {
											$tag_link = get_tag_link($tag->term_id);
											echo '<a href="' . esc_url($tag_link) . '" class="tag-link">' . esc_html($tag->name) . '</a> ';
										}
										?>
									</div>
								</div>
							<?php
							endif;
							?>

						</div><!-- .error-404-suggestions -->

						<!-- Back to Homepage Link -->
						<div class="error-404-actions">
							<a href="<?php echo esc_url(home_url('/')); ?>" class="button button-primary">
								<?php esc_html_e('Go to Homepage', 'your-theme'); ?>
							</a>
						</div>

					</div><!-- .page-content -->

				</section><!-- .error-404 -->

			</div><!-- .container -->
		</div><!-- .content-wrapper -->
	</main><!-- #main -->
<?php
get_footer();
