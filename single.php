<?php
/**
 * The template for displaying single posts
 *
 * @package MindTree
 */

defined('ABSPATH') || exit;

get_header();
?>

	<main id="main" class="site-main">
		<div class="content-wrapper">
			<div class="container">
				<div class="content-area">

					<?php
					while (have_posts()) :
						the_post();

						get_template_part('template-parts/content', get_post_type());

						// Post navigation (Previous/Next posts)
						the_post_navigation([
							'prev_text' => '<span class="nav-subtitle">' . esc_html__('Previous:', 'mindtree') . '</span> <span class="nav-title">%title</span>',
							'next_text' => '<span class="nav-subtitle">' . esc_html__('Next:', 'mindtree') . '</span> <span class="nav-title">%title</span>',
							'class'     => 'post-navigation',
						]);

						// Author bio (optional)
						if (get_theme_mod('show_author_bio', true)) :
							get_template_part('template-parts/author-bio');
						endif;

						// Related posts (optional)
						if (get_theme_mod('show_related_posts', true)) :
							get_template_part('template-parts/related-posts');
						endif;

						// Comments
						if (comments_open() || get_comments_number()) :
							comments_template();
						endif;

					endwhile;
					?>

				</div><!-- .content-area -->

				<?php get_sidebar(); ?>

			</div><!-- .container -->
		</div><!-- .content-wrapper -->
	</main><!-- #main -->

<?php
get_footer();
