<?php
/**
 * The template for displaying all pages
 *
 * @package MindTree
 */

defined('ABSPATH') || exit;

get_header();
?>

	<main id="main" class="site-main">
		<?php
		while (have_posts()) :
			the_post();
			?>

			<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

				<?php
				// Optional: Display page title (you might want to disable this if your ACF blocks handle titles)
				if (get_theme_mod('show_page_title', true)) :
					?>
					<header class="entry-header">
						<div class="container">
							<?php the_title('<h1 class="entry-title">', '</h1>'); ?>
						</div>
					</header><!-- .entry-header -->
				<?php
				endif;
				?>

				<div class="entry-content">
					<div class="page-body" id="main-content">
						<?php
						// Load ACF flexible content layout
						get_template_part('template-parts/content-layout');
						?>
					</div><!-- .page-body -->
				</div><!-- .entry-content -->

				<?php
				// If comments are open or we have at least one comment, load up the comment template
				if (comments_open() || get_comments_number()) :
					?>
					<div class="container">
						<?php comments_template(); ?>
					</div>
				<?php
				endif;
				?>

			</article><!-- #post-<?php the_ID(); ?> -->

		<?php
		endwhile; // End of the loop
		?>
	</main><!-- #main -->

<?php
get_footer();
