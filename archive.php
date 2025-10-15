<?php
/**
 * The template for displaying archive pages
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
						the_archive_title('<h1 class="page-title">', '</h1>');
						the_archive_description('<div class="archive-description">', '</div>');
						?>
					</header><!-- .page-header -->

					<div class="posts-container">
						<?php
						// Start the Loop
						while (have_posts()) :
							the_post();

							// Include the content template
							get_template_part('template-parts/content', get_post_type());

						endwhile;
						?>
					</div><!-- .posts-container -->

					<?php
					// Pagination
					the_posts_pagination([
						'mid_size'  => 2,
						'prev_text' => __('&laquo; Previous', 'your-theme'),
						'next_text' => __('Next &raquo;', 'your-theme'),
						'class'     => 'posts-pagination',
					]);
					?>

				<?php else : ?>

					<div class="no-results not-found">
						<header class="page-header">
							<h1 class="page-title"><?php esc_html_e('Nothing Found', 'your-theme'); ?></h1>
						</header><!-- .page-header -->

						<div class="page-content">
							<p><?php esc_html_e('It seems we can\'t find what you\'re looking for. Perhaps searching can help.', 'your-theme'); ?></p>
							<?php get_search_form(); ?>
						</div><!-- .page-content -->
					</div><!-- .no-results -->

				<?php endif; ?>

			</div><!-- .container -->
		</div><!-- .content-wrapper -->
	</main><!-- #main -->

<?php
get_sidebar();
get_footer();
